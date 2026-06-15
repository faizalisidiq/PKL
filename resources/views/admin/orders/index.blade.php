@extends('master.masterAdmin')

@section('title', 'Monitoring Pesanan - Admin')

@section('content')
    <div class="space-y-6">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Monitoring Pesanan Global</h1>
                    <p class="text-sm text-gray-500">Pantau seluruh pesanan pembeli dan pedagang dalam satu halaman</p>
                </div>
                <a href="{{ route('admin.dashboard') }}"
                    class="lg:hidden bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition">
                    ← Kembali ke Dashboard
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-500">Total Pesanan</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($totalOrders, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">Pesanan Hari Ini</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($todayOrders, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-4 border-l-4 border-amber-500">
                    <p class="text-sm text-gray-500">Omzet Diproses/Selesai</p>
                    <p class="text-2xl font-bold text-amber-600">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-4 mb-5">
                <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div class="md:col-span-2">
                        <label class="text-xs text-gray-500">Cari (order/pembeli/pedagang/lapak)</label>
                        <input type="text" name="search" value="{{ $search }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356]"
                            placeholder="Contoh: ORD-2026, Renaldi, Space 1">
                    </div>

                    <div>
                        <label class="text-xs text-gray-500">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356]">
                            <option value="semua" {{ $status === 'semua' || !$status ? 'selected' : '' }}>Semua Status</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="dikonfirmasi" {{ $status === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                            <option value="siap" {{ $status === 'siap' ? 'selected' : '' }}>Siap</option>
                            <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            <option value="canceled" {{ $status === 'canceled' ? 'selected' : '' }}>Canceled</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs text-gray-500">Tanggal Order</label>
                        <input type="date" name="tanggal" value="{{ $tanggal }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356]">
                    </div>

                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit" class="bg-[#b59356] text-white px-4 py-2 rounded-lg hover:bg-[#a38346] transition">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('admin.orders.index') }}"
                            class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden mb-4">
                <div class="px-4 py-3 border-b bg-gray-50">
                    <h2 class="font-semibold text-gray-800">Daftar Pesanan</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Pending: {{ $statusCounts['pending'] ?? 0 }} · Dikonfirmasi: {{ $statusCounts['dikonfirmasi'] ?? 0 }} ·
                        Siap: {{ $statusCounts['siap'] ?? 0 }} · Selesai: {{ $statusCounts['selesai'] ?? 0 }} ·
                        Batal: {{ ($statusCounts['dibatalkan'] ?? 0) + ($statusCounts['canceled'] ?? 0) }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left">No. Order</th>
                                <th class="px-4 py-3 text-left">Pembeli</th>
                                <th class="px-4 py-3 text-left">Pedagang</th>
                                <th class="px-4 py-3 text-left">Lapak</th>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($orders as $order)
                                @php
                                    $badgeClass = match ($order->status) {
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'dikonfirmasi' => 'bg-blue-100 text-blue-700',
                                        'siap' => 'bg-green-100 text-green-700',
                                        'selesai' => 'bg-gray-100 text-gray-700',
                                        'dibatalkan', 'canceled' => 'bg-red-100 text-red-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-semibold text-gray-800">{{ $order->order_number }}</td>
                                    <td class="px-4 py-3">{{ $order->pembeli_nama }}</td>
                                    <td class="px-4 py-3">{{ $order->pedagang_nama }}</td>
                                    <td class="px-4 py-3">{{ $order->nama_lapak }}</td>
                                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($order->tanggal_order)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('admin.orders.show', $order->order_id) }}"
                                            class="inline-flex items-center px-3 py-1.5 bg-[#b59356] text-white rounded-md hover:bg-[#a38346] transition">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                                        Belum ada data pesanan untuk filter saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $orders->links() }}
            </div>
        </div>
    </div>
@endsection
