<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Lapak;
use App\Models\Rombong;
use App\Models\Keuangan;
use App\Models\Kehadiran;
use App\Models\Order;
use App\Models\Produk;
use App\Models\WaitingList;
use App\Models\Pengaduan;
use App\Models\IuranBulanan;
use App\Http\Controllers\Controller;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $cacheKey = 'admin.dashboard.metrics.' . now()->format('Y-m-d-H');

        $cached = Cache::remember($cacheKey, now()->addMinutes(5), function () {
        // Ambil user pending yang sudah punya pengajuan lapak
        $pendingApprovals = WaitingList::with(['user', 'lapak'])
            ->whereHas('user', function($query) {
                $query->where('status', 'pending');
            })
            ->where('status', 'pending')
            ->whereNotNull('lapak_id') // Hanya yang sudah memilih lapak
            ->get();

        $totalTetap = Rombong::where('jenis', 'tetap')->count();
        $totalSementara = Rombong::where('jenis', 'sementara')
            ->whereColumn('lapak_id', '!=', 'lapak_asli_id') // Masih di lapak sementara, belum kembali
            ->count();
        
        // Data keuangan untuk 3 card
        $totalPemasukan = Keuangan::where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        // KPI Pesanan Harian
        $today = now()->toDateString();
        $ordersTodayBase = Order::whereDate('tanggal_order', $today);

        $kpiOrders = [
            'pending' => (clone $ordersTodayBase)->where('status', 'pending')->count(),
            'dikonfirmasi' => (clone $ordersTodayBase)->where('status', 'dikonfirmasi')->count(),
            'siap' => (clone $ordersTodayBase)->where('status', 'siap')->count(),
            'selesai' => (clone $ordersTodayBase)->where('status', 'selesai')->count(),
            'batal' => (clone $ordersTodayBase)->whereIn('status', ['dibatalkan', 'canceled'])->count(),
        ];

        $topPedagangHariIni = Order::whereDate('tanggal_order', $today)
            ->selectRaw('user_id, COUNT(*) as total_orders, COALESCE(SUM(total_harga), 0) as total_harga')
            ->groupBy('user_id')
            ->orderByDesc('total_orders')
            ->limit(5)
            ->get();

        $topPedagangUsers = User::whereIn('user_id', $topPedagangHariIni->pluck('user_id'))
            ->get()
            ->keyBy('user_id');

        $topPedagangChartLabels = $topPedagangHariIni->map(function ($item) use ($topPedagangUsers) {
            return optional($topPedagangUsers->get($item->user_id))->name ?? 'Pedagang #' . $item->user_id;
        })->values();

        $topPedagangChartData = $topPedagangHariIni->map(function ($item) {
            return (int) $item->total_orders;
        })->values();

        $topPedagangSummary = $topPedagangHariIni->map(function ($item) use ($topPedagangUsers) {
            $user = $topPedagangUsers->get($item->user_id);

            return [
                'nama' => $user->name ?? 'Pedagang #' . $item->user_id,
                'total_orders' => (int) $item->total_orders,
                'total_harga' => (float) $item->total_harga,
            ];
        })->values();

        // Alert Operasional
        $pendingOver30Minutes = Order::where('status', 'pending')
            ->where('created_at', '<=', now()->subMinutes(30))
            ->count();

        $now = now();
        $tanggalAktif = ($now->hour < 8 || ($now->hour == 8 && $now->minute < 29))
            ? $now->copy()->subDay()->toDateString()
            : $now->toDateString();

        $pedagangAktifIds = Rombong::whereHas('user', function ($query) {
                $query->whereIn('status', ['approve', 'disetujui']);
            })
            ->pluck('user_id')
            ->unique();

        $pedagangBelumKonfirmasi = $pedagangAktifIds->isEmpty()
            ? 0
            : $pedagangAktifIds->count() - Kehadiran::whereIn('user_id', $pedagangAktifIds)
                ->whereDate('tanggal', $tanggalAktif)
                ->count();

        $stokKritisCount = Produk::where('is_available', true)
            ->where('stok', '>', 0)
            ->where('stok', '<=', 3)
            ->count();

        $pengaduanBaru = Pengaduan::where('status', 'baru')->count();
        $pengaduanDiproses = Pengaduan::where('status', 'diproses')->count();
        $totalPengaduan = Pengaduan::count();
        $recentPengaduans = Pengaduan::with(['user', 'lapak'])
            ->terbaru()
            ->limit(5)
            ->get();

        $alerts = [
            'pending_over_30' => $pendingOver30Minutes,
            'pedagang_belum_konfirmasi' => max(0, $pedagangBelumKonfirmasi),
            'stok_kritis' => $stokKritisCount,
            'pengaduan_baru' => $pengaduanBaru,
        ];
        
        // Ambil data lapak
        $lapaks = Lapak::with(['rombongs' => function($query){
            $query->orderBy('urutan', 'asc');
        }])->with(['rombongs.user.produks'])
            ->get();

        // ✅ HITUNG HUTANG IURAN UNTUK SEMUA USER
        $hutangPerUser = [];
        foreach($lapaks as $lapak) {
            foreach($lapak->rombongs as $rombong) {
                if($rombong->user) {
                    $hutangPerUser[$rombong->user_id] = $this->hitungTotalHutangIuran($rombong->user_id);
                }
            }
        }

            return compact(
                'lapaks',
                'totalTetap',
                'totalSementara',
                'pendingApprovals',
                'totalPemasukan',
                'totalPengeluaran',
                'saldoAkhir',
                'hutangPerUser',
                'kpiOrders',
                'alerts',
                'pengaduanBaru',
                'pengaduanDiproses',
                'totalPengaduan',
                'recentPengaduans',
                'topPedagangChartLabels',
                'topPedagangChartData',
                'topPedagangSummary'
            );
        });

        return view('admin.dashboard', $cached);
    }

    private function hitungTotalHutangIuran($userId)
    {
        try {
            // Validasi jika userId null
            if (!$userId) {
                return ['total' => 0, 'tanggal_belum_bayar' => []];
            }

            $cacheKey = 'iuran.hutang.admin.' . $userId;
            return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($userId) {
                // Ambil user dan tanggal daftar
                $user = User::find($userId); // PERBAIKAN: Gunakan User model dengan namespace lengkap
                if (!$user) return ['total' => 0, 'tanggal_belum_bayar' => []];

                $tanggalDaftar = $user->created_at;

                // Hitung semua Sabtu sejak user terdaftar sampai hari ini
                $sabtuSampaiHariIni = $this->getDaftarSabtuSejak($tanggalDaftar);

                $totalHutang = 0;
                $nominalIuran = 5000; // Default nominal iuran
                $tanggalBelumBayar = [];

                foreach ($sabtuSampaiHariIni as $sabtu) {
                    // Cek apakah user sudah bayar iuran untuk Sabtu ini
                    $sudahBayar = IuranBulanan::where('user_id', $userId)
                        ->where('tanggal_sabtu', $sabtu->format('Y-m-d'))
                        ->where('status', 'lunas')
                        ->exists();

                    if (!$sudahBayar) {
                        $totalHutang += $nominalIuran;
                        $tanggalBelumBayar[] = [
                            'tanggal' => $sabtu->format('Y-m-d'),
                            'format_indonesia' => $sabtu->locale('id')->isoFormat('D MMMM YYYY')
                        ];
                    }
                }

                return [
                    'total' => $totalHutang,
                    'tanggal_belum_bayar' => $tanggalBelumBayar
                ];
            });

        } catch (\Exception $e) {
            // Fallback jika ada error
            return ['total' => 0, 'tanggal_belum_bayar' => []];
        }
    }

    private function getDaftarSabtuSejak($tanggalMulai)
    {
        $tanggalSabtu = [];
        
        try {
            $startDate = Carbon::parse($tanggalMulai);
            $endDate = now();

            // Cari Sabtu pertama setelah/bersamaan dengan tanggal daftar
            $currentSabtu = $startDate->copy();
            if (!$currentSabtu->isSaturday()) {
                $currentSabtu->next(Carbon::SATURDAY);
            }

            // Kumpulkan semua Sabtu sampai hari ini
            while ($currentSabtu <= $endDate) {
                $tanggalSabtu[] = $currentSabtu->copy();
                $currentSabtu->addWeek();
            }
        } catch (\Exception $e) {
            // Fallback jika parsing error
            $tanggalSabtu = [];
        }

        return $tanggalSabtu;
    }
}