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
        Schema::table('permohonans', function (Blueprint $table) {
            $table->date('tgl_penyumpahan')->nullable()->after('status_verifikasi');
            $table->string('file_ba')->nullable()->after('tgl_penyumpahan');
        });
    }

    public function down(): void
    {
        Schema::table('permohonans', function (Blueprint $table) {
            $table->dropColumn(['tgl_penyumpahan', 'file_ba']);
        });
    }
};
