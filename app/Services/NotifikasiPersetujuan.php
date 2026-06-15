<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class NotifikasiPersetujuan
{
    protected string $token;
    protected string $url;
    protected string $adminPhone;

    public function __construct()
    {
        $this->token      = env('WHATSAPP_API_KEY');
        $this->url        = env('WHATSAPP_API_URL', 'https://app.wablas.com/api/send-message');
        $this->adminPhone = env('ADMIN_PHONE');
    }

    public function notifyAdmin(string $message): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->token,
            'secret'        => env('WHATSAPP_WEBHOOK_SECRET'),
        ])->post($this->url, [
            'phone'   => $this->adminPhone,
            'message' => $message,
        ]);

        return $response->json(); // biar langsung return JSON
    }

    public function sendWhatsApp(string $phone, string $message, string $label = 'WA'): array
    {
        if (!$phone) {
            return [
                'status' => 0,
                'message' => 'Nomor tujuan kosong',
            ];
        }

        try {
            $token = env('WHATSAPP_API_KEY');
            $secretKey = env('WHATSAPP_WEBHOOK_SECRET');

            $response = Http::asForm()
                ->timeout(10)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => $token . '.' . $secretKey,
                ])
                ->post($this->url, [
                    'phone' => $phone,
                    'message' => $message,
                ]);

            $data = $response->json();

            if ($response->successful() && is_array($data)) {
                $apiStatus = $data['status'] ?? null;

                if ($apiStatus === 1 || $apiStatus === '1' || $apiStatus === true || $apiStatus === 'true') {
                    return [
                        'status' => 1,
                        'message' => $data['message'] ?? 'WA berhasil dikirim',
                        'data' => $data,
                        'label' => $label,
                    ];
                }
            }

            return [
                'status' => 0,
                'message' => 'Gagal mengirim WA',
                'response' => $response->body(),
                'label' => $label,
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 0,
                'message' => $e->getMessage(),
                'label' => $label,
            ];
        }
    }

    public function notifyUserApproved(string $phone, string $userName): array
    {
        $message = "Halo *{$userName}*! 🎉\n\n"
            . "Akun Anda telah *DISETUJUI* oleh admin. ✅\n\n"
            . "Silakan login kembali untuk melanjutkan aktivitas Anda.";

        return $this->sendWhatsApp($phone, $message, 'Approval User');
    }
}
