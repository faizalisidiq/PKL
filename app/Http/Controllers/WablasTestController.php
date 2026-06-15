<?php

namespace App\Http\Controllers;

use App\Services\Wablas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Controller untuk testing Wablas API
 * Routes:
 * - GET  /test-wablas/status
 * - GET  /test-wablas/config
 * - POST /test-wablas/send
 */
class WablasTestController extends Controller
{
    public function __construct(
        private Wablas $wablas
    ) {}

    /**
     * Cek status API Wablas
     * GET /test-wablas/status
     */
    public function status()
    {
        $apiKey = env('WHATSAPP_API_KEY');
        $apiUrl = env('WHATSAPP_API_URL');
        $adminPhone = env('ADMIN_PHONE');
        $appEnv = config('app.env');

        $status = [
            'api_configured' => !empty($apiKey),
            'url_configured' => !empty($apiUrl),
            'admin_phone_configured' => !empty($adminPhone),
            'app_environment' => $appEnv,
            'will_send_notifications' => $appEnv !== 'local' && !empty($apiKey),
            'api_url' => $apiUrl,
            'admin_phone' => $adminPhone ? $this->maskPhone($adminPhone) : null,
        ];

        return response()->json($status);
    }

    /**
     * Tampilkan konfigurasi (untuk debugging)
     * GET /test-wablas/config
     */
    public function config()
    {
        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'WHATSAPP_API_KEY' => env('WHATSAPP_API_KEY') ? '✅ SET (Hidden)' : '❌ NOT SET',
            'WHATSAPP_API_URL' => env('WHATSAPP_API_URL') ?? 'NOT SET',
            'WHATSAPP_WEBHOOK_SECRET' => env('WHATSAPP_WEBHOOK_SECRET') ? '✅ SET' : '❌ NOT SET',
            'ADMIN_PHONE' => $this->maskPhone(env('ADMIN_PHONE') ?? 'NOT SET'),
            'APP_ENV' => config('app.env'),
            'Notifications will send?' => config('app.env') !== 'local' ? '✅ YES' : '⚠️ NO (local environment)',
        ]);
    }

    /**
     * Test kirim pesan
     * POST /test-wablas/send
     * 
     * Body:
     * {
     *   "phone": "628xxxxxxxxx",
     *   "message": "Test message",
     *   "to_admin": false
     * }
     */
    public function send(Request $request)
    {
        $request->validate([
            'phone' => 'required_unless:to_admin,true|regex:/^62[0-9]{7,}$/',
            'message' => 'required|string|max:4096',
            'to_admin' => 'boolean',
        ], [
            'phone.regex' => 'Nomor harus format 628xxxxxxxxx (minimal 7 digit setelah 62)',
        ]);

        $toAdmin = $request->boolean('to_admin', false);
        $message = $request->string('message');

        Log::info('🧪 Testing Wablas Send', [
            'to_admin' => $toAdmin,
            'phone' => $this->maskPhone($request->input('phone')),
            'message_length' => strlen($message),
        ]);

        try {
            if ($toAdmin) {
                $result = $this->wablas->sendToAdmin($message, 'Test to Admin');
            } else {
                $phone = $request->string('phone');
                $result = $this->wablas->send($phone, $message, 'Manual Test');
            }

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('🧪 Test Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error during test: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Quick test to admin
     * POST /test-wablas/test-admin
     */
    public function testAdmin()
    {
        $adminPhone = env('ADMIN_PHONE');

        if (!$adminPhone) {
            return response()->json([
                'success' => false,
                'message' => 'ADMIN_PHONE tidak dikonfigurasi di .env',
            ], 400);
        }

        $testMessage = "🧪 Test Notifikasi Wablas API\n"
                     . "Waktu: " . now()->format('Y-m-d H:i:s') . "\n"
                     . "Pesan ini menunjukkan API Wablas berfungsi dengan baik.";

        return $this->send(
            new Request([
                'to_admin' => true,
                'message' => $testMessage,
            ])
        );
    }

    /**
     * View log dari pengiriman terakhir
     * GET /test-wablas/logs
     */
    public function logs(Request $request)
    {
        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $lines = (int) $request->query('lines', 50);
        $logFile = storage_path('logs/laravel.log');

        if (!file_exists($logFile)) {
            return response()->json(['error' => 'Log file not found'], 404);
        }

        // Read last N lines dari log file
        $logLines = [];
        $file = fopen($logFile, 'r');
        $totalLines = 0;

        // Count total lines
        while (fgets($file)) {
            $totalLines++;
        }

        // Go back to file start
        rewind($file);

        // Skip to the line we need to start from
        $skipLines = max(0, $totalLines - $lines);
        $currentLine = 0;

        while (($line = fgets($file)) !== false) {
            if ($currentLine >= $skipLines) {
                $logLines[] = trim($line);
            }
            $currentLine++;
        }

        fclose($file);

        return response()->json([
            'total_lines' => $totalLines,
            'showing_lines' => count($logLines),
            'logs' => $logLines,
        ]);
    }

    /**
     * Helper: Mask phone number
     */
    private function maskPhone(string $phone): string
    {
        if (strlen($phone) > 6) {
            return substr($phone, 0, 4) . '****' . substr($phone, -2);
        }
        return '****';
    }

    /**
     * Helper: Check if user is admin (simple check)
     */
    private function isAdmin(): bool
    {
        // TODO: Implement proper admin check based on your auth system
        return auth()->check() && auth()->user()->role === 'admin';
    }
}
