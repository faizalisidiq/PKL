<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IuranBulanan;
use App\Models\IuranOperasional;
use App\Models\Rombong;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IuranController extends Controller
{
    private const NOMINAL_IURAN_TETAP = 5000;

    // Tampilkan list sabtu per bulan
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        // Validasi bulan dan tahun
        if (!is_numeric($bulan) || $bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if (!is_numeric($tahun) || $tahun < 2020 || $tahun > 2100) {
            $tahun = now()->year;
        }

        // Dapatkan semua tanggal Sabtu di bulan tersebut
        $tanggalSabtu = $this->getDaftarSabtu($tahun, $bulan);

        // Hitung statistik per sabtu
        $statistikPerSabtu = [];
        $totalHutangBulan = 0;
        $totalTerkumpulBulan = 0;
        $totalWajibBulan = 0;
        $totalLunasBulan = 0;

        foreach ($tanggalSabtu as $sabtu) {
            $tanggalStr = $sabtu->format('Y-m-d');
            
            // Hitung total anggota yang wajib bayar tetap (urutan 1)
            $totalWajibBayar = $this->getPenggunaWajibIuranTetap($sabtu)->count();

            $lunas = IuranBulanan::where('tanggal_sabtu', $tanggalStr)
                                ->where('status', 'lunas')
                                ->count();
            
            $belumBayar = $totalWajibBayar - $lunas;
            $terkumpul = IuranBulanan::where('tanggal_sabtu', $tanggalStr)
                                    ->where('status', 'lunas')
                                    ->sum('nominal');
            
            // Hitung potensi hutang (belum bayar * nominal iuran)
            $potensiHutang = $belumBayar * self::NOMINAL_IURAN_TETAP;
            
            $statistikPerSabtu[$tanggalStr] = [
                'total' => $totalWajibBayar,
                'lunas' => $lunas,
                'belum_bayar' => $belumBayar,
                'terkumpul' => $terkumpul ?? 0,
                'potensi_hutang' => $potensiHutang,
                'sudah_dicatat' => IuranBulanan::where('tanggal_sabtu', $tanggalStr)->exists()
            ];

            // Akumulasi total bulanan
            $totalHutangBulan += $potensiHutang;
            $totalTerkumpulBulan += $terkumpul;
            $totalWajibBulan += $totalWajibBayar;
            $totalLunasBulan += $lunas;
        }

        // Hitung statistik keseluruhan
        $statistik = [
            'total_hutang_bulan' => $totalHutangBulan,
            'total_terkumpul_bulan' => $totalTerkumpulBulan,
            'total_wajib_bulan' => $totalWajibBulan,
            'total_lunas_bulan' => $totalLunasBulan,
            'total_belum_bayar_bulan' => $totalWajibBulan - $totalLunasBulan,
            'persentase_lunas' => $totalWajibBulan > 0 ? round(($totalLunasBulan / $totalWajibBulan) * 100, 2) : 0
        ];

        $operasionalBaseQuery = IuranOperasional::query()
            ->whereYear('tanggal_operasional', $tahun)
            ->whereMonth('tanggal_operasional', $bulan);

        $operasionalStatistik = [
            'total' => (clone $operasionalBaseQuery)->count(),
            'lunas' => (clone $operasionalBaseQuery)->where('status', 'lunas')->count(),
            'belum_bayar' => (clone $operasionalBaseQuery)->where('status', 'belum_bayar')->count(),
            'terkumpul' => (clone $operasionalBaseQuery)->where('status', 'lunas')->sum('nominal'),
            'potensi_hutang' => (clone $operasionalBaseQuery)->where('status', 'belum_bayar')->sum('nominal'),
        ];

        $operasionalTerbaru = IuranOperasional::with(['user', 'rombong.lapak'])
            ->whereYear('tanggal_operasional', $tahun)
            ->whereMonth('tanggal_operasional', $bulan)
            ->orderByDesc('tanggal_operasional')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.iuran.index', compact(
            'tanggalSabtu', 
            'statistikPerSabtu', 
            'bulan', 
            'tahun',
            'statistik',
            'operasionalStatistik',
            'operasionalTerbaru'
        ));
    }

    // Halaman kelola iuran untuk sabtu tertentu
    public function kelola($tanggal)
    {
        try {
            $tanggalSabtu = Carbon::parse($tanggal);
            
            // Cek apakah benar hari Sabtu
            if (!$tanggalSabtu->isSaturday()) {
                return redirect()->route('admin.iuran.index')
                               ->with('error', 'Tanggal harus hari Sabtu!');
            }

            // Ambil user yang wajib bayar tetap (urutan 1)
            $users = $this->getPenggunaWajibIuranTetap($tanggalSabtu)
                ->get()
                ->sortBy('name')
                ->values();

            // Ambil data iuran yang sudah ada
            $iuranExisting = IuranBulanan::where('tanggal_sabtu', $tanggalSabtu->format('Y-m-d'))
                                        ->pluck('status', 'user_id')
                                        ->toArray();

            return view('admin.iuran.kelola', compact('tanggalSabtu', 'users', 'iuranExisting'));

        } catch (\Exception $e) {
            return redirect()->route('admin.iuran.index')
                           ->with('error', 'Tanggal tidak valid!');
        }
    }

    // Simpan data ceklist iuran
    public function simpan(Request $request, $tanggal)
    {
        $request->validate([
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,user_id',
            'keterangan' => 'nullable|string|max:500'
        ]);

        try {
            $tanggalSabtu = Carbon::parse($tanggal);
            
            // Validasi tanggal Sabtu
            if (!$tanggalSabtu->isSaturday()) {
                return redirect()->route('admin.iuran.index')
                               ->with('error', 'Tanggal harus hari Sabtu!');
            }

            $userIdsBayar = $request->input('user_ids', []);
            
            // Ambil semua user yang wajib bayar tetap (urutan 1)
            $usersWajibBayar = $this->getPenggunaWajibIuranTetap($tanggalSabtu)
                ->pluck('user_id')
                ->toArray();

            DB::beginTransaction();

            // Hapus data lama untuk tanggal ini
            IuranBulanan::where('tanggal_sabtu', $tanggalSabtu->format('Y-m-d'))->delete();

            // Insert data baru hanya untuk yang wajib bayar
            foreach ($usersWajibBayar as $userId) {
                $user = User::find($userId);
                $status = in_array($userId, $userIdsBayar) ? 'lunas' : 'belum_bayar';
                $rombongUtama = $this->getRombongUtamaByUserId($userId);
                
                IuranBulanan::create([
                    'user_id' => $userId,
                    'rombong_id' => $rombongUtama?->rombong_id,
                    'tanggal_sabtu' => $tanggalSabtu->format('Y-m-d'),
                    'nominal' => self::NOMINAL_IURAN_TETAP,
                    'status' => $status,
                    'payment_method' => $status === 'lunas' ? 'cash' : null,
                    'tanggal_bayar' => $status === 'lunas' ? now() : null,
                    'keterangan' => $request->input('keterangan'),
                    'dicatat_oleh' => auth()->id()
                ]);
            }

            DB::commit();

            $totalLunas = count($userIdsBayar);
            $totalWajibBayar = count($usersWajibBayar);
            $totalBelum = $totalWajibBayar - $totalLunas;

            return redirect()->route('admin.iuran.index')
                           ->with('success', "Berhasil menyimpan data iuran! ✅ {$totalLunas} lunas, ❌ {$totalBelum} belum bayar (Total wajib bayar: {$totalWajibBayar})");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.iuran.index')
                           ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    // Helper: Dapatkan semua tanggal Sabtu di bulan tertentu
    private function getDaftarSabtu($tahun, $bulan)
    {
        $tanggalSabtu = [];
        
        try {
            $firstDay = Carbon::create($tahun, $bulan, 1);
            $lastDay = $firstDay->copy()->endOfMonth();

            // Cari Sabtu pertama
            $currentSabtu = $firstDay->copy();
            if (!$currentSabtu->isSaturday()) {
                $currentSabtu->next(Carbon::SATURDAY);
            }

            // Kumpulkan semua Sabtu
            while ($currentSabtu <= $lastDay) {
                $tanggalSabtu[] = $currentSabtu->copy();
                $currentSabtu->addWeek();
            }
        } catch (\Exception $e) {
            // Fallback ke bulan dan tahun sekarang jika error
            $firstDay = now()->startOfMonth();
            $lastDay = now()->endOfMonth();
            
            $currentSabtu = $firstDay->copy();
            if (!$currentSabtu->isSaturday()) {
                $currentSabtu->next(Carbon::SATURDAY);
            }

            while ($currentSabtu <= $lastDay) {
                $tanggalSabtu[] = $currentSabtu->copy();
                $currentSabtu->addWeek();
            }
        }

        return $tanggalSabtu;
    }

    private function getPenggunaWajibIuranTetap(Carbon $batasTanggal)
    {
        return User::where('role', 'user')
            ->where('status', 'approve')
            ->whereHas('rombong', function ($query) {
                $query->where('urutan', 1);
            })
            ->whereHas('rombong', function ($query) use ($batasTanggal) {
                $query->where('urutan', 1)
                    ->where(function ($subQuery) use ($batasTanggal) {
                        $subQuery->whereNull('berlaku_hingga')
                            ->orWhere('berlaku_hingga', '>=', $batasTanggal->toDateString());
                    });
            })
            ->with(['rombong.lapak']);
    }

    private function getRombongUtamaByUserId(int $userId): ?Rombong
    {
        return Rombong::where('user_id', $userId)
            ->where('urutan', 1)
            ->orderByDesc('rombong_id')
            ->first();
    }
}