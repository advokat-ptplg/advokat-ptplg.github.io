<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Permohonan;
use App\Models\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Encryption\DecryptException;

class PermohonanController extends Controller
{
    // Properti untuk menyimpan instance dari WhatsAppService
    protected $whatsAppService;

    /**
     * Inject WhatsAppService melalui Constructor
     */
    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    public function index()
    {
        $permohonans = Permohonan::latest()->paginate(10);
        
        $notifPermohonan = \App\Models\Notification::where('is_read', false)
                            ->where('title', 'like', '%Permohonan Baru%') 
                            ->count();

        $notifPenyumpahan = \App\Models\Notification::where('is_read', false)
                            ->where('title', 'like', '%Penyumpahan%')
                            ->count();

        return view('opr_permohonan', compact('permohonans', 'notifPermohonan', 'notifPenyumpahan'));
    }

    public function operatorIndex()
    {
        $datas = Permohonan::latest()->paginate(10);
        
        \App\Models\Notification::where('category', 'permohonan')
                            ->where('is_read', false)
                            ->update(['is_read' => true]);

        // Set nilai menjadi 0 karena baru saja kita bersihkan di atas
        $notifPermohonan = 0;
        
        // Hitung sisa notifikasi penyumpahan yang belum dibaca
        $notifPenyumpahan = \App\Models\Notification::where('category', 'penyumpahan')
                            ->where('is_read', false)
                            ->count();

        return view('opr_permohonan', compact('datas', 'notifPermohonan', 'notifPenyumpahan'));
    }

    public function verifikasi(Request $request, string $encryptedId) 
    {
        try {
            $id = \Illuminate\Support\Facades\Crypt::decryptString($encryptedId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->back()->with('error', 'Data tidak valid atau link kedaluwarsa.');
        }

        $request->validate([
            'status_file_permohonan' => 'required|in:0,1,2',
            'status_file_ktp'        => 'required|in:0,1,2',
            'status_file_ijazah'     => 'required|in:0,1,2',
            'status_file_magang'     => 'required|in:0,1,2',
            'status_file_pkpa'       => 'required|in:0,1,2',
            'status_file_kelulusan'  => 'required|in:0,1,2',
            'status_file_skck'       => 'required|in:0,1,2',
            'status_file_pernyataan' => 'required|in:0,1,2',
            'status_file_foto'       => 'required|in:0,1,2',
            'catatan_admin'          => 'nullable|string'
        ]);

        $permohonan = Permohonan::where('no_surat', $id)->first() ?? Permohonan::find($id);

        if (!$permohonan) {
            return redirect()->back()->with('error', 'Data permohonan tidak ditemukan.');
        }

        if ($permohonan->status_verifikasi >= 3) {
            return redirect()->back()->with('error', 'Data ini sudah selesai dan tidak dapat diubah lagi.');
        }

        $permohonan->status_file_permohonan = $request->status_file_permohonan;
        $permohonan->status_file_ktp        = $request->status_file_ktp;
        $permohonan->status_file_ijazah     = $request->status_file_ijazah;
        $permohonan->status_file_magang     = $request->status_file_magang;
        $permohonan->status_file_pkpa       = $request->status_file_pkpa;
        $permohonan->status_file_kelulusan  = $request->status_file_kelulusan;
        $permohonan->status_file_skck       = $request->status_file_skck;
        $permohonan->status_file_pernyataan = $request->status_file_pernyataan;
        $permohonan->status_file_foto       = $request->status_file_foto;
        $permohonan->catatan_admin          = $request->catatan_admin;

        $allStatus = [
            $request->status_file_permohonan, $request->status_file_ktp, $request->status_file_ijazah,
            $request->status_file_magang, $request->status_file_pkpa, $request->status_file_kelulusan,
            $request->status_file_skck, $request->status_file_pernyataan, $request->status_file_foto
        ];

        if (in_array('1', $allStatus)) {
            $permohonan->status_verifikasi = 1; // Revisi 
        } elseif (in_array('0', $allStatus)) {
            $permohonan->status_verifikasi = 0; // Diproses / Masih dalam perbaikan berkas
        } else {
            $permohonan->status_verifikasi = 2; // Semua Valid
        }

        $permohonan->username = Auth::check() ? Auth::user()->username : 'Operator';
        $permohonan->save();

        // Notifikasi Web Internal
        $pesanStatus = [0 => 'Sedang Diproses / Dalam Perbaikan', 1 => 'Perlu Revisi', 2 => 'Disetujui/Valid', 3 => 'Selesai'];
        Notification::create([
            'user_id' => $permohonan->user_id,
            'title'   => 'Update Verifikasi Berkas',
            'message' => "Berkas (" . $permohonan->no_surat . ") telah diperbarui. Status saat ini: " . $pesanStatus[$permohonan->status_verifikasi],
            'is_read' => false
        ]);

        // ================= FLOW 2: WHATSAPP NOTIFIKASI VERIFIKASI =================
        if (in_array($permohonan->status_verifikasi, [1, 2])) {
            $noTelpCalon = $permohonan->telp;

            $waMessageUser = "Notifikasi Pendaftaran Permohonan Penyumpahan Advokat\n\n";
            $waMessageUser .= "Yth. *{$permohonan->nama_lengkap}*,\n\n";

            if ($permohonan->status_verifikasi == 2) {
                $waMessageUser .= "Permohonan penyumpahan advokat dengan nomor *[{$permohonan->no_surat}]* telah dinyatakan *VALID* oleh admin.\n\n";
                $waMessageUser .= "Saat ini permohonan Anda sedang menunggu penetapan tanggal penyumpahan dan penerbitan berita acara.\n\n";
            } else {
                $catatanRevisi = $request->catatan_admin ?? 'Mohon periksa kembali kesesuaian berkas Anda.';
                $waMessageUser .= "Berdasarkan hasil verifikasi admin, terdapat data atau dokumen yang perlu diperbaiki pada permohonan penyumpahan advokat Anda.\n\n";
                $waMessageUser .= "Catatan Revisi:\n";
                $waMessageUser .= "*{$catatanRevisi}*\n\n";
                $waMessageUser .= "Silakan melakukan perbaikan melalui sistem agar permohonan dapat diproses lebih lanjut.\n\n";
            }

            $waMessageUser .= "_Ini adalah pesan otomatis, tidak untuk dibalas!_";

            if (!empty($noTelpCalon)) {
                $this->whatsAppService->sendMessage($noTelpCalon, $waMessageUser);
            }
        }
        // =========================================================================

        return redirect()->route('opr.permohonan')->with('success', 'Status verifikasi permohonan ' . $permohonan->nama_lengkap . ' berhasil disimpan!');
    }

    public function berita_acara(Request $request)
    {
        $query = Permohonan::whereIn('status_verifikasi', [2, 3]);

        if ($request->filled('bulan')) {
            $date = \Carbon\Carbon::parse($request->bulan);
            $query->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year);
        }

        $datas = $query->orderBy('created_at', 'desc')->paginate(10);

        \App\Models\Notification::where('category', 'penyumpahan')
                            ->where('is_read', false)
                            ->update(['is_read' => true]);

        // Hitung sisa notifikasi permohonan yang belum dibaca
        $notifPermohonan = \App\Models\Notification::where('category', 'permohonan')
                            ->where('is_read', false)
                            ->count();
                            
        $notifPenyumpahan = 0; // Set 0 karena baru saja dibersihkan

        return view('berita_acara', compact('datas', 'notifPermohonan', 'notifPenyumpahan'));
    }

    public function tglPenyumpahan(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'tgl_penyumpahan' => 'required|date'
        ]);

        foreach ($request->ids as $id) {
            $permohonan = Permohonan::find($id);
            if ($permohonan) {
                $permohonan->tgl_penyumpahan = $request->tgl_penyumpahan;

                if ($permohonan->file_ba && $permohonan->tgl_penyumpahan) {
                    $permohonan->status_verifikasi = 3; 
                } else {
                    $permohonan->status_verifikasi = 2; 
                }
                
                $permohonan->save();

                Notification::create([
                    'user_id' => $permohonan->user_id, 
                    'title'   => 'Jadwal Penyumpahan',
                    'message' => "Jadwal penyumpahan Anda telah ditetapkan menjadi tanggal: " . \Carbon\Carbon::parse($request->tgl_penyumpahan)->format('d-m-Y'),
                    'is_read' => false
                ]);

                // ================= FLOW 3: WHATSAPP JIKA STATUS PINDAH KE 3 =================
                if ($permohonan->status_verifikasi == 3 && !empty($permohonan->telp)) {
                    $tglSumpahFormatted = \Carbon\Carbon::parse($permohonan->tgl_penyumpahan)->format('d-m-Y');
                    
                    $waMessageFinish = "Notifikasi Pendaftaran Permohonan Penyumpahan Advokat\n\n";
                    $waMessageFinish .= "Yth. *{$permohonan->nama_lengkap}*,\n\n";
                    $waMessageFinish .= "Proses permohonan penyumpahan advokat Anda telah selesai diproses.\n\n";
                    $waMessageFinish .= "Berikut informasi penyumpahan:\n";
                    $waMessageFinish .= "Nomor Permohonan: *{$permohonan->no_surat}*\n";
                    $waMessageFinish .= "Tanggal Penyumpahan: *{$tglSumpahFormatted}*\n";
                    $waMessageFinish .= "Lokasi: https://maps.app.goo.gl/6utycVVzg1sBPrsq6 \n\n";
                    $waMessageFinish .= "Berita acara penyumpahan dapat diakses melalui sistem. Terima kasih.\n\n";
                    $waMessageFinish .= "_Ini adalah pesan otomatis, tidak untuk dibalas!_";

                    $this->whatsAppService->sendMessage($permohonan->telp, $waMessageFinish);
                }
                // ============================================================================
            }
        }

        return redirect()->back()->with('success', 'Tanggal berhasil diperbarui dan notifikasi telah dikirim.');
    }

    public function uploadBA(Request $request, int $id)
    {
        $permohonan = Permohonan::findOrFail($id);

        $request->validate([
            'file_ba' => 'required|mimes:pdf|max:2048'
        ]);

        if ($request->hasFile('file_ba')) {
            $nik = $permohonan->nik;
            
            // Penyesuaian pengecekan objek Carbon agar aman dari fatal error formatting
            $tglFormat = $permohonan->tgl_penyumpahan 
                ? ($permohonan->tgl_penyumpahan instanceof \Carbon\Carbon ? $permohonan->tgl_penyumpahan->format('Y-m-d') : date('Y-m-d', strtotime($permohonan->tgl_penyumpahan)))
                : date('Y-m-d');
            
            $namaFile = "berita_acara_{$nik}_{$tglFormat}.pdf";
            $pathFolder = "berita_acara/" . date('Y/m');

            if ($permohonan->file_ba && Storage::disk('public')->exists($permohonan->file_ba)) {
                Storage::disk('public')->delete($permohonan->file_ba);
            }

            $pathPenyimpanan = $request->file('file_ba')->storeAs($pathFolder, $namaFile, 'public');

            $permohonan->update([
                'file_ba' => $pathPenyimpanan,
                'status_verifikasi' => ($permohonan->tgl_penyumpahan) ? 3 : 2
            ]);

            Notification::create([
                'user_id' => $permohonan->user_id,
                'title'   => 'Berita Acara Penyumpahan',
                'message' => "Dokumen Berita Acara Penyumpahan Anda telah tersedia.",
                'is_read' => false
            ]);

            // ================= FLOW 3: WHATSAPP JIKA STATUS PINDAH KE 3 (UPLOAD BERKAS AKHIR) =================
            if ($permohonan->status_verifikasi == 3 && !empty($permohonan->telp)) {
                $tglSumpahFormatted = date('d-m-Y', strtotime($permohonan->tgl_penyumpahan));

                $waMessageFinish = "Notifikasi Pendaftaran Permohonan Penyumpahan Advokat\n\n";
                $waMessageFinish .= "Yth. *{$permohonan->nama_lengkap}*,\n\n";
                $waMessageFinish .= "Proses permohonan penyumpahan advokat Anda telah selesai diproses.\n\n";
                $waMessageFinish .= "Berikut informasi penyumpahan:\n";
                $waMessageFinish .= "Nomor Permohonan: *{$permohonan->no_surat}*\n";
                $waMessageFinish .= "Tanggal Penyumpahan: *{$tglSumpahFormatted}*\n";
                $waMessageFinish .= "Lokasi: https://maps.app.goo.gl/6utycVVzg1sBPrsq6 \n\n";
                $waMessageFinish .= "Berita acara penyumpahan dapat diakses melalui sistem. Terima kasih.\n\n";
                $waMessageFinish .= "_Ini adalah pesan otomatis, tidak untuk dibalas!_";

                $this->whatsAppService->sendMessage($permohonan->telp, $waMessageFinish);
            }
            // =================================================================================================

            return redirect()->back()->with('success', 'Berita Acara berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah file.');
    }
}