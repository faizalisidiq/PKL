<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\NotifikasiPersetujuan;
use Illuminate\Support\Facades\Log;

class SendDailyReminder extends Command
{
    protected $signature = 'reminder:send {type}';
    protected $description = 'Kirim reminder WhatsApp ke user (pagi|siang|sore)';

    protected $notifikasi;

    public function __construct(NotifikasiPersetujuan $notifikasi)
    {
        parent::__construct();
        $this->notifikasi = $notifikasi;
    }

    public function handle()
    {
        $type = $this->argument('type');
        $this->info("🚀 Memulai pengiriman reminder {$type}...");

        // Ambil user yang aktif dan approved
        $users = User::where('status', 'approve')
                     ->where('role', 'user')
                     ->get();

        if ($users->isEmpty()) {
            $this->warn('⚠️ Tidak ada user aktif untuk dikirim reminder.');
            Log::info("WA Reminder {$type}: Tidak ada user aktif");
            return 0;
        }

        $this->info("📋 Total user aktif: {$users->count()}");

        $successCount = 0;
        $failedCount = 0;

        foreach ($users as $user) {
            try {
                // Generate pesan berdasarkan waktu
                $message = $this->generateMessage($type, $user->name);

                // Kirim WhatsApp
                $result = $this->notifikasi->sendWhatsApp(
                    $user->no_telp,
                    $message,
                    "Reminder {$type}"
                );

                if (isset($result['status']) && $result['status'] == 1) {
                    $successCount++;
                    $this->info("✅ {$user->name} - Terkirim");
                    
                    Log::info("WA Reminder {$type} sent", [
                        'user_id' => $user->user_id,
                        'name' => $user->name,
                        'phone' => $user->no_telp,
                        'wablas_response' => $result
                    ]);
                } else {
                    $failedCount++;
                    $this->error("❌ {$user->name} - Gagal: " . ($result['message'] ?? 'Unknown error'));
                    
                    Log::warning("WA Reminder {$type} failed", [
                        'user_id' => $user->user_id,
                        'name' => $user->name,
                        'error' => $result['message'] ?? 'Unknown'
                    ]);
                }

                // Delay untuk avoid rate limit (2 detik per pesan)
                sleep(2);

            } catch (\Exception $e) {
                $failedCount++;
                $this->error("❌ {$user->name} - Error: " . $e->getMessage());
                
                Log::error("WA Reminder {$type} error", [
                    'user_id' => $user->user_id,
                    'name' => $user->name,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Summary
        $this->newLine();
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("📊 SUMMARY REMINDER {$type}");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("✅ Berhasil: {$successCount}");
        $this->info("❌ Gagal: {$failedCount}");
        $this->info("📱 Total: {$users->count()}");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━");

        Log::info("WA Reminder {$type} completed", [
            'success' => $successCount,
            'failed' => $failedCount,
            'total' => $users->count()
        ]);

        return 0;
    }

    private function generateMessage($type, $userName)
    {
        $messages = [
            'pagi' => [
                'greeting' => 'Selamat pagi',
                'emoji' => '🌅',
                'content' => "Jangan lupa untuk membuka rombong Anda hari ini.\nSemangat memulai hari dan berjualan! 💪",
            ],
            'siang' => [
                'greeting' => 'Halo',
                'emoji' => '☀️',
                'content' => "Sudahkah rombong Anda dibuka?\nJangan lewatkan pelanggan di jam ramai ya! 🛒",
            ],
            'sore' => [
                'greeting' => 'Reminder untuk',
                'emoji' => '🔔',
                'content' => "Segera buka rombong Anda jika belum.\nMasih ada waktu untuk berjualan hari ini! 🚀",
            ],
        ];

        $msg = $messages[$type] ?? $messages['pagi'];

        $message = "{$msg['greeting']} *{$userName}*! {$msg['emoji']}\n\n";
        $message .= $msg['content'];

        return $message;
    }
}