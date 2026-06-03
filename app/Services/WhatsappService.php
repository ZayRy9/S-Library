<?php

namespace App\Services;
use App\Models\WhatsappLog;

use Illuminate\Support\Facades\Http;

class WhatsappService
{
    protected $token;

    public function __construct()
    {
        // Simpan token di .env dengan nama WA_API_TOKEN
        $this->token = env('WA_API_TOKEN', 'tBeSYRSKtJbazTqgT7p7');
    }

    // public function sendMessage($target, $message)
    // {
    //     // Contoh implementasi menggunakan API Fonnte
    //     try {
    //         $response = Http::withHeaders([
    //             'Authorization' => $this->token,
    //         ])->post('https://api.fonnte.com/send', [
    //             'target' => $target,
    //             'message' => $message,
    //         ]);

    //         return $response->json();
    //     } catch (\Exception $e) {
    //         // Log error jika gagal mengirim (opsional)
    //         return false;
    //     }
    // }
    public function sendMessage($target, $message)
{
    try {
        $response = Http::withHeaders([
            'Authorization' => $this->token,
        ])->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ]);

        $json = $response->json();

        WhatsappLog::create([
            'phone'    => $target,
            'message'  => $message,
            'status'   => $json['status'] ? 'success' : 'failed',
            'response' => json_encode($json),
        ]);

        return $json;

    } catch (\Exception $e) {
        WhatsappLog::create([
            'phone'    => $target,
            'message'  => $message,
            'status'   => 'failed',
            'response' => $e->getMessage(),
        ]);
        return false;
    }
}
}