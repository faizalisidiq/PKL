@extends('master.masterUser')

@section('title', 'Pesanan Saya - Pedagang')

@section('content')
    @php
        $statusBadge = [
            'pending' => 'bg-yellow-100 text-yellow-700',
            'dikonfirmasi' => 'bg-blue-100 text-blue-700',
            'siap' => 'bg-emerald-100 text-emerald-700',
            'selesai' => 'bg-gray-100 text-gray-700',
            'dibatalkan' => 'bg-red-100 text-red-700',
            'canceled' => 'bg-red-100 text-red-700',
        ];
    @endphp

    <div class="min-h-screen bg-slate-100 flex flex-col pb-16">
        <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white p-4 flex justify-between items-center shadow-md">
            <div class="flex items-center gap-3">
                <a href="{{ route('user.dashboard') }}" class="text-white hover:text-gray-200 md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg font-bold">Pesanan</h1>
                    {{-- <p class="text-xs text-white/80 hidden sm:block">Kelola pesanan dari konfirmasi sampai selesai diambil.</p> --}}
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
            <div class="max-w-7xl mx-auto w-full">
                <div class="mb-6 text-center">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Pesanan Pedagang</h2>
                    <p class="mt-1 text-sm sm:text-base text-slate-600">Kelola pesanan dengan status konfirmasi, siap diambil, dan selesai.</p>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                    @foreach ([
                        ['label' => 'Pending', 'value' => ($pesanan->where('status', 'pending')->count() ?? 0), 'text' => 'text-yellow-600'],
                        ['label' => 'Dikonfirmasi', 'value' => ($pesanan->where('status', 'dikonfirmasi')->count() ?? 0), 'text' => 'text-blue-600'],
                        ['label' => 'Siap Diambil', 'value' => ($pesanan->where('status', 'siap')->count() ?? 0), 'text' => 'text-emerald-600'],
                        ['label' => 'Selesai', 'value' => ($pesanan->where('status', 'selesai')->count() ?? 0), 'text' => 'text-gray-600'],
                    ] as $card)
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-5 text-center">
                            <p class="text-xs text-gray-500">{{ $card['label'] }}</p>
                            <p class="mt-1 text-2xl font-bold {{ $card['text'] }}">{{ $card['value'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-4 pb-4">
                    @forelse ($pesanan as $order)
                    @php
                        $orderStatus = $order->status ?? 'pending';
                        $badgeClass = $statusBadge[$orderStatus] ?? 'bg-slate-100 text-slate-700';
                        $itemsCount = $order->orderItems?->count() ?? 0;
                    @endphp

                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-gray-100 bg-white/90">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                            {{ $order->status_label ?? ucfirst(str_replace('_', ' ', $orderStatus)) }}
                                        </span>
                                        <span class="text-xs text-slate-500">{{ $itemsCount }} item</span>
                                    </div>
                                    <h2 class="text-lg font-bold text-slate-900 truncate">{{ $order->order_number }}</h2>
                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ $order->pembeli?->name ?? '-' }} · {{ $order->lapak?->nama_lapak ?? '-' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('pedagang.orders.show', $order->order_id) }}"
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition">
                                        Detail
                                    </a>

                                    @if ($orderStatus === 'pending')
                                        <form action="{{ route('pedagang.orders.konfirmasi', $order->order_id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                                                Konfirmasi
                                            </button>
                                        </form>
                                    @elseif ($orderStatus === 'dikonfirmasi')
                                        <form action="{{ route('pedagang.orders.siap', $order->order_id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition">
                                                Siap Diambil
                                            </button>
                                        </form>
                                    @elseif ($orderStatus === 'siap')
                                        <form action="{{ route('pedagang.orders.selesai', $order->order_id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-gray-800 text-white hover:bg-gray-900 transition">
                                                Tandai Selesai
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="p-4 sm:p-5">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4 text-sm">
                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                                    <p class="text-xs text-gray-500">Tanggal</p>
                                    <p class="font-semibold text-slate-800 mt-1">{{ \Carbon\Carbon::parse($order->tanggal_order)->format('d M Y') }}</p>
                                </div>
                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                                    <p class="text-xs text-gray-500">Pembeli</p>
                                    <p class="font-semibold text-slate-800 mt-1 truncate">{{ $order->pembeli?->name ?? '-' }}</p>
                                </div>
                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                                    <p class="text-xs text-gray-500">Lapak</p>
                                    <p class="font-semibold text-slate-800 mt-1 truncate">{{ $order->lapak?->nama_lapak ?? '-' }}</p>
                                </div>
                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                                    <p class="text-xs text-gray-500">Total</p>
                                    <p class="font-semibold text-[#b59356] mt-1">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            @if (!empty($order->waktu_ambil))
                                <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                                    Waktu ambil: <span class="font-semibold">{{ \Carbon\Carbon::parse($order->waktu_ambil)->format('H:i') }}</span>
                                </div>
                            @endif

                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead>
                                        <tr class="text-left text-xs uppercase tracking-wide text-slate-500 border-b border-slate-200">
                                            <th class="py-3 pr-4">Produk</th>
                                            <th class="py-3 px-4 text-right">Harga</th>
                                            <th class="py-3 px-4 text-center">Jumlah</th>
                                            <th class="py-3 px-4 text-right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @forelse ($order->orderItems ?? collect() as $item)
                                            <tr>
                                                <td class="py-3 pr-4">
                                                    <p class="font-medium text-slate-900">{{ $item->nama_produk ?? ($item->produk->nama_produk ?? '-') }}</p>
                                                    <p class="text-xs text-slate-500 truncate">{{ $item->catatan ?: 'Tanpa catatan' }}</p>
                                                </td>
                                                <td class="py-3 px-4 text-right text-slate-700">Rp {{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}</td>
                                                <td class="py-3 px-4 text-center font-semibold text-slate-800">{{ $item->jumlah ?? 0 }}</td>
                                                <td class="py-3 px-4 text-right font-semibold text-slate-900">Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="py-8 text-center text-slate-500">Item pesanan belum tersedia.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow-sm border border-dashed border-slate-300 p-10 text-center">
                        <div class="mx-auto w-14 h-14 rounded-full bg-[#b59356]/10 text-[#b59356] flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900">Belum Ada Pesanan</h3>
                        <p class="text-sm text-slate-500 mt-1">Pesanan yang masuk ke akun pedagang akan tampil di sini.</p>
                    </div>
                @endforelse
            </div>
            </div>
        </div>
    </div>
@endsection