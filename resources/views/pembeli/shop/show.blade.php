@extends('master.masterPembeli')

@section('title', $produk->nama_produk . ' - PKL Subuh Berkah')

@section('content')

<!-- 🔙 BACK BUTTON -->
<section class="bg-white shadow-md sticky top-16 z-40">
    <div class="container mx-auto px-4 py-3">
        <a href="{{ route('shop.index') }}" 
           class="inline-flex items-center text-gray-600 hover:text-[#b59356] transition">
            <i class="fas fa-arrow-left mr-2"></i>
            <span>Kembali ke Shop</span>
        </a>
    </div>
</section>

<!-- Success/Error Messages -->
@if(session('success'))
<section class="container mx-auto px-4 pt-4">
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
</section>
@endif

@if(session('error'))
<section class="container mx-auto px-4 pt-4">
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
</section>
@endif

<!-- 📦 PRODUCT DETAIL SECTION -->
<section class="py-8">
    <div class="container mx-auto px-4">
        @php
            $shopRombong = $produk->user->rombong ?? null;
            $shopProfileUrl = $shopRombong ? route('shop.profile', $shopRombong->rombong_id) : null;
            $shopPhoto = $shopRombong && !empty($shopRombong->foto_rombong)
                ? asset('storage/foto_rombong/' . basename($shopRombong->foto_rombong))
                : asset('img/no-image.png');
        @endphp

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="grid md:grid-cols-2 gap-8 p-6">
                
                <!-- Left: Product Image -->
                <div class="space-y-4">
                    <div class="relative aspect-square bg-gray-200 rounded-xl overflow-hidden">
                        @if ($produk->foto_produk)
                            <img src="{{ $produk->foto_url }}" 
                                 alt="{{ $produk->nama_produk }}"
                                 class="w-full h-full object-cover"
                                 onerror="this.src='{{ asset('img/no-image.png') }}'">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                <i class="fas fa-image text-gray-400 text-6xl"></i>
                            </div>
                        @endif

                        <!-- Badge Kategori -->
                        <div class="absolute top-4 left-4">
                            <span class="badge-kategori bg-white text-gray-800 shadow-lg capitalize px-4 py-2 rounded-full text-sm font-semibold">
                                @if ($produk->kategori === 'makanan')
                                    <i class="fas fa-utensils mr-2"></i>
                                @elseif($produk->kategori === 'minuman')
                                    <i class="fas fa-mug-hot mr-2"></i>
                                @elseif($produk->kategori === 'snack')
                                    <i class="fas fa-cookie mr-2"></i>
                                @else
                                    <i class="fas fa-star mr-2"></i>
                                @endif
                                {{ $produk->kategori }}
                            </span>
                        </div>

                        <!-- Stock Badge -->
                        @if (!$produk->is_in_stock)
                            <div class="absolute top-4 right-4">
                                <span class="badge-kategori bg-red-500 text-white shadow-lg px-4 py-2 rounded-full text-sm font-semibold">
                                    <i class="fas fa-times-circle mr-2"></i>Stok Habis
                                </span>
                            </div>
                        @elseif($produk->status_toko !== 'buka')
                            <div class="absolute top-4 right-4">
                                <span class="badge-kategori {{ $produk->status_toko === 'belum_buka' ? 'bg-orange-500' : 'bg-red-500' }} text-white shadow-lg px-4 py-2 rounded-full text-sm font-semibold">
                                    <i class="fas {{ $produk->status_toko === 'belum_buka' ? 'fa-clock' : 'fa-store-slash' }} mr-2"></i>{{ $produk->status_toko === 'belum_buka' ? 'Belum Buka' : 'Libur' }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right: Product Info -->
                <div class="space-y-6">
                    <!-- Product Name -->
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">
                            {{ $produk->nama_produk }}
                        </h1>
                        
                        <!-- Price -->
                        <div class="flex items-baseline gap-2">
                            <p class="text-4xl font-bold text-[#b59356]">
                                {{ $produk->harga_format }}
                            </p>
                            <p class="text-gray-500">/ {{ $produk->satuan }}</p>
                        </div>
                    </div>

                    <!-- Divider -->
                    <hr class="border-gray-200">

                    <!-- Stock Status -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 font-medium">Status Stok:</span>
                            <span class="font-bold {{ $produk->is_in_stock ? 'text-green-600' : 'text-red-600' }}">
                                @if ($produk->is_in_stock)
                                    <i class="fas fa-check-circle mr-1"></i>Tersedia ({{ $produk->stok }} {{ $produk->satuan }})
                                @else
                                    <i class="fas fa-times-circle mr-1"></i>Habis
                                @endif
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 font-medium">Status Pedagang:</span>
                            <span class="font-bold {{ $produk->status_toko === 'buka' ? 'text-green-600' : ($produk->status_toko === 'belum_buka' ? 'text-orange-600' : 'text-red-600') }}">
                                @if ($produk->status_toko === 'buka')
                                    <i class="fas fa-store mr-1"></i>Buka Hari Ini
                                @elseif($produk->status_toko === 'belum_buka')
                                    <i class="fas fa-clock mr-1"></i>Belum Buka
                                @else
                                    <i class="fas fa-store-slash mr-1"></i>Libur
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Divider -->
                    <hr class="border-gray-200">

                    <!-- Pedagang Info Card -->
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-4 space-y-2">
                        <h3 class="font-semibold text-gray-700 mb-3">
                            <i class="fas fa-user-tie mr-2 text-[#b59356]"></i>Informasi Pedagang
                        </h3>

                        @if($shopProfileUrl)
                        <a href="{{ $shopProfileUrl }}" class="flex items-center gap-3 rounded-xl bg-white border border-gray-200 p-3 hover:border-[#b59356]/30 hover:shadow-sm transition-all">
                            <img src="{{ $shopPhoto }}" alt="{{ $produk->nama_pedagang }}"
                                class="w-11 h-11 rounded-full object-cover border border-gray-200 bg-gray-100 flex-shrink-0"
                                onerror="this.src='{{ asset('img/no-image.png') }}'">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-900 truncate hover:text-[#b59356] transition-colors">
                                    {{ $produk->nama_pedagang }}
                                </p>
                                <p class="text-xs text-gray-500 truncate">Klik foto atau nama untuk lihat profil toko</p>
                            </div>
                            <i class="fas fa-chevron-right text-[#b59356] text-xs flex-shrink-0"></i>
                        </a>
                        @endif
                        
                        <div class="flex items-center gap-3">
                            <i class="fas fa-store text-[#b59356]"></i>
                            <div>
                                <p class="text-sm text-gray-500">Nama Toko</p>
                                <p class="font-semibold text-gray-800">{{ $produk->nama_pedagang }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <i class="fas fa-map-marker-alt text-[#b59356]"></i>
                            <div>
                                <p class="text-sm text-gray-500">Lokasi Lapak</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $produk->lapak->nama_lapak ?? 'Lapak ' . $produk->lapak->nomor_lapak }}
                                </p>
                            </div>
                        </div>

                        @if($produk->user->no_wa)
                        <div class="flex items-center gap-3">
                            <i class="fab fa-whatsapp text-[#b59356]"></i>
                            <div>
                                <p class="text-sm text-gray-500">WhatsApp</p>
                                <a href="https://wa.me/{{ $produk->user->no_wa }}" 
                                   target="_blank"
                                   class="font-semibold text-green-600 hover:underline">
                                    {{ $produk->user->no_wa }}
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Divider -->
                    <hr class="border-gray-200">

                    <!-- Description -->
                    @if($produk->deskripsi)
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2 text-[#b59356]"></i>Deskripsi Produk
                        </h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $produk->deskripsi }}
                        </p>
                    </div>
                    @endif

                    <!-- Add to Cart Button -->
                    @auth
                        @if (Auth::user()->role === 'pembeli')
                            @if ($canOrder)
                                <form action="{{ route('cart.store') }}" method="POST" class="space-y-3">
                                    @csrf
                                    <input type="hidden" name="produk_id" value="{{ $produk->produk_id }}">
                                    
                                    <!-- Quantity Input -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-shopping-basket mr-1"></i>Jumlah Pesanan
                                        </label>
                                        <div class="flex items-center gap-3">
                                            <button type="button" 
                                                    onclick="decrementQty()" 
                                                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 w-10 h-10 rounded-lg transition font-bold">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            
                                            <input type="number" 
                                                   id="qty-input"
                                                   name="jumlah" 
                                                   value="1" 
                                                   min="1" 
                                                   max="{{ $produk->stok }}"
                                                   class="w-20 text-center border border-gray-300 rounded-lg py-2 font-bold text-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent">
                                            
                                            <button type="button" 
                                                    onclick="incrementQty({{ $produk->stok }})" 
                                                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 w-10 h-10 rounded-lg transition font-bold">
                                                <i class="fas fa-plus"></i>
                                            </button>

                                            <span class="text-gray-500 text-sm">
                                                / {{ $produk->stok }} tersedia
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <button type="submit" 
                                            class="w-full bg-[#b59356] hover:bg-[#a08044] text-white py-4 rounded-lg transition font-bold text-lg shadow-lg">
                                        <i class="fas fa-cart-plus mr-2"></i>Tambah ke Keranjang
                                    </button>
                                </form>
                            @else
                                <!-- Cannot Order Alert -->
                                <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                                    <i class="fas fa-exclamation-circle text-red-500 text-2xl mb-2"></i>
                                    <p class="text-red-700 font-semibold">
                                        @if (!$produk->is_available)
                                            Produk tidak tersedia
                                        @elseif($produk->status_toko === 'belum_buka')
                                            Toko belum buka
                                        @elseif($produk->status_toko === 'libur')
                                            Pedagang libur hari ini
                                        @elseif(!$produk->is_in_stock)
                                            Stok habis
                                        @endif
                                    </p>
                                </div>
                            @endif
                        @endif
                    @else
                        <!-- Guest Alert -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                            <i class="fas fa-sign-in-alt text-yellow-600 text-2xl mb-2"></i>
                            <p class="text-yellow-800 font-semibold mb-3">
                                Silakan login terlebih dahulu untuk memesan
                            </p>
                            <a href="{{ route('pembeli.login') }}" 
                               class="inline-block bg-[#b59356] hover:bg-[#a08044] text-white px-6 py-2 rounded-lg transition font-semibold">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 🛍️ RELATED PRODUCTS SECTION -->
@if($relatedProducts->count() > 0)
<section class="py-8 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-box-open mr-3 text-[#b59356]"></i>
            Produk Sejenis
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($relatedProducts as $related)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition relative {{ $related->status_toko !== 'buka' ? 'grayscale opacity-80' : '' }}">
                    <!-- Product Image -->
                    <div class="relative h-48 bg-gray-200 overflow-hidden">
                        @if ($related->foto_produk)
                            <img src="{{ $related->foto_url }}" 
                                 alt="{{ $related->nama_produk }}"
                                 class="w-full h-full object-cover"
                                 onerror="this.src='{{ asset('img/no-image.png') }}'">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                <i class="fas fa-image text-gray-400 text-4xl"></i>
                            </div>
                        @endif

                        <!-- Stock Badge -->
                        @if (!$related->is_in_stock)
                            <div class="absolute top-2 right-2">
                                <span class="badge-kategori bg-red-500 text-white shadow-md text-xs px-2 py-1 rounded-full">
                                    Habis
                                </span>
                            </div>
                        @endif

                        @if ($related->status_toko !== 'buka')
                            <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                                <span class="px-3 py-1.5 rounded-full text-xs font-semibold tracking-wide text-white {{ $related->status_toko === 'belum_buka' ? 'bg-orange-500' : 'bg-red-600' }}">
                                    {{ $related->label_status_toko }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 mb-1 line-clamp-2 hover:text-[#b59356] transition">
                            <a href="{{ route('shop.show', $related->slug) }}">
                                {{ $related->nama_produk }}
                            </a>
                        </h3>

                        <div class="flex items-center text-xs text-gray-600 mb-2">
                            <i class="fas fa-store mr-1 text-[#b59356]"></i>
                            <span class="truncate">{{ $related->nama_pedagang }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <p class="text-xl font-bold text-[#b59356]">
                                {{ $related->harga_format }}
                            </p>
                            <a href="{{ route('shop.show', $related->slug) }}"
                               class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-lg transition text-sm font-medium">
                                Lihat
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- JavaScript for Quantity Controls -->
<script>
function incrementQty(max) {
    const input = document.getElementById('qty-input');
    let value = parseInt(input.value) || 1;
    if (value < max) {
        input.value = value + 1;
    }
}

function decrementQty() {
    const input = document.getElementById('qty-input');
    let value = parseInt(input.value) || 1;
    if (value > 1) {
        input.value = value - 1;
    }
}
</script>

<style>
.card-hover {
    transition: all 0.3s ease;
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.animate-fadeIn {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

@endsection
