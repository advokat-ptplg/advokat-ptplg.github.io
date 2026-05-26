<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('permohonans', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Data Utama Permohonan
            $table->string('no_surat')->unique(); // Pastikan unik
            $table->string('nama_lengkap');
            $table->string('nik', 16);
            $table->string('telp');
            $table->enum('gender', ['Laki-laki', 'Perempuan']);
            $table->text('alamat_domisili');
            $table->text('agama');
            $table->text('organisasi');

            // Kolom Path Berkas
            $table->string('file_permohonan');
            $table->string('file_ktp');
            $table->string('file_ijazah');
            $table->string('file_magang');
            $table->string('file_pkpa');
            $table->string('file_kelulusan');
            $table->string('file_skck');
            $table->string('file_pernyataan');
            $table->string('file_foto');

            // --- TAMBAHAN: Kolom Status Per Berkas ---
            // 0: Diproses, 1: Valid, 2: Revisi
            $table->tinyInteger('status_file_permohonan')->default(0);
            $table->tinyInteger('status_file_ktp')->default(0);
            $table->tinyInteger('status_file_ijazah')->default(0);
            $table->tinyInteger('status_file_magang')->default(0);
            $table->tinyInteger('status_file_pkpa')->default(0);
            $table->tinyInteger('status_file_kelulusan')->default(0);
            $table->tinyInteger('status_file_skck')->default(0);
            $table->tinyInteger('status_file_pernyataan')->default(0);
            $table->tinyInteger('status_file_foto')->default(0);

            // Status Verifikasi Final (Global)
            $table->tinyInteger('status_verifikasi')->default(0); 
            $table->text('catatan_admin')->nullable(); // Sekarang bertindak sebagai catatan Operator
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonans', function (Blueprint $table) {
            $table->string('no_surat')->unique()->change();
        });
    }
};
