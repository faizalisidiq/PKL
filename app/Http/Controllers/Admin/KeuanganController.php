<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\keuangan as Keuangan;
use Carbon\Carbon;
use App\Models\IuranBulanan;
use App\Models\User;
use Illuminate\Support\Facades\Cache;


class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        // Data keuangan (existing)
        $keuangans = Keuangan::orderBy('tanggal', 'desc')->get();
        $totalPemasukan = Keuangan::where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        // Data iuran (new)
        $bulanIuran = $request->input('bulan', now()->month);
        $tahunIuran = $request->input('tahun', now()->year);

        // Validasi bulan dan tahun
        if (!is_numeric($bulanIuran) || $bulanIuran < 1 || $bulanIuran > 12) {
            $bulanIuran = now()->month;
        }
        if (!is_numeric($tahunIuran) || $tahunIuran < 2020 || $tahunIuran > 2100) {
            $tahunIuran = now()->year;
        }

        // Dapatkan semua tanggal Sabtu di bulan tersebut
        $tanggalSabtu = $this->getDaftarSabtu($tahunIuran, $bulanIuran);

        // Hitung statistik per sabtu
        $statistikPerSabtu = [];
        $totalHutang = 0;
        $totalTerkumpul = 0;
        $totalTunggakan = 0;
        $totalLunas = 0;

        foreach ($tanggalSabtu as $sabtu) {
            $tanggalStr = $sabtu->format('Y-m-d');
            
            $totalWajibBayar = User::where('role', 'user')
                ->where('status', 'approve')
                ->where('created_at', '<=', $sabtu->endOfDay())
                ->count();

            $lunas = IuranBulanan::where('tanggal_sabtu', $tanggalStr)
                                ->where('status', 'lunas')
                                ->count();
            
            $belumBayar = $totalWajibBayar - $lunas;
            $terkumpul = IuranBulanan::where('tanggal_sabtu', $tanggalStr)
                                    ->where('status', 'lunas')
                                    ->sum('nominal');
            
            $potensiHutang = $belumBayar * 5000;
            
            $statistikPerSabtu[$tanggalStr] = [
                'total' => $totalWajibBayar,
                'lunas' => $lunas,
                'belum_bayar' => $belumBayar,
                'terkumpul' => $terkumpul ?? 0,
                'potensi_hutang' => $potensiHutang,
                'sudah_dicatat' => IuranBulanan::where('tanggal_sabtu', $tanggalStr)->exists()
            ];

            // Akumulasi total
            $totalHutang += $potensiHutang;
            $totalTerkumpul += $terkumpul;
            $totalTunggakan += $belumBayar;
            $totalLunas += $lunas;
        }

        $statistikIuran = [
            'total_tunggakan' => $totalTunggakan,
            'total_lunas' => $totalLunas,
            'total_hutang' => $totalHutang,
            'total_terkumpul' => $totalTerkumpul,
        ];

        return view('admin.keuangan.index', compact(
            'keuangans',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'tanggalSabtu',
            'statistikPerSabtu',
            'statistikIuran',
            'bulanIuran',
            'tahunIuran'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
        'tanggal' => 'required|date|before_or_equal:today',
        'jenis' => 'required|in:pemasukan,pengeluaran',
        'jumlah' => 'required|numeric|min:1000',
        'keterangan' => 'nullable|string|max:255',
        'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ], [
        'tanggal.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
        'jumlah.min' => 'Jumlah minimal adalah 1000.',
        
        'foto_bukti.image' => 'File harus berupa gambar.',
        'foto_bukti.mimes' => 'Format gambar harus jpeg, png, atau jpg.',
        'foto_bukti.max' => 'Ukuran gambar maksimal 2MB.',
    ]);

        $data = $request->except('foto_bukti');
        
        // Handle upload foto
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = 'bukti_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img/bukti_keuangan'), $filename);
            $data['foto_bukti'] = $filename;
        }

        Keuangan::create($data);
        $this->clearDashboardCache();

        return redirect()->route('admin.keuangan.index')->with('success', 'Data keuangan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
            $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'jumlah' => 'required|numeric|min:1000',
            'keterangan' => 'nullable|string|max:255',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'jumlah.min' => 'Jumlah minimal adalah 1000.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
            
            'foto_bukti.image' => 'File harus berupa gambar.',
            'foto_bukti.mimes' => 'Format gambar harus jpeg, png, atau jpg.',
            'foto_bukti.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $keuangan = Keuangan::findOrFail($id);
        
        $data = $request->except('foto_bukti');
        
        // Handle upload foto baru
        if ($request->hasFile('foto_bukti')) {
            // Hapus foto lama jika ada
            if ($keuangan->foto_bukti && file_exists(public_path('img/bukti_keuangan/' . $keuangan->foto_bukti))) {
                unlink(public_path('img/bukti_keuangan/' . $keuangan->foto_bukti));
            }
            
            $file = $request->file('foto_bukti');
            $filename = 'bukti_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img/bukti_keuangan'), $filename);
            $data['foto_bukti'] = $filename;
        }
        
        $keuangan->update($data);
                $this->clearDashboardCache();

        return redirect()->route('admin.keuangan.index')->with('success', 'Data keuangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $keuangan = Keuangan::findOrFail($id);
        
        // Hapus foto jika ada
        if ($keuangan->foto_bukti && file_exists(public_path('img/bukti_keuangan/' . $keuangan->foto_bukti))) {
            unlink(public_path('img/bukti_keuangan/' . $keuangan->foto_bukti));
        }
        
        $keuangan->delete();
        $this->clearDashboardCache();

        return redirect()->route('admin.keuangan.index')->with('success', 'Data keuangan berhasil dihapus.');
    }

    public function edit($id)
    {
        $keuangan = Keuangan::findOrFail($id);
        return view('admin.keuangan.edit', compact('keuangan'));
    }
    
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

    private function clearDashboardCache(): void
    {
        Cache::forget('admin.dashboard.metrics.' . now()->format('Y-m-d-H'));
    }

}
