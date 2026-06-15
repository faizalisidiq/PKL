<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class NotifikasiPengaduan
{
    protected string $token;
    protected string $url;
    protected ?string $adminPhone;

    public function __construct()
    {
        $this->token = env('WHATSAPP_API_KEY');
        $this->url = env('WHATSAPP_API_URL', 'https://app.wablas.com/api/send-message');
        $this->adminPhone = env('ADMIN_PHONE');
    }

    public function notifyAdmin(string $message): array
    {
        if (!$this->adminPhone) {
            return ['success' => false, 'message' => 'Nomor admin belum dikonfigurasi'];
        }

        return $this->sendMessage($this->adminPhone, $message);
    }

    public function notifyUser(string $phone, string $message): array
    {
        if (!$phone) {
            return ['success' => false, 'message' => 'Nomor pengguna kosong'];
        }

        return $this->sendMessage($phone, $message);
    }

    protected function sendMessage(string $phone, string $message): array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => $this->token,
                ])
                ->post($this->url, [
                    'phone' => $phone,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['status']) && $data['status'] === true) {
                    return ['success' => true, 'message' => 'Notifikasi terkirim'];
                }
            }

            return [
                'success' => false,
                'message' => 'Gagal mengirim notifikasi',
                'response' => $response->body(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}