<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteController extends Controller
{
    public function handleCallback(Request $request)
    {
        // Pastikan yang masuk adalah data perubahan status (state)
        if ($request->input('type') === 'state' && $request->input('status') === 'disconnect') {

            Log::warning("Device Fonnte terputus! Mencoba menghubungkan kembali...");

            // Kirim request ke Fonnte untuk memaksa device connect kembali
            $response = Http::withHeaders([
                'Authorization' => 'VokJWfSq5pMxaFj7V3xe'
            ])->post('https://api.fonnte.com/connect');

            return response()->json([
                'status' => 'success',
                'message' => 'Trigger reconnect sent',
                'fonnte_response' => $response->json()
            ]);
        }

        return response()->json(['status' => 'ignored']);
    }
}