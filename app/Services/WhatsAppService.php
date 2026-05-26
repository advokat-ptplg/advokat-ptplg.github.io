<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    // Berikan nilai default string kosong agar tidak dianggap null oleh PHP
    protected string $token = '';
    protected string $url = '';

    public function __construct()
    {
        // Gunakan type casting (string) untuk memastikan nilainya bukan null
        $this->token = (string) config('services.fonnte.token', '');
        $this->url = (string) config('services.fonnte.url', 'https://api.fonnte.com/send');
    }

    /**
     * Mengirim pesan WhatsApp menggunakan API Fonnte
     * 
     * @param string $target Nomor HP tujuan (format: 08xxx atau 628xxx)
     * @param string $message Isi pesan yang akan dikirim
     * @return bool
     */
    public function sendMessage(string $target, string $message): bool
    {
        // Validasi dasar jika token belum diisi di .env atau config
        if (empty($this->token)) {
            Log::error("WhatsAppService Error: Token Fonnte belum dikonfigurasi di file .env atau config.");
            return false;
        }

        try {
            // Melakukan HTTP POST Request ke API Fonnte sesuai dokumentasi resmi
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])
            ->withOptions([
                'verify' => false // <-- Tambahkan baris ini untuk Herd lokal
            ])
            ->asForm()->post($this->url, [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', // Default kode negara Indonesia jika nomor diawali 08
            ]);

            // Memeriksa apakah request berhasil (Status Code 200)
            if ($response->successful()) {
                $result = $response->json();
                
                // Fonnte biasanya mengembalikan response JSON seperti: {"status": true, "detail": "..."}
                if (isset($result['status']) && $result['status'] == true) {
                    return true;
                }

                Log::warning("WhatsAppService Warning: Respon Fonnte menyatakan gagal.", [
                    'target' => $target,
                    'response' => $result
                ]);
                return false;
            }

            // Jika server Fonnte merespon dengan status code error (4xx atau 5xx)
            Log::error("WhatsAppService Error: Server Fonnte merespon dengan error status " . $response->status(), [
                'target' => $target,
                'body' => $response->body()
            ]);
            return false;

        } catch (\Exception $e) {
            // Menangkap error network, timeout, atau kegagalan koneksi cURL lainnya
            Log::error("WhatsAppService Exception: Kegagalan sistem saat menghubungi API Fonnte.", [
                'target' => $target,
                'error_message' => $e->getMessage()
            ]);
            return false;
        }
    }
}