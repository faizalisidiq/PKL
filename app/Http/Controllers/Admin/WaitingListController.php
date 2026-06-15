<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaitingList;
use App\Models\Rombong;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\NotifikasiPersetujuan;
use App\Services\IuranOperasionalService;
use Illuminate\Support\Facades\Log;

class WaitingListController extends Controller
{
    protected $notifikasi;

    public function __construct(NotifikasiPersetujuan $notifikasi)
    {
        $this->notifikasi = $notifikasi;
    }

    public function waitinglist()
    {
        $users = User::where('status', 'pending')->get();
        $pendingRombong = WaitingList::with(['user.rombong', 'lapak.rombongs'])
            ->where('status', 'pending')
            ->whereNotNull('lapak_id')
            ->get();

        return view('admin.waitinglist', compact('users', 'pendingRombong'));
    }

    public function store(Request $request)
    {
        $pengajuan = WaitingList::create([
            'user_id'  => auth()->id(),
            'lapak_id' => $request->lapak_id,
            'status'   => 'pending',
            'tanggal pengajuan' => now(),
        ]);

        $user  = $pengajuan->user;
        $lapak = $pengajuan->lapak;

        // 🔔 Kirim notifikasi WA ke admin
        $message = "📢 *PENGAJUAN ANGGOTA LAPAK BARU*\n\n"
            . "👤 Nama: *{$user->name}*\n"
            . "📧 Email: {$user->email}\n"
            . "📱 No. HP: {$user->no_telp}\n"
            . "🏪 Lapak: *{$lapak->nama_lapak}*\n"
            . "📅 Tanggal: " . now()->format('d-m-Y H:i') . "\n\n"
            . "✅ Setujui / ❌ Tolak di dashboard admin.";

        $this->notifikasi->notifyAdmin($message);

        return back()->with('status', 'Pengajuan berhasil dikirim, tunggu persetujuan admin.');
    } 

    public function approveAnggota($waitingListId)
    {
        $waitingList = WaitingList::with(['user', 'lapak'])->findOrFail($waitingListId);

        // CEK APAKAH USER SUDAH ADA DI LAPAK YANG SAMA
        $existingInSameLapak = Rombong::where('user_id', $waitingList->user_id)
            ->where('lapak_id', $waitingList->lapak_id)
            ->first();
            
        if ($existingInSameLapak) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User sudah ada di lapak tersebut!'
                ], 400);
            }
            return redirect()->route('admin.waitinglist')
                ->with('error', 'User sudah ada di lapak tersebut!');
        }

        // Ambil rombong user
        $userRombong = Rombong::where('user_id', $waitingList->user_id)
            ->whereNull('lapak_id')
            ->first();

        // Cek apakah user sudah punya lapak lain
        $existingRombongInLapak = Rombong::where('user_id', $waitingList->user_id)
            ->whereNotNull('lapak_id')
            ->first();
            
        $jenisAnggota = $existingRombongInLapak ? 'sementara' : 'tetap';

        if (!$userRombong) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User belum memiliki data rombong!'
                ], 400);
            }
            return redirect()->route('admin.waitinglist')
                ->with('error', 'User belum memiliki data rombong!');
        }

        if ($jenisAnggota === 'tetap') {
            // User baru pertama kali masuk lapak
            $userRombong->update([
                'lapak_id'       => $waitingList->lapak_id,
                'lapak_asli_id'  => $waitingList->lapak_id,
                'jenis'          => 'tetap',
                'berlaku_hingga' => null
            ]);
            
            $berlakuHingga = null;
        } else {
            // User sudah punya lapak lain, buat rombong baru
            $berlakuHingga = now()->addDay()->toDateString();
            
            $rombongBaru = Rombong::create([
                'user_id'        => $waitingList->user_id,
                'lapak_id'       => $waitingList->lapak_id,
                'lapak_asli_id'  => $waitingList->lapak_id,
                'nama_jualan'    => $userRombong->nama_jualan,
                'jenis'          => 'sementara',
                'foto_rombong'   => $userRombong->foto_rombong,
                'berlaku_hingga' => $berlakuHingga,
            ]);

            IuranOperasionalService::catatUntukRombongSementara(
                $rombongBaru,
                now(),
                auth()->id(),
                'Iuran operasional Rp3.000 untuk anggota sementara dari waiting list'
            );
        }

        // Update status waiting list
        $waitingList->update(['status' => 'disetujui']);

        // Update status user jika ini pengajuan pertama (APPROVE AKUN)
        $oldUserStatus = $waitingList->user->status;
        if ($jenisAnggota === 'tetap') {
            $waitingList->user->update(['status' => 'approve']);
        }

        // 🔔 KIRIM NOTIFIKASI WHATSAPP KE USER
        try {
            $user = $waitingList->user;
            $lapak = $waitingList->lapak;
            
            // Tentukan pesan berdasarkan jenis anggota
            if ($jenisAnggota === 'tetap') {
                // Pesan untuk anggota tetap (user baru diapprove)
                $message  = "Halo *{$user->name}*! 🎉\n\n";
                $message .= "Selamat! Pengajuan Anda telah *DISETUJUI* oleh admin. ✅\n\n";
                $message .= "📋 *Detail Persetujuan:*\n";
                $message .= "🏪 Lapak: *{$lapak->nama_lapak}*\n";
                $message .= "👥 Status: *Anggota TETAP*\n\n";
                $message .= "Sekarang Anda dapat:\n";
                $message .= "• Login ke aplikasi\n";
                $message .= "• Mengatur profil rombong\n";
                $message .= "• Mulai berjualan di lapak\n\n";
                $message .= "🔗 Silakan login melalui tautan berikut:\n";
                $message .= "👉 https://psb.jussy.me\n\n";
                $message .= "Terima kasih telah bergabung! 🙏\n";
                $message .= "Semangat berjualan! 💪";
            } else {
                // Pesan untuk anggota sementara
                $message = "Halo *{$user->name}*! 🎉\n\n";
                $message .= "Pengajuan lapak tambahan Anda telah *DISETUJUI*! ✅\n\n";
                $message .= "📋 Detail Persetujuan:\n";
                $message .= "🏪 Lapak: *{$lapak->nama_lapak}*\n";
                $message .= "👥 Status: *Anggota SEMENTARA*\n";
                $message .= "📍 Lokasi: {$lapak->alamat}\n";
                $message .= "⏰ Berlaku hingga: *{$berlakuHingga}*\n\n";
                $message .= "Anda sekarang dapat berjualan di lapak tambahan ini.\n\n";
                $message .= "Semangat berjualan! 💪";
            }

            // Kirim notifikasi WA hanya jika di production (bukan local)
            if (config('app.env') !== 'local') {
                try {
                    $result = $this->notifikasi->sendWhatsApp(
                        $user->no_telp,
                        $message,
                        'Approval Anggota Lapak'
                    );

                    // Log hasil notifikasi
                    Log::info('✅ Notifikasi Approve Anggota Lapak', [
                        'user_id' => $user->user_id,
                        'name' => $user->name,
                        'phone' => $user->no_telp,
                        'result' => $result
                    ]);
                } catch (\Exception $e) {
                    Log::warning('⚠️ Gagal kirim notifikasi WA', [
                        'error' => $e->getMessage(),
                        'user' => $user->name
                    ]);
                }
            } else {
                Log::info('ℹ️ Notifikasi WA dilewati (local environment)', [
                    'user_id' => $user->user_id,
                    'name' => $user->name,
                    'phone' => $user->no_telp
                ]);
            }

            // Set status message
            $statusMessage = $jenisAnggota === 'sementara' 
                ? "Anggota berhasil disetujui sebagai anggota SEMENTARA (berlaku hingga {$berlakuHingga})."
                : 'Anggota berhasil disetujui sebagai anggota TETAP dan akun telah aktif.';

        } catch (\Exception $e) {
            Log::error('❌ Error in approveAnggota', [
                'waiting_list_id' => $waitingListId,
                'error' => $e->getMessage()
            ]);
            
            $statusMessage = 'Terjadi kesalahan saat menyetujui anggota: ' . $e->getMessage();
            
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $statusMessage
                ], 500);
            }
            
            return redirect()->route('admin.waitinglist')
                ->with('error', $statusMessage);
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $statusMessage,
                'jenis' => $jenisAnggota
            ]);
        }

        return redirect()->route('admin.waitinglist')
            ->with('success', $statusMessage);
    }

    // public function rejectAnggota($waitingListId)
    // {
    //     $waitingList = WaitingList::with(['user', 'lapak'])->findOrFail($waitingListId);
    //     $waitingList->update(['status' => 'ditolak']);

    //     // 🔔 KIRIM NOTIFIKASI REJECT KE USER
    //     try {
    //         $user = $waitingList->user;
    //         $lapak = $waitingList->lapak;

    //         $message = "Halo *{$user->name}*, 😔\n\n";
    //         $message .= "Mohon maaf, pengajuan Anda untuk bergabung di lapak *{$lapak->nama_lapak}* tidak dapat disetujui saat ini. ❌\n\n";
    //         $message .= "📋 Detail Pengajuan:\n";
    //         $message .= "🏪 Lapak: {$lapak->nama_lapak}\n";
    //         $message .= "📍 Lokasi: {$lapak->alamat}\n\n";
    //         $message .= "Jika ada pertanyaan atau ingin mengajukan kembali, silakan hubungi admin.\n\n";
    //         $message .= "Terima kasih atas pengertiannya. 🙏";

    //         $result = $this->notifikasi->sendWhatsApp(
    //             $user->no_telp,
    //             $message,
    //             'Reject Anggota Lapak'
    //         );

    //         Log::info('✅ Notifikasi Reject Anggota Lapak', [
    //             'user_id' => $user->user_id,
    //             'name' => $user->name,
    //             'phone' => $user->no_telp,
    //             'lapak' => $lapak->nama_lapak,
    //             'wablas_response' => $result
    //         ]);

    //         if (isset($result['status']) && $result['status'] == 1) {
    //             $messageId = $result['data']['messages'][0]['id'] ?? 'N/A';
    //             $statusMessage = "Pengajuan anggota ditolak dan notifikasi WhatsApp terkirim! (ID: {$messageId})";
    //         } else {
    //             $statusMessage = 'Pengajuan anggota ditolak, tapi notifikasi WhatsApp gagal: ' . ($result['message'] ?? 'Unknown error');
    //         }

    //     } catch (\Exception $e) {
    //         Log::error('❌ Error sending reject notification', [
    //             'user_id' => $waitingList->user_id,
    //             'error' => $e->getMessage()
    //         ]);
    //         $statusMessage = 'Pengajuan anggota ditolak, tapi notifikasi WhatsApp gagal: ' . $e->getMessage();
    //     }

    //     if (request()->ajax() || request()->wantsJson()) {
    //         return response()->json([
    //             'success' => true,
    //             'message' => $statusMessage
    //         ]);
    //     }

    //     return redirect()->route('admin.waitinglist')
    //         ->with('success', $statusMessage);
    // }
    
    
       public function rejectAnggota($waitingListId)
{
    try {
        $waitingList = WaitingList::with(['user', 'lapak'])->findOrFail($waitingListId);
        $user = $waitingList->user;

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan!'
            ], 400);
        }

        $userName = $user->name;
        $lapakName = $waitingList->lapak ? $waitingList->lapak->nama_lapak : 'N/A';
        $userPhone = $user->no_telp;

        \DB::transaction(function () use ($user, $waitingList) {
            // Hapus data terkait user secara berurutan untuk menghindari foreign key constraint
            // Urutan: dari child table ke parent table
            
            // 1. Hapus dari tabel yang reference ke users
            \DB::table('kehadirans')->where('user_id', $user->user_id)->delete();
            \DB::table('rombongs')->where('user_id', $user->user_id)->delete();
            \DB::table('registrasi_pertanyaans')->where('user_id', $user->user_id)->delete(); // TABEL BARU
            \DB::table('waiting_lists')->where('user_id', $user->user_id)->delete();
            
            // 2. Hapus dari tabel lain yang mungkin ada foreign key ke users
            // Tambahkan tabel-tabel lain jika ada
            
            // 3. Hapus user (parent table)
            \DB::table('users')->where('user_id', $user->user_id)->delete();
        });

        // 🔔 KIRIM NOTIFIKASI REJECT KE USER
        try {
            $message = "Halo *{$userName}*, 😔\n\n";
            $message .= "Mohon maaf, pengajuan Anda untuk bergabung di lapak *{$lapakName}* tidak dapat disetujui saat ini. ❌\n\n";
            $message .= "Akun dan semua data Anda telah dihapus dari sistem.\n\n";
            $message .= "Jika ada pertanyaan, silakan hubungi admin.\n\n";
            $message .= "Terima kasih atas pengertiannya. 🙏";

            $result = $this->notifikasi->sendWhatsApp(
                $userPhone,
                $message,
                'Reject Anggota Lapak'
            );

            Log::info('✅ Notifikasi Reject Anggota Lapak', [
                'user_id' => $user->user_id,
                'name' => $userName,
                'phone' => $userPhone,
                'lapak' => $lapakName,
                'wablas_response' => $result
            ]);

            $statusMessage = 'User berhasil ditolak dan semua data terkait telah dihapus dari sistem.';

            if (isset($result['status']) && $result['status'] == 1) {
                $messageId = $result['data']['messages'][0]['id'] ?? 'N/A';
                $statusMessage .= " Notifikasi WhatsApp terkirim!";
            } else {
                $statusMessage .= " Notifikasi WhatsApp gagal terkirim.";
            }

        } catch (\Exception $e) {
            Log::error('❌ Error sending reject notification', [
                'user_id' => $user->user_id,
                'error' => $e->getMessage()
            ]);
            $statusMessage = 'User berhasil ditolak dan dihapus, tapi notifikasi WhatsApp gagal.';
        }

        return response()->json([
            'success' => true,
            'message' => $statusMessage
        ]);

    } catch (\Exception $e) {
        Log::error('❌ Error rejecting anggota', [
            'waiting_list_id' => $waitingListId,
            'error' => $e->getMessage()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal menolak user: ' . $e->getMessage()
        ], 500);
    }
}
       
    public function approveUser($userId) 
    { 
        $user = User::findOrFail($userId);
        
        // Cek apakah user punya waiting list pending
        $hasPendingWaitingList = WaitingList::where('user_id', $userId)
            ->where('status', 'pending')
            ->exists();
        
        if ($hasPendingWaitingList) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User masih punya pengajuan lapak yang pending. Approve melalui pengajuan lapak.'
                ], 400);
            }
            return redirect()->route('admin.waitinglist')
                ->with('error', 'User masih punya pengajuan lapak yang pending. Approve melalui pengajuan lapak.');
        }
        
        $oldStatus = $user->status;
        $user->update(['status' => 'approve']);

        // 🔔 KIRIM NOTIFIKASI APPROVE USER (tanpa lapak)
        if ($oldStatus != 'approve') {
            try {
                $result = $this->notifikasi->notifyUserApproved(
                    $user->no_telp,
                    $user->name
                );

                Log::info('✅ Notifikasi Approve User (direct)', [
                    'user_id' => $user->user_id,
                    'wablas_response' => $result
                ]);

                if (isset($result['status']) && $result['status'] == 1) {
                    $messageId = $result['data']['messages'][0]['id'] ?? 'N/A';
                    $message = "User berhasil disetujui dan notifikasi WhatsApp terkirim! (ID: {$messageId})";
                } else {
                    $message = 'User berhasil disetujui, tapi notifikasi WhatsApp gagal: ' . ($result['message'] ?? 'Unknown error');
                }
            } catch (\Exception $e) {
                $message = 'User berhasil disetujui, tapi notifikasi WhatsApp gagal: ' . $e->getMessage();
            }
        } else {
            $message = 'User berhasil disetujui';
        }
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }
        
        return redirect()->route('admin.waitinglist')
            ->with('success', $message); 
    }

//     public function rejectUser($userId)
// {
//     $user = User::find($userId);

//     if (!$user) {
//         return redirect()->route('admin.waitinglist')
//             ->with('error', 'User tidak ditemukan.');
//     }

//     try {
//         \DB::transaction(function () use ($user) {

//             // Hapus rombong user
//             $user->rombong()->delete();

//             // Hapus kehadiran user
//             \DB::table('kehadirans')->where('user_id', $user->user_id)->delete();

//             // Hapus semua waiting list milik user
//             WaitingList::where('user_id', $user->user_id)->delete();

//             // Hapus user
//             $user->delete();
//         });

//         // 🔔 Kirim notifikasi WA
//         try {
//             $this->notifikasi->notifyUserRejected(
//                 $user->no_telp,
//                 $user->name
//             );
//         } catch (\Exception $e) {
//             \Log::error('❌ Error sending reject notification', [
//                 'user_id' => $user->user_id,
//                 'error' => $e->getMessage()
//             ]);
//         }

//         $statusMessage = 'User berhasil ditolak dan dihapus, notifikasi WA terkirim.';

//     } catch (\Exception $e) {
//         \Log::error('❌ Error deleting rejected user', [
//             'user_id' => $user->user_id ?? null,
//             'error' => $e->getMessage()
//         ]);
//         $statusMessage = 'Terjadi kesalahan saat menolak user: ' . $e->getMessage();
//     }

//     if (request()->ajax() || request()->wantsJson()) {
//         return response()->json([
//             'success' => true,
//             'message' => $statusMessage
//         ]);
//     }

//     return redirect()->route('admin.waitinglist')
//         ->with('success', $statusMessage);
// }
    
}