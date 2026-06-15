@extends('master.masterUser')

@section('title', 'Detail Pesanan - Pedagang')

@section('content')
    @php
        $statusBadge = [
            'pending' => 'bg-yellow-100 text-yellow-700',
            'dikonfirmasi' => 'bg-blue-100 text-blue-700',
            'siap' => 'bg-emerald-100 text-emerald-700',
            'selesai' => 'bg-gray-100 text-gray-700',
            'dibatalkan' => 'bg-red-100 text-red-700',
            'canceled' => 'bg-red-100 text-red-700',
        ][$pesanan->status ?? 'pending'] ?? 'bg-slate-100 text-slate-700';

        $orderStatus = $pesanan->status ?? 'pending';
    @endphp

    <div class="min-h-screen bg-slate-100 flex flex-col pb-16">
        <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white p-4 flex justify-between items-center shadow-md">
            <div class="flex items-center gap-3">
                <a href="{{ route('pedagang.orders.index') }}" class="text-white hover:text-gray-200 md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg font-bold">Detail Pesanan</h1>
                    <p class="text-xs text-white/80 hidden sm:block">{{ $pesanan->order_number }}</p>
                </div>
            </div>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <x-heroicon-o-arrow-right-start-on-rectangle class="h-8 w-8 mb-1" fill="none" viewBox="0 0 24 24"
                    stroke="#ffff" />
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </header>

        <div class="flex-1 overflow-y-auto p-4 sm:p-5 lg:p-6">
            <div class="max-w-5xl mx-auto w-full">
                <div class="mb-6 text-center">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Detail Pesanan</h2>
                    <p class="mt-1 text-sm sm:text-base text-slate-600">{{ $pesanan->order_number }}</p>
                </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusBadge }}">
                            {{ $pesanan->status_label ?? ucfirst(str_replace('_', ' ', $orderStatus)) }}
                        </span>
                        @if (!empty($pesanan->waktu_ambil))
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                Ambil: {{ \Carbon\Carbon::parse($pesanan->waktu_ambil)->format('H:i') }}
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                            <p class="text-xs text-slate-500">Pembeli</p>
                            <p class="mt-1 font-semibold text-slate-900">{{ $pesanan->pembeli?->name ?? '-' }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                            <p class="text-xs text-slate-500">Lapak</p>
                            <p class="mt-1 font-semibold text-slate-900">{{ $pesanan->lapak?->nama_lapak ?? '-' }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                            <p class="text-xs text-slate-500">Tanggal Order</p>
                            <p class="mt-1 font-semibold text-slate-900">{{ \Carbon\Carbon::parse($pesanan->tanggal_order)->format('d M Y') }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                            <p class="text-xs text-slate-500">Status</p>
                            <p class="mt-1 font-semibold text-slate-900">{{ $pesanan->status_label ?? ucfirst($orderStatus) }}</p>
                        </div>
                    </div>

                    @if (!empty($pesanan->catatan_pembeli))
                        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <p class="text-xs font-semibold text-amber-700 mb-1">Catatan Pembeli</p>
                            <p class="text-sm text-amber-800">{{ $pesanan->catatan_pembeli }}</p>
                        </div>
                    @endif

                    @if (!empty($pesanan->alasan_batal))
                        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">
                            <p class="text-xs font-semibold text-red-700 mb-1">Alasan Batal</p>
                            <p class="text-sm text-red-800">{{ $pesanan->alasan_batal }}</p>
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <p class="text-sm text-slate-500">Total Pesanan</p>
                    <p class="mt-1 text-3xl font-bold text-[#b59356]">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>

                    <div class="mt-5 space-y-2">
                        @if ($orderStatus === 'pending')
                            <form action="{{ route('pedagang.orders.konfirmasi', $pesanan->order_id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition font-semibold">
                                    Konfirmasi Pesanan
                                </button>
                            </form>
                        @endif

                        @if ($orderStatus === 'dikonfirmasi')
                            <form action="{{ route('pedagang.orders.siap', $pesanan->order_id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition font-semibold">
                                    Tandai Siap Diambil
                                </button>
                            </form>
                        @endif

                        @if ($orderStatus === 'siap')
                            <form action="{{ route('pedagang.orders.selesai', $pesanan->order_id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-gray-800 text-white hover:bg-gray-900 transition font-semibold">
                                    Tandai Selesai
                                </button>
                            </form>
                        @endif

                        @if (in_array($orderStatus, ['pending', 'dikonfirmasi']))
                            <form action="{{ route('pedagang.orders.batalkan', $pesanan->order_id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 transition font-semibold">
                                    Batalkan Pesanan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/80">
                    <h2 class="font-semibold text-slate-800">Item Pesanan</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-5 py-3 text-left">Produk</th>
                                <th class="px-5 py-3 text-right">Harga</th>
                                <th class="px-5 py-3 text-center">Jumlah</th>
                                <th class="px-5 py-3 text-right">Subtotal</th>
                                <th class="px-5 py-3 text-left">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse(($pesanan->orderItems ?? collect()) as $item)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-slate-900">
                                        {{ $item->nama_produk ?? ($item->produk->nama_produk ?? '-') }}
                                    </td>
                                    <td class="px-5 py-3 text-right">Rp {{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-center font-semibold">{{ $item->jumlah ?? 0 }}</td>
                                    <td class="px-5 py-3 text-right font-semibold">Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-slate-600">{{ $item->catatan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-slate-500">Item pesanan tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            </div>
        </div>
    </div>
@endsection