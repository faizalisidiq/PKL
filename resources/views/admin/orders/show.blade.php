@extends('master.masterAdmin')

@section('title', 'Detail Pesanan - Admin')

@section('content')
    <div class="space-y-6">
        <div class="max-w-7xl mx-auto">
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

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan</h1>
                    <p class="text-sm text-gray-500">{{ $order->order_number }}</p>
                </div>
                <a href="{{ route('admin.orders.index') }}"
                    class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition">
                    ← Kembali ke Monitoring
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">
                <div class="bg-white rounded-xl shadow p-4 lg:col-span-2">
                    <h2 class="font-semibold text-gray-800 mb-3">Informasi Utama</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-gray-500">Pembeli</p>
                            <p class="font-semibold text-gray-800">{{ $order->pembeli_nama }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Pedagang</p>
                            <p class="font-semibold text-gray-800">{{ $order->pedagang_nama }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Lapak</p>
                            <p class="font-semibold text-gray-800">{{ $order->nama_lapak }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Tanggal Order</p>
                            <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($order->tanggal_order)->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Waktu Ambil</p>
                            <p class="font-semibold text-gray-800">{{ $order->waktu_ambil ? \Carbon\Carbon::parse($order->waktu_ambil)->format('H:i') : '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Status</p>
                            <span class="inline-block mt-1 px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-semibold text-gray-800 mb-3">Total Pembayaran</h2>
                    <p class="text-3xl font-bold text-[#b59356]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                    @if (!empty($order->catatan_pembeli))
                        <div class="mt-4 p-3 rounded-lg bg-amber-50 border border-amber-200">
                            <p class="text-xs text-amber-700 font-semibold mb-1">Catatan Pembeli</p>
                            <p class="text-sm text-amber-800">{{ $order->catatan_pembeli }}</p>
                        </div>
                    @endif
                    @if (!empty($order->alasan_batal))
                        <div class="mt-3 p-3 rounded-lg bg-red-50 border border-red-200">
                            <p class="text-xs text-red-700 font-semibold mb-1">Alasan Batal</p>
                            <p class="text-sm text-red-800">{{ $order->alasan_batal }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="px-4 py-3 border-b bg-gray-50">
                    <h2 class="font-semibold text-gray-800">Item Pesanan</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-right">Harga</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                                <th class="px-4 py-3 text-left">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($items as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $item->nama_produk ?? '-' }}</td>
                                    <td class="px-4 py-3 text-right">Rp {{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-center">{{ $item->jumlah ?? 0 }}</td>
                                    <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">{{ $item->catatan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                                        Item pesanan tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
