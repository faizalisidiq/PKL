<!DOCTYPE html>
<html lang="id" @if($isPembeliLoggedIn) data-pembeli-id="{{ $currentPembeliId }}" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $rombong->nama_jualan ?? 'Toko' }} - PSB PKL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fadeIn { animation: fadeIn 0.3s ease-out; }

        .scrollbar-thin::-webkit-scrollbar { width: 6px; height: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f1f1f1; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #555; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen text-gray-800">

<header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white shadow-lg relative overflow-hidden">
    <div class="absolute inset-0 bg-black/5"></div>
    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-16 translate-x-16"></div>
    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>

    <div class="relative z-10 container mx-auto px-4 sm:px-6 py-4 sm:py-5">
        <div class="flex items-center justify-between gap-3">
            <button type="button" onclick="history.back()" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white/10 hover:bg-white/20 rounded-xl transition-colors duration-200 md:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm font-semibold">Kembali</span>
            </button>

            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl flex items-center justify-center border border-white/20 shadow-sm">
                    <img src="{{ asset('img/logo2.png') }}" alt="logo" class="w-6 h-6 sm:w-7 sm:h-7 object-contain filter brightness-0 invert">
                </div>
                <div class="hidden sm:block min-w-0">
                    <p class="text-xs font-semibold text-white/90 truncate">PSB - PKL</p>
                    <p class="text-xs text-white/75 truncate">Subuh Berkah</p>
                </div>
            </div>
        </div>
    </div>
</header>

<main class="py-4 sm:py-6 lg:py-8">
    <div class="container mx-auto px-3 sm:px-4 md:px-6 max-w-7xl space-y-6">
        <section class="bg-white rounded-2xl shadow-md overflow-hidden animate-fadeIn">
            <div class="h-24 sm:h-32 bg-gradient-to-r from-[#b59356] to-[#d4a574]"></div>

            <div class="px-4 sm:px-6 pb-5 sm:pb-6 -mt-12 sm:-mt-16">
                <div class="flex flex-col lg:flex-row gap-5 lg:gap-6 items-start">
                    <div class="flex justify-center lg:justify-start w-full lg:w-auto flex-shrink-0">
                        <div class="w-24 h-24 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-2xl overflow-hidden border-4 border-white shadow-lg bg-gray-100">
                            <img src="{{ !empty($rombong->foto_rombong) ? asset('storage/foto_rombong/' . basename($rombong->foto_rombong)) : asset('img/no-image.png') }}"
                                alt="{{ $rombong->nama_jualan }}"
                                class="w-full h-full object-cover"
                                onerror="this.src='{{ asset('img/no-image.png') }}'">
                        </div>
                    </div>

                    <div class="flex-1 w-full pt-0 lg:pt-8">
                        <div class="text-center lg:text-left">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#b59356]/10 text-[#8a6a2f] text-xs font-semibold mb-3">
                                Profil Toko
                            </div>
                            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 leading-tight">{{ $rombong->nama_jualan ?? '-' }}</h1>
                            <p class="mt-1 text-base sm:text-lg text-gray-600 font-medium">{{ $rombong->user->name ?? 'Penjual' }}</p>
                        </div>

                        <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
                            <div class="rounded-2xl bg-blue-50 border border-blue-100 p-3 sm:p-4">
                                <div class="text-xl sm:text-2xl font-bold text-blue-600">{{ $totalProduk }}</div>
                                <p class="text-xs sm:text-sm text-gray-600 mt-1">Produk</p>
                            </div>

                            <div class="rounded-2xl bg-purple-50 border border-purple-100 p-3 sm:p-4">
                                <div class="text-xs sm:text-sm font-semibold text-purple-600">
                                    @if ($rombong->jenis === 'tetap')
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-[#b59356]" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                            Tetap
                                        </span>
                                    @elseif ($rombong->jenis === 'sementara')
                                        <span class="text-blue-600">⏱ Sementara</span>
                                    @else
                                        <span class="text-gray-600">-</span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-600 mt-1">Status</p>
                            </div>

                            <div class="rounded-2xl bg-green-50 border border-green-100 p-3 sm:p-4">
                                <div class="text-xs sm:text-sm font-semibold text-green-700 leading-snug break-words">{{ $lapakInfo->nama_lapak ?? '-' }}</div>
                                <p class="text-xs text-gray-600 mt-1">Space Saat Ini</p>
                            </div>

                            @if ($lapakAsliInfo && $lapakInfo && $lapakAsliInfo->lapak_id !== $lapakInfo->lapak_id)
                                <div class="rounded-2xl bg-amber-50 border border-amber-100 p-3 sm:p-4">
                                    <div class="text-xs sm:text-sm font-semibold text-amber-700 leading-snug break-words">{{ $lapakAsliInfo->nama_lapak ?? '-' }}</div>
                                    <p class="text-xs text-gray-600 mt-1">Space Asli</p>
                                </div>
                            @endif
                        </div>

                        @if (!empty($lapakInfo?->posisi_lapak))
                            <div class="mt-4 rounded-2xl border border-[#b59356]/20 bg-[#b59356]/5 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#8a6a2f]">Deskripsi Lapak</p>
                                <p class="mt-2 text-sm sm:text-base text-gray-700 leading-relaxed whitespace-pre-line">
                                    {{ $lapakInfo->posisi_lapak }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white rounded-2xl shadow-md overflow-hidden animate-fadeIn">
            <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-4 sm:px-6 py-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <h2 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2 sm:gap-3">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Produk
                    </h2>
                    <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white/95">{{ $totalProduk }} item</span>
                </div>
            </div>

            <div class="p-4 sm:p-6">
                @if ($totalProduk > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4 lg:gap-5">
                        @foreach ($produk as $item)
                            <article class="group rounded-2xl border border-gray-200 bg-white overflow-hidden shadow-sm hover:shadow-md hover:border-gray-300 transition-all duration-300 animate-fadeIn flex flex-col">
                                <div class="relative aspect-square bg-gray-100 overflow-hidden">
                                    @php
                                        $fotoPath = asset('img/no-image.png');
                                        if (!empty($item->foto_produk)) {
                                            $fotoPath = asset('storage/' . $item->foto_produk);
                                        }
                                    @endphp
                                    <img src="{{ $fotoPath }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.src='{{ asset('img/no-image.png') }}'">
                                </div>

                                <div class="p-3 sm:p-4 flex flex-col flex-1">
                                    <h3 class="font-semibold text-gray-900 text-sm sm:text-base leading-snug mb-2"
                                        title="{{ $item->nama_produk }}"
                                        style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                        {{ $item->nama_produk }}
                                    </h3>

                                    @if ($item->deskripsi)
                                        <p class="text-xs sm:text-sm text-gray-600 mb-3 flex-1"
                                            style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                            {{ $item->deskripsi }}
                                        </p>
                                    @else
                                        <div class="flex-1"></div>
                                    @endif

                                    <div class="border-t border-gray-100 pt-3 mb-3">
                                        <div class="text-lg sm:text-xl font-bold text-[#b59356]">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 items-stretch">
                                        <button type="button"
                                            class="inline-flex w-full items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-3 rounded-xl transition-colors duration-200 min-h-11"
                                            @if ($isPembeliLoggedIn)
                                                onclick="handleAddToCart({{ $item->produk_id }}, '{{ $rombong->user_id }}', '{{ $rombong->rombong_id }}', @json($item->nama_produk))"
                                            @else
                                                onclick="window.location.href='{{ route('pembeli.login') }}'"
                                            @endif>
                                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                            <span class="text-xs sm:text-sm">Keranjang</span>
                                        </button>

                                        <button type="button"
                                            class="inline-flex w-full items-center justify-center gap-2 bg-[#b59356] hover:bg-[#a0845a] text-white font-semibold py-2.5 px-3 rounded-xl transition-colors duration-200 shadow-sm min-h-11"
                                            @if ($isPembeliLoggedIn)
                                                onclick="handleBuyNow({{ $item->produk_id }}, '{{ $rombong->user_id }}', '{{ $rombong->rombong_id }}', @json($item->nama_produk))"
                                            @else
                                                onclick="window.location.href='{{ route('pembeli.login') }}'"
                                            @endif>
                                            <span class="text-xs sm:text-sm">Belanja Sekarang</span>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 sm:py-16 px-4">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 sm:w-10 sm:h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-1">Tidak Ada Produk</h3>
                        <p class="text-sm text-gray-600">Toko ini belum menambahkan produk.</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="bg-white rounded-2xl shadow-md p-4 sm:p-6 animate-fadeIn">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-lg sm:text-xl font-bold text-gray-900">Hubungi Penjual</h3>
                <span class="text-xs font-semibold text-gray-500">Respons cepat lewat kontak</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                @if ($rombong->user && $rombong->user->whatsapp)
                    <a href="https://wa.me/{{ str_replace(['+', '-', ' '], '', $rombong->user->whatsapp) }}?text=Halo%20{{ urlencode($rombong->user->name) }}%2C%20saya%20tertarik%20dengan%20produk%20Anda"
                        target="_blank"
                        class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-4 rounded-xl transition-colors duration-200 shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-5.031 1.378c-3.055 2.2-5.02 6.6-5.02 11.357 0 5.017 3.007 9.42 7.465 10.312a9.882 9.882 0 005.15-.309c1.816-.32 3.51-.845 5.051-1.563V2a1.97 1.97 0 00-2.003-2h-4.612a1.98 1.98 0 00-1.97 2v12.002H12.05V2z"></path>
                        </svg>
                        <span>WhatsApp</span>
                    </a>
                @endif

                @if ($rombong->user && $rombong->user->email)
                    <a href="mailto:{{ $rombong->user->email }}"
                        class="flex items-center justify-center gap-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-4 rounded-xl transition-colors duration-200 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Email</span>
                    </a>
                @endif

                @if (!($rombong->user && $rombong->user->whatsapp) && !($rombong->user && $rombong->user->email))
                    <div class="col-span-1 sm:col-span-2 text-center py-8">
                        <p class="text-gray-500 text-sm">Informasi kontak penjual tidak tersedia.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</main>

<script>
    const isPembeliLoggedIn = @json($isPembeliLoggedIn);
    const pembeliLoginUrl = @json(route('pembeli.login'));

    function redirectToLogin() {
        sessionStorage.setItem('redirectAfterLogin', window.location.href);
        window.location.href = pembeliLoginUrl;
    }

    function handleAddToCart(produkId, userId, rombongId, namaProdul) {
        if (!isPembeliLoggedIn) {
            redirectToLogin();
            return;
        }

        console.log('Menambahkan ke keranjang:', { produkId, userId, rombongId, namaProdul });
        alert('✓ Produk "' + namaProdul + '" ditambahkan ke keranjang!');
    }

    function handleBuyNow(produkId, userId, rombongId, namaProdul) {
        if (!isPembeliLoggedIn) {
            redirectToLogin();
            return;
        }

        console.log('Melanjutkan pembelian:', { produkId, userId, rombongId, namaProdul });
        alert('Melanjutkan pembelian produk "' + namaProdul + '"...');
    }
</script>

</body>
</html>
    }
