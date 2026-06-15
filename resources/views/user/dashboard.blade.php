@extends('master.masterUser')
@section('title', 'Dashboard')
@push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }

        .app-notification {
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .scrollbar-thin {
            scrollbar-width: thin;
            scrollbar-color: #d1d5db #f3f4f6;
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f3f4f6;
            border-radius: 10px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    </style>
@endpush
@section('content')

    <div class="page-content min-h-screen bg-gray-100 flex flex-col pb-20 md:pb-6" x-data="{ openSidebar: false }">
        <!-- Navbar -->
        <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white shadow-lg relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-black/5"></div>
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>

            <div class="relative z-10 px-4 sm:px-6 py-3 sm:py-4">
                <div class="flex items-center justify-between">
                    <!-- Logo & Brand -->
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                            <!-- Logo Container -->
                            <div
                                class="w-10 h-10 sm:w-14 sm:h-14 bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl flex items-center justify-center shadow-lg border border-white/20 transform hover:scale-105 transition-transform duration-300 flex-shrink-0">
                                <img src="{{ asset('img/logo2.png') }}" alt="logo"
                                    class="w-6 h-6 sm:w-8 sm:h-8 object-contain filter brightness-0 invert">
                            </div>

                            <!-- Brand Text -->
                            <div class="min-w-0">
                                <h1 class="text-base sm:text-xl font-semibold tracking-tight text-white truncate">Dashboard User</h1>
                                <p class="text-white/80 text-xs sm:text-sm font-medium mt-0.5 flex items-center gap-1 truncate">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Selamat datang, {{ Auth::user()->name ?? 'User' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Desktop Navigation -->
        <div class="hidden md:block bg-white border-b border-gray-200 shadow-sm">
            <div class="px-4 md:px-5 lg:px-6 py-3">
                <div class="flex flex-wrap items-center gap-2 lg:gap-3">
                    <a href="{{ route('user.dashboard') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.dashboard') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <x-heroicon-o-home class="h-5 w-5" />
                        Beranda
                    </a>

                    <a href="{{ route('user.profile.edit') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.profile.*') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <x-heroicon-o-user class="h-5 w-5" />
                        Profil
                    </a>

                    <a href="{{ route('user.history') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.history') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <x-heroicon-o-clipboard-document-list class="h-5 w-5" />
                        Rekap Kehadiran
                    </a>

                    <a href="{{ route('user.keuangan') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.keuangan') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <x-heroicon-o-banknotes class="h-5 w-5" />
                        Rekap Keuangan
                    </a>

                    <a href="{{ route('user.iuran.index') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.iuran.*') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <x-heroicon-o-banknotes class="h-5 w-5" />
                        Iuran Pedagang
                    </a>

                    <a href="{{ route('user.pengaduan.index') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.pengaduan.*') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        Pengaduan
                    </a>

                    <a href="{{ route('pedagang.produk.index') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('pedagang.produk.*') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <x-heroicon-o-cube class="h-5 w-5" />
                        Produk Saya
                    </a>

                    <a href="{{ route('pedagang.orders.index') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('pedagang.orders.*') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <x-heroicon-o-receipt-percent class="h-5 w-5" />
                        Pesanan
                    </a>

                    <a href="{{ route('pedagang.pendapatan.index') }}"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('pedagang.pendapatan.*') ? 'bg-[#b59356]/10 text-[#b59356]' : 'text-gray-700 hover:bg-gray-100' }}">
                        <x-heroicon-o-banknotes class="h-5 w-5" />
                        Pendapatan
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="ml-auto">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition">
                            <x-heroicon-o-arrow-right-on-rectangle class="h-5 w-5" />
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Konten Utama -->
        <div class="flex-1 overflow-y-auto p-3 sm:p-4 md:p-5 lg:p-6">
            {{-- Ringkasan Paguyuban (Kas + Anggota Pedagang) --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6 mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Ringkasan Paguyuban</h3>
                        <p class="text-sm text-gray-500 mt-1">Data kas paguyuban dan jumlah pedagang aktif</p>
                    </div>
                    {{-- <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#b59356]/10 text-[#b59356] text-xs sm:text-sm font-semibold w-fit">
                        <x-heroicon-o-building-office-2 class="h-4 w-4" />
                        Data Umum Paguyuban
                    </span> --}}
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-green-50 to-white p-3 sm:p-4 text-center">
                        <p class="text-xs text-gray-500 mb-1">Total Pemasukan Kas</p>
                        <p class="text-lg sm:text-2xl font-bold text-green-700 break-words">
                            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-red-50 to-white p-3 sm:p-4 text-center">
                        <p class="text-xs text-gray-500 mb-1">Total Pengeluaran Kas</p>
                        <p class="text-lg sm:text-2xl font-bold text-red-700 break-words">
                            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-blue-50 to-white p-3 sm:p-4 text-center">
                        <p class="text-xs text-gray-500 mb-1">Saldo Kas</p>
                        <p class="text-lg sm:text-2xl font-bold text-blue-700 break-words">
                            Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                        </p>
                    </div> --}}

                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-amber-50 to-white p-3 sm:p-4 flex flex-col items-center justify-center text-center">
                        <span class="text-2xl font-bold text-amber-700">{{ $totalTetap }}</span>
                        <x-heroicon-o-users class="h-6 w-6 mt-1" stroke="#b59356" />
                        <span class="text-sm font-semibold text-gray-600 mt-1">Pedagang Tetap</span>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-indigo-50 to-white p-3 sm:p-4 flex flex-col items-center justify-center text-center">
                        <span class="text-2xl font-bold text-indigo-700">{{ $totalSementara }}</span>
                        <x-heroicon-o-users class="h-6 w-6 mt-1" stroke="#6366f1" />
                        <span class="text-sm font-semibold text-gray-600 mt-1">Pedagang Sementara</span>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Produk & Penjualan --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6 mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Performa Produk & Penjualan</h3>
                        <p class="text-sm text-gray-500 mt-1">Ringkasan cepat untuk manajemen produk Anda</p>
                    </div>
                    <a href="{{ route('pedagang.produk.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#b59356] text-white text-sm font-semibold hover:bg-[#a88445] transition">
                        <x-heroicon-o-cube class="h-5 w-5" />
                        Kelola Produk
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-5">
                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-amber-50 to-white p-4">
                        <p class="text-xs text-gray-500 mb-1">Total Produk</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalProdukSaya ?? 0 }}</p>
                        <p class="text-xs text-emerald-600 mt-1">Aktif: {{ $produkAktif ?? 0 }}</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-emerald-50 to-white p-4">
                        <p class="text-xs text-gray-500 mb-1">Item Terjual Hari Ini</p>
                        <p class="text-2xl font-bold text-emerald-700">{{ $totalItemTerjualHariIni ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Pesanan masuk: {{ $totalPesananMasuk ?? 0 }}</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-blue-50 to-white p-4">
                        <p class="text-xs text-gray-500 mb-1">Omzet Hari Ini</p>
                        <p class="text-xl sm:text-2xl font-bold text-blue-700 break-words">
                            Rp {{ number_format($omzetHariIni ?? 0, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">Selesai: {{ $pesananSelesai ?? 0 }}</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-rose-50 to-white p-4">
                        <p class="text-xs text-gray-500 mb-1">Perlu Perhatian</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">Stok menipis: {{ $produkStokMenipis ?? 0 }}</p>
                        <p class="text-sm font-semibold text-gray-900 mt-1">Stok habis: {{ $produkStokHabis ?? 0 }}</p>
                        <p class="text-xs text-rose-600 mt-2">Pending: {{ $pesananPending ?? 0 }} • Diproses: {{ $pesananDiproses ?? 0 }}</p>
                    </div>
                </div>

                @php
                    $produkChartData = collect($produkTerlaris ?? collect())->take(5)->values();
                @endphp
                <div class="rounded-xl border border-gray-200 overflow-hidden">
                    <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5">
                        <h4 class="text-sm font-semibold text-gray-700">Produk Terlaris</h4>
                        <span class="text-xs text-gray-500">Grafik 5 produk dengan item terjual terbanyak</span>
                    </div>
                    <div class="p-4">
                        @if ($produkChartData->count() > 0)
                            <div class="h-72 sm:h-80">
                                <canvas id="produkTerlarisChart"></canvas>
                            </div>
                        @else
                            <div class="px-4 py-10 text-sm text-gray-500 text-center bg-gray-50 rounded-lg border border-dashed border-gray-200">
                                Belum ada data penjualan produk.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- lapak + model --}}
            <div x-data="{
                open: false,
                foto: '',
                nama: '',
                pemilik: '',
                status: '',
                totalMasuk: 0,
                totalLibur: 0,
                spaceSaatIni: '',
                spaceAsli: '',
                jenis: '',
                totalHutang: 0,
                tanggalBelumBayar: [],
                showDetailHutang: false
            }">
                {{-- Detail Rombong (Modal) --}}
                <div x-show="open" x-cloak x-transition
                    class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-50 p-0 sm:p-4">
                    <div class="bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl w-full sm:max-w-md max-h-[92vh] overflow-y-auto relative">
                        {{-- Header dengan Gradient --}}
                        <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-4 sm:px-6 py-3 sm:py-4 sticky top-0 z-10">
                            <button @click="open=false; showDetailHutang = false;"
                                class="absolute top-4 right-4 text-white hover:text-red-200 transition-colors z-20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                            <h3 class="text-xl font-bold text-white">Detail Anggota</h3>
                        </div>

                        <div class="p-4 sm:p-6">
                            {{-- Foto & Info Utama --}}
                            <div class="text-center mb-6">
                                <div class="relative inline-block mb-4">
                                    <img :src="foto" alt="Foto Rombong"
                                        class="w-32 h-32 object-cover mx-auto rounded-2xl border-4 border-gray-100 shadow-lg">
                                    {{-- Badge Jenis --}}
                                    <div class="absolute -bottom-2 -right-2 px-3 py-1 rounded-full text-xs font-bold shadow-lg"
                                        :class="{
                                            'bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white': jenis === 'tetap',
                                            'bg-gradient-to-r from-blue-500 to-blue-600 text-white': jenis === 'sementara'
                                        }">
                                        <span x-show="jenis === 'tetap'" class="flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                </path>
                                            </svg>
                                            TETAP
                                        </span>
                                        <span x-show="jenis === 'sementara'" class="flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            SEMENTARA
                                        </span>
                                    </div>
                                </div>
                                <h4 class="font-bold text-xl text-gray-900 mb-1" x-text="nama"></h4>
                                <p class="text-sm text-gray-600 mb-3" x-text="'Pemilik: ' + pemilik"></p>


                                {{-- Status Badge --}}
                                {{-- <span class="inline-block px-4 py-2 text-sm font-semibold rounded-xl shadow-sm mb-3"
                                    :class="{
                                        'bg-green-100 text-green-800': status === 'MASUK',
                                        'bg-red-100 text-red-800': status === 'LIBUR',
                                        'bg-yellow-100 text-yellow-800': status === 'MENUNGGU KONFIRMASI',
                                        'bg-gray-100 text-gray-800': status === 'SUDAH ADA YANG MASUK' ||
                                            status === 'MENUNGGU GILIRAN' || status === 'USER PENDING' ||
                                            status === 'USER TIDAK AKTIF'
                                    }"
                                    x-text="status">
                                </span> --}}
                            </div>

                            {{-- TAMBAHAN: Total Hutang Iuran dengan Detail --}}
                            <div x-show="totalHutang > 0" class="bg-orange-50 border border-orange-200 rounded-xl p-4 mb-4">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                            </path>
                                        </svg>
                                        <span class="text-sm font-semibold text-orange-800">Total Hutang Iuran</span>
                                    </div>
                                    <button @click="showDetailHutang = !showDetailHutang"
                                        class="text-orange-600 hover:text-orange-800 text-sm font-medium flex items-center gap-1">
                                        <span x-text="showDetailHutang ? 'Sembunyikan' : 'Lihat Detail'"></span>
                                        <svg class="w-4 h-4 transition-transform"
                                            :class="{ 'rotate-180': showDetailHutang }" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                </div>

                                <!-- GUNAKAN Intl.NumberFormat LANGSUNG -->
                                <p class="text-lg font-bold text-orange-600 mb-2"
                                    x-text="'- Rp ' + new Intl.NumberFormat('id-ID').format(totalHutang || 0)"></p>
                                <p class="text-xs text-orange-500 mb-3">Sampai {{ now()->format('d M Y') }}</p>

                                {{-- Detail Hutang --}}
                                <div x-show="showDetailHutang" x-transition class="border-t border-orange-200 pt-3">
                                    <p class="text-xs font-semibold text-orange-700 mb-2">Daftar Sabtu Belum Bayar:</p>
                                    <div class="space-y-2 max-h-60 overflow-y-auto">
                                        <template x-for="(hutang, index) in tanggalBelumBayar" :key="index">
                                            <div class="flex items-center justify-between bg-orange-100 rounded-lg p-2">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-orange-600 text-xs">▸</span>
                                                    <span class="text-xs text-orange-800"
                                                        x-text="hutang.format_indonesia"></span>
                                                </div>
                                                <span class="text-xs font-semibold text-orange-600">Rp 5.000</span>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="flex justify-between items-center mt-3 pt-2 border-t border-orange-200">
                                        <span class="text-xs text-orange-600 font-medium">
                                            Total: <span x-text="tanggalBelumBayar.length"></span> minggu
                                        </span>
                                        <span class="text-xs text-orange-600 font-medium">
                                            Rp <span
                                                x-text="new Intl.NumberFormat('id-ID').format((tanggalBelumBayar.length || 0) * 5000)"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Space Info Cards --}}
                            <div class="grid grid-cols-1 gap-3 mb-4">
                                {{-- Space Saat Ini --}}
                                <div class="bg-blue-50 border border-blue-200 rounded-xl p-3">
                                    <div class="flex items-center gap-2 mb-1">
                                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                                            </path>
                                        </svg>
                                        <span class="text-xs font-semibold text-blue-700">Space Saat Ini</span>
                                    </div>
                                    <p class="font-bold text-blue-900" x-text="spaceSaatIni"></p>
                                </div>

                                {{-- Space Asli (Only show if different or if sementara) --}}
                                <div x-show="spaceAsli && spaceAsli !== '-'"
                                    class="bg-amber-50 border border-amber-200 rounded-xl p-3">
                                    <div class="flex items-center gap-2 mb-1">
                                        <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                            </path>
                                        </svg>
                                        <span class="text-xs font-semibold text-amber-700">Space Asli (Tetap)</span>
                                    </div>
                                    <p class="font-bold text-amber-900" x-text="spaceAsli"></p>
                                </div>
                            </div>

                            {{-- Count Statistics --}}
                            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-gray-200">
                                <div class="bg-green-50 rounded-xl p-3 text-center">
                                    <div class="flex items-center justify-center gap-1 mb-1">
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-xs font-medium text-green-700">Total Masuk</span>
                                    </div>
                                    <div class="text-2xl font-bold text-green-600" x-text="totalMasuk"></div>
                                </div>
                                <div class="bg-red-50 rounded-xl p-3 text-center">
                                    <div class="flex items-center justify-center gap-1 mb-1">
                                        <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-xs font-medium text-red-700">Total Libur</span>
                                    </div>
                                    <div class="text-2xl font-bold text-red-600" x-text="totalLibur"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Lapak --}}
                <div id="anggota-lapak" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6 mb-6">
                    {{-- Header Section --}}
                    <div class="bg-white px-4 sm:px-6 py-5 sm:py-6 border-b border-gray-200">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-[#b59356] to-[#d4a574] rounded-2xl flex items-center justify-center shadow-lg transform hover:scale-105 transition-transform duration-300">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Space Pedagang</h3>
                                    <p class="text-xs sm:text-sm text-gray-500 mt-1">
                                        <span class="font-semibold text-[#b59356]">{{ count($lapaks) }}</span> lapak
                                        tersedia
                                        untuk pedagang kaki lima
                                    </p>
                                </div>
                            </div>

                            <!-- Legend -->
                            <div class="w-full sm:w-auto bg-white rounded-xl border border-gray-200 p-3 shadow-sm">
                                <p class="text-xs font-semibold text-gray-500 mb-2 sm:hidden">Keterangan:</p>
                                <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-x-4 gap-y-2 text-xs">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-3 h-3 bg-green-500 rounded-full shadow-sm"></span>
                                        <span class="text-gray-700 font-medium">Masuk</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-3 h-3 bg-yellow-400 rounded-full shadow-sm"></span>
                                        <span class="text-gray-700 font-medium">Menunggu</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-3 h-3 bg-red-400 rounded-full shadow-sm"></span>
                                        <span class="text-gray-700 font-medium">Libur</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 sm:pl-3 sm:border-l border-gray-300">
                                        <svg class="w-3.5 h-3.5 text-[#b59356]" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                            </path>
                                        </svg>
                                        <span class="text-gray-700 font-medium">Tetap</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-gray-700 font-medium">Sementara</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Lapak Container --}}
                    <div
                        class="flex gap-4 overflow-x-auto pb-4 px-1 scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
                        @foreach ($lapaks as $lapak)
                            @php
                                // Cek apakah nama lapak menggunakan pattern "Space [angka]"
                                $isSpaceWithNumber = preg_match('/^space\s*#?(\d+)$/i', $lapak['nama_lapak']);

                                $headerGradient = $isSpaceWithNumber
                                    ? 'bg-gradient-to-r from-[#b59356] to-[#d4a574]'
                                    : 'bg-gradient-to-r from-purple-600 to-pink-600';
                                $borderColor = $isSpaceWithNumber ? 'border-gray-200' : 'border-purple-300';
                            @endphp
                            <div class="flex-shrink-0 w-[132px] sm:w-[140px] md:w-[150px] bg-gradient-to-b from-gray-50 to-white border-2 border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300"
                                data-lapak-id="{{ $lapak->lapak_id }}" ondragover="event.preventDefault();"
                                ondrop="dropRombong(event, {{ $lapak->lapak_id }})">

                                {{-- Lapak Header dengan warna khusus --}}
                                <div class="{{ $headerGradient }} text-white px-3 py-2 rounded-t-lg">
                                    <h4 class="text-sm font-bold text-center truncate" title="{{ $lapak->nama_lapak }}">
                                        {{ Str::limit($lapak->nama_lapak, 12) }}
                                    </h4>
                                    <p class="text-[11px] text-center text-white/80 mt-0.5 truncate"
                                        title="{{ $lapak->posisi_lapak ?? 'Posisi belum diatur' }}">
                                        {{ Str::limit($lapak->posisi_lapak ?? 'Posisi belum diatur', 24) }}
                                    </p>
                                    <p class="text-xs text-center text-white/80 mt-0.5">
                                        {{ $lapak->rombongs->count() }} Anggota
                                    </p>
                                </div>

                                {{-- Rombong List --}}
                                <div class="rombong-container p-2 space-y-2 min-h-[120px]">
                                    @if ($lapak->rombongs->count() > 0)
                                        @php
                                            // Cek apakah sudah ada yang masuk atau libur di lapak ini
                                            $adaYangMasuk = false;
                                            $adaYangLibur = false;
                                            foreach ($lapak->rombongs as $rombong) {
                                                if (
                                                    $rombong->user &&
                                                    in_array($rombong->user->status ?? '', ['approve', 'disetujui'])
                                                ) {
                                                    $kehadiranCheck = \App\Models\kehadiran::where(
                                                        'user_id',
                                                        $rombong->user_id,
                                                    )
                                                        ->whereDate('tanggal', $tanggalAktif)
                                                        ->first();
                                                    if ($kehadiranCheck) {
                                                        if ($kehadiranCheck->status === 'masuk') {
                                                            $adaYangMasuk = true;
                                                            break;
                                                        } elseif ($kehadiranCheck->status === 'libur') {
                                                            $adaYangLibur = true;
                                                        }
                                                    }
                                                }
                                            }
                                        @endphp

                                        @foreach ($lapak->rombongs as $index => $item)
                                            @php
                                                $today = $tanggalAktif;
                                                $userName = 'User Tidak Ditemukan';
                                                $userStatus = 'unknown';
                                                $totalMasuk = 0;
                                                $totalLibur = 0;

                                                if ($item->user) {
                                                    $userName = $item->user->name;
                                                    $userStatus = $item->user->status ?? 'pending';
                                                    $totalMasuk = \App\Models\kehadiran::where(
                                                        'user_id',
                                                        $item->user_id,
                                                    )
                                                        ->where('status', 'masuk')
                                                        ->count();
                                                    $totalLibur = \App\Models\kehadiran::where(
                                                        'user_id',
                                                        $item->user_id,
                                                    )
                                                        ->where('status', 'libur')
                                                        ->count();
                                                }

                                                $kehadiran = null;
                                                if ($item->user_id) {
                                                    $kehadiran = \App\Models\kehadiran::where('user_id', $item->user_id)
                                                        ->whereDate('tanggal', $today)
                                                        ->first();
                                                }

                                                $urutanText = $index + 1;

                                                // ✅ CEK APAKAH INI ANGGOTA TETAP DI LAPAK INI
                                                $isTetap =
                                                    $item->jenis === 'tetap' &&
                                                    $item->lapak_asli_id == $lapak->lapak_id;
                                                $isSementara = $item->jenis === 'sementara';

                                                // Status Logic
                                                if (!$item->user || !in_array($userStatus, ['approve', 'disetujui'])) {
                                                    $cardClass = 'bg-gray-100 border-gray-300';
                                                    $statusText = $userStatus === 'pending' ? 'PENDING' : 'TIDAK AKTIF';
                                                    $statusBadge = 'bg-gray-500';
                                                    $statusIcon = '⏳';
                                                } else {
                                                    $cardClass = 'bg-white border-gray-200';
                                                    $statusText = 'MENUNGGU';
                                                    $statusBadge = 'bg-gray-400';
                                                    $statusIcon = '⏱️';

                                                    if ($kehadiran) {
                                                        if ($kehadiran->status == 'masuk') {
                                                            $cardClass =
                                                                'bg-green-50 border-green-300 ring-2 ring-green-200';
                                                            $statusText = 'MASUK';
                                                            $statusBadge = 'bg-green-500';
                                                            $statusIcon = '✓';
                                                        } elseif ($kehadiran->status == 'libur') {
                                                            $cardClass = 'bg-red-50 border-red-300';
                                                            $statusText = 'LIBUR';
                                                            $statusBadge = 'bg-red-400';
                                                            $statusIcon = '✗';
                                                        }
                                                    } else {
                                                        if ($adaYangMasuk || @$adaYangLibur) {
                                                            $cardClass = 'bg-yellow-50 border-yellow-300';
                                                            $statusText = 'MENUNGGU';
                                                            $statusBadge = 'bg-yellow-400';
                                                            $statusIcon = '⏱️';
                                                        } elseif ($index === 0) {
                                                            $cardClass = 'bg-yellow-50 border-yellow-300 animate-pulse';
                                                            $statusText = 'GILIRAN';
                                                            $statusBadge = 'bg-yellow-500';
                                                            $statusIcon = '⚡';
                                                        }
                                                    }
                                                }

                                                // ✅ OVERRIDE CARD CLASS UNTUK ANGGOTA TETAP (tambah ring gold)
                                                if ($isTetap) {
                                                    $cardClass .= ' ring-2 ring-[#b59356]';
                                                }

                                                $fotoRombong = $item->foto_rombong
                                                    ? asset('storage/' . $item->foto_rombong)
                                                    : asset('img/no-image.png');

                                                // HITUNG TOTAL HUTANG IURAN UNTUK USER INI
                                                $totalHutangUser = 0;
                                                $tanggalBelumBayarUser = [];

                                                if ($item->user) {
                                                    $userCreatedAt = $item->user->created_at;
                                                    $startDate = \Carbon\Carbon::parse($userCreatedAt);
                                                    $endDate = now();

                                                    // Cari Sabtu pertama
                                                    $currentSabtu = $startDate->copy();
                                                    if (!$currentSabtu->isSaturday()) {
                                                        $currentSabtu->next(\Carbon\Carbon::SATURDAY);
                                                    }

                                                    // Hitung semua Sabtu sampai hari ini
                                                    $nominalIuran = 5000;
                                                    while ($currentSabtu <= $endDate) {
                                                        $sudahBayar = \App\Models\IuranBulanan::where(
                                                            'user_id',
                                                            $item->user_id,
                                                        )
                                                            ->where('tanggal_sabtu', $currentSabtu->format('Y-m-d'))
                                                            ->where('status', 'lunas')
                                                            ->exists();

                                                        if (!$sudahBayar) {
                                                            $totalHutangUser += $nominalIuran;
                                                            $tanggalBelumBayarUser[] = [
                                                                'tanggal' => $currentSabtu->format('Y-m-d'),
                                                                'format_indonesia' => $currentSabtu
                                                                    ->locale('id')
                                                                    ->isoFormat('D MMMM YYYY'),
                                                            ];
                                                        }

                                                        $currentSabtu->addWeek();
                                                    }
                                                }

                                                $hutangData = [
                                                    'total' => $totalHutangUser,
                                                    'tanggal_belum_bayar' => $tanggalBelumBayarUser,
                                                ];
                                            @endphp

                                            <div class="relative {{ $cardClass }} border-2 rounded-xl p-2 cursor-pointer hover:shadow-lg transition-all duration-200"
                                                draggable="true"
                                                ondragstart="dragRombong(event, {{ $item->rombong_id }}, {{ $lapak->lapak_id }})"
                                                data-user-id="{{ $item->user_id }}"
                                                @click="
                                                open = true; 
                                                foto = '{{ $fotoRombong }}'; 
                                                nama = '{{ $item->nama_jualan }}';
                                                pemilik = '{{ $userName }}';
                                                status = '{{ $statusText }}';
                                                totalMasuk = {{ $totalMasuk }};
                                                totalLibur = {{ $totalLibur }}; 
                                                spaceSaatIni = '{{ $lapak->nama_lapak }}';
                                                spaceAsli = '{{ $item->lapakAsli->nama_lapak ?? '-' }}';
                                                jenis = '{{ $item->jenis }}';
                                                totalHutang = {{ $hutangData['total'] }};
                                                tanggalBelumBayar = {{ json_encode($hutangData['tanggal_belum_bayar']) }}
                                            ">

                                                {{-- Badge Urutan --}}
                                                <div
                                                    class="absolute -top-2 -left-2 {{ $statusBadge }} text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center shadow-md z-10">
                                                    {{ $urutanText }}
                                                </div>

                                                {{-- ✅ BADGE TETAP/SEMENTARA - Hanya tampil untuk urutan 1 ATAU sementara --}}
                                                @if (($index === 0 && $isTetap) || $isSementara)
                                                    @if ($isTetap)
                                                        <div
                                                            class="absolute -top-2 -right-2 bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white text-xs font-bold px-2 py-1 rounded-full flex items-center gap-1 shadow-lg z-10">
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path
                                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                </path>
                                                            </svg>
                                                            <span>TETAP</span>
                                                        </div>
                                                    @elseif($isSementara)
                                                        <div
                                                            class="absolute -top-2 -right-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full flex items-center gap-1 shadow-lg z-10">
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                                    clip-rule="evenodd"></path>
                                                            </svg>
                                                            <span>SEMENTARA</span>
                                                        </div>
                                                    @endif
                                                @endif

                                                {{-- Content --}}
                                                <div class="flex flex-col items-center gap-1.5">
                                                    {{-- Avatar/Foto --}}
                                                    <div
                                                        class="w-12 h-12 rounded-lg overflow-hidden border-2 {{ $isTetap ? 'border-[#b59356]' : 'border-white' }} shadow-sm">
                                                        <img src="{{ $fotoRombong }}" alt="{{ $item->nama_jualan }}"
                                                            class="w-full h-full object-cover">
                                                    </div>

                                                    {{-- Info --}}
                                                    <div class="text-center w-full">
                                                        <p class="text-xs font-bold text-gray-900 truncate flex items-center justify-center gap-1"
                                                            title="{{ $item->nama_jualan }}">
                                                            @if ($index === 0 && $isTetap)
                                                                <svg class="w-3 h-3 text-[#b59356]" fill="currentColor"
                                                                    viewBox="0 0 20 20">
                                                                    <path
                                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                    </path>
                                                                </svg>
                                                            @endif
                                                            <span>{{ Str::limit($item->nama_jualan, 10) }}</span>
                                                        </p>
                                                        <p class="text-xs text-gray-500 truncate"
                                                            title="{{ $userName }}">
                                                            {{ Str::limit($userName, 10) }}
                                                        </p>
                                                    </div>

                                                    {{-- Stats --}}
                                                    {{-- Stats dengan hutang --}}
                                                    <div class="flex flex-col gap-1 w-full">
                                                        <div class="flex items-center gap-1.5 justify-center">
                                                            <span
                                                                class="flex items-center gap-0.5 bg-green-100 text-green-700 px-1.5 py-0.5 rounded-full text-xs font-semibold">
                                                                <svg class="w-3 h-3" fill="currentColor"
                                                                    viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd"
                                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                        clip-rule="evenodd"></path>
                                                                </svg>
                                                                {{ $totalMasuk }}
                                                            </span>
                                                            <span
                                                                class="flex items-center gap-0.5 bg-red-100 text-red-700 px-1.5 py-0.5 rounded-full text-xs font-semibold">
                                                                <svg class="w-3 h-3" fill="currentColor"
                                                                    viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd"
                                                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                                        clip-rule="evenodd"></path>
                                                                </svg>
                                                                {{ $totalLibur }}
                                                            </span>
                                                        </div>

                                                        {{-- Area hutang dengan tinggi tetap --}}
                                                        <div class="h-7 flex items-center justify-center">
                                                            @if ($totalHutangUser > 0)
                                                                <div
                                                                    class="flex items-center justify-center gap-1 bg-orange-50 border border-orange-200 rounded-md px-2 py-1 w-full">
                                                                    <span class="text-xs font-semibold text-orange-700">
                                                                        - Rp
                                                                        {{ number_format($totalHutangUser, 0, ',', '.') }}
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="flex flex-col items-center justify-center py-8 text-gray-400">
                                            <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                </path>
                                            </svg>
                                            <p class="text-xs text-center font-medium">Belum ada<br>anggota</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- form tambah anggota --}}
            @if ($buttonAnggotaAktif)
                @php
                    // ✅ CEK APAKAH USER SUDAH JADI ANGGOTA SEMENTARA
                    $sudahSementara =
                        Auth::user()->rombong &&
                        Auth::user()->rombong->jenis === 'sementara' &&
                        Auth::user()->rombong->lapak_asli_id != Auth::user()->rombong->lapak_id;

                    // ✅ CEK APAKAH SUDAH KONFIRMASI HARI INI
                    $sudahKonfirmasiHariIni = \App\Models\kehadiran::where('user_id', Auth::id())
                        ->whereDate('tanggal', $tanggalAktif)
                        ->whereIn('status', ['masuk', 'libur'])
                        ->exists();
                @endphp

                @if ($sudahSementara)
                    {{-- ✅ USER SUDAH JADI ANGGOTA SEMENTARA - TAMPILKAN INFO SUKSES --}}
                    <div class="bg-green-50 rounded-lg shadow-lg p-4 mb-4 border border-green-200">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-lg mb-2 text-green-800">🎉 Berhasil Merebut Lapak!</h3>
                                <p class="text-green-700 text-sm mb-2">
                                    Anda sekarang menjadi <strong>anggota sementara</strong> di
                                    <strong>{{ Auth::user()->rombong->lapak->nama_lapak ?? 'lapak baru' }}</strong>
                                </p>
                                <p class="text-green-600 text-xs">
                                    Besok jam 06:00 akan otomatis kembali ke space tetap Anda.
                                </p>
                            </div>
                        </div>
                    </div>
                @elseif ($sudahKonfirmasiHariIni)
                    {{-- ✅ SUDAH KONFIRMASI HARI INI - TAMPILKAN INFO --}}
                    <div class="bg-blue-50 rounded-lg shadow-lg p-4 mb-4 border border-blue-200">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-lg mb-2 text-blue-800">Sudah Konfirmasi Hari Ini</h3>
                                <p class="text-blue-700 text-sm">
                                    Anda sudah melakukan konfirmasi kehadiran. Pengajuan ke lapak lain tidak tersedia.
                                </p>
                            </div>
                        </div>
                    </div>
                @elseif (!Auth::user()->rombong || !Auth::user()->rombong->nama_jualan)
                    {{-- ✅ BELUM LENGKAPI PROFIL --}}
                    <div class="bg-blue-50 rounded-lg shadow-lg p-4 mb-4 border border-blue-200">
                        <h3 class="font-semibold text-lg mb-3 text-blue-800">📝 Lengkapi Profil Dulu</h3>
                        <div class="bg-blue-100 p-3 rounded-lg mb-3">
                            <p class="text-blue-700 text-sm">
                                <strong>Untuk mengajukan ke lapak manapun, Anda harus lengkapi profil terlebih
                                    dahulu:</strong>
                            </p>
                            <ul class="list-disc list-inside text-blue-600 text-xs mt-2 space-y-1">
                                <li>Buat rombong dengan nama usaha</li>
                                <li>Upload foto rombong (opsional)</li>
                                <li>Setelah itu bisa mengajukan ke lapak manapun</li>
                            </ul>
                        </div>
                        <a href="{{ route('user.profile.edit') }}"
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg w-full hover:bg-blue-600 transition inline-block text-center">
                            📝 Lengkapi Profil Sekarang
                        </a>
                    </div>
                @else
                    {{-- ✅ TAMPILKAN FORM PENGAJUAN --}}
                    <div id="formTambah" class="bg-white rounded-lg shadow-lg p-4 mb-4">
                        <h3 class="font-semibold text-lg mb-3">Ajukan Menjadi Anggota Sementara</h3>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <div class="text-sm text-blue-700">
                                    <p class="font-medium mb-1">📢 Sistem Rebutan Lapak Kosong:</p>
                                    <ul class="space-y-1 text-xs">
                                        <li>• <strong>SEMUA USER</strong> bisa mengajukan ketika ada lapak yang semua
                                            anggotanya libur</li>
                                        <li>• Sistem rebutan: yang pertama akan jadi <strong>anggota sementara</strong></li>
                                        <li>• Manfaatkan kesempatan ketika lapak kosong untuk mendapat giliran jualan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- Form Pengajuan --}}
                        <form id="rombongForm" action="{{ route('user.rombong.store') }}" method="POST">
                            @csrf

                            <div class="mb-2">
                                <label class="block text-sm font-medium">Pilih Lapak</label>
                                <select name="lapak_id" id="lapak_id"
                                    class="form-control py-2 px-2 border rounded-lg w-full" required>
                                    <option value="">-- Pilih Lapak --</option>
                                    @foreach ($lapaks as $lapak)
                                        @if (!str_contains(strtolower($lapak->nama_lapak), 'parkir'))
                                            <option value="{{ $lapak->lapak_id }}">{{ $lapak->nama_lapak }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="block text-sm font-medium">Nama Usaha</label>
                                <input type="text" name="nama_jualan" id="nama_jualan"
                                    class="w-full border rounded-lg px-3 py-2"
                                    value="{{ Auth::user()->rombong->nama_jualan }}" required>
                            </div>

                            {{-- ✅ KEMBALIKAN KE type="submit" --}}
                            <button type="submit" id="submitRombongBtn"
                                class="bg-blue-500 text-white px-4 py-2 rounded-lg w-full hover:bg-blue-600 transition disabled:opacity-50">
                                Ajukan Permohonan
                            </button>
                        </form>

                        <div id="responseMessage" class="mt-2 text-sm"></div>
                    </div>
                @endif
            @endif

            {{-- tombol konfirmasi kehadiran --}}
            <div class="bg-white rounded-lg shadow p-4 sm:p-6 mb-6">
                <!-- Header -->
                <div class="mb-5">
                    <h3 class="text-xl font-semibold text-gray-900">Konfirmasi Kehadiran</h3>
                    <p class="text-gray-600 mt-1">Konfirmasi kehadiran Anda hari ini</p>
                </div>

                @if ($showBatasWaktu)
                    <!-- Batas Waktu -->
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-4">
                        <p class="font-medium text-orange-900 mb-1">Perhatian</p>
                        <p class="text-orange-800">{{ $statusKonfirmasi['pesan'] }}</p>
                    </div>
                @endif

                @if (!$sudahKonfirmasiHariIni && $buttonKonfirmasiAktif)
                    <!-- Info -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-5">
                        <pre class="whitespace-pre-wrap text-blue-900 font-semibold leading-relaxed">
    {{ $statusKonfirmasi['pesan'] }}
                        </pre>
                    </div>

                    <!-- Messages -->
                    @if (session('success'))
    <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                            <p class="text-green-800">{{ session('success') }}</p>
                        </div>
    @endif

                    @if (session('error'))
    <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                            <p class="text-red-800">{{ session('error') }}</p>
                        </div>
    @endif

                    <!-- Buttons -->
                    <form id="kehadiranForm" action="{{ route('user.kehadiran.konfirmasi') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" id="statusInput">

                        <div class="grid grid-cols-2 gap-3">
                            <button type="button"
                                onclick="document.getElementById('statusInput').value='masuk'; this.form.submit();"
                                class="bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-medium transition">
                                Hadir
                            </button>

                            <button type="button"
                                onclick="document.getElementById('statusInput').value='libur'; this.form.submit();"
                                class="bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-medium transition">
                                Libur
                            </button>
                        </div>
                    </form>
@elseif (!$buttonKonfirmasiAktif && !$sudahKonfirmasiHariIni)
    <!-- Menunggu -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="font-medium text-gray-900 mb-1">
                            {{ $statusKonfirmasi['status'] === 'menunggu_giliran' ? 'Menunggu Giliran' : 'Status Kehadiran' }}
                        </p>
                        <p class="text-gray-700">{{ $statusKonfirmasi['pesan'] }}</p>
                    </div>
@else
    <!-- Sudah Konfirmasi -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="font-medium text-gray-900 mb-3">Status Kehadiran Hari Ini</p>
                        @if ($kehadiranHariIni)
                            <div class="flex items-center gap-3">
                                <span
                                    class="px-4 py-2 rounded-lg font-medium
                        {{ $kehadiranHariIni->status == 'masuk' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $kehadiranHariIni->status == 'masuk' ? 'Hadir' : 'Libur' }}
                                </span>
                                @if ($kehadiranHariIni->waktu_konfirmasi)
    <span class="text-gray-600">
                                        {{ \Carbon\Carbon::parse($kehadiranHariIni->waktu_konfirmasi)->format('H:i') }}
                                    </span>
    @endif
                            </div>
                            @if ($isLewatJam12 && $kehadiranHariIni && $kehadiranHariIni->status == 'libur')
    <p class="text-sm text-orange-600 mt-3">Otomatis dikonfirmasi libur karena melewati batas waktu
                                </p>
    @endif
@else
    <p class="text-gray-600">Status tidak tersedia</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- history kehadiran --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-900 text-lg">Rekap Kehadiran</h3>
                        <p class="text-sm text-gray-500 mt-1">7 hari terakhir</p>
                    </div>
                    <a href="{{ route('user.history') }}"
                        class="text-gray-600 hover:text-gray-900 text-sm font-medium flex items-center gap-1 transition-colors">
                        Lihat semua
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <div class="overflow-hidden rounded-lg border border-gray-200 min-w-[620px] sm:min-w-0">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="text-left py-3 px-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Hari/Tanggal
                                </th>
                                <th class="text-left py-3 px-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Waktu
                                </th>
                                <th class="text-left py-3 px-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Status
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($historyKehadiran as $item)
    <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-3 px-4 text-sm text-gray-900">
                                        @php
                                            $tanggal = \Carbon\Carbon::parse($item->tanggal);
                                            $hariIndonesia = [
                                                'Sunday' => 'Minggu',
                                                'Monday' => 'Senin',
                                                'Tuesday' => 'Selasa',
                                                'Wednesday' => 'Rabu',
                                                'Thursday' => 'Kamis',
                                                'Friday' => 'Jumat',
                                                'Saturday' => 'Sabtu',
                                            ];
                                            $hari = $hariIndonesia[$tanggal->format('l')] ?? $tanggal->format('l');
                                        @endphp
                                        <div class="font-medium">{{ $hari }}</div>
                                        <div class="text-gray-500 text-xs">{{ $tanggal->format('d M Y') }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600">
                                        @if ($item->waktu_konfirmasi)
    {{ \Carbon\Carbon::parse($item->waktu_konfirmasi)->format('H:i') }}
@else
    <span class="text-gray-400">-</span>
    @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        @if ($item->status == 'masuk')
    <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Hadir
                                            </span>
@elseif ($item->status == 'libur')
    <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                                Libur
                                            </span>
@else
    <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Menunggu
                                            </span>
    @endif
                                    </td>
                                </tr>
                        @empty
                                <tr>
                                    <td colspan="3" class="py-8 px-4 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                </path>
                                            </svg>
                                            <p class="text-sm font-medium text-gray-500">Belum ada data kehadiran</p>
                                            <p class="text-xs text-gray-400 mt-1">Data kehadiran akan muncul di sini</p>
                                        </div>
                                    </td>
                                </tr>
    @endforelse
                        </tbody>
                    </table>
                    </div>
                </div>

                <!-- Summary -->
                @if ($historyKehadiran->count() > 0)
    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="flex items-center justify-between text-sm text-gray-600">
                            <span>Total: {{ $historyKehadiran->count() }} hari</span>
                            <div class="flex items-center gap-4">
                                @php
                                    $totalMasuk = $historyKehadiran->where('status', 'masuk')->count();
                                    $totalLibur = $historyKehadiran->where('status', 'libur')->count();
                                @endphp
                                <span class="flex items-center gap-1">
                                    <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                    Hadir: {{ $totalMasuk }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                                    Libur: {{ $totalLibur }}
                                </span>
                            </div>
                        </div>
                    </div>
    @endif
            </div>

            {{-- rekapan keuangan (read-only untuk user) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-900 text-lg">Rekapan Keuangan Kas Paguyuban</h3>
                        <p class="text-sm text-gray-500 mt-1">Ringkasan transaksi terbaru</p>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 flex-shrink-0">
                        <span class="flex items-center gap-1">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                            Pemasukan
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="w-2 h-2 bg-gray-500 rounded-full"></span>
                            Pengeluaran
                        </span>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto -mx-6 px-6">
                    <div class="overflow-hidden rounded-lg border border-gray-200 min-w-max max-h-[500px] overflow-y-auto">
                        <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="text-left py-3 px-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th class="text-left py-3 px-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Jenis
                                </th>
                                <th class="text-right py-3 px-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Jumlah
                                </th>
                                <th class="text-left py-3 px-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Keterangan
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($keuangans as $item)
    <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-3 px-4 text-sm text-gray-900">
                                        @php
                                            $tanggal = \Carbon\Carbon::parse($item->tanggal);
                                            $hariIndonesia = [
                                                'Sunday' => 'Minggu',
                                                'Monday' => 'Senin',
                                                'Tuesday' => 'Selasa',
                                                'Wednesday' => 'Rabu',
                                                'Thursday' => 'Kamis',
                                                'Friday' => 'Jumat',
                                                'Saturday' => 'Sabtu',
                                            ];
                                            $hari = $hariIndonesia[$tanggal->format('l')] ?? $tanggal->format('l');
                                        @endphp
                                        <div class="font-medium">{{ $hari }}</div>
                                        <div class="text-gray-500 text-xs">{{ $tanggal->format('d M Y') }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if ($item->jenis == 'pemasukan')
    <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                Pemasukan
                                            </span>
@else
    <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M20 12H4"></path>
                                                </svg>
                                                Pengeluaran
                                            </span>
    @endif
                                    </td>
                                    <td
                                        class="py-3 px-4 text-sm font-medium text-right {{ $item->jenis == 'pemasukan' ? 'text-emerald-600' : 'text-gray-600' }}">
                                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600">
                                        {{ $item->keterangan ?: '-' }}
                                    </td>
                                </tr>
                        @empty
                                <tr>
                                    <td colspan="4" class="py-8 px-4 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                                </path>
                                            </svg>
                                            <p class="text-sm font-medium text-gray-500">Belum ada data keuangan</p>
                                            <p class="text-xs text-gray-400 mt-1">Transaksi akan muncul di sini</p>
                                        </div>
                                    </td>
                                </tr>
    @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                @if ($keuangans->count() > 0)
    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-sm text-gray-600">
                            <span class="font-medium">Total: {{ $keuangans->count() }} transaksi</span>
                            <div class="flex items-center gap-4 flex-wrap">
                                @php
                                    $totalPemasukan = $keuangans->where('jenis', 'pemasukan')->sum('jumlah');
                                    $totalPengeluaran = $keuangans->where('jenis', 'pengeluaran')->sum('jumlah');
                                @endphp
                                <span class="flex items-center gap-1 font-medium text-emerald-600 whitespace-nowrap">
                                    <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                                </span>
                                <span class="flex items-center gap-1 font-medium text-gray-600 whitespace-nowrap">
                                    <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4">
                                        </path>
                                    </svg>
                                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
    @endif
            </div>

            {{-- sidebar --}}
            <div class="fixed inset-0 bg-black/50 z-40" x-show="openSidebar" x-transition.opacity
                @click="openSidebar = false">
            </div>

            {{-- aside --}}
            <aside
                class="fixed top-0 left-0 w-80 h-full bg-white shadow-2xl z-50 transform -translate-x-full transition-all duration-500 ease-in-out"
                :class="{ 'translate-x-0': openSidebar }" x-show="openSidebar"
                x-transition:enter="transition ease-out duration-500" x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-400"
                x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">

                <!-- Overlay Background -->
                <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-white"></div>

                <!-- Content -->
                <div class="relative z-10 h-full flex flex-col">

                    <!-- Header -->
                    <div class="p-6 border-b border-gray-100 bg-white/80 backdrop-blur-sm">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-[#b59356] to-[#d4a574] rounded-xl flex items-center justify-center shadow-lg transform transition-transform duration-300 hover:scale-105">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h16"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-semibold text-gray-900 text-lg">Menu Navigasi</h2>
                                    <p class="text-xs text-gray-500 mt-0.5">Dashboard User</p>
                                </div>
                            </div>
                            <button @click="openSidebar = false"
                                class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all duration-300 transform hover:rotate-90">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-1 p-6 space-y-1 overflow-y-auto">
                        <div class="space-y-1" x-data="{ selected: '{{ request()->routeIs('user.dashboard') ? 'beranda' : '' }}' }">
                            <a href="{{ route('user.dashboard') }}"
                                class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-xl transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'beranda' }"
                                @click="selected = 'beranda'">
                                <!-- Animated Background -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <!-- Icon -->
                                <div class="w-6 h-6 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'beranda', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'beranda' }">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                        </path>
                                    </svg>
                                </div>
                                <!-- Text -->
                                <span class="font-medium transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'beranda', 'group-hover:text-[#b59356]': selected !== 'beranda' }">
                                    Beranda
                                </span>
                                <!-- Active Indicator -->
                                <div class="ml-auto w-2 h-2 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'beranda', 'opacity-0': selected !== 'beranda' }">
                                </div>
                            </a>

                            <a href="{{ route('user.profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-xl transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'profil' }"
                                @click="selected = 'profil'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'profil', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'profil' }">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <span class="font-medium transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'profil', 'group-hover:text-[#b59356]': selected !== 'profil' }">
                                    Profil
                                </span>
                                <div class="ml-auto w-2 h-2 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'profil', 'opacity-0': selected !== 'profil' }">
                                </div>
                            </a>

                            <a href="{{ route('user.history') }}"
                                class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-xl transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'kehadiran' }"
                                @click="selected = 'kehadiran'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'kehadiran', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'kehadiran' }">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-medium transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'kehadiran', 'group-hover:text-[#b59356]': selected !== 'kehadiran' }">
                                    Rekap Kehadiran
                                </span>
                                <div class="ml-auto w-2 h-2 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'kehadiran', 'opacity-0': selected !== 'kehadiran' }">
                                </div>
                            </a>

                            <a href="{{ route('user.keuangan') }}"
                                class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-xl transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'keuangan' }"
                                @click="selected = 'keuangan'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'keuangan', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'keuangan' }">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-medium transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'keuangan', 'group-hover:text-[#b59356]': selected !== 'keuangan' }">
                                    Rekap Keuangan
                                </span>
                                <div class="ml-auto w-2 h-2 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'keuangan', 'opacity-0': selected !== 'keuangan' }">
                                </div>
                            </a>

                            <a href="{{ route('pedagang.produk.index') }}"
                                class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-xl transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'produk' }"
                                @click="selected = 'produk'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'produk', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'produk' }">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-medium transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'produk', 'group-hover:text-[#b59356]': selected !== 'produk' }">
                                    Produk Saya
                                </span>
                                <div class="ml-auto w-2 h-2 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'produk', 'opacity-0': selected !== 'produk' }">
                                </div>
                            </a>
                        </div>
                    </nav>

                    <!-- Logout Section -->
                    <div class="p-6 border-t border-gray-100 bg-white/80 backdrop-blur-sm">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                        <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="w-full flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-red-50 hover:to-red-100 rounded-xl transition-all duration-300 group relative overflow-hidden border border-red-200 hover:border-red-300">
                            <!-- Animated Background -->
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-red-500 to-red-600 opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                            </div>
                            <!-- Icon -->
                            <div
                                class="w-6 h-6 flex items-center justify-center text-red-400 group-hover:text-red-600 transition-all duration-300 transform group-hover:scale-110">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                            </div>
                            <!-- Text -->
                            <span
                                class="font-medium text-red-600 group-hover:text-red-700 transition-colors duration-300 relative z-10">
                                Keluar
                            </span>
                        </button>
                    </div>

                    <!-- Footer -->
                    <div class="p-4 border-t border-gray-100 bg-white/50 backdrop-blur-sm">
                        <div class="text-center">
                            <p class="text-xs text-gray-400 font-medium">© 2024 PKL Subuh Berkah</p>
                            <p class="text-xs text-gray-400 mt-1">v1.0.0</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        <!-- Bottom Navigation (mobile) -->
            <nav class="bg-white border-t p-2 grid grid-cols-6 gap-0 fixed bottom-0 w-full z-30 md:hidden">
            <a href="{{ route('user.dashboard') }}" class="flex flex-col items-center text-gray-500">
                <x-heroicon-o-home class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356">
                </x-heroicon-o-home>
                <span class="text-xs">Beranda</span>
            </a>
            <a href="{{ route('user.profile.edit') }}" class="flex flex-col items-center text-gray-500">
                <x-heroicon-o-user class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356">
                </x-heroicon-o-user>
                <span class="text-xs">Profil</span>
            </a>
                <a href="{{ route('pedagang.orders.index') }}" class="flex flex-col items-center text-gray-500">
                    <x-heroicon-o-receipt-percent class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356">
                    </x-heroicon-o-receipt-percent>
                    <span class="text-xs">Pesanan</span>
                </a>
                <a href="{{ route('pedagang.pendapatan.index') }}" class="flex flex-col items-center text-gray-500">
                    <x-heroicon-o-banknotes class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356">
                    </x-heroicon-o-banknotes>
                    <span class="text-xs">Pendapatan</span>
                </a>
                <a href="{{ route('user.iuran.index') }}" class="flex flex-col items-center text-gray-500">
                    <x-heroicon-o-banknotes class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356">
                    </x-heroicon-o-banknotes>
                    <span class="text-xs">Iuran</span>
                </a>
                <a href="{{ route('user.pengaduan.index') }}" class="flex flex-col items-center text-gray-500">
                    <svg class="h-6 w-6 mb-1" fill="none" stroke="#b59356" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                    <span class="text-xs">Aduan</span>
                </a>
            <button @click="openSidebar = true" class="flex flex-col items-center text-gray-500">
                <x-heroicon-s-bars-3 class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356">
                </x-heroicon-s-bars-3>
                <span class="text-xs">Menu</span>
            </button>
        </nav>
        </div>

        @section('scripts')
        {{-- ✅ Prevent Flash --}}
        <script>
            (function() {
                'use strict';

                // 1. Hide modals IMMEDIATELY
                function hideModals() {
                    document.querySelectorAll('[x-show="open"]').forEach(el => {
                        el.style.display = 'none';
                        el.style.visibility = 'hidden';
                    });
                }

                // Execute now
                hideModals();

                // Execute on DOM ready (if not loaded yet)
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', hideModals);
                }

                // 2. Show after Alpine ready
                document.addEventListener('alpine:init', () => {
                    setTimeout(() => {
                        document.querySelectorAll('[x-show="open"]').forEach(el => {
                            el.style.visibility = 'visible';
                        });
                    }, 100);
                });
            })();
        </script>
        {{-- ✅ SCRIPT UTAMA --}}
        <script>
            const AppState = {
                initialized: false,
                inFlightKehadiran: false,
                inFlightRombong: false,
                csrfToken: null,

                init() {
                    if (this.initialized) return false;
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (!meta) return false;
                    this.csrfToken = meta.getAttribute('content');
                    this.initialized = true;
                    return true;
                },

                reset() {
                    this.inFlightKehadiran = false;
                    this.inFlightRombong = false;
                }
            };

            function getCsrfToken() {
                return AppState.csrfToken || '';
            }

            function fetchWithTimeout(url, options = {}, timeout = 10000) {
                return Promise.race([
                    fetch(url, options),
                    new Promise((_, reject) => setTimeout(() => reject(new Error('Timeout')), timeout))
                ]);
            }

            function showNotification(type, message) {
                document.querySelectorAll('.app-notification').forEach(el => el.remove());
                const n = document.createElement('div');
                n.className =
                    `app-notification fixed top-4 right-4 p-4 rounded-lg shadow-lg z-[9999] ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white transition-all`;
                n.innerHTML =
                    `<div class="flex items-center gap-2"><span>${type === 'success' ? '✓' : '✗'}</span><span>${message}</span></div>`;
                document.body.appendChild(n);
                setTimeout(() => {
                    n.style.opacity = '0';
                    setTimeout(() => n.remove(), 300);
                }, 3000);
            }

            function debounce(func, wait) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            function updateButtonColors() {
                fetchWithTimeout('/api/kehadiran/status', {
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'Accept': 'application/json'
                    }
                }).then(r => r.json()).then(data => {
                    if (Array.isArray(data)) {
                        data.forEach(item => {
                            document.querySelectorAll(`button[data-rombong-id="${item.rombong_id}"]`).forEach(
                                btn => {
                                    let bg = 'rgb(209,213,219)',
                                        txt = 'rgb(107,114,128)';
                                    if (item.status === 'masuk') {
                                        bg = 'rgb(34,197,94)';
                                        txt = 'white';
                                    } else if (item.status === 'libur') {
                                        bg = 'rgb(248,113,113)';
                                        txt = 'white';
                                    } else if (item.isActive && !item.isPast12) {
                                        bg = 'rgb(234,179,8)';
                                        txt = 'white';
                                    }
                                    btn.style.backgroundColor = bg;
                                    btn.style.color = txt;
                                });
                        });
                    }
                }).catch(e => console.error('Update colors error:', e));
            }

            const debouncedUpdate = debounce(updateButtonColors, 500);

            function initKehadiranForm() {
                const form = document.getElementById('kehadiranForm');
                if (!form) return;
                const newForm = form.cloneNode(true);
                form.parentNode.replaceChild(newForm, form);
                newForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (AppState.inFlightKehadiran) return;
                    AppState.inFlightKehadiran = true;
                    const formData = new FormData(newForm);
                    fetchWithTimeout(newForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': getCsrfToken(),
                            'Accept': 'application/json'
                        },
                        body: formData
                    }).then(r => r.json()).then(data => {
                        if (data?.success) {
                            showNotification('success', 'Kehadiran dikonfirmasi');
                            setTimeout(() => window.location.reload(), 1500);
                        } else {
                            showNotification('error', data.message || 'Gagal');
                            AppState.inFlightKehadiran = false;
                        }
                    }).catch(e => {
                        showNotification('error', 'Error: ' + e.message);
                        AppState.inFlightKehadiran = false;
                    });
                });
            }

            function initRombongForm() {
                const form = document.getElementById('rombongForm');
                if (!form) return;
                const newForm = form.cloneNode(true);
                form.parentNode.replaceChild(newForm, form);
                newForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (AppState.inFlightRombong) return;
                    AppState.inFlightRombong = true;
                    const formData = new FormData(newForm);
                    const msgBox = document.getElementById('responseMessage');
                    const submitBtn = newForm.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="animate-pulse">⏳ Memproses...</span>';
                    fetchWithTimeout(newForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': getCsrfToken(),
                            'Accept': 'application/json'
                        },
                        body: formData
                    }, 15000).then(r => r.json()).then(data => {
                        if (data?.success) {
                            showNotification('success', data.message);
                            if (data.auto_approved || data.hide_form) {
                                setTimeout(() => window.location.reload(), 1000);
                            } else {
                                newForm.reset();
                                if (msgBox) msgBox.innerHTML =
                                    `<span class="text-green-600">${data.message}</span>`;
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalText;
                                AppState.inFlightRombong = false;
                            }
                        } else {
                            showNotification('error', data.message || 'Gagal');
                            if (msgBox) msgBox.innerHTML = `<span class="text-red-600">${data.message}</span>`;
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                            AppState.inFlightRombong = false;
                        }
                    }).catch(e => {
                        showNotification('error', 'Error: ' + e.message);
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        AppState.inFlightRombong = false;
                    });
                });
            }

            function initLapakValidation() {
                const select = document.getElementById('lapak_id');
                const errorMsg = document.getElementById('lapakErrorMsg');
                if (!select) return;
                const newSelect = select.cloneNode(true);
                select.parentNode.replaceChild(newSelect, select);
                const validate = debounce(function(lapakId) {
                    if (!lapakId) {
                        if (errorMsg) errorMsg.style.display = 'none';
                        return;
                    }
                    if (errorMsg) {
                        errorMsg.innerHTML = '<span class="text-blue-600">Mengecek...</span>';
                        errorMsg.style.display = 'block';
                    }
                    fetch(`/user/validate-pengajuan/${lapakId}`)
                        .then(r => r.json())
                        .then(data => {
                            if (errorMsg) {
                                if (data?.success === false) {
                                    errorMsg.innerHTML = `<span class="text-orange-600">${data.pesan}</span>`;
                                } else {
                                    errorMsg.style.display = 'none';
                                }
                            }
                        });
                }, 300);
                newSelect.addEventListener('change', e => validate(e.target.value));
            }

            function initApp() {
                if (!AppState.init()) return;
                const checkAlpine = () => {
                    if (typeof Alpine !== 'undefined') {
                        initKehadiranForm();
                        initRombongForm();
                        initLapakValidation();
                        updateButtonColors();
                        setInterval(() => {
                            if (!AppState.inFlightKehadiran && !AppState.inFlightRombong) debouncedUpdate();
                        }, 30000);
                    } else {
                        setTimeout(checkAlpine, 50);
                    }
                };
                checkAlpine();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initApp);
            } else {
                initApp();
            }

            window.addEventListener('beforeunload', () => AppState.reset());
        </script>

        @if ($produkChartData->count() > 0)
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
            <script>
                window.addEventListener('load', function() {
                    const canvas = document.getElementById('produkTerlarisChart');
                    if (!canvas || typeof Chart === 'undefined') return;

                    const labels = @json($produkChartData->pluck('nama_produk')->values());
                    const values = @json($produkChartData->pluck('total_terjual')->map(fn ($item) => (int) $item)->values());

                    const colors = labels.map((_, index) => {
                        const palette = [
                            '#b59356',
                            '#7c3aed',
                            '#0ea5e9',
                            '#10b981',
                            '#f97316',
                        ];

                        return palette[index % palette.length];
                    });

                    new Chart(canvas, {
                        type: 'bar',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Item terjual',
                                data: values,
                                backgroundColor: colors,
                                borderRadius: 10,
                                borderSkipped: false,
                                barThickness: 28,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false,
                                },
                                tooltip: {
                                    callbacks: {
                                        label(context) {
                                            return `${context.parsed.y} terjual`;
                                        }
                                    }
                                },
                            },
                            scales: {
                                x: {
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 11,
                                        },
                                        maxRotation: 0,
                                        minRotation: 0,
                                    },
                                    grid: {
                                        display: false,
                                    },
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        color: '#6b7280',
                                        precision: 0,
                                    },
                                    grid: {
                                        color: 'rgba(229, 231, 235, 0.8)',
                                    },
                                },
                            },
                        },
                    });
                });
            </script>
        @endif

        {{-- ✅ Popup --}}
        @if (session('show_popup'))
        <script>
            window.addEventListener('load', function() {
                setTimeout(() => {
                    const isMobile = window.innerWidth <= 768;
                    Swal.fire({
                        html: `<div style="width:100%;text-align:center;"><img src="{{ asset('img/ecosistem.jpg') }}" style="width:100%;max-height:85vh;object-fit:contain;border-radius:${isMobile?'8px':'12px'}"></div>`,
                        width: isMobile ? '95%' : '60%',
                        padding: isMobile ? '5px' : '15px',
                        background: 'transparent',
                        showConfirmButton: false,
                        showCloseButton: true,
                        backdrop: 'rgba(0,0,0,0.85)',
                        didOpen: () => {
                            const btn = document.querySelector('.swal2-close');
                            if (btn) {
                                btn.style.cssText =
                                    `position:fixed!important;top:${isMobile?'10px':'20px'}!important;right:${isMobile?'10px':'20px'}!important;color:white!important;background:rgba(220,38,38,0.9)!important;border-radius:50%!important;width:${isMobile?'40px':'48px'}!important;height:${isMobile?'40px':'48px'}!important;font-size:${isMobile?'24px':'28px'}!important;display:flex!important;align-items:center!important;justify-content:center!important;`;
                            }
                        }
                    });
                }, 500);
            });
        </script>
        @endif
    @endsection
