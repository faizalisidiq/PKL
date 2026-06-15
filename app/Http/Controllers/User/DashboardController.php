<?php

namespace App\Http\Controllers\User;

use App\Models\Lapak;
use App\Models\Rombong;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\WaitingList;
use App\Models\IuranBulanan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon; 

class DashboardController extends Controller
{
    // ✅ Konstanta untuk reset status (sama dengan KehadiranController)
    const JAM_RESET_STATUS = 8;
    const MENIT_RESET_STATUS = 29;
    
    /**
     * ✅ FUNGSI HELPER: Menentukan tanggal aktif kehadiran berdasarkan jam reset
     * Jika sekarang belum jam 8:29, maka masih menggunakan tanggal kemarin
     * Jika sudah lewat jam 8:29, baru menggunakan tanggal hari ini
     */
    private function getTanggalAktifKehadiran($now)
    {
        $jamReset = self::JAM_RESET_STATUS;
        $menitReset = self::MENIT_RESET_STATUS;
        
        // Jika sekarang belum jam 8:29, maka masih periode kemarin
        if ($now->hour < $jamReset || ($now->hour == $jamReset && $now->minute < $menitReset)) {
            return $now->copy()->subDay()->toDateString(); // Kemarin (format string)
        }
        
        // Jika sudah jam 8:29 atau lewat, baru periode hari ini
        return $now->copy()->toDateString(); // Hari ini (format string)
    }
    
    public function index()
    {
        $user = Auth::user();
        $currentUserId = $user->user_id;
        
        // ✅ HITUNG TANGGAL AKTIF UNTUK KEHADIRAN
        $now = Carbon::now();
        $tanggalAktif = $this->getTanggalAktifKehadiran($now);

        // Data dasar dashboard
        $totalTetap = Rombong::where('jenis', 'tetap')->count();
        $totalSementara = Rombong::where('jenis', 'sementara')->count();
        
        // Data keuangan untuk 3 card
        $totalPemasukan = \App\Models\keuangan::where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = \App\Models\keuangan::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        // HITUNG TOTAL HUTANG IURAN USER
        $totalHutangIuran = $this->hitungTotalHutangIuran($currentUserId)['total'] ?? 0;
        $keuangans = \App\Models\keuangan::orderBy('tanggal', 'desc')->take(10)->get();

        // Ringkasan produk & pesanan untuk dashboard pedagang
        $produkSayaQuery = Produk::where('user_id', $currentUserId);
        $totalProdukSaya = (clone $produkSayaQuery)->count();
        $produkAktif = (clone $produkSayaQuery)->where('is_available', true)->count();
        $produkStokMenipis = (clone $produkSayaQuery)
            ->where('stok', '>', 0)
            ->where('stok', '<=', 5)
            ->count();
        $produkStokHabis = (clone $produkSayaQuery)->where('stok', '<=', 0)->count();

        $orderPenjualanQuery = Order::where('user_id', $currentUserId)
            ->where('status', '!=', 'dibatalkan');
        $totalPesananMasuk = (clone $orderPenjualanQuery)->count();
        $pesananPending = (clone $orderPenjualanQuery)->where('status', 'pending')->count();
        $pesananDiproses = (clone $orderPenjualanQuery)
            ->whereIn('status', ['dikonfirmasi', 'siap'])
            ->count();
        $pesananSelesai = (clone $orderPenjualanQuery)->where('status', 'selesai')->count();

        $penjualanHariIni = OrderItem::query()
            ->join('orders', 'orders.order_id', '=', 'order_items.order_id')
            ->where('orders.user_id', $currentUserId)
            ->whereDate('orders.tanggal_order', now()->toDateString())
            ->where('orders.status', '!=', 'dibatalkan')
            ->selectRaw('COALESCE(SUM(order_items.jumlah), 0) as total_item_terjual, COALESCE(SUM(order_items.subtotal), 0) as omzet_hari_ini')
            ->first();

        $totalItemTerjualHariIni = (int) ($penjualanHariIni->total_item_terjual ?? 0);
        $omzetHariIni = (float) ($penjualanHariIni->omzet_hari_ini ?? 0);

        $produkTerlaris = OrderItem::query()
            ->join('orders', 'orders.order_id', '=', 'order_items.order_id')
            ->leftJoin('produks', 'produks.produk_id', '=', 'order_items.produk_id')
            ->where('orders.user_id', $currentUserId)
            ->where('orders.status', '!=', 'dibatalkan')
            ->selectRaw('order_items.produk_id, COALESCE(MAX(order_items.nama_produk), MAX(produks.nama_produk), "Produk") as nama_produk, SUM(order_items.jumlah) as total_terjual')
            ->groupBy('order_items.produk_id')
            ->orderByDesc('total_terjual')
            ->limit(3)
            ->get();

        // Ambil semua lapak beserta rombong + user pemiliknya berdasarkan urutan
        $lapaks = Lapak::with(['rombongs' => function($query){
            $query->orderBy('urutan', 'asc');
        }])->with(['rombongs.user'])
            ->get();

        // URUTKAN LAPAK: Hanya Space yang diurutkan berdasarkan nomor, sisanya tetap di posisi asli
        $lapaks = $lapaks->sort(function($a, $b) {
            $namaA = $a->nama_lapak;
            $namaB = $b->nama_lapak;
            
            // Cek apakah nama mengandung pattern "Space #XX" atau "Space XX" (case insensitive)
            preg_match('/^space\s*#?(\d+)$/i', $namaA, $matchA);
            preg_match('/^space\s*#?(\d+)$/i', $namaB, $matchB);
            
            $isSpaceA = !empty($matchA);
            $isSpaceB = !empty($matchB);

            // Jika keduanya adalah Space, urutkan berdasarkan nomor
            if ($isSpaceA && $isSpaceB) {
                $numB = (int)$matchB[1];
                $numA = (int)$matchA[1];
                return $numA - $numB;
            }
            
            // Jika salah satu atau keduanya bukan Space, pertahankan urutan asli
            return 0;
        })->values(); // values() untuk reset index setelah sorting

        // HITUNG HUTANG IURAN UNTUK SEMUA USER (untuk modal detail)
        $hutangPerUser = [];
        foreach($lapaks as $lapak) {
            foreach($lapak->rombongs as $rombong) {
                if($rombong->user) {
                    $hutangPerUser[$rombong->user_id] = $this->hitungTotalHutangIuran($rombong->user_id);
                }
            }
        }

        // Tambahkan status konfirmasi untuk setiap rombong
        $kehadiranController = new \App\Http\Controllers\User\KehadiranController();
        foreach($lapaks as $lapak) {
            foreach($lapak->rombongs as $rombong) {
                if($rombong->user) {
                    $statusInfo = $kehadiranController->getStatusKonfirmasi($rombong->user_id);
                    $rombong->statusInfo = $statusInfo;
                }
            }
        }

        // Ambil daftar lapak yang SUDAH disetujui untuk user ini
        $approvedLapakIds = WaitingList::where('user_id',$currentUserId)
            ->where('status', 'disetujui')
            ->pluck('lapak_id')
            ->toArray();

        // Ambil rombong user
        $userRombong = Rombong::where('user_id', $currentUserId)->first();

        // Apakah pernah mengajukan anggota
        $userHasAnggota = WaitingList::where('user_id', $currentUserId)->exists();

        // Panggil KehadiranController untuk data kehadiran
        $kehadiranController = new \App\Http\Controllers\User\KehadiranController();
        $kehadiranData = $kehadiranController->getDashboardData($currentUserId);

        // Extract individual variables untuk backward compatibility
        $kehadiranHariIni = $kehadiranData['kehadiranHariIni'] ?? null;
        $sudahKonfirmasiHariIni = $kehadiranData['sudahKonfirmasiHariIni'] ?? false;
        $statusKonfirmasi = $kehadiranData['statusKonfirmasi'] ?? [];
        $isLewatJam12 = $kehadiranData['isLewatJam12'] ?? false;
        $showBatasWaktu = $kehadiranData['showBatasWaktu'] ?? false;
        $batasJamUrutan1 = $kehadiranData['batasJamUrutan1'] ?? 12;
        $buttonKonfirmasiAktif = $kehadiranData['buttonKonfirmasiAktif'] ?? false;
        $buttonAnggotaAktif = $kehadiranData['buttonAnggotaAktif'] ?? false;
        $historyKehadiran = $kehadiranData['historyKehadiran'] ?? collect();
        $rombongAktifSekarang = $kehadiranData['rombongAktifSekarang'] ?? null;
        $konfirmasiInfo = $kehadiranData['konfirmasiInfo'] ?? [];

        // Pastikan data tidak null untuk mencegah error di view
        if ($sudahKonfirmasiHariIni && !$kehadiranHariIni) {
            // Jika sudah konfirmasi tapi kehadiranHariIni null, ambil ulang dari database
            $kehadiranHariIni = \App\Models\kehadiran::where('user_id', $currentUserId)
                ->whereDate('tanggal', now()->toDateString())
                ->first();
        }

        return view('user.dashboard', compact(
            'lapaks', 
            'approvedLapakIds',
            'totalTetap',
            'totalSementara',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'totalHutangIuran',
            'hutangPerUser',
            'userRombong',
            'userHasAnggota',
            'kehadiranHariIni',
            'sudahKonfirmasiHariIni',
            'statusKonfirmasi',
            'isLewatJam12',
            'showBatasWaktu',
            'batasJamUrutan1',
            'buttonKonfirmasiAktif',
            'buttonAnggotaAktif',
            'historyKehadiran',
            'rombongAktifSekarang',
            'konfirmasiInfo',
            'keuangans',
            'tanggalAktif' // ✅ TAMBAHAN: Tanggal aktif untuk kehadiran (reset jam 8:29)
            , 'totalProdukSaya',
            'produkAktif',
            'produkStokMenipis',
            'produkStokHabis',
            'totalPesananMasuk',
            'pesananPending',
            'pesananDiproses',
            'pesananSelesai',
            'totalItemTerjualHariIni',
            'omzetHariIni',
            'produkTerlaris'
        ));
    }

    // METHOD: Hitung total hutang iuran user
    private function hitungTotalHutangIuran($userId)
    {
        try {
            $cacheKey = 'iuran.hutang.user.' . $userId;
            return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($userId) {
            // Ambil user dan tanggal daftar
                $user = \App\Models\User::find($userId);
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
