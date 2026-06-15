<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Services\NotifikasiPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pengaduans = Pengaduan::with(['lapak', 'rombong', 'admin'])
            ->where('user_id', $user->user_id)
            ->terbaru()
            ->get();

        $rombongAktif = $user->rombong()->with('lapak')->first();

        return view('user.pengaduan.index', compact('pengaduans', 'rombongAktif'));
    }

    public function store(Request $request, NotifikasiPengaduan $notifikasiPengaduan)
    {
        $user = Auth::user();
        $rombongAktif = $user->rombong()->with('lapak')->first();

        $validated = $request->validate([
            'kategori' => 'required|in:lapak,kehadiran,iuran,produk,akun,lainnya',
            'judul' => 'required|string|min:5|max:120',
            'deskripsi' => 'required|string|min:20',
            'lampiran' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'lapak_id' => 'nullable|exists:lapaks,lapak_id',
            'rombong_id' => 'nullable|exists:rombongs,rombong_id',
        ], [
            'kategori.required' => 'Kategori pengaduan wajib dipilih.',
            'judul.required' => 'Judul pengaduan wajib diisi.',
            'judul.min' => 'Judul minimal 5 karakter.',
            'deskripsi.required' => 'Deskripsi pengaduan wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 20 karakter.',
            'lampiran.image' => 'Lampiran harus berupa gambar.',
            'lampiran.mimes' => 'Lampiran harus JPG, JPEG, atau PNG.',
            'lampiran.max' => 'Ukuran lampiran maksimal 3MB.',
        ]);

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $fileName = time() . '_pengaduan_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $lampiranPath = $file->storeAs('pengaduan', $fileName, 'public');
        }

        $pengaduan = Pengaduan::create([
            'user_id' => $user->user_id,
            'lapak_id' => $validated['lapak_id'] ?? optional($rombongAktif)->lapak_id,
            'rombong_id' => $validated['rombong_id'] ?? optional($rombongAktif)->rombong_id,
            'kategori' => $validated['kategori'],
            'judul' => trim($validated['judul']),
            'deskripsi' => trim($validated['deskripsi']),
            'lampiran' => $lampiranPath,
            'status' => 'baru',
        ]);

        try {
            $lapakName = optional($pengaduan->lapak)->nama_lapak ?? 'Belum dipilih';
            $message = "📢 *PENGADUAN BARU*\n\n"
                . "👤 Nama: *{$user->name}*\n"
                . "📱 No. HP: {$user->no_telp}\n"
                . "🏪 Lapak: *{$lapakName}*\n"
                . "🏷️ Kategori: *{$pengaduan->kategori}*\n"
                . "📝 Judul: *{$pengaduan->judul}*\n"
                . "📅 Tanggal: " . now()->format('d-m-Y H:i') . "\n\n"
                . "Silakan cek menu pengaduan di dashboard admin.";

            $notifikasiPengaduan->notifyAdmin($message);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('user.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim. Admin akan menindaklanjuti segera.');
    }

    public function show(Pengaduan $pengaduan)
    {
        abort_unless($pengaduan->user_id === Auth::id(), 403);

        $pengaduan->load(['lapak', 'rombong', 'admin']);

        return view('user.pengaduan.show', compact('pengaduan'));
    }
}