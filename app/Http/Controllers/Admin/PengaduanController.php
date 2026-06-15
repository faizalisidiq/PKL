<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Services\NotifikasiPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $kategori = $request->input('kategori');
        $search = $request->input('search');

        $pengaduans = Pengaduan::with(['user', 'lapak', 'rombong', 'admin'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('judul', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->terbaru()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'baru' => Pengaduan::where('status', 'baru')->count(),
            'diproses' => Pengaduan::where('status', 'diproses')->count(),
            'menunggu_info' => Pengaduan::where('status', 'menunggu_info')->count(),
            'selesai' => Pengaduan::where('status', 'selesai')->count(),
        ];

        $recentPengaduans = Pengaduan::with(['user', 'lapak'])
            ->terbaru()
            ->limit(5)
            ->get();

        return view('admin.pengaduan.index', compact('pengaduans', 'counts', 'recentPengaduans', 'status', 'kategori', 'search'));
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['user', 'lapak', 'rombong', 'admin']);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function update(Request $request, Pengaduan $pengaduan, NotifikasiPengaduan $notifikasiPengaduan)
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,menunggu_info,selesai,ditolak',
            'respon_admin' => 'nullable|string|min:5',
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
            'respon_admin' => $validated['respon_admin'] ?? $pengaduan->respon_admin,
            'admin_id' => Auth::id(),
            'respon_at' => now(),
        ]);

        try {
            $user = $pengaduan->user;
            if ($user && $user->no_telp) {
                $message = "Halo *{$user->name}*\n\n"
                    . "Pengaduan Anda dengan judul *{$pengaduan->judul}* sudah diperbarui.\n"
                    . "Status terbaru: *{$pengaduan->status_label}*\n\n"
                    . ($pengaduan->respon_admin ? "Tindak lanjut admin:\n{$pengaduan->respon_admin}\n\n" : '')
                    . "Silakan cek detail pengaduan di aplikasi.";

                $notifikasiPengaduan->notifyUser($user->no_telp, $message);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('admin.pengaduan.show', $pengaduan)
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }
}