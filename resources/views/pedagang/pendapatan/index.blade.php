@extends('master.masterUser')
@section('title', 'Laporan Pendapatan')

@section('content')
    <div class="page-content min-h-screen bg-gray-100 flex flex-col pb-20 md:pb-6">
        <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white shadow-lg relative overflow-hidden">
            <div class="absolute inset-0 bg-black/5"></div>
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>

            <div class="relative z-10 px-4 sm:px-6 py-3 sm:py-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <a href="{{ route('user.dashboard') }}"
                           class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center flex-shrink-0 hover:bg-white/15 transition">
                            <x-heroicon-o-arrow-left class="w-5 h-5 sm:w-6 sm:h-6" />
                        </a>
                        <div class="w-10 h-10 sm:w-14 sm:h-14 bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl flex items-center justify-center shadow-lg border border-white/20 flex-shrink-0">
                            <x-heroicon-o-currency-dollar class="w-6 h-6 sm:w-8 sm:h-8 text-white" />
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-base sm:text-xl font-semibold tracking-tight text-white truncate">Laporan Pendapatan</h1>
                            <p class="text-white/80 text-xs sm:text-sm font-medium mt-0.5 truncate">Omzet online & pencatatan pendapatan manual</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-3 sm:p-4 md:p-5 lg:p-6">
            <div class="max-w-7xl mx-auto">
                {{-- Alert --}}
                @if (session('success'))
                    <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Summary Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div class="rounded-2xl bg-white shadow-lg border border-gray-100 p-4 sm:p-5">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Omzet Online</p>
                        <p class="mt-2 text-2xl font-bold text-blue-600">Rp {{ number_format($totalOnline, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $jumlahOnline }} hari dengan pesanan</p>
                    </div>
                    <div class="rounded-2xl bg-white shadow-lg border border-gray-100 p-4 sm:p-5">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Pendapatan Cash</p>
                        <p class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format($totalCash, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $jumlahCash }} pencatatan</p>
                    </div>
                    <div class="rounded-2xl bg-white shadow-lg border border-gray-100 p-4 sm:p-5">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Total Pendapatan</p>
                        <p class="mt-2 text-2xl font-bold text-[#b59356]">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $startDate->locale('id')->isoFormat('MMMM YYYY') }}</p>
                    </div>
                </div>

                {{-- Filter Bulan --}}
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6 mb-6">
                    <form method="GET" action="{{ route('pedagang.pendapatan.index') }}" class="flex flex-col sm:flex-row gap-3 sm:items-end">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                            <select name="bulan" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#b59356]">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $m == $bulan ? 'selected' : '' }}>
                                        {{ Carbon\Carbon::create(null, $m)->locale('id')->isoFormat('MMMM') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                            <select name="tahun" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#b59356]">
                                @for ($y = 2024; $y <= 2030; $y++)
                                    <option value="{{ $y }}" {{ $y == $tahun ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <button type="submit" class="px-6 py-2 bg-[#b59356] text-white rounded-xl hover:bg-[#a88445] transition font-medium">
                            Filter
                        </button>
                    </form>
                </div>

                {{-- Tabs --}}
                <div class="space-y-4">
                    {{-- Tab Omzet Online --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="px-4 sm:px-6 py-4 bg-blue-50 border-b border-gray-100 flex items-center gap-3">
                            <x-heroicon-o-shopping-cart class="h-5 w-5 text-blue-600" />
                            <h2 class="font-semibold text-gray-800">Omzet Online (Pesanan Terkonfirmasi)</h2>
                        </div>

                        @if ($omzetOnline->count() > 0)
                            <div class="divide-y divide-gray-100">
                                @foreach ($omzetOnline as $omz)
                                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ Carbon\Carbon::parse($omz->tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                                            </p>
                                            <p class="text-sm text-gray-500 mt-1">{{ $omz->jumlah_pesanan }} pesanan terkonfirmasi</p>
                                        </div>
                                        <div class="text-left sm:text-right">
                                            <p class="font-bold text-blue-600 text-lg">Rp {{ number_format($omz->nominal, 0, ',', '.') }}</p>
                                            <p class="text-xs text-gray-500 mt-1">Otomatis dari order</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-10 text-center text-gray-500">
                                <x-heroicon-o-inbox class="w-12 h-12 mx-auto text-gray-400 mb-3" />
                                <p class="font-semibold">Tidak ada pesanan untuk bulan ini</p>
                                <p class="text-sm mt-1">Pesanan akan muncul otomatis di sini setelah dikonfirmasi</p>
                            </div>
                        @endif
                    </div>

                    {{-- Tab Pendapatan Cash --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="px-4 sm:px-6 py-4 bg-emerald-50 border-b border-gray-100 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <x-heroicon-o-banknotes class="h-5 w-5 text-emerald-600" />
                                <h2 class="font-semibold text-gray-800">Pendapatan Cash (Manual)</h2>
                            </div>
                            <a href="{{ route('pedagang.pendapatan.create') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition">
                                <x-heroicon-o-plus class="h-4 w-4" />
                                Tambah
                            </a>
                        </div>

                        @if ($pendapatanCash->count() > 0)
                            <div class="divide-y divide-gray-100">
                                @foreach ($pendapatanCash as $pendapatan)
                                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-gray-900">
                                                {{ $pendapatan->tanggal_pendapatan->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                                            </p>
                                            @if ($pendapatan->keterangan)
                                                <p class="text-sm text-gray-600 mt-1">{{ $pendapatan->keterangan }}</p>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="text-left sm:text-right">
                                                <p class="font-bold text-emerald-600 text-lg">Rp {{ number_format($pendapatan->nominal, 0, ',', '.') }}</p>
                                                <p class="text-xs text-gray-500 mt-1">Input manual</p>
                                            </div>
                                            <form action="{{ route('pedagang.pendapatan.destroy', $pendapatan->pendapatan_id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Hapus pendapatan ini?')" class="text-red-500 hover:text-red-700">
                                                    <x-heroicon-o-trash class="h-5 w-5" />
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-10 text-center text-gray-500">
                                <x-heroicon-o-inbox class="w-12 h-12 mx-auto text-gray-400 mb-3" />
                                <p class="font-semibold">Belum ada pencatatan pendapatan cash</p>
                                <p class="text-sm mt-1">Mulai catat pendapatan penjualan manual Anda</p>
                                <a href="{{ route('pedagang.pendapatan.create') }}" class="inline-block mt-4 px-6 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition">
                                    Tambah Pendapatan
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
