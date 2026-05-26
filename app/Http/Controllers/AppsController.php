<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Permohonan;
use App\Models\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifikasiPermohonan;
use App\Services\WhatsAppService;
use Carbon\Carbon;

class AppsController extends Controller
{
    // Property untuk menampung service WhatsApp
    protected WhatsAppService $whatsAppService;

    /**
     * Inject WhatsAppService melalui Constructor
     */
    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    public function index(){
        if (Auth::user()->role !== 'user') {
            return redirect('dashboard');
        }

        $permohonans = Permohonan::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        // Menghitung jumlah permohonan 
        $notifCount = Permohonan::where('status_verifikasi', 0)->count();

        if($permohonans->count() > 0){
            logger("Status: " . $permohonans->first()->status_verifikasi);
        }                

        return view('index', compact('permohonans'));
    }

    public function dashboard()
    {
        // Validasi Role Hak Akses Superadmin
        if (Auth::user()->role !== 'superadmin') {
            return redirect('user.index');
        }

        // 1. Perhitungan Statistik Berkas 
        $totalPermohonan    = Permohonan::count();
        $menungguVerifikasi = Permohonan::where('status_verifikasi', 0)->count(); // 0 = default tunggu operator
        $perluRevisi        = Permohonan::where('status_verifikasi', 1)->count(); // 1 = dikembalikan ke advokat
        $terselesaikan      = Permohonan::where('status_verifikasi', 3)->count(); // 3 = selesai diproses / disumpah

        // 2. Ambil 10 baris rekaman riwayat update data permohonan terakhir
        $recentPermohonan   = Permohonan::orderBy('updated_at', 'desc')->take(10)->get();

        // 3. Pengolahan Data Grafik Fluktuasi Bulanan (Kompatibel dengan SQLITE)
        $chartQuery = Permohonan::select(
                            DB::raw("strftime('%m', created_at) as bulan"),
                            DB::raw("strftime('%Y', created_at) as tahun"),
                            DB::raw("count(id) as total")
                        )
                        ->groupBy('tahun', 'bulan')
                        ->orderBy('tahun', 'asc')
                        ->orderBy('bulan', 'asc')
                        ->get()
                        ->keyBy(function($item) {
                            // Membuat pasangan key unik format "YYYY-MM" untuk mempermudah pencocokan data
                            return $item->tahun . '-' . str_pad($item->bulan, 2, '0', STR_PAD_LEFT);
                        });

        $chartLabels = [];
        $chartValues = [];

        if ($chartQuery->count() <= 1) {

            $basisTanggal = $chartQuery->count() == 1 
                ? Carbon::createFromDate($chartQuery->first()->tahun, $chartQuery->first()->bulan, 1) 
                : Carbon::now()->startOfMonth();

            // Loop dari -2 bulan hingga +2 bulan (Membuat rentang 5 bulan tetap berurutan di chart)
            for ($i = -2; $i <= 2; $i++) {
                $bulanTarget = (clone $basisTanggal)->addMonths($i);
                $keyUnik     = $bulanTarget->format('Y-m');

                // Format nama bulan Indonesia (Contoh: "Mei 2026")
                $chartLabels[] = $bulanTarget->translatedFormat('F Y');

                if (isset($chartQuery[$keyUnik])) {
                    $chartValues[] = $chartQuery[$keyUnik]->total;
                } else {
                    $chartValues[] = 0;
                }
            }
        } else {
            // JIKA DATA SUDAH BANYAK (LEBIH DARI 1 BULAN), JALANKAN PROSES NORMAL DEFAULT ANDA
            foreach ($chartQuery as $data) {
                $namaBulan = Carbon::createFromDate($data->tahun, $data->bulan, 1)->translatedFormat('F Y');
                $chartLabels[] = $namaBulan;
                $chartValues[] = $data->total;
            }
        }

        // Kirim data ke view dashboard menggunakan compact()
        return view('dashboard', compact(
            'totalPermohonan',
            'menungguVerifikasi',
            'perluRevisi',
            'terselesaikan',
            'recentPermohonan',
            'chartLabels',
            'chartValues'
        ));
    }

    public function permohonanView(){
        // Mengambil data permohonan milik user yang sedang login
        $permohonans = Permohonan::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Menghitung jumlah permohonan 
        $notifCount = Permohonan::where('status_verifikasi', 0)->count();

        if($permohonans->isNotEmpty()){
            logger("Status: " . $permohonans->first()->status_verifikasi);
        }                

        return view('permohonan', compact('permohonans'));
    }

    public function addPermohonan(Request $request)
    {
        $request->validate([
            'no_surat' => 'required',
            'nama_lengkap' => 'required',
            'nik' => 'required|digits:16|unique:permohonans,nik',
            'telp' => 'required', 
        ]);

        try {
            $data = $request->all();
            
            $noSuratFinal = $request->no_surat . ' ' . time();
            $data['no_surat'] = $noSuratFinal;
            $data['user_id'] = Auth::id();
            $data['status_verifikasi'] = 0;
            $data['organisasi'] = Auth::user()->name; 

            $tahun = date('Y');
            $bulan = date('m');
            $pathFolder = "berkas_permohonan/{$tahun}/{$bulan}";

            $fields = ['file_permohonan', 'file_ktp', 'file_ijazah', 'file_magang', 'file_pkpa', 'file_kelulusan', 'file_skck', 'file_pernyataan', 'file_foto'];
            
            foreach ($fields as $field) {
                if ($request->hasFile($field)) {
                    $path = $request->file($field)->store($pathFolder, 'public');
                    $data[$field] = $path;
                }
            }

            Permohonan::create($data);

            // Notifikasi internal web untuk internal admin/operator
            $recipients = User::whereIn('role', ['superadmin', 'operator', 'Superadmin', 'Operator'])->get();
            $namaPengirim = Auth::user()->name;

            foreach ($recipients as $recipient) {
                Notification::create([
                    'user_id' => $recipient->id,
                    'title'   => 'Permohonan Baru',
                    'message' => "Ada permohonan baru dari " . $namaPengirim,
                    'is_read' => false
                ]);
            }

            // ================= FLOW 1: WHATSAPP NOTIFIKASI USER =================
            $tglPengajuan = date('d-m-Y');
            $noTelpCalon = $request->telp; 

            $waMessageUser = "Notifikasi Pendaftaran Permohonan Penyumpahan Advokat\n\n";
            $waMessageUser .= "Yth. *{$request->nama_lengkap}*,\n\n";
            $waMessageUser .= "Permohonan penyumpahan advokat Anda telah berhasil diajukan.\n\n";
            $waMessageUser .= "Detail Permohonan:\n";
            $waMessageUser .= "Nomor Permohonan: *{$noSuratFinal}*\n";
            $waMessageUser .= "Tanggal Pengajuan: *{$tglPengajuan}*\n\n";
            $waMessageUser .= "Saat ini permohonan sedang menunggu proses verifikasi admin.\n\n";
            $waMessageUser .= "_Ini adalah pesan otomatis, tidak untuk dibalas!_";

            if (!empty($noTelpCalon)) {
                $this->whatsAppService->sendMessage($noTelpCalon, $waMessageUser);
            }
            // ====================================================================

            return redirect()->back()->with('success', 'Data Berhasil Disimpan!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updatePermohonanUser(Request $request, int $id)
    {
        $permohonan = Permohonan::findOrFail($id);

        if ($permohonan->user_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak: Anda bukan pemilik data ini.');
        }

        $request->validate([
            'no_surat' => 'required',
            'nama_lengkap' => 'required',
            'nik' => 'required|digits:16',
            'telp' => 'required',
            'alamat_domisili' => 'required',
            'gender' => 'required',
            'agama' => 'required',
        ]);

        try {
            $permohonan->update([
                'no_surat' => $request->no_surat,
                'nama_lengkap' => $request->nama_lengkap,
                'nik' => $request->nik,
                'telp' => $request->telp,
                'alamat_domisili' => $request->alamat_domisili,
                'gender' => $request->gender,
                'agama' => $request->agama,
                'status_verifikasi' => 0, 
            ]);

            $tahun = date('Y');
            $bulan = date('m');
            $pathFolder = "berkas_permohonan/{$tahun}/{$bulan}";

            $files = ['file_permohonan', 'file_ktp', 'file_ijazah', 'file_magang', 'file_pkpa', 'file_kelulusan', 'file_skck', 'file_pernyataan', 'file_foto'];
            
            foreach ($files as $file) {
                if ($request->hasFile($file)) {
                    if ($permohonan->$file && Storage::disk('public')->exists($permohonan->$file)) {
                        Storage::disk('public')->delete($permohonan->$file);
                    }
                    $path = $request->file($file)->store($pathFolder, 'public');
                    $permohonan->update([$file => $path]);
                }
            }

            $recipients = User::whereIn('role', ['superadmin', 'operator'])->get();
            
            $namaUser = Auth::user()->name;
            $waMessage = "🔄 *PERBAIKAN BERKAS PERMOHONAN*\n\n";
            $waMessage .= "Halo Admin/Operator E-Advokat,\n\n";
            $waMessage .= "User *{$namaUser}* telah memperbarui dan mengunggah ulang dokumen perbaikan untuk:\n";
            $waMessage .= "• Nama Advokat: *{$request->nama_lengkap}*\n";
            $waMessage .= "• No. Surat: *{$request->no_surat}*\n\n";
            $waMessage .= "Status berkas otomatis kembali ke antrean *Diproses*. Silakan lakukan verifikasi ulang pada menu permohonan masuk.";

            foreach ($recipients as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'title'   => 'Perbaikan Permohonan',
                    'message' => $namaUser . " telah memperbarui berkas permohonannya.",
                    'is_read' => false
                ]);

                if (!empty($user->hp)) {
                    $this->whatsAppService->sendMessage($user->hp, $waMessage);
                }
            }

            return back()->with('success', 'Data permohonan berhasil diperbarui.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function penyumpahan()
    {
        // Pastikan hanya admin yang bisa lewat
        if (Auth::user()->role !== 'superadmin') {
            return redirect()->route('penyumpahan');
        }

        // Ambil semua data permohonan, urutkan dari yang terbaru
        $datas = \App\Models\Permohonan::with('user')->orderBy('created_at', 'desc')->paginate(10);

        return view('penyumpahan', compact('datas'));
    }

    public function verifikasiPenyumpahan(Request $request, string $no_surat)
    {
        $permohonan = \App\Models\Permohonan::where('no_surat', $no_surat)->firstOrFail();

        $request->validate([
            'status' => 'required|in:1,2',
            'catatan' => 'nullable|string'
        ]);

        $permohonan->update([
            'status_verifikasi' => $request->status,
            'notes' => $request->catatan // Pastikan kolom ini 'notes' atau 'catatan_admin' sesuai DB
        ]);

        $statusTeks = $request->status == 1 ? 'DISETUJUI' : 'DITOLAK';
        
        Notification::create([
            'user_id' => $permohonan->user_id,
            'title'   => 'Update Verifikasi Penyumpahan',
            'message' => "Permohonan Anda (No: {$permohonan->no_surat}) telah $statusTeks oleh Admin.",
        ]);
        // -------------------------------------------

        return redirect()->back()->with('success', 'Status verifikasi berhasil diperbarui!');
    }

    public function updatePermohonan(Request $request, string $encryptedNoSurat)
    {
        try {
            $noSurat = Crypt::decryptString($encryptedNoSurat);
        } catch (DecryptException $e) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $data = Permohonan::where('no_surat', $noSurat)->first();

        if (!$data) {
            return redirect()->back()->with('error', 'Data permohonan tidak ditemukan.');
        }

        $statusInput = $request->status_file_permohonan; 

        $data->update([
            'status_verifikasi' => $statusInput,
            'catatan_admin'     => $request->catatan_admin // Pastikan name sesuai di Blade
        ]);

        $statusLabels = [
            0 => 'DIPROSES',
            1 => 'REVISI',
            2 => 'VALID',
            3 => 'SELESAI'
        ];
        
        $statusTeks = $statusLabels[$statusInput] ?? 'DIPROSES';

        Notification::create([
            'user_id' => $data->user_id,
            'title'   => 'Update Status Permohonan',
            'message' => "Permohonan Anda (No: {$data->no_surat}) kini berstatus: $statusTeks.",
            'is_read' => false
        ]);

        return redirect()->back()->with('success', 'Status permohonan berhasil diperbarui menjadi ' . $statusTeks);
    }

    public function updateStatus(Request $request, int $id) {
        $permohonan = Permohonan::find($id);
        $permohonan->status = $request->status; // Contoh: 'Terverifikasi'
        $permohonan->save();

        // Kirim notif ke pemilik permohonan
        Notification::create([
            'user_id' => $permohonan->user_id,
            'title'   => 'Update Status Permohonan',
            'message' => "Permohonan Anda (No: {$permohonan->no_surat}) kini berstatus: " . $request->status,
        ]);

        return redirect()->back()->with('success', 'Status berhasil diupdate!');
    }

    public function user()
    {
        // 1. Ambil semua data user dari tabel 'users'
        $users = User::orderBy('created_at', 'desc')->paginate(10);

        // 2. Kirim data ke view (pastikan nama file view-nya benar)
        return view('master_user', compact('users'));
    }

    public function userManagement()
    {
        // Mengambil data terbaru untuk ditampilkan di tabel
        $users = User::orderBy('created_at', 'desc')->get();
        return view('master_pengguna', compact('users'));
    }

    public function storePengguna(Request $request)
    {
        // 1. Validasi
        $validator = Validator::make($request->all(), [
            'no_surat'      => 'required',
            'nama_lengkap'  => 'required|regex:/^[a-zA-Z\s.,]+$/',
            'nik'           => 'required|digits:16|unique:permohonans,nik',
            'alamat'        => 'required',
            'jenis_kelamin' => 'required',
            'agama'         => 'required',
            
            'pas_foto'      => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
            'ktp'           => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
            'sk_organisasi'    => 'required|mimes:pdf|max:2048',
            'ijazah_legalisir' => 'required|mimes:pdf|max:2048',
            'berita_acara'     => 'required|mimes:pdf|max:2048',
            'sktm'             => 'required|mimes:pdf|max:2048',
        ], [
            'nik.unique' => 'Gagal! NIK KTP sudah terdaftar dalam sistem.',
            'required'   => 'Semua inputan dan file wajib diisi.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error_msg', $validator->errors()->first());
        }

        $paths = []; 

        try {
            if (!Auth::check()) {
                return redirect()->route('login')->with('error_msg', 'Sesi login berakhir.');
            }

            // 3. Proses Upload File
            $fileFields = ['pas_foto', 'ktp', 'sk_organisasi', 'ijazah_legalisir', 'berita_acara', 'sktm'];
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $paths[$field] = $request->file($field)->store('uploads/advokat', 'public');
                }
            }

            // 4. Simpan ke Database
            Permohonan::create([
                // Ambil nama dari user yang sedang login (menggunakan Facade Auth)
                'organisasi'    => Auth::user()->name, 
                'no_surat'      => $request->no_surat,
                'nama_lengkap'  => $request->nama_lengkap,
                'nik'           => $request->nik,
                'alamat'        => $request->alamat,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama'         => $request->agama,
                
                'pas_foto'         => $paths['pas_foto'] ?? null,
                'ktp'              => $paths['ktp'] ?? null,
                'sk_organisasi'    => $paths['sk_organisasi'] ?? null,
                'ijazah_legalisir' => $paths['ijazah_legalisir'] ?? null,
                'berita_acara'     => $paths['berita_acara'] ?? null,
                'sktm'             => $paths['sktm'] ?? null,
                'status'           => 'diproses',
            ]);

            return redirect()->back()->with('success', 'Permohonan advokat berhasil disimpan!');

        } catch (\Exception $e) {
            
            foreach ($paths as $path) {
                Storage::disk('public')->delete($path);
            }

            return redirect()->back()->with('error_msg', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function storeUser(Request $request)
    {
        // 1. Validasi khusus data USER
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'hp'       => 'required',
            'role'     => 'required|in:operator,user',
            'password' => 'required|min:6',
        ]);

        try {
            // 2. Simpan ke tabel users
            User::create([
                'name'      => $request->name,
                'username'  => $request->username,
                'email'     => $request->email,
                'hp'        => $request->hp,
                'role'      => $request->role,
                'is_active' => 1,
                'password'  => Hash::make($request->password), // Hash password!
            ]);

            return redirect()->back()->with('success', 'Akun Pengguna Berhasil Dibuat!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function updateUser(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:50',
            'username' => 'required|string|unique:users,username,' . $id,
            'email'    => 'required|email|unique:users,email,' . $id,
            'hp'       => 'required',
            'role'     => 'required',
        ]);

        $data = [
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'hp'       => $request->hp,
            'role'     => $request->role,
        ];

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        try {
            $user->update($data);
            return redirect()->back()->with('success', 'Data pengguna berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data.');
        }
    }

    public function toggleUserStatus(int $id) {
        $user = User::findOrFail($id);
        
        // Mencegah admin menonaktifkan dirinya sendiri agar tidak terkunci keluar sistem
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri!');
        }

        // Toggle logic: jika 1 jadi 0, jika 0 jadi 1
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "User $user->username berhasil $status!");
    }

    public function markAsRead(int $id)
    {
        try {
            $notification = Notification::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

            $notification->update(['is_read' => true]);
            
            return redirect()->back()->with('success', 'Notifikasi ditandai sudah dibaca.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui notifikasi.');
        }
    }
}
