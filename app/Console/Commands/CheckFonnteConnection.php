<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckFonnteConnection extends Command
{
    protected $signature = 'fonnte:check';
    protected $description = 'Mengecek status device Fonnte dan auto-connect jika putus';

    public function handle()
    {
        $token = 'VokJWfSq5pMxaFj7V3xe';

        // 1. Cek Device Status
        $check = Http::withHeaders(['Authorization' => $token])->post('https://api.fonnte.com/device');

        $status = $check->json('status'); // biasanya mengembalikan 'connected', 'disconnected', atau 'vcard'

        if ($status !== 'connected') {
            // 2. Jika tidak terhubung, paksa connect
            Http::withHeaders(['Authorization' => $token])->post('https://api.fonnte.com/connect');
            $this->info('Device tidak terhubung. Perintah auto-connect telah dikirim.');
        } else {
            $this->info('Device aman, status: Connected.');
        }
    }
}