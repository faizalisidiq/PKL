<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Service untuk mengirim notifikasi via Wablas WhatsApp API
 * Standardized & secure implementation
 */
class Wablas
{
    protected string $token;
    protected string $url;
    protected ?string $secretKey;
    protected int $timeout = 10;

    public function __construct()
    {
        $this->token = env('WHATSAPP_API_KEY');
        $this->url = env('WHATSAPP_API_URL', 'https://app.wablas.com/api/send-message');
        $this->secretKey = env('WHATSAPP_WEBHOOK_SECRET');

        if (!$this->token) {
            Log::warning('⚠️ WHATSAPP_API_KEY tidak dikonfigurasi di .env');
        }
    }

    /**
     * Kirim pesan WhatsApp
     * 
     * @param string $phone Nomor WhatsApp (format 628xxxxxxxxx)
     * @param string $message Pesan yang akan dikirim
     * @param string $label Label untuk logging
     * @return array Response dengan format: ['success' => bool, 'message' => string, 'data' => array]
     */
    public function send(string $phone, string $message, string $label = 'WhatsApp'): array
    {
        // Validasi input
        if (!$phone) {
            return $this->formatResponse(false, 'Nomor tujuan tidak boleh kosong');
        }

        if (!$message) {
            return $this->formatResponse(false, 'Pesan tidak boleh kosong');
        }

        if (!$this->token || !$this->url) {
            return $this->formatResponse(false, 'Konfigurasi Wablas API tidak lengkap');
        }

        try {
            Log::info("📱 📤 {$label} - Mengirim pesan...", [
                'phone' => $this->maskPhone($phone),
                'message_length' => strlen($message),
                'timestamp' => now()
            ]);

            $response = Http::timeout($this->timeout)
                ->withHeaders($this->getHeaders())
                ->post($this->url, [
                    'phone' => $phone,
                    'message' => $message,
                ]);

            // Log response
            $responseBody = $response->json();
            
            Log::info("📱 📥 {$label} - Response dari API", [
                'phone' => $this->maskPhone($phone),
                'status_code' => $response->status(),
                'response' => $responseBody
            ]);

            // Validasi response
            if ($response->successful() && is_array($responseBody)) {
                $status = $responseBody['status'] ?? null;

                // Cek berbagai format status yang mungkin
                if ($this->isSuccessStatus($status)) {
                    Log::info("✅ {$label} - Pesan berhasil dikirim!", [
                        'phone' => $this->maskPhone($phone),
                        'message_id' => $responseBody['messages'][0]['id'] ?? 'N/A',
                        'wablas_status' => $status
                    ]);

                    return $this->formatResponse(true, 'Pesan berhasil dikirim', $responseBody);
                }
            }

            // Jika response tidak successful
            Log::error("❌ {$label} - Gagal mengirim pesan", [
                'phone' => $this->maskPhone($phone),
                'status_code' => $response->status(),
                'response' => $response->body()
            ]);

            return $this->formatResponse(false, 'Gagal mengirim pesan ke Wablas API', [
                'http_status' => $response->status(),
                'api_response' => $responseBody ?? $response->body()
            ]);

        } catch (\Exception $e) {
            Log::error("❌ {$label} - Exception saat mengirim", [
                'phone' => $this->maskPhone($phone),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->formatResponse(false, "Error: {$e->getMessage()}");
        }
    }

    /**
     * Kirim ke admin
     */
    public function sendToAdmin(string $message, string $label = 'Admin Notification'): array
    {
        $adminPhone = env('ADMIN_PHONE');

        if (!$adminPhone) {
            Log::error('❌ ADMIN_PHONE tidak dikonfigurasi di .env');
            return $this->formatResponse(false, 'Nomor admin belum dikonfigurasi');
        }

        return $this->send($adminPhone, $message, $label);
    }

    /**
     * Get headers untuk request
     */
    protected function getHeaders(): array
    {
        // Format authentication untuk pati.wablas.com: Authorization: token.secret_key
        $authHeader = $this->token;
        
        if ($this->secretKey) {
            $authHeader = "{$this->token}.{$this->secretKey}";
        }

        return [
            'Accept' => 'application/json',
            'Authorization' => $authHeader,
        ];
    }

    /**
     * Cek apakah status menandakan success
     */
    protected function isSuccessStatus($status): bool
    {
        // Wablas menggunakan status = 1 atau true
        return $status === 1 || $status === '1' || $status === true || $status === 'true';
    }

    /**
     * Format response array
     */
    protected function formatResponse(bool $success, string $message, array $data = []): array
    {
        return [
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toIso8601String(),
        ];
    }

    /**
     * Mask phone untuk logging (hide sebagian nomor)
     */
    protected function maskPhone(string $phone): string
    {
        if (strlen($phone) > 6) {
            return substr($phone, 0, 4) . '****' . substr($phone, -2);
        }
        return '****';
    }
}
