@extends('master.masterAdmin')
@section('title', 'Dashboard - Admin')
@section('content')

    <div class="min-h-screen bg-gray-100 flex flex-col"
        x-data="{ openSidebar: false, showKas: true, showAnggota: true, showGrafik: true, showWaiting: true, showPengaduan: true }">
        <!-- Navbar -->
        <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white shadow-lg relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-black/5"></div>
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>

            <div class="relative z-10 px-6 py-4">
                <div class="flex items-center justify-between">
                    <!-- Logo & Brand -->
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-4">
                            <!-- Logo Container -->
                            <div
                                class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg border border-white/20 transform hover:scale-105 transition-transform duration-300">
                                <img src="{{ asset('img/logo2.png') }}" alt="logo"
                                    class="w-8 h-8 object-contain filter brightness-0 invert">
                            </div>

                            <!-- Brand Text -->
                            <div>
                                <h1 class="text-xl font-semibold tracking-tight text-white">Dashboard Admin</h1>
                                <p class="text-white/80 text-sm font-medium mt-0.5 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Selamat datang, {{ Auth::user()->name ?? 'Admin' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Konten Utama -->
        <div class="flex-1 overflow-y-auto p-4">
            <div class="mx-auto w-full max-w-5xl space-y-4">
            {{-- Ringkasan Keuangan --}}
            {{-- MANAJEMEN KAS CONTAINER --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                <button type="button" @click="showKas = !showKas"
                    class="w-full flex items-center justify-between gap-3 p-6 text-left hover:bg-gray-50 transition-colors duration-200">
                    <div class="flex items-center gap-3">
                        <h3 class="text-xl font-bold text-gray-900">Manajemen Kas</h3>
                        <span class="text-xs font-medium text-gray-500 hidden sm:inline">Klik untuk buka/tutup</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-[#b59356]">Keuangan</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300" :class="{ 'rotate-180': !showKas }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>

                <div x-show="showKas" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="px-6 pb-6">
                    {{-- KAS CARDS GRID --}}
                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    {{-- Pemasukan --}}
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-green-700 uppercase tracking-wide">Pemasukan</span>
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V9.414l-4.293 4.293a1 1 0 01-1.414-1.414L13.586 8H12z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-lg sm:text-xl font-bold text-green-700">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
                    </div>

                    {{-- Pengeluaran --}}
                    <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-4 border border-red-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-red-700 uppercase tracking-wide">Pengeluaran</span>
                            <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 13a1 1 0 110 2H3a1 1 0 01-1-1V9a1 1 0 112 0v3.586l4.293-4.293a1 1 0 011.414 1.414L6.414 12H8z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-lg sm:text-xl font-bold text-red-700">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                    </div>

                    {{-- Saldo --}}
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Saldo</span>
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></path>
                            </svg>
                        </div>
                        <p class="text-lg sm:text-xl font-bold text-blue-700">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</p>
                    </div>

                    {{-- Status Keuangan --}}
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 border border-purple-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-purple-700 uppercase tracking-wide">Status</span>
                            <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-purple-700">
                            {{ $saldoAkhir >= 0 ? 'Sehat ✓' : 'Defisit' }}
                        </p>
                    </div>
                    </div>
                </div>
            </div>

            {{-- MANAJEMEN ANGGOTA CONTAINER --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                <button type="button" @click="showAnggota = !showAnggota"
                    class="w-full flex items-center justify-between gap-3 p-6 text-left hover:bg-gray-50 transition-colors duration-200">
                    <div class="flex items-center gap-3">
                        {{-- <div class="w-10 h-10 bg-gradient-to-br from-sky-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.5 1.5H5.75A2.75 2.75 0 003 4.25v11.5A2.75 2.75 0 005.75 18.5h8.5a2.75 2.75 0 002.75-2.75V6.5a.75.75 0 00-1.5 0v9.25a1.25 1.25 0 01-1.25 1.25h-8.5a1.25 1.25 0 01-1.25-1.25V4.25a1.25 1.25 0 011.25-1.25H10.5a.75.75 0 000-1.5z"></path>
                                <path d="M13.75 1a.75.75 0 01.75.75v2a.75.75 0 01-1.5 0v-2A.75.75 0 0113.75 1z"></path>
                            </svg>
                        </div> --}}
                        <h3 class="text-xl font-bold text-gray-900">Manajemen Anggota</h3>
                    </div>
                    <svg class="w-5 h-5 text-gray-500 transition-transform duration-300" :class="{ 'rotate-180': !showAnggota }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="showAnggota" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="px-6 pb-6">
                    {{-- ANGGOTA CARDS GRID --}}
                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    {{-- Total User --}}
                    <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-lg p-4 border border-indigo-200 cursor-pointer hover:shadow-md transition-shadow"
                        onclick="window.location.href='{{ route('admin.user.index') }}'">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-indigo-700 uppercase tracking-wide">Total User</span>
                            <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                            </svg>
                        </div>
                        <p class="text-lg sm:text-xl font-bold text-indigo-700">{{ $totalTetap + $totalSementara }}</p>
                    </div>

                    {{-- Anggota Tetap --}}
                    <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-lg p-4 border border-amber-200 cursor-pointer hover:shadow-md transition-shadow"
                        onclick="window.location.href='{{ route('admin.user.index') }}'">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-amber-700 uppercase tracking-wide">Tetap</span>
                            <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-2.77 3.066 3.066 0 00-3.58 3.03A3.066 3.066 0 006.267 3.455zm9.8 6.984a4.001 4.001 0 11-8 0 4 4 0 018 0zm.464 6.44a5.338 5.338 0 00-9.464-9.465 5.338 5.338 0 009.464 9.465zm2.897-9.26a5.403 5.403 0 11-10.806 0 5.403 5.403 0 0110.806 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-lg sm:text-xl font-bold text-amber-700">{{ $totalTetap }}</p>
                    </div>

                    {{-- Anggota Sementara --}}
                    <div class="bg-gradient-to-br from-cyan-50 to-cyan-100 rounded-lg p-4 border border-cyan-200 cursor-pointer hover:shadow-md transition-shadow"
                        onclick="window.location.href='{{ route('admin.user.index') }}'">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-cyan-700 uppercase tracking-wide">Sementara</span>
                            <svg class="w-4 h-4 text-cyan-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00-.293.707l-.001.009a1 1 0 101.497 1.32l.003-.004c.017-.003.033-.01.05-.018l3.5-2a1 1 0 00-.5-1.856H11V6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-lg sm:text-xl font-bold text-cyan-700">{{ $totalSementara }}</p>
                    </div>

                    {{-- Waiting List --}}
                    {{-- <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-4 border border-orange-200 cursor-pointer hover:shadow-md transition-shadow"
                        onclick="window.location.href='{{ route('admin.waitinglist') }}'">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-orange-700 uppercase tracking-wide">Waiting List</span>
                            <svg class="w-4 h-4 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"></path>
                                <path fill-rule="evenodd" d="M3 7h14v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm0 9v2h14v-2H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-lg sm:text-xl font-bold text-orange-700">{{ $pendingApprovals->count() }}</p>
                    </div> --}}
                    </div>
                </div>
            </div>

            {{-- PENGADUAN CONTAINER --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                <button type="button" @click="showPengaduan = !showPengaduan"
                    class="w-full flex items-center justify-between gap-3 p-6 text-left hover:bg-gray-50 transition-colors duration-200">
                    <div class="flex items-center gap-3">
                        <h3 class="text-xl font-bold text-gray-900">Pengaduan Pedagang</h3>
                        <span class="text-xs font-medium text-gray-500 hidden sm:inline">Klik untuk buka/tutup</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-[#b59356]">Tindak Lanjut</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300" :class="{ 'rotate-180': !showPengaduan }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>

                <div x-show="showPengaduan" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="px-6 pb-6">
                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-lg p-4 border border-amber-200 cursor-pointer hover:shadow-md transition-shadow"
                            onclick="window.location.href='{{ route('admin.pengaduan.index') }}'">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-amber-700 uppercase tracking-wide">Total</span>
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                </svg>
                            </div>
                            <p class="text-lg sm:text-xl font-bold text-amber-700">{{ $totalPengaduan }}</p>
                        </div>

                        <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-4 border border-orange-200 cursor-pointer hover:shadow-md transition-shadow"
                            onclick="window.location.href='{{ route('admin.pengaduan.index', ['status' => 'baru']) }}'">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-orange-700 uppercase tracking-wide">Baru</span>
                                <svg class="w-4 h-4 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"></path>
                                </svg>
                            </div>
                            <p class="text-lg sm:text-xl font-bold text-orange-700">{{ $pengaduanBaru }}</p>
                        </div>

                        <div class="bg-gradient-to-br from-sky-50 to-sky-100 rounded-lg p-4 border border-sky-200 cursor-pointer hover:shadow-md transition-shadow"
                            onclick="window.location.href='{{ route('admin.pengaduan.index', ['status' => 'diproses']) }}'">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-sky-700 uppercase tracking-wide">Diproses</span>
                                <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </div>
                            <p class="text-lg sm:text-xl font-bold text-sky-700">{{ $pengaduanDiproses }}</p>
                        </div>

                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200 cursor-pointer hover:shadow-md transition-shadow"
                            onclick="window.location.href='{{ route('admin.pengaduan.index', ['status' => 'selesai']) }}'">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-green-700 uppercase tracking-wide">Selesai</span>
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <p class="text-lg sm:text-xl font-bold text-green-700">{{ max(0, $totalPengaduan - $pengaduanBaru - $pengaduanDiproses) }}</p>
                        </div>
                    </div>

                    <div class="mt-4 bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <div>
                                <h4 class="text-sm font-semibold text-slate-900">Pengaduan Terbaru</h4>
                                <p class="text-xs text-slate-500">Data pengaduan yang baru masuk ke sistem</p>
                            </div>
                            <a href="{{ route('admin.pengaduan.index') }}" class="text-xs font-semibold text-[#b59356] hover:text-[#9b7d47]">
                                Lihat semua
                            </a>
                        </div>

                        @if ($recentPengaduans->isNotEmpty())
                            <div class="space-y-3">
                                @foreach ($recentPengaduans as $pengaduan)
                                    <a href="{{ route('admin.pengaduan.show', $pengaduan) }}"
                                        class="block bg-white border border-slate-200 rounded-lg p-3 hover:border-[#b59356] hover:shadow-sm transition-all duration-200">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-900 truncate">
                                                    {{ $pengaduan->judul }}
                                                </p>
                                                <p class="text-xs text-slate-500 mt-0.5 truncate">
                                                    {{ $pengaduan->user->name ?? 'User tidak ditemukan' }}
                                                    @if ($pengaduan->lapak)
                                                        • {{ $pengaduan->lapak->nama_lapak }}
                                                    @endif
                                                </p>
                                            </div>
                                            <span class="shrink-0 text-[11px] px-2 py-1 rounded-full font-semibold {{ $pengaduan->status_badge_color ?? 'bg-gray-100 text-gray-700' }}">
                                                {{ $pengaduan->status_label ?? $pengaduan->status }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-600 mt-2 line-clamp-2">
                                            {{ \Illuminate\Support\Str::limit($pengaduan->deskripsi, 120) }}
                                        </p>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-lg border border-dashed border-slate-300 bg-white p-5 text-center">
                                <p class="text-sm font-medium text-slate-700">Belum ada data pengaduan.</p>
                                <p class="text-xs text-slate-500 mt-1">Saat ada pengaduan baru, data akan tampil di sini.</p>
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
                tokoProfile: {},
                tokoProducts: [],
                status: '',
                totalMasuk: 0,
                totalLibur: 0,
                spaceSaatIni: '',
                spaceAsli: '',
                jenis: '',
                totalHutang: 0,
                tanggalBelumBayar: [],
                showDetailHutang: false,
            }">

                {{-- Detail Rombong (Modal) --}}
                <div x-show="open" x-transition
                    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto relative">
                        {{-- Header dengan Gradient --}}
                        <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-6 py-4 sticky top-0 z-10">
                            <button @click="open=false; showDetailHutang = false; "
                                class="absolute top-4 right-4 text-white hover:text-red-200 transition-colors z-20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                            <h3 class="text-xl font-bold text-white">Detail Anggota</h3>
                        </div>

                        <div class="p-6">
                            {{-- Foto & Info Utama --}}
                            <div class="text-center mb-6">
                                <div class="relative inline-block mb-4">
                                    <img :src="foto" alt="Foto Rombong"
                                        class="w-32 h-32 object-cover mx-auto rounded-2xl border-4 border-gray-100 shadow-lg">
                                    <!--{{-- Badge Jenis --}}-->
                                    <!--<div class="absolute -bottom-2 -right-2 px-3 py-1 rounded-full text-xs font-bold shadow-lg"-->
                                    <!--    :class="{-->
                                                                                                                <!--        'bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white': jenis === 'tetap',-->
                                                                                                                <!--        'bg-gradient-to-r from-blue-500 to-blue-600 text-white': jenis === 'sementara'-->
                                                                                                                <!--    }">-->
                                    <!--    <span x-show="jenis === 'tetap'" class="flex items-center gap-1">-->
                                    <!--        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">-->
                                    <!--            <path-->
                                    <!--                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">-->
                                    <!--            </path>-->
                                    <!--        </svg>-->
                                    <!--        TETAP-->
                                    <!--    </span>-->
                                    <!--    <span x-show="jenis === 'sementara'" class="flex items-center gap-1">-->
                                    <!--        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">-->
                                    <!--            <path fill-rule="evenodd"-->
                                    <!--                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"-->
                                    <!--                clip-rule="evenodd"></path>-->
                                    <!--        </svg>-->
                                    <!--        SEMENTARA-->
                                    <!--    </span>-->
                                    <!--</div>-->
                                </div>
                                <h4 class="font-bold text-xl text-gray-900 mb-1" x-text="nama"></h4>
                                <p class="text-sm text-gray-600 mb-3" x-text="'Pemilik: ' + pemilik"></p>
                            </div>

                            {{-- TAMBAHAN: Total Hutang Iuran dengan Detail --}}
                            <div x-show="totalHutang > 0" class="bg-orange-50 border border-orange-200 rounded-xl p-4 mb-4">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold text-orange-800">Total Hutang Iuran</span>
                                    </div>
                                    <button @click="showDetailHutang = !showDetailHutang"
                                        class="text-orange-600 hover:text-orange-800 text-sm font-medium flex items-center gap-1">
                                        <span x-text="showDetailHutang ? 'Sembunyikan' : 'Lihat Detail'"></span>
                                        <svg class="w-4 h-4 transition-transform"
                                            :class="{ 'rotate-180': showDetailHutang }" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                </div>

                                <!-- GUNAKAN Intl.NumberFormat LANGSUNG -->
                                <p class="text-lg font-bold text-orange-600 mb-2"
                                    x-text="'Rp -' + new Intl.NumberFormat('id-ID').format(totalHutang || 0)"></p>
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

                            {{-- Profil Toko --}}
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-4">
                                <h5 class="text-sm font-semibold text-slate-800 mb-3">Profil Toko</h5>
                                <div class="grid grid-cols-1 gap-2 text-xs sm:text-sm">
                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">Nama Toko</span>
                                        <span class="font-semibold text-slate-800 text-right" x-text="tokoProfile.nama_jualan || '-'"></span>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">Pemilik</span>
                                        <span class="font-semibold text-slate-800 text-right" x-text="tokoProfile.pemilik || '-'"></span>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">No. Telepon</span>
                                        <span class="font-semibold text-slate-800 text-right" x-text="tokoProfile.no_telp || '-'"></span>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">Jenis</span>
                                        <span class="font-semibold text-slate-800 text-right capitalize" x-text="tokoProfile.jenis || '-'"></span>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="text-slate-500">Alamat</span>
                                        <span class="font-semibold text-slate-800" x-text="tokoProfile.alamat || '-'"></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Produk Toko --}}
                            <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 mb-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="text-sm font-semibold text-indigo-800">Produk Toko</h5>
                                    <span class="text-xs text-indigo-600" x-text="((tokoProducts && tokoProducts.length) ? tokoProducts.length : 0) + ' produk'"></span>
                                </div>

                                <template x-if="!tokoProducts || tokoProducts.length === 0">
                                    <p class="text-xs text-indigo-700">Belum ada produk terdaftar.</p>
                                </template>

                                <div class="space-y-2 max-h-52 overflow-y-auto" x-show="tokoProducts && tokoProducts.length > 0">
                                    <template x-for="(produk, idx) in tokoProducts" :key="idx">
                                        <div class="bg-white border border-indigo-100 rounded-lg p-2.5">
                                            <div class="flex items-start justify-between gap-2">
                                                <p class="text-xs sm:text-sm font-semibold text-gray-800" x-text="produk.nama_produk"></p>
                                                <span class="text-[10px] px-2 py-0.5 rounded-full"
                                                    :class="produk.is_available ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'"
                                                    x-text="produk.is_available ? 'Aktif' : 'Nonaktif'"></span>
                                            </div>
                                            <div class="flex items-center justify-between mt-1 text-[11px] sm:text-xs">
                                                <span class="font-bold text-[#b59356]" x-text="produk.harga_format"></span>
                                                <span class="text-gray-600" x-text="'Stok: ' + (produk.stok ?? 0)"></span>
                                            </div>
                                        </div>
                                    </template>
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
                                        <span class="text-xs font-semibold text-blue-700">Space Sementara</span>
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
                                        <span class="text-xs font-semibold text-amber-700">Space Asli</span>
                                    </div>
                                    <p class="font-bold text-amber-900" x-text="spaceAsli"></p>
                                </div>
                            </div>

                            {{-- Count Statistics --}}
                            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-gray-200 mb-6">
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

                {{-- Grafik Pedagang Terbanyak Hari Ini --}}
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-6">
                    <button type="button" @click="showGrafik = !showGrafik"
                        class="w-full bg-gradient-to-r from-[#c8a76a] to-[#a88954] px-4 sm:px-5 py-3 text-left text-white flex items-center justify-between gap-3">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <div class="bg-white/20 p-1 rounded-md">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3v18h18M7 14l3-3 4 4 5-6"></path>
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="text-white font-semibold text-sm">Pedagang dengan Pesanan Terbanyak Hari Ini</h2>
                                    <p class="text-white/80 text-xs">Grafik 5 pedagang teratas berdasarkan jumlah pesanan</p>
                                </div>
                            </div>

                            <div class="text-right text-white/90 text-xs">
                                <div class="font-semibold">{{ $topPedagangSummary->sum('total_orders') }} pesanan</div>
                                <div>{{ now()->locale('id')->isoFormat('D MMMM YYYY') }}</div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-white transition-transform duration-300" :class="{ 'rotate-180': !showGrafik }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="showGrafik" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        class="p-4 sm:p-5">
                    @if ($topPedagangSummary->isNotEmpty())
                        <div class="grid gap-4 lg:grid-cols-4">
                            <div class="lg:col-span-2 h-64 sm:h-72 bg-gray-50 rounded-xl border border-gray-100 p-3">
                                <canvas id="topPedagangChart"></canvas>
                            </div>

                            <div class="lg:col-span-2 space-y-3 max-h-72 overflow-y-auto pr-1">
                                @foreach ($topPedagangSummary as $index => $pedagang)
                                    <div class="rounded-xl border border-gray-100 bg-white p-3 shadow-sm">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="text-xs font-semibold text-[#b59356]">#{{ $index + 1 }}</p>
                                                <h3 class="text-sm font-semibold text-gray-900">{{ $pedagang['nama'] }}</h3>
                                                <p class="text-xs text-gray-500 mt-0.5">
                                                    {{ number_format($pedagang['total_orders']) }} pesanan hari ini
                                                </p>
                                            </div>

                                            <div class="text-right">
                                                <p class="text-sm font-bold text-gray-900">{{ number_format($pedagang['total_orders']) }}</p>
                                                <p class="text-[11px] text-gray-500">pesanan</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="p-6 text-center text-gray-500">
                            Belum ada pesanan hari ini.
                        </div>
                    @endif
                    </div>
                </div>

                {{-- Lapak --}}
                <div id="anggota-lapak" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6 mb-6"
                    x-data="{ spaceOpen: true }">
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

                    <button type="button" @click="spaceOpen = !spaceOpen"
                        class="w-full mt-4 mb-4 flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-left hover:bg-gray-100 transition-colors duration-200">
                        <span class="font-semibold text-gray-800">Klik untuk buka/tutup Space Pedagang</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform duration-300" :class="{ 'rotate-180': !spaceOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="spaceOpen" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2">
                    <!-- lapak Container -->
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

                            <div class="flex-shrink-0 w-[140px] bg-gradient-to-b from-gray-50 to-white border-2 {{ $borderColor }} rounded-xl shadow-md hover:shadow-xl transition-all duration-300"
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

                                <!-- Rombong List -->
                                <div class="rombong-container p-2 space-y-2 min-h-[120px]">
                                    @if ($lapak->rombongs->count() > 0)
                                        @php
                                            // ✅ PERBAIKAN: Gunakan tanggal aktif kehadiran (reset jam 8:29 AM)
                                            $now = now();
                                            if ($now->hour < 8 || ($now->hour == 8 && $now->minute < 29)) {
                                                // Sebelum jam 8:29 → Masih hari kemarin
                                                $tanggalAktif = $now->copy()->subDay()->toDateString();
                                            } else {
                                                // Setelah jam 8:29 → Hari ini
                                                $tanggalAktif = $now->toDateString();
                                            }

                                            // Cek apakah sudah ada yang masuk di lapak ini
                                            $adaYangMasuk = false;
                                            foreach ($lapak->rombongs as $rombong) {
                                                if (
                                                    $rombong->user &&
                                                    in_array($rombong->user->status ?? '', ['approve', 'disetujui'])
                                                ) {
                                                    $kehadiranCheck = \App\Models\kehadiran::where(
                                                        'user_id',
                                                        $rombong->user_id,
                                                    )
                                                        ->whereDate('tanggal', now()->toDateString())
                                                        ->where('status', 'masuk')
                                                        ->exists();
                                                    if ($kehadiranCheck) {
                                                        $adaYangMasuk = true;
                                                        break;
                                                    }
                                                }
                                            }
                                        @endphp

                                        @foreach ($lapak->rombongs as $index => $item)
                                            @php
                                                // ✅ PERBAIKAN: Gunakan tanggal aktif kehadiran (reset jam 8:29 AM)
                                                $now = now();
                                                if ($now->hour < 8 || ($now->hour == 8 && $now->minute < 29)) {
                                                    // Sebelum jam 8:29 → Masih hari kemarin
                                                    $today = $now->copy()->subDay()->toDateString();
                                                } else {
                                                    // Setelah jam 8:29 → Hari ini
                                                    $today = $now->toDateString();
                                                }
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
                                                        if ($adaYangMasuk) {
                                                            $cardClass = 'bg-gray-50 border-gray-200';
                                                            $statusText = 'MENUNGGU';
                                                            $statusBadge = 'bg-gray-400';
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

                                                // ✅ PERBAIKAN PATH GAMBAR - Support 2 lokasi berbeda
                                                $fotoRombong = asset('img/no-image.png');
                                                if ($item->foto_rombong) {
                                                    $pathToCheck = $item->foto_rombong;

                                                    // Jika path sudah lengkap dengan 'storage/', langsung pakai
                                                    if (Str::startsWith($pathToCheck, 'storage/')) {
                                                        $fotoRombong = asset($pathToCheck);
                                                    }
                                                    // Cek apakah file ada di public/ langsung (tanpa storage/)
                                                    elseif (file_exists(public_path($pathToCheck))) {
                                                        $fotoRombong = asset($pathToCheck);
                                                    }
                                                    // Jika tidak ada di public/, coba tambah prefix 'storage/'
                                                    else {
                                                        $fotoRombong = asset('storage/' . $pathToCheck);
                                                    }
                                                }

                                                // HITUNG TOTAL HUTANG IURAN UNTUK USER INI
                                                $totalHutangUser = 0;
                                                $tanggalBelumBayarUser = [];

                                                if ($item->user) {
                                                    $hutangData = $hutangPerUser[$item->user_id] ?? [
                                                        'total' => 0,
                                                        'tanggal_belum_bayar' => [],
                                                    ];
                                                    $totalHutangUser = $hutangData['total'] ?? 0;
                                                    $tanggalBelumBayarUser = $hutangData['tanggal_belum_bayar'] ?? [];
                                                }

                                                $tokoProfile = [
                                                    'nama_jualan' => $item->nama_jualan ?? '-',
                                                    'pemilik' => $userName,
                                                    'alamat' => $item->user->alamat ?? '-',
                                                    'no_telp' => $item->user->no_telp ?? '-',
                                                    'jenis' => $item->jenis ?? '-',
                                                ];

                                                $produkToko = [];
                                                if ($item->user && $item->user->relationLoaded('produks')) {
                                                    $produkToko = $item->user->produks
                                                        ->sortByDesc('created_at')
                                                        ->take(6)
                                                        ->map(function ($produk) {
                                                            return [
                                                                'nama_produk' => $produk->nama_produk,
                                                                'harga_format' => $produk->harga_format,
                                                                'stok' => $produk->stok,
                                                                'is_available' => (bool) $produk->is_available,
                                                                'is_in_stock' => (bool) $produk->is_in_stock,
                                                            ];
                                                        })
                                                        ->values()
                                                        ->toArray();
                                                }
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
                                                tokoProfile = @js($tokoProfile);
                                                tokoProducts = @js($produkToko);
                                                status = '{{ $statusText }}';
                                                totalMasuk = {{ $totalMasuk }};
                                                totalLibur = {{ $totalLibur }}; 
                                                spaceSaatIni = '{{ $lapak->nama_lapak }}';
                                                spaceAsli = '{{ $item->lapakAsli->nama_lapak ?? '-' }}';
                                                jenis = '{{ $item->jenis }}';
                                                totalHutang = {{ $totalHutangUser }};
                                                tanggalBelumBayar = {{ json_encode($tanggalBelumBayarUser) }};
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

                                                        @if ($totalHutangUser > 0)
                                                            <div
                                                                class="flex items-center justify-center gap-1 bg-orange-50 border border-orange-200 rounded-md px-2 py-1">
                                                                <span class="text-xs font-semibold text-orange-700">
                                                                    Rp -{{ number_format($totalHutangUser, 0, ',', '.') }}
                                                                </span>
                                                            </div>
                                                        @endif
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

                {{-- Custom Scrollbar Styles --}}
                <style>
                    .scrollbar-thin::-webkit-scrollbar {
                        height: 6px;
                    }

                    .scrollbar-thin::-webkit-scrollbar-track {
                        background: #f1f1f1;
                        border-radius: 10px;
                    }

                    .scrollbar-thin::-webkit-scrollbar-thumb {
                        background: #b59356;
                        border-radius: 10px;
                    }

                    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
                        background: #a38346;
                    }
                </style>
            </div>


            {{-- Waiting List Akun --}}
            <div class="mt-4 mb-4">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <button type="button" @click="showWaiting = !showWaiting"
                        class="w-full bg-gradient-to-r from-[#c8a76a] to-[#a88954] px-4 sm:px-5 py-3 text-left text-white flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <div class="bg-white/20 p-1 rounded-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-white font-semibold text-sm">Waiting List</h2>
                                <p class="text-white/80 text-xs">
                                    <span id="pending-count">{{ $pendingApprovals->count() }}</span> pending
                                </p>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-white transition-transform duration-300" :class="{ 'rotate-180': !showWaiting }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="showWaiting" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2">
                    <!-- Bulk Action Bar -->
                    <div id="bulk-action-bar" class="hidden bg-blue-50 border-b border-blue-200 px-4 py-2.5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" id="select-all"
                                    class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                <span class="text-sm text-gray-700">
                                    <span id="selected-count">0</span> dipilih
                                </span>
                            </div>

                            <div class="flex gap-2">
                                <button onclick="bulkApprove()"
                                    class="bg-green-500 hover:bg-green-600 text-white text-xs font-medium py-1.5 px-3 rounded-lg flex items-center gap-1 shadow-sm">
                                    ✔ Setujui
                                </button>

                                <button onclick="bulkReject()"
                                    class="bg-red-500 hover:bg-red-600 text-white text-xs font-medium py-1.5 px-3 rounded-lg flex items-center gap-1 shadow-sm">
                                    ✖ Tolak
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- List Content -->
                    <div class="divide-y divide-gray-100">
                        @forelse($pendingApprovals as $waiting)
                            <div class="p-3 hover:bg-gray-50 transition waiting-item"
                                data-id="{{ $waiting->waiting_list_id }}">
                                <div class="flex items-start gap-3">

                                    <!-- Checkbox -->
                                    <div class="pt-1">
                                        <input type="checkbox"
                                            class="waiting-checkbox w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500"
                                            data-id="{{ $waiting->waiting_list_id }}"
                                            data-name="{{ $waiting->user->name }}"
                                            data-lapak="{{ $waiting->lapak->nama_lapak ?? 'N/A' }}">
                                    </div>

                                    <!-- Avatar -->
                                    <div
                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-[#c8a76a] to-[#a88954]
                                    flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                                        {{ strtoupper(substr($waiting->user->name, 0, 1)) }}
                                    </div>

                                    <!-- Info -->
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-900 text-sm truncate">
                                            {{ $waiting->user->name }}
                                        </p>
                                        <p class="text-xs text-gray-500 truncate">
                                            {{ $waiting->user->email }}
                                        </p>

                                        <p class="text-xs text-gray-600 mt-1 truncate flex items-center gap-1">
                                            <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                                            </svg>
                                            📍 {{ $waiting->lapak->nama_lapak ?? 'Belum memilih' }}
                                        </p>

                                        <!-- Actions -->
                                        <div class="flex gap-2 mt-2">
                                            <form method="POST"
                                                action="{{ route('admin.anggota.approve', $waiting->waiting_list_id) }}"
                                                class="flex-1 approve-form-waiting">
                                                @csrf
                                                <button type="button"
                                                    onclick="handleApproveWaiting(event, this, '{{ $waiting->user->name }}', '{{ $waiting->lapak->nama_lapak ?? 'N/A' }}')"
                                                    class="w-full bg-green-500 hover:bg-green-600 text-white text-xs py-1.5 rounded-md shadow-sm">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form method="POST"
                                                action="{{ route('admin.anggota.reject', $waiting->waiting_list_id) }}"
                                                class="flex-1 reject-form-waiting">
                                                @csrf
                                                <button type="button"
                                                    onclick="handleRejectWaiting(event, this, '{{ $waiting->user->name }}')"
                                                    class="w-full bg-red-500 hover:bg-red-600 text-white text-xs py-1.5 rounded-md shadow-sm">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center">
                                <div
                                    class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <p class="text-gray-500 text-sm font-medium">Tidak ada akun pending</p>
                                <p class="text-gray-400 text-xs">Semua sudah diproses</p>
                            </div>
                        @endforelse
                    </div>
                    </div>

                </div>
            </div>

            </div>


        </div>

        {{-- Sidebar --}}
        <div class="fixed inset-0 bg-grey bg-opacity-50 z-40" x-show="openSidebar" x-transition.opacity
            @click="openSidebar = false">
        </div>

        {{-- Aside --}}
        <aside
            class="fixed top-1 bottom-1 left-1 w-[17.75rem] max-w-[calc(100vw-0.5rem)] bg-white shadow-2xl rounded-2xl z-50 transform -translate-x-full transition-all duration-500 ease-in-out overflow-hidden"
            :class="{ 'translate-x-0': openSidebar }" x-show="openSidebar"
            x-transition:enter="transition ease-out duration-500" x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-400"
            x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">

            <!-- Overlay Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-white"></div>

            <!-- Content -->
            <div class="relative z-10 h-full flex flex-col overflow-hidden">

                <!-- Header -->
                <div class="p-2.5 border-b border-gray-100 bg-white/80 backdrop-blur-sm">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 bg-gradient-to-br from-[#b59356] to-[#d4a574] rounded-xl flex items-center justify-center shadow-lg transform transition-transform duration-300 hover:scale-105">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-semibold text-gray-900 text-base leading-tight">Menu Admin</h2>
                                <p class="text-[11px] text-gray-500 mt-0.5 leading-tight">Panel Administrasi</p>
                            </div>
                        </div>
                        <button @click="openSidebar = false"
                            class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all duration-300 transform hover:rotate-90">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                                    :class="{ 'text-[#b59356]': selected === 'beranda', 'group-hover:text-[#b59356]': selected !== 'beranda' }">
                                    Beranda
                                </span>
                                <!-- Active Indicator -->
                                <div class="ml-auto w-1.5 h-1.5 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'beranda', 'opacity-0': selected !== 'beranda' }">
                                </div>
                            </a>

                            <!-- Manajemen User -->
                            <a href="{{ route('admin.user.index') }}"
                                class="flex items-center gap-2.5 px-3 py-2 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-lg transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'user' }"
                                @click="selected = 'user'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-5 h-5 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'user', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'user' }">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-medium text-sm transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'user', 'group-hover:text-[#b59356]': selected !== 'user' }">
                                    Manajemen User
                                </span>
                                <div class="ml-auto w-1.5 h-1.5 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'user', 'opacity-0': selected !== 'user' }">
                                </div>
                            </a>

                            <!-- Manajemen Lapak -->
                            <a href="{{ route('admin.lapak.index') }}"
                                class="flex items-center gap-2.5 px-3 py-2 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-lg transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'lapak' }"
                                @click="selected = 'lapak'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-5 h-5 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'lapak', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'lapak' }">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-medium text-sm transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'lapak', 'group-hover:text-[#b59356]': selected !== 'lapak' }">
                                    Manajemen Lapak
                                </span>
                                <div class="ml-auto w-1.5 h-1.5 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'lapak', 'opacity-0': selected !== 'lapak' }">
                                </div>
                            </a>

                            <!-- Manajemen Keuangan -->
                            <a href="{{ route('admin.keuangan.index') }}"
                                class="flex items-center gap-2.5 px-3 py-2 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-lg transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'keuangan' }"
                                @click="selected = 'keuangan'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-5 h-5 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'keuangan', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'keuangan' }">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-medium text-sm transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'keuangan', 'group-hover:text-[#b59356]': selected !== 'keuangan' }">
                                    Manajemen Keuangan
                                </span>
                                <div class="ml-auto w-1.5 h-1.5 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'keuangan', 'opacity-0': selected !== 'keuangan' }">
                                </div>
                            </a>

                            <!-- Manajemen Iuran -->
                            <a href="{{ route('admin.iuran.index') }}"
                                class="flex items-center gap-2.5 px-3 py-2 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-lg transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'iuran' }"
                                @click="selected = 'iuran'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-5 h-5 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'iuran', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'iuran' }">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-medium text-sm transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'iuran', 'group-hover:text-[#b59356]': selected !== 'iuran' }">
                                    Manajemen Iuran
                                </span>
                                <div class="ml-auto w-1.5 h-1.5 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'iuran', 'opacity-0': selected !== 'iuran' }">
                                </div>
                            </a>

                            {{-- <!-- Waiting List -->
                            <a href="{{ route('admin.waitinglist') }}"
                                class="flex items-center gap-2.5 px-3 py-2 text-gray-700 hover:bg-gradient-to-r hover:from-[#b59356]/5 hover:to-[#d4a574]/5 rounded-lg transition-all duration-300 group relative overflow-hidden"
                                :class="{ 'bg-gradient-to-r from-[#b59356]/10 to-[#d4a574]/10 text-[#b59356]': selected === 'waiting' }"
                                @click="selected = 'waiting'">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-[#b59356] to-[#d4a574] opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                                </div>
                                <div class="w-5 h-5 flex items-center justify-center transition-all duration-300 transform group-hover:scale-110"
                                    :class="{ 'text-[#b59356]': selected === 'waiting', 'text-gray-400 group-hover:text-[#b59356]': selected !== 'waiting' }">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="font-medium text-sm transition-all duration-300 relative z-10"
                                    :class="{ 'text-[#b59356]': selected === 'waiting', 'group-hover:text-[#b59356]': selected !== 'waiting' }">
                                    Waiting List
                                </span>
                                <div class="ml-auto w-1.5 h-1.5 bg-[#b59356] rounded-full transition-all duration-300"
                                    :class="{ 'opacity-100': selected === 'waiting', 'opacity-0': selected !== 'waiting' }">
                                </div>
                            </a> --}}
                    </div>
                </nav>

                <!-- Logout Section -->
                <div class="shrink-0 p-2.5 border-t border-gray-100 bg-white/80 backdrop-blur-sm">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                    <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="w-full flex items-center gap-2.5 px-3 py-2.5 text-gray-700 hover:bg-gradient-to-r hover:from-red-50 hover:to-red-100 rounded-lg transition-all duration-300 group relative overflow-hidden border border-red-200 hover:border-red-300">
                        <!-- Animated Background -->
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-red-500 to-red-600 opacity-0 group-hover:opacity-5 transition-opacity duration-300">
                        </div>
                        <!-- Icon -->
                        <div
                            class="w-5 h-5 flex items-center justify-center text-red-400 group-hover:text-red-600 transition-all duration-300 transform group-hover:scale-110">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                        </div>
                        <!-- Text -->
                        <span
                            class="font-medium text-sm text-red-600 group-hover:text-red-700 transition-colors duration-300 relative z-10">
                            Keluar
                        </span>
                    </button>
                </div>

                <!-- Footer -->
                <div class="shrink-0 p-1.5 border-t border-gray-100 bg-white/50 backdrop-blur-sm">
                    <div class="text-center">
                        <p class="text-[11px] text-gray-400 font-medium leading-tight">© 2025 Pedagang Kaki Lima Subuh Berkah</p>
                        <p class="text-[11px] text-gray-400 mt-0.5 leading-tight">Panel Admin v1.0.0</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Bottom Navigation (mobile) -->
        <nav class="bg-white border-t p-2 flex justify-around fixed bottom-0 w-full z-40 md:hidden">
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center text-gray-500">
                <x-heroicon-o-home class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356" />
                <span class="text-xs">Beranda</span>
            </a>
            <a href="{{ route('admin.user.index') }}" class="flex flex-col items-center text-gray-500">
                <x-heroicon-o-user class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356" />
                <span class="text-xs">Users</span>
            </a>
            <button @click="openSidebar = true" class="flex flex-col items-center text-gray-500">
                <x-heroicon-s-bars-3 class="h-6 w-6 mb-1" fill="#b59356" viewBox="0 0 24 24" stroke="#b59356" />
                <span class="text-xs">Menu</span>
            </button>
        </nav>

        <style>
            /* Safe area for devices with notch */
            .safe-bottom {
                padding-bottom: env(safe-area-inset-bottom);
            }

            /* Prevent content from going under the nav */
            body {
                padding-bottom: calc(4rem + env(safe-area-inset-bottom));
            }
        </style>

        {{-- Script untuk admin functions --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const canvas = document.getElementById('topPedagangChart');

                if (!canvas) {
                    return;
                }

                const labels = @json($topPedagangChartLabels);
                const data = @json($topPedagangChartData);

                if (!labels.length || !data.length) {
                    return;
                }

                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah pesanan',
                            data: data,
                            borderWidth: 0,
                            borderRadius: 10,
                            backgroundColor: [
                                '#b59356',
                                '#c7a56a',
                                '#d4b982',
                                '#a88954',
                                '#8f7444',
                            ],
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: {
                            legend: {
                                display: false,
                            },
                            tooltip: {
                                callbacks: {
                                    label(context) {
                                        return ` ${context.parsed.x} pesanan`;
                                    },
                                },
                            },
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    stepSize: 1,
                                },
                                grid: {
                                    color: 'rgba(148, 163, 184, 0.18)',
                                },
                            },
                            y: {
                                grid: {
                                    display: false,
                                },
                            },
                        },
                    },
                });
            });
        </script>
        <script>
            let draggedEl = null;
            let asalLapak = null;
            let draggedRombongId = null;
            let oldParent = null;

            function dragRombong(event, rombongId, lapakId) {
                draggedEl = event.currentTarget; // Simpan elemen yang di-drag
                asalLapak = lapakId; // Simpan lapak asal
                draggedRombongId = rombongId; // Simpan ID rombong
                oldParent = draggedEl.parentElement; // Simpan parent lama untuk rollback
                event.dataTransfer.setData('rombongId', rombongId);
            }

            function dropRombong(event, lapakTujuan) {
                event.preventDefault();

                let rombongId = event.dataTransfer.getData('rombongId');

                if (draggedEl && asalLapak !== lapakTujuan) {
                    //  Update tampilan langsung (optimistic UI)
                    const container = event.currentTarget.querySelector('.rombong-container');
                    if (container) {
                        container.appendChild(draggedEl);
                    }

                    // Kirim request ke server
                    fetch("{{ route('admin.perpindahan.store') }}", { // pastikan route name benar
                            method: 'POST',
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Content-Type": "application/json",
                            },
                            body: JSON.stringify({
                                rombong_id: rombongId,
                                lapak_asal_id: asalLapak,
                                lapak_tujuan_id: lapakTujuan,
                            }),
                        })
                        .then(res => {
                            if (!res.ok) throw new Error("Gagal menyimpan ke server");
                            return res.json();
                        })
                        .then(data => {
                            if (data.success) {
                                console.log('Perpindahan berhasil:', data.message);
                            } else {
                                throw new Error(data.message || "Gagal memindahkan rombong");
                            }
                        })
                        .catch(err => {
                            console.error('Error:', err);
                            //rollback tampilan kalau gagal
                            if (oldParent) {
                                oldParent.appendChild(draggedEl);
                            }
                            alert('Perpindahan gagal: ' + err.message);
                        });
                }
            }

            // Auto refresh setiap 15 detik untuk admin
            setInterval(() => {
                // Refresh data jika diperlukan
                console.log('Auto refresh admin dashboard');
            }, 15000);

            // ✅ Handle Approve Waiting List (Akun + Lapak sekaligus)
            function handleApproveWaiting(event, button, userName, lapakName) {
                event.preventDefault();

                if (!confirm(`Setujui akun "${userName}" dan masukkan ke lapak "${lapakName}"?`)) {
                    return;
                }

                const form = button.closest('form');
                const formData = new FormData(form);
                const parentDiv = button.closest('.p-2\\.5');

                // Disable button & show loading
                button.disabled = true;
                const originalHTML = button.innerHTML;
                button.innerHTML =
                    '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';

                fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            const successDiv = document.createElement('div');
                            successDiv.className = 'p-2.5 sm:p-3 bg-green-50 border border-green-200 rounded-lg';
                            successDiv.innerHTML = `
                        <div class="flex items-center gap-2 text-green-700">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="flex-1">
                                <p class="text-xs sm:text-sm font-medium">${userName} berhasil disetujui!</p>
                                <p class="text-xs text-green-600">✅ Akun aktif & masuk ke ${lapakName}</p>
                            </div>
                        </div>
                    `;

                            // Replace the item with success message
                            parentDiv.replaceWith(successDiv);

                            // Remove success message after 3 seconds
                            setTimeout(() => {
                                successDiv.remove();

                                // Check if there are no more items, show empty state
                                const container = document.querySelector('.divide-y.divide-gray-100');
                                if (container && container.children.length === 0) {
                                    container.innerHTML = `
                                <div class="p-6 sm:p-8 text-center">
                                    <div class="inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 bg-gray-100 rounded-full mb-2">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 4 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-xs sm:text-sm font-medium">Tidak ada akun pending</p>
                                    <p class="text-gray-400 text-xs">Semua sudah diproses</p>
                                </div>
                            `;
                                }
                            }, 3000);
                        } else {
                            alert(data.message || 'Gagal menyetujui');
                            button.disabled = false;
                            button.innerHTML = originalHTML;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat memproses');
                        button.disabled = false;
                        button.innerHTML = originalHTML;
                    });
            }

            // ✅ Handle Reject Waiting List
            function handleRejectWaiting(event, button, userName) {
                event.preventDefault();

                if (!confirm(`Tolak pengajuan akun "${userName}"?`)) {
                    return;
                }

                const form = button.closest('form');
                const formData = new FormData(form);
                const parentDiv = button.closest('.p-2\\.5');

                // Disable button & show loading
                button.disabled = true;
                const originalHTML = button.innerHTML;
                button.innerHTML =
                    '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';

                fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            const successDiv = document.createElement('div');
                            successDiv.className = 'p-2.5 sm:p-3 bg-red-50 border border-red-200 rounded-lg';
                            successDiv.innerHTML = `
                        <div class="flex items-center gap-2 text-red-700">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-xs sm:text-sm font-medium">Pengajuan ${userName} ditolak</span>
                        </div>
                    `;

                            // Replace the item with success message
                            parentDiv.replaceWith(successDiv);

                            // Remove success message after 3 seconds
                            setTimeout(() => {
                                successDiv.remove();

                                // Check if there are no more items, show empty state
                                const container = document.querySelector('.divide-y.divide-gray-100');
                                if (container && container.children.length === 0) {
                                    container.innerHTML = `
                                <div class="p-6 sm:p-8 text-center">
                                    <div class="inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 bg-gray-100 rounded-full mb-2">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 4 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-xs sm:text-sm font-medium">Tidak ada akun pending</p>
                                    <p class="text-gray-400 text-xs">Semua sudah diproses</p>
                                </div>
                            `;
                                }
                            }, 3000);
                        } else {
                            alert(data.message || 'Gagal menolak');
                            button.disabled = false;
                            button.innerHTML = originalHTML;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat memproses');
                        button.disabled = false;
                        button.innerHTML = originalHTML;
                    });
            }

            // ✅ Handle Approve User tanpa redirect (LEGACY - jika masih digunakan)
            function handleApproveUser(event, button, userName) {
                event.preventDefault();

                if (!confirm(`Setujui akun ${userName}?`)) {
                    return;
                }

                const form = button.closest('form');
                const formData = new FormData(form);
                const parentDiv = button.closest('.p-2\\.5');

                // Disable button
                button.disabled = true;
                button.innerHTML =
                    '<svg class="w-6 h-6 sm:w-7 sm:h-7 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';

                fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            const successDiv = document.createElement('div');
                            successDiv.className = 'p-2.5 sm:p-3 bg-green-50 border border-green-200 rounded-lg';
                            successDiv.innerHTML = `
                        <div class="flex items-center gap-2 text-green-700">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-xs sm:text-sm font-medium">${userName} berhasil disetujui!</span>
                        </div>
                    `;

                            // Replace the user item with success message
                            parentDiv.replaceWith(successDiv);

                            // Remove success message after 3 seconds
                            setTimeout(() => {
                                successDiv.remove();

                                // Check if there are no more items, show empty state
                                const container = document.querySelector('.divide-y.divide-gray-100');
                                if (container && container.children.length === 0) {
                                    container.innerHTML = `
                                <div class="p-6 sm:p-8 text-center">
                                    <div class="inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 bg-gray-100 rounded-full mb-2">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 4 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-xs sm:text-sm font-medium">Tidak ada akun pending</p>
                                    <p class="text-gray-400 text-xs">Semua sudah diproses</p>
                                </div>
                            `;
                                }
                            }, 3000);
                        } else {
                            alert(data.message || 'Gagal menyetujui akun');
                            button.disabled = false;
                            location.reload();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat memproses approve');
                        button.disabled = false;
                        location.reload();
                    });
            }

            // ✅ Handle Reject User tanpa redirect
            function handleRejectUser(event, button, userName) {
                event.preventDefault();

                if (!confirm(`Tolak akun ${userName}?`)) {
                    return;
                }

                const form = button.closest('form');
                const formData = new FormData(form);
                const parentDiv = button.closest('.p-2\\.5');

                // Disable button
                button.disabled = true;
                button.innerHTML =
                    '<svg class="w-6 h-6 sm:w-7 sm:h-7 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';

                fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            const successDiv = document.createElement('div');
                            successDiv.className = 'p-2.5 sm:p-3 bg-red-50 border border-red-200 rounded-lg';
                            successDiv.innerHTML = `
                        <div class="flex items-center gap-2 text-red-700">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-xs sm:text-sm font-medium">${userName} telah ditolak</span>
                        </div>
                    `;

                            // Replace the user item with success message
                            parentDiv.replaceWith(successDiv);

                            // Remove success message after 3 seconds
                            setTimeout(() => {
                                successDiv.remove();

                                // Check if there are no more items, show empty state
                                const container = document.querySelector('.divide-y.divide-gray-100');
                                if (container && container.children.length === 0) {
                                    container.innerHTML = `
                                <div class="p-6 sm:p-8 text-center">
                                    <div class="inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 bg-gray-100 rounded-full mb-2">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 4 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-xs sm:text-sm font-medium">Tidak ada akun pending</p>
                                    <p class="text-gray-400 text-xs">Semua sudah diproses</p>
                                </div>
                            `;
                                }
                            }, 3000);
                        } else {
                            alert(data.message || 'Gagal menolak akun');
                            button.disabled = false;
                            location.reload();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat memproses reject');
                        button.disabled = false;
                        location.reload();
                    });
            }
        </script>
        <script>
            // Toast Notification System
            function showToast(message, type = 'success') {
                const toast = document.createElement('div');
                toast.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        type === 'warning' ? 'bg-yellow-500 text-white' :
        'bg-blue-500 text-white'
    }`;

                toast.innerHTML = `
        <div class="flex items-center gap-3">
            ${type === 'success' ? `
                                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            ` : type === 'error' ? `
                                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            ` : `
                                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            `}
            <span class="font-medium">${message}</span>
        </div>
    `;

                document.body.appendChild(toast);

                // Animate in
                setTimeout(() => {
                    toast.classList.remove('translate-x-full');
                }, 10);

                // Auto remove after 3 seconds
                setTimeout(() => {
                    toast.classList.add('translate-x-full');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }

            // Loading Overlay
            function showLoading(message = 'Memproses...') {
                const loading = document.createElement('div');
                loading.id = 'bulk-loading';
                loading.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
                loading.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm mx-4">
            <div class="flex flex-col items-center">
                <svg class="w-16 h-16 text-[#b59356] animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="mt-4 text-gray-700 font-medium">${message}</p>
                <p class="mt-2 text-sm text-gray-500">Mohon tunggu sebentar</p>
            </div>
        </div>
    `;
                document.body.appendChild(loading);
            }

            function hideLoading() {
                const loading = document.getElementById('bulk-loading');
                if (loading) loading.remove();
            }

            // Confirmation Modal
            function showConfirmation(title, message, onConfirm) {
                const modal = document.createElement('div');
                modal.id = 'confirmation-modal';
                modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4';
                modal.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
            <div class="p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900">${title}</h3>
                    </div>
                </div>
                <div class="mb-6">
                    <p class="text-gray-600">${message}</p>
                </div>
                <div class="flex gap-3">
                    <button onclick="closeConfirmation()" class="flex-1 px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition">
                        Batal
                    </button>
                    <button onclick="confirmAction()" class="flex-1 px-4 py-3 bg-[#b59356] hover:bg-[#a38346] text-white font-medium rounded-lg transition">
                        Ya, Lanjutkan
                    </button>
                </div>
            </div>
        </div>
    `;

                document.body.appendChild(modal);

                // Store callback
                window._confirmCallback = onConfirm;
            }

            function closeConfirmation() {
                const modal = document.getElementById('confirmation-modal');
                if (modal) modal.remove();
                window._confirmCallback = null;
            }

            function confirmAction() {
                if (window._confirmCallback) {
                    window._confirmCallback();
                }
                closeConfirmation();
            }

            // Update checkbox counter
            function updateCheckboxCounter() {
                const checkboxes = document.querySelectorAll('.waiting-checkbox');
                const checkedBoxes = document.querySelectorAll('.waiting-checkbox:checked');
                const bulkActionBar = document.getElementById('bulk-action-bar');
                const selectedCount = document.getElementById('selected-count');
                const selectAll = document.getElementById('select-all');

                if (!selectedCount || !bulkActionBar || !selectAll) return;

                selectedCount.textContent = checkedBoxes.length;

                // Show/hide bulk action bar with animation
                if (checkedBoxes.length > 0) {
                    bulkActionBar.classList.remove('hidden');
                    setTimeout(() => bulkActionBar.classList.add('animate-fadeIn'), 10);
                } else {
                    bulkActionBar.classList.add('hidden');
                }

                // Update select all checkbox
                if (checkedBoxes.length === checkboxes.length && checkboxes.length > 0) {
                    selectAll.checked = true;
                    selectAll.indeterminate = false;
                } else if (checkedBoxes.length > 0) {
                    selectAll.checked = false;
                    selectAll.indeterminate = true;
                } else {
                    selectAll.checked = false;
                    selectAll.indeterminate = false;
                }
            }

            // Initialize when DOM is ready
            document.addEventListener('DOMContentLoaded', function() {
                // Select all checkbox handler
                const selectAll = document.getElementById('select-all');
                if (selectAll) {
                    selectAll.addEventListener('change', function(e) {
                        const checkboxes = document.querySelectorAll('.waiting-checkbox');
                        checkboxes.forEach(cb => {
                            cb.checked = e.target.checked;
                        });
                        updateCheckboxCounter();
                    });
                }

                // Individual checkbox handler
                document.querySelectorAll('.waiting-checkbox').forEach(checkbox => {
                    checkbox.addEventListener('change', updateCheckboxCounter);
                });
            });

            // Bulk Approve
            async function bulkApprove() {
                const checkedBoxes = document.querySelectorAll('.waiting-checkbox:checked');

                if (checkedBoxes.length === 0) {
                    showToast('Pilih minimal satu akun untuk disetujui', 'warning');
                    return;
                }

                const names = Array.from(checkedBoxes).map(cb => cb.dataset.name);
                const namesList = names.length > 3 ?
                    names.slice(0, 3).join(', ') + ` dan ${names.length - 3} lainnya` :
                    names.join(', ');

                showConfirmation(
                    'Setujui Akun?',
                    `Anda akan menyetujui <strong>${checkedBoxes.length} akun</strong>:<br><br><div class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">${namesList}</div>`,
                    async () => {
                        const ids = Array.from(checkedBoxes).map(cb => cb.dataset.id);

                        showLoading(`Menyetujui ${ids.length} akun...`);

                        try {
                            let successCount = 0;
                            let failCount = 0;

                            for (const id of ids) {
                                try {
                                    const response = await fetch(`/admin/anggota/${id}/approve`, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector(
                                                'meta[name="csrf-token"]').content,
                                            'Accept': 'application/json'
                                        }
                                    });

                                    if (response.ok) {
                                        successCount++;
                                        // Remove item from UI with fade effect
                                        const item = document.querySelector(`.waiting-item[data-id="${id}"]`);
                                        if (item) {
                                            item.style.transition = 'opacity 0.3s ease-out';
                                            item.style.opacity = '0';
                                            setTimeout(() => item.remove(), 300);
                                        }
                                    } else {
                                        failCount++;
                                    }
                                } catch (error) {
                                    failCount++;
                                    console.error(`Error approving ${id}:`, error);
                                }
                            }

                            hideLoading();

                            // Update counter
                            setTimeout(() => {
                                const remainingCount = document.querySelectorAll('.waiting-item').length;
                                const pendingCount = document.getElementById('pending-count');
                                if (pendingCount) pendingCount.textContent = remainingCount;

                                // Clear selection
                                document.querySelectorAll('.waiting-checkbox:checked').forEach(cb => cb
                                    .checked = false);
                                updateCheckboxCounter();

                                // Show result
                                if (failCount === 0) {
                                    showToast(`✓ ${successCount} akun berhasil disetujui`, 'success');
                                } else {
                                    showToast(`✓ ${successCount} berhasil, ${failCount} gagal`, 'warning');
                                }

                                if (remainingCount === 0) {
                                    setTimeout(() => location.reload(), 1500);
                                }
                            }, 400);

                        } catch (error) {
                            hideLoading();
                            console.error('Bulk approve error:', error);
                            showToast('Terjadi kesalahan saat memproses', 'error');
                        }
                    }
                );
            }

            // Bulk Reject
            async function bulkReject() {
                const checkedBoxes = document.querySelectorAll('.waiting-checkbox:checked');

                if (checkedBoxes.length === 0) {
                    showToast('Pilih minimal satu akun untuk ditolak', 'warning');
                    return;
                }

                const names = Array.from(checkedBoxes).map(cb => cb.dataset.name);
                const namesList = names.length > 3 ?
                    names.slice(0, 3).join(', ') + ` dan ${names.length - 3} lainnya` :
                    names.join(', ');

                showConfirmation(
                    'Tolak Akun?',
                    `Anda akan menolak <strong>${checkedBoxes.length} akun</strong>:<br><br><div class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">${namesList}</div>`,
                    async () => {
                        const ids = Array.from(checkedBoxes).map(cb => cb.dataset.id);

                        showLoading(`Menolak ${ids.length} akun...`);

                        try {
                            let successCount = 0;
                            let failCount = 0;

                            for (const id of ids) {
                                try {
                                    const response = await fetch(`/admin/anggota/${id}/reject`, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector(
                                                'meta[name="csrf-token"]').content,
                                            'Accept': 'application/json'
                                        }
                                    });

                                    if (response.ok) {
                                        successCount++;
                                        // Remove item from UI with fade effect
                                        const item = document.querySelector(`.waiting-item[data-id="${id}"]`);
                                        if (item) {
                                            item.style.transition = 'opacity 0.3s ease-out';
                                            item.style.opacity = '0';
                                            setTimeout(() => item.remove(), 300);
                                        }
                                    } else {
                                        failCount++;
                                    }
                                } catch (error) {
                                    failCount++;
                                    console.error(`Error rejecting ${id}:`, error);
                                }
                            }

                            hideLoading();

                            // Update counter
                            setTimeout(() => {
                                const remainingCount = document.querySelectorAll('.waiting-item').length;
                                const pendingCount = document.getElementById('pending-count');
                                if (pendingCount) pendingCount.textContent = remainingCount;

                                // Clear selection
                                document.querySelectorAll('.waiting-checkbox:checked').forEach(cb => cb
                                    .checked = false);
                                updateCheckboxCounter();

                                // Show result
                                if (failCount === 0) {
                                    showToast(`✓ ${successCount} akun berhasil ditolak`, 'success');
                                } else {
                                    showToast(`✓ ${successCount} berhasil, ${failCount} gagal`, 'warning');
                                }

                                if (remainingCount === 0) {
                                    setTimeout(() => location.reload(), 1500);
                                }
                            }, 400);

                        } catch (error) {
                            hideLoading();
                            console.error('Bulk reject error:', error);
                            showToast('Terjadi kesalahan saat memproses', 'error');
                        }
                    }
                );
            }
        </script>
    @endsection
