<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IuranBulanan;
use App\Models\kehadiran as Kehadiran;
use App\Models\keuangan as Keuangan;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $report = $this->buildReportData($request);

        return view('admin.laporan.index', $report);
    }

    public function exportCsv(Request $request)
    {
        $report = $this->buildReportData($request);

        $fileName = 'laporan-admin-' . $report['startDateInput'] . '-sampai-' . $report['endDateInput'] . '.csv';

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Laporan Admin PKL Subuh Berkah'], ';');
            fputcsv($handle, ['Periode', $report['startDateInput'] . ' s/d ' . $report['endDateInput']], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, ['Ringkasan Keuangan'], ';');
            fputcsv($handle, ['Total Pemasukan', $report['totalPemasukan']], ';');
            fputcsv($handle, ['Total Pengeluaran', $report['totalPengeluaran']], ';');
            fputcsv($handle, ['Saldo Bersih', $report['saldoBersih']], ';');
            fputcsv($handle, ['Total Omzet Pesanan', $report['totalOmzet']], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, ['Ringkasan Operasional'], ';');
            fputcsv($handle, ['Total Pesanan', $report['totalOrders']], ';');
            fputcsv($handle, ['Total Kehadiran', $report['totalKehadiran']], ';');
            fputcsv($handle, ['Iuran Lunas', $report['iuranLunas']], ';');
            fputcsv($handle, ['Iuran Belum Bayar', $report['iuranBelumBayar']], ';');
            fputcsv($handle, ['Iuran Terkumpul', $report['iuranTerkumpul']], ';');
            fputcsv($handle, ['Iuran Estimasi Tagihan', $report['iuranTagihan']], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, ['Status Pesanan'], ';');
            fputcsv($handle, ['Status', 'Total'], ';');
            foreach ($report['ordersByStatus'] as $status => $total) {
                fputcsv($handle, [ucfirst(str_replace('_', ' ', $status)), $total], ';');
            }
            fputcsv($handle, [], ';');

            fputcsv($handle, ['Status Kehadiran'], ';');
            fputcsv($handle, ['Status', 'Total'], ';');
            foreach ($report['kehadiranByStatus'] as $status => $total) {
                fputcsv($handle, [ucfirst($status), $total], ';');
            }
            fputcsv($handle, [], ';');

            fputcsv($handle, ['Top Pedagang'], ';');
            fputcsv($handle, ['Nama', 'Total Pesanan', 'Total Omzet'], ';');
            foreach ($report['topPedagang'] as $pedagang) {
                fputcsv($handle, [$pedagang->nama, $pedagang->total_orders, $pedagang->total_harga], ';');
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildReportData(Request $request): array
    {
        $startDateInput = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDateInput = $request->input('end_date', now()->toDateString());

        try {
            $startDate = Carbon::parse($startDateInput)->startOfDay();
        } catch (\Throwable $e) {
            $startDate = now()->startOfMonth()->startOfDay();
            $startDateInput = $startDate->toDateString();
        }

        try {
            $endDate = Carbon::parse($endDateInput)->endOfDay();
        } catch (\Throwable $e) {
            $endDate = now()->endOfDay();
            $endDateInput = $endDate->toDateString();
        }

        if ($startDate->greaterThan($endDate)) {
            [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
            [$startDateInput, $endDateInput] = [$startDate->toDateString(), $endDate->toDateString()];
        }

        $cacheKey = 'laporan.admin.' . $startDateInput . '.' . $endDateInput;

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($startDate, $endDate, $startDateInput, $endDateInput) {
            $keuanganQuery = Keuangan::query()->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()]);
            $totalPemasukan = (clone $keuanganQuery)->where('jenis', 'pemasukan')->sum('jumlah');
            $totalPengeluaran = (clone $keuanganQuery)->where('jenis', 'pengeluaran')->sum('jumlah');
            $saldoBersih = $totalPemasukan - $totalPengeluaran;

            $ordersQuery = Order::query()->whereBetween('tanggal_order', [$startDate->toDateString(), $endDate->toDateString()]);
            $totalOrders = (clone $ordersQuery)->count();
            $ordersByStatus = (clone $ordersQuery)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');
            $totalOmzet = (clone $ordersQuery)
                ->whereIn('status', ['dikonfirmasi', 'siap', 'selesai'])
                ->sum('total_harga');

            $kehadiranQuery = Kehadiran::query()->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()]);
            $totalKehadiran = (clone $kehadiranQuery)->count();
            $kehadiranByStatus = (clone $kehadiranQuery)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $iuranQuery = IuranBulanan::query()->whereBetween('tanggal_sabtu', [$startDate->toDateString(), $endDate->toDateString()]);
            $iuranLunas = (clone $iuranQuery)->where('status', 'lunas')->count();
            $iuranBelumBayar = (clone $iuranQuery)->where('status', 'belum_bayar')->count();
            $iuranTerkumpul = (clone $iuranQuery)->where('status', 'lunas')->sum('nominal');
            $iuranTagihan = (clone $iuranQuery)->count() * 5000;

            $keuanganTerbaru = Keuangan::query()
                ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
                ->orderByDesc('tanggal')
                ->limit(5)
                ->get();

            $orderTerbaru = Order::query()
                ->leftJoin('users as pembeli', 'orders.pembeli_id', '=', 'pembeli.user_id')
                ->leftJoin('users as pedagang', 'orders.user_id', '=', 'pedagang.user_id')
                ->leftJoin('lapaks', 'orders.lapak_id', '=', 'lapaks.lapak_id')
                ->whereBetween('orders.tanggal_order', [$startDate->toDateString(), $endDate->toDateString()])
                ->select([
                    'orders.order_id',
                    'orders.order_number',
                    'orders.total_harga',
                    'orders.status',
                    'orders.tanggal_order',
                    DB::raw('COALESCE(pembeli.name, "-") as pembeli_nama'),
                    DB::raw('COALESCE(pedagang.name, "-") as pedagang_nama'),
                    DB::raw('COALESCE(lapaks.nama_lapak, "-") as nama_lapak'),
                ])
                ->orderByDesc('orders.tanggal_order')
                ->orderByDesc('orders.order_id')
                ->limit(5)
                ->get();

            $kehadiranTerbaru = Kehadiran::query()
                ->with('user')
                ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
                ->orderByDesc('tanggal')
                ->orderByDesc('kehadiran_id')
                ->limit(5)
                ->get();

            $iuranTerbaru = IuranBulanan::query()
                ->with('user')
                ->whereBetween('tanggal_sabtu', [$startDate->toDateString(), $endDate->toDateString()])
                ->orderByDesc('tanggal_sabtu')
                ->orderByDesc('iuran_id')
                ->limit(5)
                ->get();

            $topPedagang = Order::query()
                ->leftJoin('users as pedagang', 'orders.user_id', '=', 'pedagang.user_id')
                ->whereBetween('orders.tanggal_order', [$startDate->toDateString(), $endDate->toDateString()])
                ->selectRaw('orders.user_id, COALESCE(pedagang.name, "-") as nama, COUNT(*) as total_orders, COALESCE(SUM(orders.total_harga), 0) as total_harga')
                ->groupBy('orders.user_id', 'pedagang.name')
                ->orderByDesc('total_orders')
                ->limit(5)
                ->get();

            return compact(
                'startDateInput',
                'endDateInput',
                'totalPemasukan',
                'totalPengeluaran',
                'saldoBersih',
                'totalOrders',
                'ordersByStatus',
                'totalOmzet',
                'totalKehadiran',
                'kehadiranByStatus',
                'iuranLunas',
                'iuranBelumBayar',
                'iuranTerkumpul',
                'iuranTagihan',
                'keuanganTerbaru',
                'orderTerbaru',
                'kehadiranTerbaru',
                'iuranTerbaru',
                'topPedagang'
            );
        });
    }
}