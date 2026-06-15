<?php

namespace App\Http\Controllers\Pedagang;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendapatanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        // Validasi bulan dan tahun
        if (!is_numeric($bulan) || $bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if (!is_numeric($tahun) || $tahun < 2020 || $tahun > 2100) {
            $tahun = now()->year;
        }

        $startDate = Carbon::create($tahun, $bulan, 1);
        $endDate = $startDate->copy()->endOfMonth();

        // Pendapatan Manual (CASH)
        $pendapatanCash = Pendapatan::where('user_id', $user->user_id)
            ->where('jenis', 'cash')
            ->whereBetween('tanggal_pendapatan', [$startDate, $endDate])
            ->orderBy('tanggal_pendapatan', 'desc')
            ->get();

        // Omzet dari Order (ONLINE)
        $omzetOnline = DB::table('orders')
            ->where('orders.user_id', $user->user_id)
            ->whereBetween('orders.tanggal_order', [$startDate, $endDate])
            ->whereIn('orders.status', ['dikonfirmasi', 'siap', 'selesai'])
            ->selectRaw('orders.tanggal_order as tanggal, SUM(orders.total_harga) as nominal, COUNT(*) as jumlah_pesanan')
            ->groupBy('orders.tanggal_order')
            ->orderBy('orders.tanggal_order', 'desc')
            ->get();

        // Summary
        $totalCash = $pendapatanCash->sum('nominal');
        $totalOnline = $omzetOnline->sum('nominal') ?? 0;
        $totalPendapatan = $totalCash + $totalOnline;
        $jumlahCash = $pendapatanCash->count();
        $jumlahOnline = $omzetOnline->count();

        return view('pedagang.pendapatan.index', compact(
            'pendapatanCash',
            'omzetOnline',
            'totalCash',
            'totalOnline',
            'totalPendapatan',
            'jumlahCash',
            'jumlahOnline',
            'bulan',
            'tahun',
            'startDate',
            'endDate'
        ));
    }

    public function create()
    {
        return view('pedagang.pendapatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pendapatan' => 'required|date',
            'nominal' => 'required|numeric|min:1000',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();

        Pendapatan::create([
            'user_id' => $user->user_id,
            'tanggal_pendapatan' => $request->input('tanggal_pendapatan'),
            'jenis' => 'cash',
            'nominal' => $request->input('nominal'),
            'keterangan' => $request->input('keterangan'),
        ]);

        return redirect()->route('pedagang.pendapatan.index')
                        ->with('success', 'Pendapatan berhasil dicatat! ✅');
    }

    public function destroy($pendapatanId)
    {
        $user = auth()->user();
        $pendapatan = Pendapatan::findOrFail($pendapatanId);

        // Cek ownership
        if ($pendapatan->user_id !== $user->user_id) {
            return redirect()->route('pedagang.pendapatan.index')
                            ->with('error', 'Akses ditolak!');
        }

        $pendapatan->delete();

        return redirect()->route('pedagang.pendapatan.index')
                        ->with('success', 'Pendapatan berhasil dihapus! ✅');
    }
}
