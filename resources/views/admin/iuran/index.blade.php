@extends('master.masterAdmin')
@section('title', 'Kelola Iuran Bulanan')
@section('content')

    <div class="space-y-6">
        <div class="max-w-7xl mx-auto">

            {{-- Header Section --}}
            <div class="mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    {{-- Kembali & Title --}}
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}"
                            class="lg:hidden inline-flex items-center gap-2 bg-white text-gray-700 px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50 transition-all duration-200 border border-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            <span class="font-medium">Kembali</span>
                        </a>
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Kelola Iuran Bulanan</h1>
                            <p class="text-sm text-gray-500 mt-1">Catat pembayaran iuran anggota per Sabtu (hanya anggota
                                yang sudah gabung space)</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div id="notif-success"
                    class="fixed top-6 right-6 z-50 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 text-white text-base font-semibold bg-gradient-to-r from-green-400 to-green-600 animate-slide-in max-w-md">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                    <button onclick="closeNotif()" class="ml-auto focus:outline-none hover:opacity-80">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div id="notif-error"
                    class="fixed top-6 right-6 z-50 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 text-white text-base font-semibold bg-gradient-to-r from-red-400 to-red-600 animate-slide-in max-w-md">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>{{ session('error') }}</span>
                    <button onclick="closeNotif()" class="ml-auto focus:outline-none hover:opacity-80">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            {{-- Filter Bulan --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 border border-gray-100">
                <form method="GET" action="{{ route('admin.iuran.index') }}"
                    class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Bulan & Tahun</label>
                        <div class="grid grid-cols-2 gap-3">
                            <select name="bulan"
                                class="px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                                @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $index => $namaBulan)
                                    <option value="{{ $index + 1 }}" {{ $bulan == $index + 1 ? 'selected' : '' }}>
                                        {{ $namaBulan }}</option>
                                @endforeach
                            </select>
                            <select name="tahun"
                                class="px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                                @for ($y = now()->year - 1; $y <= now()->year + 1; $y++)
                                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                        {{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white px-6 py-2.5 rounded-xl shadow-lg hover:shadow-xl hover:from-[#a38346] hover:to-[#b59356] transition-all duration-200 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Tampilkan
                    </button>
                </form>
            </div>

            {{-- Ringkasan Statistik --}}
            @php
                $totalSabtu = count($tanggalSabtu);
                $totalDicatat = collect($statistikPerSabtu)->where('sudah_dicatat', true)->count();
                $totalLunas = collect($statistikPerSabtu)->sum('lunas');
                $totalTerkumpul = collect($statistikPerSabtu)->sum('terkumpul');
                $totalWajibBayar = collect($statistikPerSabtu)->sum('total');
            @endphp

            <!-- Statistik Bulanan -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-2xl p-4 shadow-lg border border-orange-200">
                    <p class="text-sm text-gray-500">Total Potensi Hutang</p>
                    <p class="text-lg font-bold text-orange-600">Rp
                        {{ number_format($statistik['total_hutang_bulan'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 shadow-lg border border-green-200">
                    <p class="text-sm text-gray-500">Total Terkumpul</p>
                    <p class="text-lg font-bold text-green-600">Rp
                        {{ number_format($statistik['total_terkumpul_bulan'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 shadow-lg border border-blue-200">
                    <p class="text-sm text-gray-500">Wajib Bayar</p>
                    <p class="text-lg font-bold text-blue-600">{{ $statistik['total_wajib_bulan'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 shadow-lg border border-teal-200">
                    <p class="text-sm text-gray-500">Persentase Lunas</p>
                    <p class="text-lg font-bold text-teal-600">{{ $statistik['persentase_lunas'] }}%</p>
                </div>
            </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white rounded-2xl p-4 shadow-lg border border-blue-200">
                        <p class="text-sm text-gray-500">Operasional Tercatat</p>
                        <p class="text-lg font-bold text-blue-600">{{ $operasionalStatistik['total'] ?? 0 }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-lg border border-emerald-200">
                        <p class="text-sm text-gray-500">Operasional Lunas</p>
                        <p class="text-lg font-bold text-emerald-600">{{ $operasionalStatistik['lunas'] ?? 0 }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-lg border border-amber-200">
                        <p class="text-sm text-gray-500">Operasional Belum Bayar</p>
                        <p class="text-lg font-bold text-amber-600">{{ $operasionalStatistik['belum_bayar'] ?? 0 }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-lg border border-fuchsia-200">
                        <p class="text-sm text-gray-500">Potensi Operasional</p>
                        <p class="text-lg font-bold text-fuchsia-600">Rp {{ number_format($operasionalStatistik['potensi_hutang'] ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="mb-6">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                        <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 8v1m-6 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-white">Iuran Operasional</h2>
                                    <p class="text-white/80 text-sm">Riwayat Rp 3.000 untuk slot sementara di bulan ini</p>
                                </div>
                            </div>
                            <div class="mt-3 rounded-xl bg-white/10 px-4 py-3 text-sm text-white/90">
                                <p class="font-medium">Catatan tampilan:</p>
                                <p class="mt-1">Iuran tetap hanya untuk urutan 1, sedangkan iuran operasional muncul otomatis saat slot dipakai sementara.</p>
                            </div>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @forelse ($operasionalTerbaru as $operasional)
                                <div class="p-4 sm:p-5 hover:bg-gray-50 transition-colors duration-150">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <p class="font-semibold text-gray-900">{{ $operasional->tanggal_operasional?->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
                                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $operasional->status === 'lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-yellow-100 text-yellow-700' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $operasional->status)) }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-500 mt-1">
                                                {{ $operasional->user->name ?? '-' }} · {{ $operasional->rombong->nama_jualan ?? '-' }} · {{ $operasional->rombong->lapak->nama_lapak ?? '-' }}
                                            </p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $operasional->keterangan ?? 'Iuran operasional anggota sementara' }}</p>
                                        </div>
                                        <div class="text-left sm:text-right flex-shrink-0">
                                            <p class="text-lg font-bold text-blue-700">Rp {{ number_format($operasional->nominal, 0, ',', '.') }}</p>
                                            <p class="text-xs text-gray-500 mt-1">Dicatat otomatis</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-10 text-center text-gray-500">
                                    Belum ada data iuran operasional untuk periode ini.
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

            {{-- List Tanggal Sabtu --}}
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z">
                                </path>
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">Daftar Sabtu -
                                {{ \Carbon\Carbon::create($tahun, $bulan)->locale('id')->isoFormat('MMMM YYYY') }}</h2>
                            <p class="text-white/80 text-sm">{{ count($tanggalSabtu) }} hari Sabtu</p>
                        </div>
                    </div>
                </div>

                {{-- List Cards --}}
                <div class="divide-y divide-gray-100">
                    @forelse($tanggalSabtu as $sabtu)
                        @php
                            $tanggalStr = $sabtu->format('Y-m-d');
                            $stats = $statistikPerSabtu[$tanggalStr] ?? [
                                'total' => 0,
                                'lunas' => 0,
                                'belum_bayar' => 0,
                                'terkumpul' => 0,
                                'sudah_dicatat' => false,
                            ];
                            $sudahDicatat = $stats['sudah_dicatat'];
                            $isPast = $sabtu->isPast();
                            $isFuture = $sabtu->isFuture();
                            $isToday = $sabtu->isToday();
                        @endphp
                        <div class="p-4 sm:p-6 hover:bg-gray-50 transition-colors duration-150">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                {{-- Info Tanggal --}}
                                <div class="flex items-start gap-4">
                                    <div
                                        class="w-16 h-16 {{ $isToday ? 'bg-gradient-to-r from-[#b59356] to-[#d4a574]' : ($isPast ? 'bg-gray-100' : 'bg-blue-50') }} rounded-xl flex items-center justify-center flex-shrink-0">
                                        <div class="text-center">
                                            <div
                                                class="text-2xl {{ $isToday ? 'text-white' : ($isPast ? 'text-gray-700' : 'text-blue-700') }} font-bold">
                                                {{ $sabtu->format('d') }}
                                            </div>
                                            <div
                                                class="text-xs {{ $isToday ? 'text-white/80' : ($isPast ? 'text-gray-500' : 'text-blue-500') }} font-medium">
                                                {{ $sabtu->format('M') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-lg text-gray-900">Sabtu,
                                            {{ $sabtu->locale('id')->isoFormat('D MMMM YYYY') }}</h3>
                                        @if ($isToday)
                                            <span class="inline-flex items-center gap-1 text-xs text-emerald-600 font-medium mt-1">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                Hari Ini
                                            </span>
                                        @endif

                                        {{-- Status Badge --}}
                                        <div class="mt-2">
                                            @if ($sudahDicatat)
                                                <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-800 px-3 py-1 rounded-lg text-sm font-semibold">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                    Sudah Dicatat
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 bg-yellow-100 text-yellow-800 px-3 py-1 rounded-lg text-sm font-semibold">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                    Belum Dicatat
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Statistik --}}
                                        <div class="flex flex-wrap gap-4 mt-3">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                                <span class="text-sm text-gray-600"><span class="font-semibold text-purple-700">{{ $stats['total'] }}</span> Wajib Bayar</span>
                                            </div>
                                            @if ($sudahDicatat)
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="text-sm text-gray-600"><span class="font-semibold text-green-700">{{ $stats['lunas'] }}</span> Lunas</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="text-sm text-gray-600"><span class="font-semibold text-red-700">{{ $stats['belum_bayar'] }}</span> Belum Bayar</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z">
                                                        </path>
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="text-sm text-gray-600">Terkumpul: <span class="font-semibold text-emerald-700">Rp {{ number_format($stats['terkumpul'], 0, ',', '.') }}</span></span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Action Buttons --}}
                                <div class="flex gap-2 lg:flex-col lg:items-end">
                                    <a href="{{ route('admin.iuran.kelola', $sabtu->format('Y-m-d')) }}"
                                        class="inline-flex items-center gap-2 bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white px-4 py-2 rounded-xl hover:from-[#a38346] hover:to-[#b59356] transition-all shadow-md hover:shadow-lg font-medium text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                            </path>
                                        </svg>
                                        {{ $sudahDicatat ? 'Edit Data' : 'Catat Iuran' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-600 font-medium">Tidak ada hari Sabtu di bulan ini</p>
                                    <p class="text-sm text-gray-400 mt-1">Pilih bulan lain</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes slide-in {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
    </style>

    <script>
        function closeNotif() {
            const notif = document.getElementById('notif-success') || document.getElementById('notif-error');
            if (notif) {
                notif.style.transform = 'translateX(100%)';
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 300);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(closeNotif, 3000);
        });
    </script>

@endsection
