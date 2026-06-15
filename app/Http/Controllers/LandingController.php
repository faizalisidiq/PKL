<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kehadiran;
use App\Models\Lapak;
use App\Models\OrderItem;
use App\Models\Rombong;
use App\Models\Produk;
use Carbon\Carbon;

class LandingController extends Controller
{
    // Konstanta untuk reset status (sama dengan KehadiranController)
    const JAM_RESET_STATUS = 8; // Jam 8 pagi
    const MENIT_RESET_STATUS = 29; // Menit ke-29
    
    /**
     * Fungsi untuk mendapatkan tanggal aktif kehadiran dengan reset jam 8:29 AM
     */
    private function getTanggalAktifKehadiran($now)
    {
        $jamReset = self::JAM_RESET_STATUS;
        $menitReset = self::MENIT_RESET_STATUS;
        
        // Jika sekarang belum jam 8:29, maka masih periode kemarin
        if ($now->hour < $jamReset || ($now->hour == $jamReset && $now->minute < $menitReset)) {
            return $now->copy()->subDay()->startOfDay(); // Kemarin jam 00:00
        }
        
        // Jika sudah jam 8:29 atau lewat, baru periode hari ini
        return $now->copy()->startOfDay(); // Hari ini jam 00:00
    }

    /**
     * Tampilkan landing page dengan tata letak lapak
     */
    public function index()
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);
        $produkPopuler = collect();
        
        // Ambil semua lapak dengan rombong yang sudah diurutkan
        $lapaks = Lapak::with(['rombongs' => function($query) {
            $query->orderBy('rombong_id', 'asc')
                  ->with(['user:user_id,name', 'user.produks']); // Include produks
        }])->get();
        $lapakNamaMap = $lapaks->pluck('nama_lapak', 'lapak_id')->toArray();
        $totalLapaks = max($lapaks->count(), 1);

        // PERBAIKAN KOORDINAT (Disetel agar pas dengan garis biru)
        $startX = 6;   // Posisi X awal di kiri (mendekati ujung)
        $endX = 90;    // Posisi X akhir di kanan (sedikit margin agar marker terakhir tidak terpotong)
        $startY = 68;  // Posisi Y awal di kiri (Makin besar = makin ke bawah. Diubah dari 57 ke 82 agar turun ke aspal)
        $endY = 38;    // Posisi Y akhir di kanan (Disesuaikan sedikit agar pas dengan ujung garis biru di kejauhan)

        // Sudut garis (derajat) untuk rotasi marker agar sejajar trotoar
        $angleDeg = rad2deg(atan2($endY - $startY, $endX - $startX));

        // Proses data setiap lapak
        $lapakData = [];
        foreach ($lapaks as $index => $lapak) {
            $rombongs = [];
            $statusLapak = 'kosong'; // kosong atau terisi
            
            foreach ($lapak->rombongs as $rombong) {
                $kehadiran = null;
                $statusAnggota = 'tidak_aktif';
                $statusLabel = 'TIDAK AKTIF';
                
                if ($rombong->user_id) {
                    $statusKonfirmasi = $this->resolveStatusKonfirmasiUntukLanding($rombong, $today, $now);
                    $kehadiran = $statusKonfirmasi['kehadiran'] ?? null;

                    $statusMap = [
                        'sudah_masuk' => ['key' => 'masuk', 'label' => 'MASUK'],
                        'sudah_libur' => ['key' => 'libur', 'label' => 'LIBUR'],
                        'konfirmasi_sekarang' => ['key' => 'menunggu', 'label' => 'GILIRAN'],
                        'menunggu_giliran' => ['key' => 'menunggu', 'label' => 'MENUNGGU'],
                        'sudah_ada_yang_masuk' => ['key' => 'nonaktif', 'label' => 'TIDAK AKTIF'],
                    ];

                    $mappedStatus = $statusMap[$statusKonfirmasi['status'] ?? ''] ?? ['key' => 'tidak_aktif', 'label' => 'TIDAK AKTIF'];
                    $statusAnggota = $mappedStatus['key'];
                    $statusLabel = $mappedStatus['label'];

                }
                
                // Format foto rombong - gunakan path yang sama dengan dashboard
                $fotoRombong = $rombong->foto_rombong
                    ? $rombong->foto_rombong  // Kirim path mentah, akan diformat di view
                    : null;
                
                $rombongs[] = [
                    'rombong_id' => $rombong->rombong_id,
                    'nama' => $rombong->user ? $rombong->user->name : 'Slot Kosong',
                    'nama_jualan' => $rombong->nama_jualan ?? '-',
                    'jenis' => $rombong->jenis ?? '-',
                    'user_status' => $rombong->user->status ?? null,
                    'status' => $statusAnggota,
                    'status_label' => $statusLabel,
                    'waktu_konfirmasi' => $kehadiran ? $kehadiran->waktu_konfirmasi : null,
                    'foto' => $fotoRombong,
                    'lapak_asli_id' => $rombong->lapak_asli_id ?? null,
                    'lapak_saat_ini' => $lapak->nama_lapak,
                    'lapak_asli_nama' => $rombong->lapak_asli_id ? ($lapakNamaMap[$rombong->lapak_asli_id] ?? null) : null,
                    'total_masuk' => $rombong->user ? 
                        \App\Models\kehadiran::where('user_id', $rombong->user_id)->where('status', 'masuk')->count() : 0,
                    'total_libur' => $rombong->user ? 
                        \App\Models\kehadiran::where('user_id', $rombong->user_id)->where('status', 'libur')->count() : 0,
                    'user_id' => $rombong->user_id,
                    'produks' => $rombong->user ? $rombong->user->produks->toArray() : [] // Include produk
                ];

                if ($rombong->user && $rombong->user->produks->isNotEmpty()) {
                    foreach ($rombong->user->produks as $produk) {
                        $produkPopuler->push([
                            'produk_id' => $produk->produk_id,
                            'nama_produk' => $produk->nama_produk,
                            'harga' => $produk->harga,
                            'foto_url' => $produk->foto_url,
                            'deskripsi' => $produk->deskripsi,
                            'rombong_id' => $rombong->rombong_id,
                            'nama_toko' => $rombong->nama_jualan ?? ($rombong->user->name ?? '-'),
                            'nama_pedagang' => $rombong->user->name ?? '-',
                            'status' => $statusAnggota,
                            'created_at' => $produk->created_at,
                        ]);
                    }
                }
            }
            
            // 🔧 PERBAIKAN: Lapak terisi = ada rombong/anggota (tidak peduli kehadiran hari ini)
            if ($lapak->rombongs->isEmpty()) {
                $statusLapak = 'kosong';
            } else {
                $statusLapak = 'terisi'; // Ada anggota = terisi
            }
            
            // rasio posisi di sepanjang garis (0..1)
            $ratio = $totalLapaks > 1 ? ($index / ($totalLapaks - 1)) : 0;

            $lapakData[] = [
                'lapak_id' => $lapak->lapak_id,
                'nama_lapak' => $lapak->nama_lapak,
                'posisi_lapak' => $lapak->posisi_lapak,
                'lokasi' => $lapak->posisi_lapak ?? '-',
                'status' => $statusLapak,
                'jumlah_anggota' => $lapak->rombongs->count(),
                'rombongs' => $rombongs,
                // ✅ PERUBAHAN MAP: Posisi X dan Y mengikuti garis perspektif jalan yang baru
                'map_x' => $totalLapaks > 1
                    ? round($startX + ($ratio * ($endX - $startX)), 2)
                    : 50,
                'map_y' => $totalLapaks > 1
                    ? round($startY + ($ratio * ($endY - $startY)), 2)
                    : 50,
                // sudut rotasi (derajat) untuk marker
                'map_angle' => round($angleDeg ?? 0, 2),
                // ✅ TAMBAHAN INFO KAPASITAS - HARDCODE
                'kapasitas_max' => 3,
                'sisa_kuota' => max(0, 3 - $lapak->rombongs->where('jenis', 'tetap')->count() - \App\Models\WaitingList::where('lapak_id', $lapak->lapak_id)->where('status', 'pending')->count())
            ];
        }

        $produkPopuler = OrderItem::query()
            ->join('orders', 'orders.order_id', '=', 'order_items.order_id')
            ->leftJoin('produks', 'produks.produk_id', '=', 'order_items.produk_id')
            ->leftJoin('users', 'users.user_id', '=', 'produks.user_id')
            ->leftJoin('rombongs', 'rombongs.user_id', '=', 'produks.user_id')
            ->where('orders.status', '!=', 'dibatalkan')
            ->selectRaw('order_items.produk_id, COALESCE(MAX(order_items.nama_produk), MAX(produks.nama_produk), "Produk") as nama_produk, COALESCE(MAX(order_items.harga_satuan), MAX(produks.harga), 0) as harga, COALESCE(MAX(produks.foto_produk), "") as foto_produk, COALESCE(MAX(rombongs.nama_jualan), MAX(users.name), "Toko") as nama_toko, COALESCE(MAX(produks.deskripsi), "") as deskripsi, SUM(order_items.jumlah) as total_terjual, COUNT(DISTINCT orders.order_id) as total_pesanan')
            ->groupBy('order_items.produk_id')
            ->orderByDesc('total_terjual')
            ->orderByDesc('total_pesanan')
            ->limit(6)
            ->get()
            ->map(function ($produk) {
                $fotoProduk = $produk->foto_produk ?? null;

                if ($fotoProduk) {
                    $fotoUrl = file_exists(public_path($fotoProduk))
                        ? asset($fotoProduk)
                        : asset('storage/' . $fotoProduk);
                } else {
                    // fallback to existing logo so browser doesn't show broken image
                    $fotoUrl = asset('img/logo2.png');
                }

                return [
                    'produk_id' => $produk->produk_id,
                    'nama_produk' => $produk->nama_produk,
                    'harga' => $produk->harga,
                    'foto_url' => $fotoUrl,
                    'deskripsi' => $produk->deskripsi,
                    'total_terjual' => (int) $produk->total_terjual,
                    'total_pesanan' => (int) $produk->total_pesanan,
                    'nama_toko' => $produk->nama_toko,
                ];
            });

        if ($produkPopuler->isEmpty()) {
            $produkPopuler = Produk::with(['user.rombong'])
                ->where('is_available', true)
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
                ->map(function ($produk) {
                    return [
                        'produk_id' => $produk->produk_id,
                        'nama_produk' => $produk->nama_produk,
                        'harga' => $produk->harga,
                        'foto_url' => $produk->foto_url,
                        'deskripsi' => $produk->deskripsi,
                        'total_terjual' => 0,
                        'total_pesanan' => 0,
                        'nama_toko' => $produk->nama_pedagang,
                    ];
                })
                ->values();
        }
        
        // Urutkan lapak: Hanya Space yang diurutkan berdasarkan nomor, sisanya tetap di posisi asli
        usort($lapakData, function($a, $b) {
            $namaA = $a['nama_lapak'];
            $namaB = $b['nama_lapak'];
            
            // Cek apakah nama mengandung pattern "Space #XX" atau "Space XX" (case insensitive)
            preg_match('/^space\s*#?(\d+)$/i', $namaA, $matchA);
            preg_match('/^space\s*#?(\d+)$/i', $namaB, $matchB);
            
            $isSpaceA = !empty($matchA);
            $isSpaceB = !empty($matchB);
            
            // Jika keduanya adalah Space, urutkan berdasarkan nomor
            if ($isSpaceA && $isSpaceB) {
                $numA = (int)$matchA[1];
                $numB = (int)$matchB[1];
                return $numA - $numB;
            }
            
            // Jika salah satu atau keduanya bukan Space, pertahankan urutan asli (return 0)
            // Atau bisa tetap pakai urutan database dengan return 0
            return 0;
        });

        // Hitung lapak kosong hanya untuk Space dengan angka
        $lapakKosong = collect($lapakData)->filter(function($lapak) {
            // Cek apakah nama lapak adalah "Space [angka]"
            $isSpaceWithNumber = preg_match('/^space\s*#?(\d+)$/i', $lapak['nama_lapak']);
            return $isSpaceWithNumber && $lapak['status'] === 'kosong';
        })->count();
        
        return view('landing.index', [
            'lapaks' => $lapakData,
            'totalLapak' => $lapaks->count(),
            'lapakTerisi' => collect($lapakData)->where('status', 'terisi')->count(),
            'lapakKosong' => $lapakKosong,
            'produkPopuler' => $produkPopuler,
        ]);
    }

    /**
     * Resolver status kehadiran untuk landing page tanpa side effect.
     * Meniru logika dashboard user, tetapi tidak auto-create libur dan tidak kirim WA.
     */
    private function resolveStatusKonfirmasiUntukLanding($rombong, Carbon $today, Carbon $now): array
    {
        $kehadiranHariIni = Kehadiran::where('user_id', $rombong->user_id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($kehadiranHariIni) {
            return [
                'status' => $kehadiranHariIni->status === 'masuk' ? 'sudah_masuk' : 'sudah_libur',
                'bisa_konfirmasi' => false,
                'pesan' => 'Anda sudah konfirmasi ' . $kehadiranHariIni->status . ' hari ini.',
                'kehadiran' => $kehadiranHariIni,
            ];
        }

        if (!$rombong) {
            return [
                'status' => 'belum_punya_rombong',
                'bisa_konfirmasi' => false,
                'pesan' => 'Lengkapi profil terlebih dahulu (daftar rombong).',
                'kehadiran' => null,
            ];
        }

        if (!$rombong->lapak_id) {
            return [
                'status' => 'belum_di_lapak',
                'bisa_konfirmasi' => false,
                'pesan' => 'Rombong Anda belum ditempatkan di lapak.',
                'kehadiran' => null,
            ];
        }

        if ($rombong->jenis === 'sementara' && $this->isAnggotaSementaraBaruUntukLanding($rombong, $today)) {
            $adaYangMasukDiLapak = Kehadiran::whereIn('user_id', Rombong::where('lapak_id', $rombong->lapak_id)->pluck('user_id'))
                ->whereDate('tanggal', $today)
                ->where('status', 'masuk')
                ->exists();

            if (!$adaYangMasukDiLapak) {
                return [
                    'status' => 'konfirmasi_sekarang',
                    'bisa_konfirmasi' => true,
                    'pesan' => 'Anggota sementara baru - menunggu konfirmasi sekarang.',
                    'kehadiran' => null,
                ];
            }

            return [
                'status' => 'sudah_ada_yang_masuk',
                'bisa_konfirmasi' => false,
                'pesan' => 'Maaf, sudah ada yang masuk di lapak ini.',
                'kehadiran' => null,
            ];
        }

        $allRombongsInLapak = Rombong::where('lapak_id', $rombong->lapak_id)
            ->orderBy('rombong_id', 'asc')
            ->get();

        $userPosition = 0;
        foreach ($allRombongsInLapak as $index => $item) {
            if ($item->user_id == $rombong->user_id) {
                $userPosition = $index + 1;
                break;
            }
        }

        if ($userPosition === 0) {
            return [
                'status' => 'internal_error',
                'bisa_konfirmasi' => false,
                'pesan' => 'Terjadi kesalahan internal: Posisi rombong tidak ditemukan.',
                'kehadiran' => null,
            ];
        }

        $adaYangMasukDiLapak = Kehadiran::whereIn('user_id', $allRombongsInLapak->pluck('user_id'))
            ->whereDate('tanggal', $today)
            ->where('status', 'masuk')
            ->exists();

        if ($adaYangMasukDiLapak) {
            return [
                'status' => 'sudah_ada_yang_masuk',
                'bisa_konfirmasi' => false,
                'pesan' => 'Maaf, sudah ada yang masuk di lapak ini.',
                'kehadiran' => null,
            ];
        }

        if ($userPosition === 1) {
            if ($now->hour >= \App\Http\Controllers\User\KehadiranController::BATAS_JAM_URUTAN_1) {
                return [
                    'status' => 'sudah_libur',
                    'bisa_konfirmasi' => false,
                    'pesan' => 'Otomatis libur karena melewati batas waktu (jam ' . \App\Http\Controllers\User\KehadiranController::BATAS_JAM_URUTAN_1 . ':00).',
                    'kehadiran' => null,
                ];
            }

            return [
                'status' => 'konfirmasi_sekarang',
                'bisa_konfirmasi' => true,
                'pesan' => 'Menunggu konfirmasi urutan pertama.',
                'kehadiran' => null,
            ];
        }

        $rombongSebelumnya = $allRombongsInLapak[$userPosition - 2] ?? null;
        if (!$rombongSebelumnya) {
            return [
                'status' => 'internal_error',
                'bisa_konfirmasi' => false,
                'pesan' => 'Terjadi kesalahan internal: Rombong sebelumnya tidak ditemukan.',
                'kehadiran' => null,
            ];
        }

        $kehadiranSebelumnya = Kehadiran::where('user_id', $rombongSebelumnya->user_id)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$kehadiranSebelumnya || $kehadiranSebelumnya->status !== 'libur') {
            return [
                'status' => 'menunggu_giliran',
                'bisa_konfirmasi' => false,
                'pesan' => 'Menunggu urutan sebelumnya konfirmasi libur.',
                'kehadiran' => null,
            ];
        }

        $waktuLiburSebelumnya = Carbon::parse($kehadiranSebelumnya->waktu_konfirmasi);
        $batasWaktu = $waktuLiburSebelumnya->copy()->addMinutes(30);

        if ($now->gt($batasWaktu)) {
            return [
                'status' => 'sudah_libur',
                'bisa_konfirmasi' => false,
                'pesan' => 'Otomatis libur karena melewati window waktu (giliran: ' . $waktuLiburSebelumnya->format('H:i') . ' - ' . $batasWaktu->format('H:i') . ').',
                'kehadiran' => null,
            ];
        }

        return [
            'status' => 'konfirmasi_sekarang',
            'bisa_konfirmasi' => true,
            'pesan' => 'Giliran Anda! Waktu tersisa sampai: ' . $batasWaktu->format('H:i') . ' (dimulai: ' . $waktuLiburSebelumnya->format('H:i') . ').',
            'kehadiran' => null,
        ];
    }

    private function isAnggotaSementaraBaruUntukLanding($userRombong, Carbon $today): bool
    {
        if (!$userRombong || !$userRombong->created_at || !$userRombong->updated_at) {
            return false;
        }

        return Carbon::parse($userRombong->created_at)->isSameDay($today)
            || Carbon::parse($userRombong->updated_at)->isSameDay($today);
    }
}


