<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $ordersQuery = Order::query()
            ->leftJoin('users as pembeli', 'orders.pembeli_id', '=', 'pembeli.user_id')
            ->leftJoin('users as pedagang', 'orders.user_id', '=', 'pedagang.user_id')
            ->leftJoin('lapaks', 'orders.lapak_id', '=', 'lapaks.lapak_id')
            ->select([
                'orders.order_id',
                'orders.order_number',
                'orders.total_harga',
                'orders.status',
                'orders.tanggal_order',
                'orders.waktu_ambil',
                'orders.created_at',
                DB::raw('COALESCE(pembeli.name, "-") as pembeli_nama'),
                DB::raw('COALESCE(pedagang.name, "-") as pedagang_nama'),
                DB::raw('COALESCE(lapaks.nama_lapak, "-") as nama_lapak'),
            ]);

        if ($search !== '') {
            $ordersQuery->where(function ($query) use ($search) {
                $query->where('orders.order_number', 'like', "%{$search}%")
                    ->orWhere('pembeli.name', 'like', "%{$search}%")
                    ->orWhere('pedagang.name', 'like', "%{$search}%")
                    ->orWhere('lapaks.nama_lapak', 'like', "%{$search}%");
            });
        }

        if (!empty($status) && $status !== 'semua') {
            $ordersQuery->where('orders.status', $status);
        }

        if (!empty($tanggal)) {
            $ordersQuery->whereDate('orders.tanggal_order', $tanggal);
        }

        $orders = $ordersQuery
            ->orderByDesc('orders.created_at')
            ->paginate(15)
            ->withQueryString();

        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalOrders = Order::count();
        $todayOrders = Order::whereDate('tanggal_order', now()->toDateString())->count();
        $totalOmzet = Order::whereIn('status', ['dikonfirmasi', 'siap', 'selesai'])->sum('total_harga');

        return view('admin.orders.index', compact(
            'orders',
            'search',
            'status',
            'tanggal',
            'statusCounts',
            'totalOrders',
            'todayOrders',
            'totalOmzet'
        ));
    }

    public function show($orderId)
    {
        $order = Order::query()
            ->leftJoin('users as pembeli', 'orders.pembeli_id', '=', 'pembeli.user_id')
            ->leftJoin('users as pedagang', 'orders.user_id', '=', 'pedagang.user_id')
            ->leftJoin('lapaks', 'orders.lapak_id', '=', 'lapaks.lapak_id')
            ->where('orders.order_id', $orderId)
            ->select([
                'orders.*',
                DB::raw('COALESCE(pembeli.name, "-") as pembeli_nama'),
                DB::raw('COALESCE(pedagang.name, "-") as pedagang_nama'),
                DB::raw('COALESCE(lapaks.nama_lapak, "-") as nama_lapak'),
            ])
            ->firstOrFail();

        $items = DB::table('order_items')
            ->where('order_id', $orderId)
            ->orderBy('order_item_id')
            ->get();

        return view('admin.orders.show', compact('order', 'items'));
    }
}
