<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permohonan extends Model
{
    protected $fillable = [
        'user_id', 'no_surat', 'nama_lengkap', 'nik', 'telp', 'gender', 
        'alamat_domisili', 'agama', 'organisasi',
        'file_permohonan', 'file_ktp', 'file_ijazah', 'file_magang', 
        'file_pkpa', 'file_kelulusan', 'file_skck', 'file_pernyataan', 'file_foto',
        'status_file_permohonan', 'status_file_ktp', 'status_file_ijazah', 
        'status_file_magang', 'status_file_pkpa', 'status_file_kelulusan', 
        'status_file_skck', 'status_file_pernyataan', 'status_file_foto',
        'status_verifikasi', 'catatan_admin',

        'tgl_penyumpahan',
        'file_ba',
        'email',
    ];

    protected $casts = [
        'status_verifikasi' => 'integer',
        'tgl_penyumpahan' => 'date',
    ];

    // Relasi balik ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}