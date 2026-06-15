<?php
namespace App\Console;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\User\KehadiranController;
use App\Models\KehadiranToken;

class Kernel extends ConsoleKernel
{
    public function schedule(Schedule $schedule)
    {
        // ========================================
        // TESTING SCHEDULER (Optional - bisa dihapus nanti)
        // ========================================
        
        $schedule->call(function () {
            file_put_contents(__DIR__ . '/../../simple_scheduler_test.log', 
                '[' . date('Y-m-d H:i:s') . '] Simple scheduler is working!' . PHP_EOL, 
                FILE_APPEND
            );
        })->everyMinute()->name('simple-test');
        
        $schedule->call(function () {
            Log::info('DEBUG: Scheduler is running - ' . now());
        })->everyMinute()->name('debug-scheduler');
        
        // ========================================
        // KONFIRMASI KEHADIRAN
        // Menggunakan NotifikasiKehadiran via KehadiranController
        // ========================================
        
        // KONFIRMASI PAGI - Jam 09:00 WIB
        $schedule->call(function () {
            try {
                $controller = new KehadiranController();
                $result = $controller->processKonfirmasiMassal();
                Log::info('Konfirmasi Kehadiran sent (09:00)', $result);
            } catch (\Exception $e) {
                Log::error('Error in 09:00 konfirmasi kehadiran: ' . $e->getMessage());
            }
        })->dailyAt('09:00')->timezone('Asia/Jakarta')->name('konfirmasi-kehadiran-pagi');
        
        // KONFIRMASI SIANG (Backup) - Jam 10:00 WIB
        $schedule->call(function () {
            try {
                $controller = new KehadiranController();
                $result = $controller->processKonfirmasiMassal();
                Log::info('Konfirmasi Kehadiran sent (10:00)', $result);
            } catch (\Exception $e) {
                Log::error('Error in 10:00 konfirmasi kehadiran: ' . $e->getMessage());
            }
        })->dailyAt('10:00')->timezone('Asia/Jakarta')->name('konfirmasi-kehadiran-siang');
        
        // KONFIRMASI JAM 11 (Terakhir) - Jam 11:00 WIB
        $schedule->call(function () {
            try {
                $controller = new KehadiranController();
                $result = $controller->processKonfirmasiMassal();
                Log::info('Konfirmasi Kehadiran sent (10:00)', $result);
            } catch (\Exception $e) {
                Log::error('Error in 11:00 konfirmasi kehadiran: ' . $e->getMessage());
            }
        })->dailyAt('11:00')->timezone('Asia/Jakarta')->name('konfirmasi-kehadiran-jam12');
        
        // ========================================
        // PROSES AUTO-LIBUR
        // ========================================
        
        $schedule->call(function () {
            try {
                $controller = new KehadiranController();
                $controller->prosesAutoLibur();
                Log::info('Auto-libur processed successfully');
            } catch (\Exception $e) {
                Log::error('Error in auto-libur process: ' . $e->getMessage());
            }
        })->everyFiveMinutes()->name('auto-libur-monitor');
        
        // ========================================
        // CLEANUP TASKS
        // ========================================
        
        
          $schedule->command('rombong:cleanup-sementara')
            ->dailyAt('23:59')
            ->timezone('Asia/Jakarta')
            ->appendOutputTo(storage_path('logs/cleanup-sementara.log'));
        
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}