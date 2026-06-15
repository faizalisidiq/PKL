<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\kehadiran;
use App\Models\User;
use App\Models\rombong;
use App\Models\Lapak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\KehadiranToken;

class KehadiranController extends Controller
{
    // Konstanta waktu untuk konfirmasi
    const BATAS_JAM_URUTAN_1 = 19; // Urutan 1 bisa konfirmasi sampai jam 11:00
    const WINDOW_MENIT_KONFIRMASI = 30; // Urutan >1 punya window 30 menit
    
    //konstanta baru untuk reset status
    const JAM_RESET_STATUS = 8; // Jam 8 pagi
    const MENIT_RESET_STATUS = 29; // Menit ke-29
    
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

    public function konfirmasi(Request $request)
    {
        $userId = Auth::id();
        $status = strtolower(trim($request->input('status')));
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);

        // Validasi status
        if (!in_array($status, ['masuk', 'libur'])) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak valid. Hanya boleh: masuk atau libur.'
            ], 422);
        }

        // Cek status konfirmasi menggunakan fungsi utama
        $statusKonfirmasi = $this->getStatusKonfirmasi($userId);

        if (!$statusKonfirmasi['bisa_konfirmasi']) {
            return response()->json([
                'success' => false,
                'message' => $statusKonfirmasi['pesan']
            ], 422);
        }

        try {
            // Gunakan cache lock untuk mencegah race condition
            // Lock harus unik per user dan per hari
            $lock = Cache::lock('kehadiran_konfirmasi_' . $userId . '_' . $today->format('Y-m-d'), 10);

            if ($lock->get()) {
                $kehadiran = DB::transaction(function () use ($userId, $today, $status) {
                    // Double check dalam transaksi untuk memastikan belum ada konfirmasi
                    $existingKehadiran = kehadiran::where('user_id', $userId)
                        ->whereDate('tanggal', $today)
                        ->first();

                    if ($existingKehadiran) {
                        throw new \Exception('Anda sudah melakukan konfirmasi hari ini.');
                    }

                    return kehadiran::create([
                        'user_id' => $userId,
                        'tanggal' => $today,
                        'status' => $status,
                        'waktu_konfirmasi' => Carbon::now()
                    ]);
                });

                // Clear cache terkait kehadiran user ini
                $this->clearKehadiranCache($userId, $today);

                $lock->release();

                // // Kirim WA di background (jika perlu)
                // if (app()->environment('production')) {
                //     dispatch(function () use ($userId, $status) {
                //         \App\Services\NotifikasiKehadiran::kirimNotifikasiSetelahKonfirmasi($userId, $status);
                //     })->afterResponse();
                // }
                // Kirim WA di background
                dispatch(function () use ($userId, $status) {
                    \App\Services\NotifikasiKehadiran::kirimNotifikasiSetelahKonfirmasi($userId, $status);
                })->afterResponse();

                return redirect()->back()->with('success', "Kehadiran berhasil dikonfirmasi sebagai {$status}");
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Sistem sedang memproses, silakan coba lagi sebentar.'
                ], 429); // Too Many Requests
            }
        } catch (\Exception $e) {
            Log::error('Error konfirmasi kehadiran: ' . $e->getMessage(), ['user_id' => $userId, 'status' => $status]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fungsi utama untuk menentukan status konfirmasi user
     * Mengatur logika urutan dan waktu konfirmasi yang konsisten
     */
    public function getStatusKonfirmasi($userId)
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);

        // Mengambil data rombong user sekali saja untuk efisiensi
        $userRombong = rombong::where('user_id', $userId)
            ->with('lapak') // Load lapak juga jika diperlukan nanti
            ->first();

        // 1. Cek apakah user sudah konfirmasi hari ini (termasuk auto-libur)
        $kehadiranHariIni = kehadiran::where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->first();

        // Jika sudah ada konfirmasi, langsung kembalikan statusnya
        if ($kehadiranHariIni) {
            return [
                'status' => $kehadiranHariIni->status === 'masuk' ? 'sudah_masuk' : 'sudah_libur',
                'bisa_konfirmasi' => false,
                'pesan' => 'Anda sudah konfirmasi ' . $kehadiranHariIni->status . ' hari ini.',
                'kehadiran' => $kehadiranHariIni
            ];
        }

        // 2. User belum punya rombong sama sekali
        if (!$userRombong) {
            return [
                'status' => 'belum_punya_rombong',
                'bisa_konfirmasi' => false,
                'pesan' => 'Lengkapi profil terlebih dahulu (daftar rombong).',
                'kehadiran' => null
            ];
        }

        // 3. User punya rombong, tapi belum diassign ke lapak
        if (!$userRombong->lapak_id) {
            return [
                'status' => 'belum_di_lapak',
                'bisa_konfirmasi' => false,
                'pesan' => 'Rombong Anda belum ditempatkan di lapak.',
                'kehadiran' => null
            ];
        }

        // 4. PRIORITAS TERTINGGI: Anggota SEMENTARA yang baru di-acc hari ini
        if ($userRombong->jenis === 'sementara' && $this->isAnggotaSementaraBaru($userRombong)) {
            // Cek apakah sudah ada yang masuk di lapak ini (rombong lain)
            $adaYangMasukDiLapak = $this->cekAdaYangMasukDiLapak($userRombong->lapak_id);

            if (!$adaYangMasukDiLapak) {
                // Anggota sementara baru dan lapak kosong, bisa langsung konfirmasi
                return [
                    'status' => 'konfirmasi_sekarang',
                    'bisa_konfirmasi' => true,
                    'pesan' => '🆕 Anggota Sementara Baru - Konfirmasi sekarang untuk merebut lapak ini! (Bebas batas waktu)',
                    'kehadiran' => null
                ];
            } else {
                return [
                    'status' => 'sudah_ada_yang_masuk',
                    'bisa_konfirmasi' => false,
                    'pesan' => 'Maaf, sudah ada yang masuk di lapak ini.',
                    'kehadiran' => null
                ];
            }
        }

        // 5. Logika umum untuk anggota tetap dan anggota sementara (non-baru)
        // Ambil semua rombong di lapak yang sama, diurutkan berdasarkan rombong_id
        $allRombongsInLapak = rombong::where('lapak_id', $userRombong->lapak_id)
            ->orderBy('rombong_id', 'asc')
            ->get();

        // Cari posisi user dalam lapak
        $userPosition = 0;
        foreach ($allRombongsInLapak as $index => $rombong) {
            if ($rombong->user_id == $userId) {
                $userPosition = $index + 1; // Urutan dimulai dari 1
                break;
            }
        }

        if ($userPosition == 0) {
            // Seharusnya tidak terjadi karena sudah di-cek `$userRombong->lapak_id`
            return [
                'status' => 'internal_error',
                'bisa_konfirmasi' => false,
                'pesan' => 'Terjadi kesalahan internal: Posisi rombong tidak ditemukan.',
                'kehadiran' => null
            ];
        }

        // Cek apakah ada yang sudah masuk di lapak ini (rombong lain)
        // Ini adalah prioritas tinggi karena jika ada yang sudah masuk, lapak "terisi"
        $adaYangMasukDiLapak = $this->cekAdaYangMasukDiLapak($userRombong->lapak_id);
        if ($adaYangMasukDiLapak) {
            return [
                'status' => 'sudah_ada_yang_masuk',
                'bisa_konfirmasi' => false,
                'pesan' => 'Maaf, sudah ada yang masuk di lapak ini.',
                'kehadiran' => null
            ];
        }

        // Logika berdasarkan urutan posisi
        if ($userPosition == 1) {
            return $this->getStatusUrutanPertama($userId, $now);
        } else {
            return $this->getStatusUrutanLanjutan($userId, $userPosition, $allRombongsInLapak, $now, $today);
        }
    }

    /**
     * Logika untuk urutan pertama (urutan 1)
     */
    private function getStatusUrutanPertama($userId, $now)
    {
        $today = $this->getTanggalAktifKehadiran($now);
        
        // Format hari Indonesia
        $hariIndo = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        // Format bulan Indonesia
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // Hari ini dan besok
        $todayCarbon = Carbon::parse($today);
        $besok = $todayCarbon->copy()->addDay();

        // Format tanggal
        $formatToday = $hariIndo[$todayCarbon->format('l')] . ", " . $todayCarbon->day . " " . $bulanIndo[(int)$todayCarbon->month] . " " . $todayCarbon->year;
        $formatBesok = $hariIndo[$besok->format('l')] . ", " . $besok->day . " " . $bulanIndo[(int)$besok->month] . " " . $besok->year;

        // Jika lewat batas waktu urutan 1
        if ($now->hour >= self::BATAS_JAM_URUTAN_1) {

            // Auto create libur
            $this->autoCreateLibur(
                $userId,
                'Otomatis libur - melewati batas waktu urutan 1 (jam ' . self::BATAS_JAM_URUTAN_1 . ':00)'
            );

            return [
                'status' => 'sudah_libur',
                'bisa_konfirmasi' => false,
                'pesan' => 'Otomatis libur karena melewati batas waktu (jam ' . self::BATAS_JAM_URUTAN_1 . ':00).',
                'kehadiran' => kehadiran::where('user_id', $userId)
                    ->whereDate('tanggal', $today)
                    ->first()
            ];
        }

        // Pesan jika masih bisa konfirmasi
        $pesan = "KONFIRMASI KEHADIRAN UNTUK JUALAN BESOK PAGI (" 
            . $formatBesok . " pukul 05.00-09.00 WIB).

Yuk Absensi Sekarang ! ♥
Batas konfirmasi hari ini :" . $formatToday . " pukul " . self::BATAS_JAM_URUTAN_1 . ".00 WIB.";

        return [
            'status' => 'konfirmasi_sekarang',
            'bisa_konfirmasi' => true,
            'pesan' => $pesan,
            'kehadiran' => null
        ];
    }

    /**
     * Logika untuk urutan lanjutan (urutan > 1)
     */
    private function getStatusUrutanLanjutan($userId, $userPosition, $allRombongsInLapak, $now, $today)
    {
        // Cek urutan sebelumnya berdasarkan posisi dalam array
        $rombongSebelumnya = $allRombongsInLapak[$userPosition - 2]; // Array index dimulai dari 0
        $userIdSebelumnya = $rombongSebelumnya->user_id;

        $kehadiranSebelumnya = kehadiran::where('user_id', $userIdSebelumnya)
            ->whereDate('tanggal', $today)
            ->first();

        // Jika urutan sebelumnya belum konfirmasi atau bukan libur, masih menunggu giliran
        if (!$kehadiranSebelumnya || $kehadiranSebelumnya->status !== 'libur') {
            return [
                'status' => 'menunggu_giliran',
                'bisa_konfirmasi' => false,
                'pesan' => 'Menunggu urutan sebelumnya konfirmasi libur.',
                'kehadiran' => null
            ];
        }

        // Urutan sebelumnya sudah libur, sekarang gilirannya
        $waktuLiburSebelumnya = Carbon::parse($kehadiranSebelumnya->waktu_konfirmasi);
        $batasWaktu = $waktuLiburSebelumnya->copy()->addMinutes(self::WINDOW_MENIT_KONFIRMASI);

        // Jika sekarang sudah lewat batas waktu, otomatis libur
        if ($now->gt($batasWaktu)) {
            $this->autoCreateLibur(
                $userId,
                "Otomatis libur - melewati window 30 menit (giliran: {$waktuLiburSebelumnya->format('H:i')} - {$batasWaktu->format('H:i')})"
            );

            return [
                'status' => 'sudah_libur',
                'bisa_konfirmasi' => false,
                'pesan' => "Otomatis libur karena melewati window waktu (giliran: {$waktuLiburSebelumnya->format('H:i')} - {$batasWaktu->format('H:i')}).",
                'kehadiran' => kehadiran::where('user_id', $userId)->whereDate('tanggal', $today)->first()
            ];
        }

        // Masih dalam window waktu, bisa konfirmasi
        return [
            'status' => 'konfirmasi_sekarang',
            'bisa_konfirmasi' => true,
            'pesan' => "Giliran Anda! Waktu tersisa sampai: {$batasWaktu->format('H:i')} (dimulai: {$waktuLiburSebelumnya->format('H:i')}).",
            'kehadiran' => null
        ];
    }

    /**
     * Cek apakah ada yang sudah masuk di lapak ini hari ini
     */
    private function cekAdaYangMasukDiLapak($lapakId)
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);
        $rombongsInLapakUserIds = rombong::where('lapak_id', $lapakId)->pluck('user_id');

        return kehadiran::whereIn('user_id', $rombongsInLapakUserIds)
            ->whereDate('tanggal', $today)
            ->where('status', 'masuk')
            ->exists();
    }

    /**
     * Auto create/update record libur dengan keterangan
     */
    private function autoCreateLibur($userId, $keterangan)
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);

        // Gunakan updateOrCreate untuk mencegah duplikasi jika cron job berjalan berkali-kali
        kehadiran::updateOrCreate(
            [
                'user_id' => $userId,
                'tanggal' => $today,
            ],
            [
                'status' => 'libur',
                'waktu_konfirmasi' => $now,
                'keterangan' => $keterangan
            ]
        );
        // Clear cache setelah auto-libur agar dashboard segera update
        $this->clearKehadiranCache($userId, $today);
        
        // 🔔 KIRIM NOTIFIKASI WA ke user yang di-auto-libur
        try {
            $user = User::find($userId);
            if ($user) {
                $phone = $user->no_telp ?? $user->whatsapp ?? $user->phone ?? null;
                if ($phone) {
                    $userRombong = rombong::where('user_id', $userId)->first();
                    $lapakNama = $userRombong && $userRombong->lapak ? $userRombong->lapak->nama_lapak : 'Lapak Anda';
                    
                    $pesan = "🏪 *Notifikasi Kehadiran*\n\n";
                    $pesan .= "Halo {$user->name},\n\n";
                    $pesan .= "⏰ Anda telah melewati batas waktu konfirmasi.\n";
                    $pesan .= "📍 *Lapak:* {$lapakNama}\n";
                    $pesan .= "📅 *Tanggal:* " . $today->format('d/m/Y') . "\n";
                    $pesan .= "📋 *Status:* Otomatis LIBUR\n\n";
                    $pesan .= "💡 *Alasan:* {$keterangan}\n\n";
                    $pesan .= "Terima kasih atas perhatiannya.";
                    
                    \App\Services\NotifikasiKehadiran::kirimWAMessage($phone, $pesan);
                    
                    Log::info("WA auto-libur notification sent to {$user->name}", [
                        'user_id' => $userId,
                        'keterangan' => $keterangan
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error("Error sending auto-libur WA notification: " . $e->getMessage(), [
                'user_id' => $userId
            ]);
        }
    }

    public function getStatusKehadiran()
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);
        // Gunakan kunci cache yang lebih spesifik untuk setiap user, bukan global untuk seluruh kehadiran
        $cacheKey = 'kehadiran_status_all_lapaks_' . $today->format('Y-m-d');

        // Cache untuk seluruh data kehadiran lapak, durasi bisa disesuaikan
        $kehadirans = Cache::remember($cacheKey, 30, function () use ($today) {
            // Ambil semua rombong dengan lapak dan user
            $rombongs = rombong::with(['user:user_id,name', 'lapak:lapak_id,nama_lapak'])->get();

            $results = [];
            foreach ($rombongs as $rombong) {
                if (!$rombong->user_id) continue;

                $kehadiran = kehadiran::where('user_id', $rombong->user_id)
                    ->whereDate('tanggal', $today)
                    ->first();

                // Dapatkan status konfirmasi yang akurat
                $statusKonfirmasi = $this->getStatusKonfirmasi($rombong->user_id);

                $results[] = [
                    'rombong_id' => $rombong->rombong_id,
                    'user_id' => $rombong->user_id,
                    'nama' => $rombong->user->name ?? 'N/A',
                    'nama_jualan' => $rombong->nama_jualan ?? '',
                    'status' => $kehadiran->status ?? ($statusKonfirmasi['status'] === 'konfirmasi_sekarang' ? 'menunggu_konfirmasi' : 'belum_konfirmasi'), // Perbaikan status default
                    'waktu_konfirmasi' => $kehadiran->waktu_konfirmasi ?? null,
                    'isPastBatasJamUrutan1' => Carbon::now()->hour >= self::BATAS_JAM_URUTAN_1,
                    'lapak_id' => $rombong->lapak_id,
                    'nama_lapak' => $rombong->lapak->nama_lapak ?? 'N/A',
                    'pesan_konfirmasi' => $statusKonfirmasi['pesan']
                ];
            }
            return $results;
        });

        return response()->json($kehadirans);
    }

    public function getDashboardData()
    {
        $userId = auth()->id();
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);

        // Gunakan cache per user untuk dashboard data
        $cacheKey = 'dashboard_data_' . $userId . '_' . $today->format('Y-m-d');
        // Cache selama 1 menit untuk data dinamis, bisa disesuaikan
        return Cache::remember($cacheKey, 60, function () use ($userId, $today, $now) {
            // Dapatkan status konfirmasi menggunakan fungsi utama
            $statusKonfirmasi = $this->getStatusKonfirmasi($userId);

            // Tentukan apakah menampilkan pesan "batas waktu absensi"
            $showBatasWaktu = $statusKonfirmasi['status'] === 'sudah_libur' &&
                            str_contains($statusKonfirmasi['pesan'], 'Otomatis libur');

            // Get attendance data and button states
            $data = [
                'kehadiranHariIni' => $statusKonfirmasi['kehadiran'],
                'sudahKonfirmasiHariIni' => $statusKonfirmasi['kehadiran'] !== null,
                'statusKonfirmasi' => $statusKonfirmasi,
                'buttonKonfirmasiAktif' => $this->isButtonKonfirmasiAktif($userId),
                'buttonAnggotaAktif' => $this->isButtonAnggotaAktif($userId),
                'isLewatBatasJamUrutan1' => $now->hour >= self::BATAS_JAM_URUTAN_1, // Gunakan konstanta yang benar
                'showBatasWaktu' => $showBatasWaktu,
                'batasJamUrutan1' => self::BATAS_JAM_URUTAN_1,
                'historyKehadiran' => kehadiran::where('user_id', $userId)
                    ->orderBy('tanggal', 'desc')
                    ->take(7)
                    ->get(),
                'rombongAktifSekarang' => $this->getRombongAktifSekarang($userId)
            ];
            return $data;
        });
    }

    private function isButtonKonfirmasiAktif($userId)
    {
        $statusKonfirmasi = $this->getStatusKonfirmasi($userId);

        // Tombol konfirmasi aktif hanya jika status adalah 'konfirmasi_sekarang'
        return $statusKonfirmasi['bisa_konfirmasi'] &&
               $statusKonfirmasi['status'] === 'konfirmasi_sekarang';
    }

    /**
     * Menentukan apakah tombol pengajuan anggota aktif
     * LOGIKA:
     * 1. User belum konfirmasi MASUK/LIBUR hari ini.
     * 2. User punya rombong.
     * 3. Jika user anggota tetap urutan 1, TIDAK BISA mengajukan lapak lain.
     * 4. Jika user sedang dalam "giliran" konfirmasi di lapaknya (baik urutan 1 maupun >1)
     *    maka dia TIDAK BISA mengajukan ke lapak lain. Ini prioritas tinggi.
     * 5. User bisa mengajukan jika belum punya lapak OR ada lapak yang semua anggotanya libur.
     */
    private function isButtonAnggotaAktif($userId)
{
    $now = Carbon::now();
    $today = $this->getTanggalAktifKehadiran($now);
    // ✅ PRIORITAS PERTAMA: Cek apakah user sudah konfirmasi hari ini (MASUK atau LIBUR)
    $kehadiranHariIni = kehadiran::where('user_id', $userId)
        ->whereDate('tanggal', $today)
        ->first();

    // Jika sudah konfirmasi (MASUK atau LIBUR), form TIDAK BOLEH muncul
    if ($kehadiranHariIni) {
        return false;
    }

    // Cek apakah user punya rombong
    $userRombong = rombong::where('user_id', $userId)->first();

    if (!$userRombong) {
        return false; // Tidak punya rombong sama sekali
    }

    // ✅ ATURAN BARU PENTING: Jika user sedang dalam giliran konfirmasi di lapaknya,
    // dia TIDAK BISA mengajukan ke lapak lain. Ini berlaku untuk anggota tetap maupun sementara.
    $statusKonfirmasi = $this->getStatusKonfirmasi($userId);
    if ($statusKonfirmasi['status'] === 'konfirmasi_sekarang') {
        return false; // Sedang ada giliran di lapak utama, tidak boleh mengajukan ke lapak lain
    }

    // ✅ ATURAN BARU: Anggota Tetap Urutan 1 tidak bisa mengajukan lapak lain
    if ($this->isAnggotaTetapUrutanPertama($userId)) {
        return false;
    }

    // ✅ PERUBAHAN BARU: Jika user sudah punya lapak, cek kondisi space:
    // - Jika space SUDAH ADA YANG MASUK, maka user bisa mengajukan ke lapak lain (karena space terisi).
    // - Jika space BELUM ADA YANG MASUK dan ADA ANGGOTA YANG BELUM KONFRIMASI, maka TIDAK BISA mengajukan (masih dalam giliran).
    if ($userRombong->lapak_id) {
        $adaYangMasukDiLapak = $this->cekAdaYangMasukDiLapak($userRombong->lapak_id);
        if ($adaYangMasukDiLapak) {
            // Space sudah terisi, user bisa mengajukan ke lapak lain
            // Lanjut ke kondisi di bawah (sistem rebutan)
        } else {
            // Space belum terisi, cek apakah ada anggota yang belum konfirmasi
            $allRombongsInLapak = rombong::where('lapak_id', $userRombong->lapak_id)->get();
            foreach ($allRombongsInLapak as $rombong) {
                $kehadiranAnggota = kehadiran::where('user_id', $rombong->user_id)
                    ->whereDate('tanggal', $today)
                    ->first();
                if (!$kehadiranAnggota) {
                    // Ada anggota yang belum konfirmasi, dan space belum terisi → tidak boleh mengajukan
                    return false;
                }
            }
            // Jika semua sudah konfirmasi tapi belum ada yang masuk (semua libur), lanjut ke kondisi rebutan
        }
    }

    // KONDISI 1: User punya rombong tapi belum di lapak (bisa mengajukan ke lapak manapun yang valid)
    if (!$userRombong->lapak_id) {
        return true;
    }

    // KONDISI 2: User sudah punya lapak, bisa mengajukan jika ada lapak lain yang semua anggotanya libur (sistem rebutan)
    return $this->hasAnyLapakWithAllMembersLibur();
}


    /**
     * Cek apakah ada lapak yang semua anggotanya libur hari ini
     * Fungsi ini memungkinkan sistem rebutan untuk lapak yang kosong
     */
    private function hasAnyLapakWithAllMembersLibur()
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);

        // Ambil semua lapak yang punya anggota
        $lapaksWithMembers = Lapak::whereHas('rombongs')->get();

        foreach ($lapaksWithMembers as $lapak) {
            if ($this->isAllRombongInLapakLibur($lapak->lapak_id)) {
                return true; // Ada minimal satu lapak yang semua anggotanya libur
            }
        }
        return false; // Tidak ada lapak yang semua anggotanya libur
    }

    /**
     * Dapatkan daftar lapak yang tersedia untuk pengajuan anggota
     * LOGIKA:
     *  - Lapak kosong (tanpa anggota) selalu tersedia untuk pengajuan oleh user baru.
     *  - Lapak dengan anggota hanya tersedia jika SEMUA anggotanya libur hari ini (untuk sistem rebutan).
     */
    public function getLapakTersediaUntukPengajuan()
    {
        $allLapaks = Lapak::with(['rombongs.user'])->get();
        $lapakTersedia = [];
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);
        $userId = Auth::id(); // Ambil user ID yang sedang login

        // Dapatkan status konfirmasi user saat ini
        $userStatusKonfirmasi = $this->getStatusKonfirmasi($userId);

        foreach ($allLapaks as $lapak) {
            $rombongsInLapak = rombong::where('lapak_id', $lapak->lapak_id)->get();
            $jumlahAnggota = $rombongsInLapak->count();

            $status = 'tidak_tersedia';
            $pesan = 'Lapak tidak tersedia';
            $bisaDiajukan = false;
            $tersediaUntukRebutan = false;

            // ATURAN PENTING: Jika user sedang dalam giliran konfirmasi di lapaknya,
            // dia TIDAK BISA melihat lapak lain sebagai 'bisa_diajukan'
            if ($userStatusKonfirmasi['status'] === 'konfirmasi_sekarang') {
                $pesan = 'Anda sedang dalam giliran konfirmasi di lapak utama Anda.';
                // Lewati lapak ini, tidak perlu di cek lebih lanjut
                $lapakTersedia[] = [
                    'lapak_id' => $lapak->lapak_id,
                    'nama_lapak' => $lapak->nama_lapak,
                    'status' => 'giliran_aktif_di_lapak_lain',
                    'pesan' => $pesan,
                    'bisa_diajukan' => false,
                    'jumlah_anggota' => $jumlahAnggota,
                    'tersedia_untuk_rebutan' => false
                ];
                continue;
            }

            if ($jumlahAnggota === 0) {
                // Lapak kosong
                $status = 'kosong';
                $pesan = 'Lapak kosong - Anda bisa mengajukan diri.';
                $bisaDiajukan = true;
            } else {
                // Lapak ada anggota, cek status kehadiran mereka
                $allLibur = true;
                $anyMasuk = false;
                $anyBelumKonfirmasi = false;

                foreach ($rombongsInLapak as $rombong) {
                    $kehadiran = kehadiran::where('user_id', $rombong->user_id)
                        ->whereDate('tanggal', $today)
                        ->first();

                    if (!$kehadiran) {
                        $anyBelumKonfirmasi = true;
                        $allLibur = false;
                        break; // Jika ada yang belum konfirmasi, tidak bisa rebutan
                    } elseif ($kehadiran->status === 'masuk') {
                        $anyMasuk = true;
                        $allLibur = false;
                        break; // Jika ada yang masuk, tidak bisa rebutan
                    }
                }

                if ($anyMasuk) {
                    $status = 'ada_yang_masuk';
                    $pesan = 'Sudah ada anggota yang masuk di lapak ini.';
                } elseif ($anyBelumKonfirmasi) {
                    $status = 'menunggu_konfirmasi';
                    $pesan = 'Masih ada anggota yang belum konfirmasi di lapak ini.';
                } elseif ($allLibur) {
                    $status = 'semua_libur';
                    $pesan = 'Semua anggota libur - Lapak tersedia untuk pengajuan (rebutan).';
                    $bisaDiajukan = true;
                    $tersediaUntukRebutan = true;
                }
            }

            $lapakTersedia[] = [
                'lapak_id' => $lapak->lapak_id,
                'nama_lapak' => $lapak->nama_lapak,
                'status' => $status,
                'pesan' => $pesan,
                'bisa_diajukan' => $bisaDiajukan,
                'jumlah_anggota' => $jumlahAnggota,
                'tersedia_untuk_rebutan' => $tersediaUntukRebutan // Menunjukkan lapak ini bisa direbut
            ];
        }

        return $lapakTersedia;
    }


    /**
     * Validasi pengajuan anggota ke lapak tertentu
     * ATURAN:
     * 1. User harus punya rombong.
     * 2. User belum konfirmasi masuk/libur hari ini. (sudah dicek di isButtonAnggotaAktif)
     * 3. Jika user sedang dalam "giliran" konfirmasi di lapaknya, dia TIDAK BISA mengajukan ke lapak lain.
     * 4. Anggota Tetap Urutan 1 TIDAK BISA mengajukan ke lapak lain. (sudah dicek di isButtonAnggotaAktif)
     * 5. Lapak tujuan harus valid:
     *      a. Jika user BELUM punya lapak, bisa mengajukan ke lapak mana pun yang BELUM ADA YANG MASUK.
     *      b. Jika user SUDAH punya lapak, hanya bisa mengajukan ke lapak lain yang SEMUA ANGGOTANYA LIBUR.
     * 6. User belum ada di lapak tersebut (tidak bisa double di lapak yang sama).
     */
    public function validatePengajuanAnggota($lapakId, $userId = null)
    {
        if (!$userId) {
            $userId = auth()->id();
        }

        // Ini adalah validasi krusial yang seharusnya sudah dilewati sebelum user bisa memanggil fungsi ini.
        // Namun, jika ada panggilan langsung, kita pastikan lagi.
        if (!$this->isButtonAnggotaAktif($userId)) {
            // Dapatkan pesan spesifik mengapa user tidak bisa mengajukan
            $userStatusKonfirmasi = $this->getStatusKonfirmasi($userId);
            if ($userStatusKonfirmasi['status'] === 'konfirmasi_sekarang') {
                $pesan = 'Anda sedang dalam giliran konfirmasi di lapak utama Anda, tidak bisa mengajukan ke lapak lain.';
            } elseif ($this->isAnggotaTetapUrutanPertama($userId)) {
                $pesan = 'Anggota tetap di urutan pertama tidak bisa mengajukan permohonan lapak lain.';
            } elseif ($userStatusKonfirmasi['kehadiran'] !== null) {
                $pesan = 'Anda sudah konfirmasi kehadiran hari ini.';
            } else {
                $pesan = 'Anda tidak memenuhi syarat untuk mengajukan penggabungan rombong saat ini.';
            }

            return [
                'success' => false,
                'bisa_diajukan' => false,
                'pesan' => $pesan
            ];
        }

        // Cek apakah user memiliki rombong
        $userRombong = rombong::where('user_id', $userId)->first();
        if (!$userRombong) {
            return [
                'success' => false,
                'bisa_diajukan' => false,
                'pesan' => 'Lengkapi profil dulu untuk mendaftar sebagai anggota rombong.'
            ];
        }

        // Cek apakah user sudah ada di lapak ini
        $existingRombongInLapak = rombong::where('user_id', $userId)
            ->where('lapak_id', $lapakId)
            ->first();
        if ($existingRombongInLapak) {
            return [
                'success' => false,
                'bisa_diajukan' => false,
                'pesan' => 'Anda sudah menjadi anggota di lapak ini.'
            ];
        }

        // Dapatkan status lapak tujuan
        $lapakTarget = Lapak::find($lapakId);
        if (!$lapakTarget) {
            return [
                'success' => false,
                'bisa_diajukan' => false,
                'pesan' => 'Lapak tujuan tidak ditemukan.'
            ];
        }

        $rombongsInTargetLapak = rombong::where('lapak_id', $lapakId)->get();
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);
        $adaYangMasukDiTargetLapak = false;
        foreach ($rombongsInTargetLapak as $rombong) {
            $kehadiran = kehadiran::where('user_id', $rombong->user_id)
                ->whereDate('tanggal', $today)
                ->where('status', 'masuk')
                ->first();
            if ($kehadiran) {
                $adaYangMasukDiTargetLapak = true;
                break;
            }
        }

        // Logika utama validasi pengajuan
        if (!$userRombong->lapak_id) {
            // User belum punya lapak: bisa mengajukan ke lapak manapun yang BELUM ADA YANG MASUK
            if ($adaYangMasukDiTargetLapak) {
                return [
                    'success' => false,
                    'bisa_diajukan' => false,
                    'pesan' => 'Sorry, tidak bisa. Sudah ada anggota yang masuk di lapak tujuan.'
                ];
            }
            return [
                'success' => true,
                'bisa_diajukan' => true,
                'pesan' => 'Anda bisa mengajukan ke lapak ini (Anda belum punya lapak).',
                'is_new_user_to_lapak' => true // Penamaan lebih jelas
            ];
        } else {
            // User sudah punya lapak: hanya bisa mengajukan ke lapak lain yang SEMUA ANGGOTANYA LIBUR
            if (!$this->isAllRombongInLapakLibur($lapakId)) {
                return [
                    'success' => false,
                    'bisa_diajukan' => false,
                    'pesan' => 'Tidak bisa mengajukan ke lapak ini karena belum semua anggotanya libur atau ada yang masuk.'
                ];
            }
            return [
                'success' => true,
                'bisa_diajukan' => true,
                'pesan' => 'Lapak tersedia untuk pengajuan (sistem rebutan).',
                'is_new_user_to_lapak' => false
            ];
        }
    }

    /**
     * Cek apakah semua rombong di lapak sudah libur hari ini
     * Lapak dianggap "kosong" jika semua anggotanya konfirmasi libur
     */
    private function isAllRombongInLapakLibur($lapakId)
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);
        $rombongs = rombong::where('lapak_id', $lapakId)->get();

        // Jika tidak ada rombong di lapak, lapak tidak bisa dianggap 'semua libur'
        if ($rombongs->isEmpty()) {
            return false;
        }

        foreach ($rombongs as $rombong) {
            $kehadiran = kehadiran::where('user_id', $rombong->user_id)
                ->whereDate('tanggal', $today)
                ->first();

            // Jika belum ada kehadiran atau status bukan 'libur', berarti belum semua libur
            if (!$kehadiran || $kehadiran->status !== 'libur') {
                return false;
            }
        }
        // Semua rombong sudah punya kehadiran dengan status libur
        return true;
    }

    private function clearKehadiranCache($userId, $date)
    {
        // Clear cache yang spesifik untuk user ini
        Cache::forget('dashboard_data_' . $userId . '_' . $date->format('Y-m-d'));
        // Clear cache untuk data global kehadiran lapak (jika ada perubahan yang mempengaruhi semua)
        Cache::forget('kehadiran_status_all_lapaks_' . $date->format('Y-m-d'));
    }

    /**
     * Kirim WA konfirmasi dengan link (menggunakan NotifikasiKehadiran service)
     * Method ini untuk kirim link konfirmasi ke user yang gilirannya
     */
    public function kirimKonfirmasiWALink($userId, $tanggal = null)
    {
        try {
            if (!$tanggal) {
                $now = Carbon::now();
                $tanggal = $this->getTanggalAktifKehadiran($now);
            }

            // 1. VALIDASI STATUS - hanya kirim jika bisa konfirmasi
            $statusKonfirmasi = $this->getStatusKonfirmasi($userId);

            if (!$statusKonfirmasi['bisa_konfirmasi']) {
                Log::info("WA konfirmasi tidak dikirim ke user {$userId}: {$statusKonfirmasi['pesan']}");
                return [
                    'success' => false,
                    'message' => "WA tidak dikirim: {$statusKonfirmasi['pesan']}"
                ];
            }

            // 2. GUNAKAN SERVICE untuk kirim WA dengan link
            return \App\Services\NotifikasiKehadiran::kirimKonfirmasiWA($userId, $statusKonfirmasi, $tanggal);

        } catch (\Exception $e) {
            Log::error('Error kirim WA konfirmasi link: ' . $e->getMessage(), ['user_id' => $userId]);
            return [
                'success' => false,
                'message' => 'Error sistem: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Kirim WA ke semua user yang bisa konfirmasi (sesuai giliran urutan)
     */
    public function processKonfirmasiMassal($tanggal = null)
    {
        if (!$tanggal) {
            $now = Carbon::now();
            $tanggal = $this->getTanggalAktifKehadiran($now);
        }

        Log::info('MULAI processKonfirmasiMassal', ['tanggal' => $tanggal->toDateString()]);
        $results = [];

        // Ambil semua lapak dengan rombong
        $lapaks = Lapak::with(['rombongs' => function($query) {
            $query->orderBy('rombong_id', 'asc');
        }])->get();

        foreach ($lapaks as $lapak) {
            $rombongs = $lapak->rombongs;

            foreach ($rombongs as $index => $rombong) {
                if ($rombong->user_id) {
                    $statusInfo = $this->getStatusKonfirmasi($rombong->user_id);

                    // Hanya kirim WA jika status 'konfirmasi_sekarang' dan bisa konfirmasi
                    if ($statusInfo['bisa_konfirmasi'] && $statusInfo['status'] === 'konfirmasi_sekarang') {
                        $result = $this->kirimKonfirmasiWALink($rombong->user_id, $tanggal);

                        $user = User::find($rombong->user_id);
                        $results[] = [
                            'user_id' => $rombong->user_id,
                            'user_name' => $user->name ?? 'Unknown',
                            'lapak' => $lapak->nama_lapak,
                            'urutan' => $index + 1,
                            'status_konfirmasi' => $statusInfo['status'],
                            'result' => $result
                        ];
                        Log::info("WA sent for user {$rombong->user_id} in lapak {$lapak->nama_lapak}", ['result' => $result]);
                    } else {
                        // Log why WA was not sent
                        $user = User::find($rombong->user_id);
                        $userName = $user ? $user->name : 'Unknown';
                        Log::info("WA not sent to {$userName} (Lapak: {$lapak->nama_lapak}, Urutan: " . ($index + 1) . "): {$statusInfo['pesan']}");
                    }
                }
            }
        }

        Log::info("WA massal processing completed", [
            'total_processed' => count($results),
            'date' => $tanggal->format('Y-m-d')
        ]);

        return $results;
    }

    public function cekKehadiranLapak($lapakId)
    {
        $rombongs = rombong::where('lapak_id', $lapakId)->orderBy('rombong_id', 'asc')->get();
        $hasil = [];
        $semuaLibur = true;
        $adaYangMasuk = false;
        $rombongAktifId = null; // Menyimpan ID rombong yang aktif/konfirmasi sekarang

        foreach ($rombongs as $rombong) {
            $statusKonfirmasi = $this->getStatusKonfirmasi($rombong->user_id);
            $currentStatus = 'nonaktif'; // Default status

            if ($statusKonfirmasi['status'] === 'sudah_masuk') {
                $currentStatus = 'aktif';
                $adaYangMasuk = true;
                $rombongAktifId = $rombong->rombong_id;
                $semuaLibur = false;
            } elseif ($statusKonfirmasi['status'] === 'sudah_libur') {
                $currentStatus = 'libur';
            } elseif ($statusKonfirmasi['status'] === 'konfirmasi_sekarang') {
                $currentStatus = 'menunggu';
                $semuaLibur = false;
            }
            // Jika ada yang belum konfirmasi (misal 'menunggu_giliran', 'belum_punya_rombong', dll)
            // Biarkan default 'nonaktif'

            $hasil[$rombong->rombong_id] = $currentStatus;
        }

        // Finalisasi status berdasarkan kondisi lapak secara keseluruhan
        if ($adaYangMasuk) {
            // Jika ada yang masuk, semua rombong lain di lapak itu menjadi 'nonaktif'
            foreach ($rombongs as $rombong) {
                if ($rombong->rombong_id !== $rombongAktifId) {
                    $hasil[$rombong->rombong_id] = 'nonaktif';
                }
            }
        } else {
            // Jika tidak ada yang masuk, cari yang "menunggu" dan buat dia aktif, sisanya nonaktif
            $foundMenungguDanAktif = false;
            foreach ($rombongs as $rombong) {
                if ($hasil[$rombong->rombong_id] === 'menunggu' && !$foundMenungguDanAktif) {
                    $hasil[$rombong->rombong_id] = 'aktif'; // Yang 'menunggu' pertama menjadi 'aktif'
                    $foundMenungguDanAktif = true;
                } elseif ($hasil[$rombong->rombong_id] === 'menunggu' && $foundMenungguDanAktif) {
                    // Jika sudah ada yang aktif/menunggu, sisanya yang 'menunggu' jadi 'nonaktif'
                    $hasil[$rombong->rombong_id] = 'nonaktif';
                }
                // Jika statusnya 'libur' tetap 'libur', 'nonaktif' tetap 'nonaktif'
            }
        }

        return [
            'rombongs' => $hasil,
            'semuaLibur' => $semuaLibur,
            'adaYangMasuk' => $adaYangMasuk
        ];
    }


    /**
     * Proses auto-libur untuk user yang melewati batas waktu
     * Fungsi ini bisa dipanggil oleh cron job untuk memastikan tidak ada yang terlewat
     * LOGIK BARU: Auto-libur berdasarkan waktu absolut, bukan waktu akses user
     */
    public function prosesAutoLibur()
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);

        Log::info('Mulai prosesAutoLibur', ['timestamp' => $now->toDateTimeString()]);

        // Ambil semua lapak dengan rombong yang sudah diurutkan
        $lapaks = Lapak::with(['rombongs' => function ($query) {
            $query->orderBy('rombong_id', 'asc');
        }])->get();

        foreach ($lapaks as $lapak) {
            $rombongs = $lapak->rombongs;
            $hasSomeoneEntered = $this->cekAdaYangMasukDiLapak($lapak->lapak_id);

            // Jika sudah ada yang masuk di lapak ini, tidak perlu proses auto-libur
            if ($hasSomeoneEntered) {
                continue;
            }

            foreach ($rombongs as $index => $rombong) {
                $userId = $rombong->user_id;
                $userPosition = $index + 1;

                // Skip jika user_id null atau sudah ada kehadiran hari ini
                if (!$userId || kehadiran::where('user_id', $userId)->whereDate('tanggal', $today)->exists()) {
                    continue;
                }

                if ($userPosition == 1) {
                    // Urutan 1: Auto-libur jika lewat jam BATAS_JAM_URUTAN_1
                    if ($now->hour >= self::BATAS_JAM_URUTAN_1) {
                        $this->autoCreateLibur(
                            $userId,
                            'Otomatis libur - melewati batas waktu urutan 1 (jam ' . self::BATAS_JAM_URUTAN_1 . ':00)'
                        );
                        Log::info("Auto-libur: User {$userId} (Urutan 1) di lapak {$lapak->lapak_id} karena melewati batas waktu.", ['time' => $now->format('H:i')]);
                        
                        // 🔔 KIRIM WA KE URUTAN SELANJUTNYA
                        $this->kirimWAKeUrutanSelanjutnya($lapak->lapak_id, $userId, $today);
                    }
                } else {
                    // Urutan > 1: Cek apakah urutan sebelumnya sudah libur dan lewat 30 menit
                    $rombongSebelumnya = $rombongs[$index - 1];
                    $kehadiranSebelumnya = kehadiran::where('user_id', $rombongSebelumnya->user_id)
                        ->whereDate('tanggal', $today)
                        ->where('status', 'libur')
                        ->first();

                    if ($kehadiranSebelumnya) {
                        $waktuLiburSebelumnya = Carbon::parse($kehadiranSebelumnya->waktu_konfirmasi);
                        $batasWaktu = $waktuLiburSebelumnya->copy()->addMinutes(self::WINDOW_MENIT_KONFIRMASI);

                        if ($now->gt($batasWaktu)) {
                            $this->autoCreateLibur(
                                $userId,
                                "Otomatis libur - melewati window 30 menit (giliran: {$waktuLiburSebelumnya->format('H:i')} - {$batasWaktu->format('H:i')})"
                            );
                            Log::info("Auto-libur: User {$userId} (Urutan {$userPosition}) di lapak {$lapak->lapak_id} karena melewati window 30 menit.", ['start_time' => $waktuLiburSebelumnya->format('H:i'), 'end_time' => $batasWaktu->format('H:i')]);
                            
                            // 🔔 KIRIM WA KE URUTAN SELANJUTNYA
                            $this->kirimWAKeUrutanSelanjutnya($lapak->lapak_id, $userId, $today);
                        }
                    }
                }
            }
        }
        Log::info('Proses auto-libur selesai pada ' . $now->format('Y-m-d H:i:s'));
    }
    
    /**
     * Kirim WA ke urutan selanjutnya setelah ada yang auto-libur
     */
    private function kirimWAKeUrutanSelanjutnya($lapakId, $userIdYangLibur, $today)
    {
        try {
            // Ambil semua rombong di lapak yang sama, diurutkan
            $allRombongsInLapak = rombong::where('lapak_id', $lapakId)
                ->orderBy('rombong_id', 'asc')
                ->get();
            
            // Cari posisi user yang libur
            $posisiYangLibur = null;
            foreach ($allRombongsInLapak as $index => $rombong) {
                if ($rombong->user_id == $userIdYangLibur) {
                    $posisiYangLibur = $index + 1;
                    break;
                }
            }
            
            if (!$posisiYangLibur) {
                return;
            }
            
            // Cari urutan selanjutnya yang belum ada kehadiran hari ini
            for ($i = $posisiYangLibur; $i < count($allRombongsInLapak); $i++) {
                $rombongSelanjutnya = $allRombongsInLapak[$i];
                
                // Skip jika tidak ada user_id
                if (!$rombongSelanjutnya->user_id) {
                    continue;
                }
                
                // Cek apakah sudah ada kehadiran hari ini
                $existingKehadiran = kehadiran::where('user_id', $rombongSelanjutnya->user_id)
                    ->whereDate('tanggal', $today)
                    ->first();
                
                if (!$existingKehadiran) {
                    // Kirim notifikasi ke urutan selanjutnya dengan posisi yang benar
                    $posisiSelanjutnya = $i + 1;
                    $result = \App\Services\NotifikasiKehadiran::kirimKonfirmasiWA(
                        $rombongSelanjutnya->user_id,
                        null,
                        $today,
                        $posisiSelanjutnya
                    );
                    
                    $userSelanjutnya = User::find($rombongSelanjutnya->user_id);
                    Log::info("WA sent to next user after auto-libur", [
                        'previous_user' => $userIdYangLibur,
                        'next_user' => $rombongSelanjutnya->user_id,
                        'next_user_name' => $userSelanjutnya ? $userSelanjutnya->name : 'Unknown',
                        'posisi' => $posisiSelanjutnya,
                        'result' => $result
                    ]);
                    
                    // Hanya kirim ke satu urutan selanjutnya saja
                    break;
                }
            }
        } catch (\Exception $e) {
            Log::error("Error sending WA to next user after auto-libur: " . $e->getMessage(), [
                'lapak_id' => $lapakId,
                'user_id_libur' => $userIdYangLibur
            ]);
        }
    }

    /**
     * API endpoint untuk mendapatkan daftar lapak yang tersedia untuk pengajuan
     */
    public function getAvailableLapaksForPengajuan()
    {
        try {
            $lapakTersedia = $this->getLapakTersediaUntukPengajuan();

            return response()->json([
                'success' => true,
                'data' => $lapakTersedia,
                'message' => 'Daftar lapak berhasil diambil.'
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting available lapaks for pengajuan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem.'
            ], 500);
        }
    }

    /**
     * API endpoint untuk validasi pengajuan anggota
     */
    public function validatePengajuanAnggotaAPI(Request $request)
    {
        $lapakId = $request->input('lapak_id');

        if (!$lapakId) {
            return response()->json([
                'success' => false,
                'message' => 'Lapak ID diperlukan.'
            ], 422);
        }

        try {
            $validation = $this->validatePengajuanAnggota($lapakId);

            return response()->json($validation);
        } catch (\Exception $e) {
            Log::error('Error validating pengajuan via API: ' . $e->getMessage(), ['lapak_id' => $lapakId]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem.'
            ], 500);
        }
    }

    private function getRombongAktifSekarang($userId)
    {
        $statusKonfirmasi = $this->getStatusKonfirmasi($userId);

        if ($statusKonfirmasi['status'] === 'konfirmasi_sekarang') {
            return rombong::where('user_id', $userId)->first();
        }

        return null;
    }

    /**
     * Konfirmasi kehadiran via WA token
     */
    public function konfirmasiViaWA(Request $request, $token)
    {
        // LOG: Track submit konfirmasi
        Log::info('Submit konfirmasi via WA dimulai', [
            'token' => $token,
            'status_input' => $request->input('status')
        ]);
        
        // PERBAIKAN: Cek token dulu (bahkan yang sudah expired) untuk dapat user_id
        $tokenRecord = KehadiranToken::where('token', $token)->first();

        if (!$tokenRecord) {
            Log::warning('Token tidak ditemukan', ['token' => $token]);
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid.'
            ], 403);
        }

        $userId = $tokenRecord->user_id;
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);
        
        // CEK DATABASE DULU - Jika sudah konfirmasi hari ini, langsung return success
        $kehadiranToday = kehadiran::where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->first();

        if ($kehadiranToday) {
            Log::info('User sudah konfirmasi hari ini', [
                'user_id' => $userId,
                'status' => $kehadiranToday->status
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Konfirmasi ' . strtoupper($kehadiranToday->status) . ' berhasil.',
                'already_confirmed' => true,
                'data' => $kehadiranToday
            ]);
        }
        
        // Jika belum konfirmasi, BARU validasi token harus masih valid
        if (!KehadiranToken::validateToken($token)) {
            Log::warning('Token sudah expired dan belum konfirmasi', ['token' => $token]);
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid atau sudah kedaluwarsa.'
            ], 403);
        }
        
        // LOG: Token valid
        Log::info('Token valid, melanjutkan konfirmasi', [
            'token' => $token,
            'user_id' => $userId
        ]);

        // Validasi status parameter
        $status = $request->input('status');
        
        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter status diperlukan.'
            ], 422);
        }

        $status = strtolower(trim($status));

        // Gunakan logika konfirmasi yang sama
        $statusKonfirmasi = $this->getStatusKonfirmasi($userId);

        if (!$statusKonfirmasi['bisa_konfirmasi']) {
            return response()->json([
                'success' => false,
                'message' => $statusKonfirmasi['pesan']
            ], 422);
        }

        try {
            // Gunakan cache lock untuk prevent race condition
            $lockKey = "konfirmasi_kehadiran_wa_{$userId}_{$today->format('Y-m-d')}";

            $result = Cache::lock($lockKey, 10)->block(5, function () use ($userId, $status, $today, $tokenRecord) {
                // Double-check untuk mencegah race condition
                $existing = kehadiran::where('user_id', $userId)
                    ->whereDate('tanggal', $today)
                    ->first();

                if ($existing) {
                    return [
                        'success' => false,
                        'message' => 'Anda sudah melakukan konfirmasi hari ini dengan status: ' . $existing->status . '.'
                    ];
                }

                // Buat record kehadiran
                $kehadiran = kehadiran::create([
                    'user_id' => $userId,
                    'tanggal' => $today,
                    'status' => $status,
                    'waktu_konfirmasi' => now(),
                    'keterangan' => 'Konfirmasi via WhatsApp'
                ]);

                // Mark token as used
                $tokenRecord->update(['is_used' => true]);

                return [
                    'success' => true,
                    'message' => 'Konfirmasi kehadiran berhasil disimpan.',
                    'data' => $kehadiran
                ];
            });

            if ($result['success']) {
                // Clear cache untuk refresh dashboard
                $this->clearKehadiranCache($userId, $today);
                
                // Kirim notifikasi WA di background (sama seperti konfirmasi manual)
                dispatch(function () use ($userId, $status) {
                    \App\Services\NotifikasiKehadiran::kirimNotifikasiSetelahKonfirmasi($userId, $status);
                    Log::info('WA notification dispatched after token confirmation', [
                        'user_id' => $userId,
                        'status' => $status,
                        'method' => 'token-based'
                    ]);
                })->afterResponse();
            }

            return response()->json($result);

        } catch (\Exception $e) {
            Log::error('Error konfirmasi via WA: ' . $e->getMessage(), ['user_id' => $userId, 'token' => $token]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Dapatkan data dashboard untuk WA interface
     */
    public function getWADashboardData($token)
    {
        $tokenRecord = KehadiranToken::validateToken($token);

        if (!$tokenRecord) {
            return [
                'success' => false,
                'message' => 'Token tidak valid atau sudah kedaluwarsa.'
            ];
        }

        $userId = $tokenRecord->user_id;
        $user = User::find($userId);

        if (!$user) {
            Log::warning('User tidak ditemukan untuk token WA.', ['token' => $token, 'user_id' => $userId]);
            return [
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ];
        }

        // Gunakan method yang sama untuk mengambil data
        $statusKonfirmasi = $this->getStatusKonfirmasi($userId);

        // Tambahkan data rombong untuk compatibility
        $userRombong = rombong::where('user_id', $userId)->with('lapak')->first();
        if ($userRombong) {
            $user->rombong = $userRombong; // Untuk fallback di blade
        }

        return [
            'success' => true,
            'data' => [
                'user' => $user,
                'statusKonfirmasi' => $statusKonfirmasi,
                'batasJamUrutan1' => self::BATAS_JAM_URUTAN_1,
                'windowMenitKonfirmasi' => self::WINDOW_MENIT_KONFIRMASI,
                'token' => $token
            ]
        ];
    }

    /**
     * Tampilkan form konfirmasi untuk akses via WA
     */
    public function showKonfirmasiWAForm($token)
    {
        // LOG: Track halaman konfirmasi dibuka
        Log::info('Form konfirmasi WA dibuka', ['token' => $token]);
        
        // Cek token dulu
        $tokenRecord = KehadiranToken::where('token', $token)->first();
        
        if (!$tokenRecord) {
            Log::warning('Token tidak ditemukan di database', ['token' => $token]);
            return view('kehadiran.wa-error', [
                'message' => 'Token tidak valid.'
            ]);
        }
        
        $userId = $tokenRecord->user_id;
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);
        
        // ✅ PERBAIKAN: Cek apakah sudah ada konfirmasi hari ini (untuk handle token yang sudah digunakan)
        $kehadiranToday = kehadiran::where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->first();
        
        if ($kehadiranToday) {
            // Sudah konfirmasi hari ini - tampilkan status sukses tanpa validasi token
            Log::info('User sudah konfirmasi hari ini, tampilkan status', [
                'user_id' => $userId,
                'status' => $kehadiranToday->status,
                'token_is_used' => $tokenRecord->is_used
            ]);
            
            $user = User::find($userId);
            
            return view('user.konfirmasiKehadiran', [
                'user' => $user,
                'token' => $token,
                'statusKonfirmasi' => [
                    'bisa_konfirmasi' => false,
                    'status' => $kehadiranToday->status === 'masuk' ? 'sudah_masuk' : 'sudah_libur',
                    'pesan' => 'Anda sudah melakukan konfirmasi ' . strtoupper($kehadiranToday->status) . ' hari ini pada ' . $kehadiranToday->waktu_konfirmasi->format('H:i')
                ],
                'sudah_konfirmasi' => true,
                'status_hari_ini' => $kehadiranToday->status
            ]);
        }
        
        // Belum konfirmasi - validasi token
        $dashboardData = $this->getWADashboardData($token);

        if (!$dashboardData['success']) {
            Log::warning('Token tidak valid saat buka form WA', [
                'token' => $token,
                'error' => $dashboardData['message']
            ]);
            
            return view('kehadiran.wa-error', [
                'message' => $dashboardData['message']
            ]);
        }

        // LOG: Token valid, form berhasil dimuat
        Log::info('Form konfirmasi WA berhasil dimuat', [
            'token' => $token,
            'user_id' => $dashboardData['data']['user']->user_id
        ]);

        // Menggunakan konfirmasiKehadiran.blade.php dengan data yang disesuaikan
        $data = $dashboardData['data'];
        $data['token'] = $token; // Pastikan token tersedia untuk routing

        return view('user.konfirmasiKehadiran', $data);
    }

    /**
     * Cek apakah anggota sementara adalah anggota baru yang baru di-acc hari ini
     * Logika: Anggota sementara yang created_at atau updated_at nya hari ini
     */
    private function isAnggotaSementaraBaru($userRombong)
    {
        $now = Carbon::now();
        $today = $this->getTanggalAktifKehadiran($now);

        // Pastikan $userRombong ada dan memiliki properti yang relevan
        if (!$userRombong || !$userRombong->created_at || !$userRombong->updated_at) {
            return false;
        }

        // Cek apakah rombong dibuat hari ini (anggota baru)
        $isCreatedToday = Carbon::parse($userRombong->created_at)->isSameDay($today);

        // Atau rombong di-update hari ini (kemungkinan baru di-approve dari waiting list)
        $isUpdatedToday = Carbon::parse($userRombong->updated_at)->isSameDay($today);

        // Anggota sementara baru jika dibuat/diupdate hari ini
        return $isCreatedToday || $isUpdatedToday;
    }

    /**
     * Cek apakah user adalah anggota tetap dan urutan pertama di lapaknya.
     * Digunakan untuk membatasi pengajuan lapak lain.
     */
    private function isAnggotaTetapUrutanPertama($userId)
    {
        $userRombong = rombong::where('user_id', $userId)
            ->whereNotNull('lapak_id')
            ->first();

        // Jika user tidak punya rombong di lapak atau jenisnya bukan 'tetap', maka bukan anggota tetap urutan 1
        if (!$userRombong || $userRombong->jenis !== 'tetap') {
            return false;
        }

        // Ambil semua rombong di lapak yang sama, diurutkan berdasarkan rombong_id
        $allRombongsInLapak = rombong::where('lapak_id', $userRombong->lapak_id)
            ->orderBy('rombong_id', 'asc')
            ->get();

        // Cek apakah user ini adalah yang pertama dalam urutan
        // Pastikan collection tidak kosong sebelum mengakses first()
        if ($allRombongsInLapak->isNotEmpty() && $allRombongsInLapak->first()->user_id == $userId) {
            return true;
        }

        return false;
    }

    /**
     * Method untuk recording kehadiran dari landing page
     * Endpoint ini memungkinkan user yang belum login mencatat kehadiran
     * tapi dengan restriksi tertentu
     */
    public function recordKehadiranFromLanding(Request $request)
    {
        // Validasi request
        $validated = $request->validate([
            'status' => 'required|in:masuk,libur',
            'token' => 'nullable|string'
        ]);

        $status = strtolower($validated['status']);
        $token = $validated['token'] ?? null;

        // Jika ada token, gunakan konfirmasi via token
        if ($token) {
            return $this->konfirmasiViaWAToken($token, $status);
        }

        // Jika user sudah login, gunakan konfirmasi biasa
        if (Auth::check()) {
            $userId = Auth::id();
            $now = Carbon::now();
            $today = $this->getTanggalAktifKehadiran($now);

            // Cek status konfirmasi
            $statusKonfirmasi = $this->getStatusKonfirmasi($userId);

            if (!$statusKonfirmasi['bisa_konfirmasi']) {
                return response()->json([
                    'success' => false,
                    'message' => $statusKonfirmasi['pesan']
                ], 422);
            }

            try {
                // Gunakan cache lock untuk mencegah race condition
                $lock = Cache::lock('kehadiran_konfirmasi_' . $userId . '_' . $today->format('Y-m-d'), 10);

                if ($lock->get()) {
                    $kehadiran = DB::transaction(function () use ($userId, $today, $status) {
                        // Double check untuk memastikan belum ada konfirmasi
                        $existingKehadiran = kehadiran::where('user_id', $userId)
                            ->whereDate('tanggal', $today)
                            ->first();

                        if ($existingKehadiran) {
                            throw new \Exception('Anda sudah melakukan konfirmasi hari ini.');
                        }

                        return kehadiran::create([
                            'user_id' => $userId,
                            'tanggal' => $today,
                            'status' => $status,
                            'waktu_konfirmasi' => Carbon::now()
                        ]);
                    });

                    // Clear cache
                    $this->clearKehadiranCache($userId, $today);
                    $lock->release();

                    // Kirim WA notifikasi di background
                    dispatch(function () use ($userId, $status) {
                        \App\Services\NotifikasiKehadiran::kirimNotifikasiSetelahKonfirmasi($userId, $status);
                    })->afterResponse();

                    return response()->json([
                        'success' => true,
                        'message' => "Kehadiran berhasil dicatat sebagai {$status}",
                        'data' => $kehadiran
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sistem sedang memproses, silakan coba lagi sebentar.'
                    ], 429);
                }
            } catch (\Exception $e) {
                Log::error('Error record kehadiran from landing: ' . $e->getMessage(), ['user_id' => $userId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan. ' . $e->getMessage()
                ], 500);
            }
        }

        // User belum login
        return response()->json([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu untuk mencatat kehadiran'
        ], 401);
    }
}