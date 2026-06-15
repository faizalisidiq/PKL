<?php

namespace App\Console\Commands;

use App\Models\rombong;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanupAnggotaSementara extends Command
{
    protected $signature = 'rombong:cleanup-sementara';
    protected $description = 'Reset semua anggota sementara kembali ke space asli mereka setiap tengah malam';

    public function handle()
    {
        $this->info('🔄 Memulai reset anggota sementara...');
        
        try {
            // Ambil semua anggota sementara yang punya lapak asli
            $anggotaSementara = rombong::where('jenis', 'sementara')
                ->whereNotNull('lapak_asli_id')
                ->get();
            
            if ($anggotaSementara->isEmpty()) {
                $this->info('✅ Tidak ada anggota sementara untuk direset.');
                Log::info('Reset anggota sementara: Tidak ada data pada ' . now()->format('Y-m-d H:i:s'));
                return Command::SUCCESS;
            }
            
            $count = 0;
            
            foreach ($anggotaSementara as $rombong) {
                $lapakSebelum = $rombong->lapak_id;
                $lapakAsli = $rombong->lapak_asli_id;
                
                // Kembalikan ke lapak asli & ubah jadi tetap
                $rombong->update([
                    'lapak_id' => $lapakAsli,
                    'jenis' => 'tetap'
                ]);
                
                $count++;
                
                $this->line("✓ {$rombong->nama_jualan} dikembalikan dari Space {$lapakSebelum} ke Space {$lapakAsli}");
                
                Log::info('Anggota sementara direset', [
                    'rombong_id' => $rombong->rombong_id,
                    'user_id' => $rombong->user_id,
                    'nama_jualan' => $rombong->nama_jualan,
                    'dari_lapak' => $lapakSebelum,
                    'ke_lapak_asli' => $lapakAsli,
                    'timestamp' => now()->format('Y-m-d H:i:s')
                ]);
            }
            
            $this->info("✅ Berhasil mereset {$count} anggota sementara ke space asli mereka.");
            Log::info("Reset anggota sementara selesai: {$count} anggota direset pada " . now()->format('Y-m-d H:i:s'));
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            Log::error('Error reset anggota sementara: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
