<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Rombong;
use App\Models\WaitingList;
use App\Models\Kehadiran;
use App\Http\Controllers\User\KehadiranController;
use App\Services\IuranOperasionalService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RombongController extends Controller
{    
    public function store(Request $request)
    {
        $request->validate([
            'lapak_id'    => 'required|exists:lapaks,lapak_id',
            'nama_jualan' => 'required|string|max:255',
            'foto_rombong' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        $userId = auth()->id();
        $lapakId = $request->lapak_id;
        $namaJualan = $request->nama_jualan;
    
        // Cek apakah user sudah konfirmasi hari ini
        $sudahKonfirmasiHariIni = Kehadiran::where('user_id', $userId)
            ->whereDate('tanggal', now()->toDateString())
            ->whereIn('status', ['masuk', 'libur'])
            ->exists();
    
        if ($sudahKonfirmasiHariIni) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan konfirmasi kehadiran hari ini.'
            ]);
        }
    
        // Upload foto jika ada
        $path = $request->hasFile('foto_rombong') 
            ? $request->file('foto_rombong')->store('foto_rombong', 'public') 
            : null;
    
        // Validasi pengajuan menggunakan KehadiranController
        $kehadiranController = new KehadiranController();
        $validation = $kehadiranController->validatePengajuanAnggota($lapakId, $userId);
    
        if (!$validation['bisa_diajukan']) {
            return response()->json([
                'success' => false,
                'message' => $validation['pesan'] ?? 'Tidak dapat mengajukan ke lapak ini'
            ]);
        }
    
        // Cek pengajuan pending
        $existingPengajuan = WaitingList::where('user_id', $userId)
            ->where('lapak_id', $lapakId)
            ->where('status', 'pending')
            ->first();
    
        if ($existingPengajuan) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah mengirim pengajuan ke lapak ini.'
            ]);
        }
    
        try {
            return DB::transaction(function () use ($userId, $lapakId, $namaJualan, $path) {
    
                // ----------------------
                // CEK SLOT TERSEDIA (optimasi 1 query)
                // ----------------------
                $maxAnggota = 3;
                $rombongIds = Rombong::where('lapak_id', $lapakId)->pluck('user_id');
                $jumlahMasuk = Kehadiran::whereIn('user_id', $rombongIds)
                    ->whereDate('tanggal', now()->toDateString())
                    ->where('status', 'masuk')
                    ->count();
    
                $slotTersedia = $maxAnggota - $jumlahMasuk;
    
                if ($slotTersedia <= 0) {
                    WaitingList::create([
                        'user_id'           => $userId,
                        'lapak_id'          => $lapakId,
                        'nama_jualan'       => $namaJualan,
                        'tanggal_pengajuan' => now(),
                        'status'            => 'pending',
                    ]);
    
                    return response()->json([
                        'success' => true,
                        'message' => 'Lapak penuh. Masuk waiting list.',
                        'auto_approved' => false
                    ]);
                }
    
                // ----------------------
                // Ambil rombong tetap user
                // ----------------------
                $rombongTetap = Rombong::where('user_id', $userId)
                    ->where('jenis', 'tetap')
                    ->first();
    
                if (!$rombongTetap) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda belum memiliki space tetap.'
                    ]);
                }
    
                // Cek apakah sudah ada rombong sementara
                $sudahSementara = Rombong::where('user_id', $userId)
                    ->whereNotNull('lapak_asli_id')
                    ->whereColumn('lapak_asli_id', '!=', 'lapak_id')
                    ->exists();
    
                if ($sudahSementara) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda sudah menjadi anggota sementara di lapak lain.'
                    ]);
                }
    
                // ----------------------
                // Update rombong ke SEMENTARA
                // ----------------------
                $lapakAsli = $rombongTetap->lapak_id; // simpan lapak asli
                $rombongTetap->update([
                    'lapak_asli_id' => $lapakAsli,
                    'lapak_id' => $lapakId,
                    'jenis' => 'sementara',
                    'updated_at' => now()
                ]);

                IuranOperasionalService::catatUntukRombongSementara(
                    $rombongTetap,
                    Carbon::today(),
                    $userId,
                    'Iuran operasional Rp3.000 untuk pengganti slot sementara'
                );
    
                // ----------------------
                // Auto-konfirmasi kehadiran
                // ----------------------
                Kehadiran::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'tanggal' => Carbon::today(),
                    ],
                    [
                        'status' => 'masuk',
                        'waktu_konfirmasi' => Carbon::now(),
                        'keterangan' => 'Auto-konfirmasi - Berhasil merebut slot'
                    ]
                );
    
                // Ambil nama space tetap
                $spaceTetapName = DB::table('lapaks')
                    ->where('lapak_id', $lapakAsli)
                    ->value('nama_lapak') ?? 'Space Tetap Anda';
    
                return response()->json([
                    'success' => true,
                    'message' => "🎉 SELAMAT! Anda berhasil merebut lapak sebagai anggota SEMENTARA! Besok jam 06:00 akan kembali ke {$spaceTetapName}.",
                    'auto_approved' => true,
                    'auto_confirmed' => true,
                    'space_tetap' => $spaceTetapName
                ]);
            });
        } catch (\Exception $e) {
            \Log::error('Error store rombong sementara', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
    
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan. Silakan coba lagi.'
            ], 500);
        }
    }


    private function getSlotTersedia($lapakId)
    {
        $maxAnggota = 3; // Maksimal anggota per lapak
        $today = now()->toDateString();
        
        // Hitung semua rombong di lapak ini
        $allRombongs = rombong::where('lapak_id', $lapakId)->get();
        
        $jumlahMasuk = 0;
        
        foreach ($allRombongs as $rombong) {
            $kehadiran = kehadiran::where('user_id', $rombong->user_id)
                ->whereDate('tanggal', $today)
                ->first();

            // Jika belum ada kehadiran, anggap belum masuk (slot available)
            if (!$kehadiran) {
                continue;
            }
            
            // Hitung yang statusnya masuk
            if ($kehadiran->status === 'masuk') {
                $jumlahMasuk++;
            }
        }

        // Return sisa slot
        return $maxAnggota - $jumlahMasuk;
    }
 

    public function update(Request $request, $id)
    {
        $rombong = rombong::findOrFail($id);

        $request->validate([
            'nama_jualan'   => 'required|string|max:255',
            'jenis'         => 'required|string|max:255',
            'foto_rombong'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $rombong->foto_rombong;
        if ($request->hasFile('foto_rombong')) {
            $path = $request->file('foto_rombong')->store('foto_rombong', 'public');
        }

        $rombong->update([
            'nama_jualan'  => $request->nama_jualan,
            'jenis'        => $request->jenis,
            'foto_rombong' => $path,
        ]);

        return redirect()->back()->with('success', 'Rombong berhasil diperbarui.');
    }
}