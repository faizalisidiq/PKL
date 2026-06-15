@extends('master.masterPembeli')

@section('title', 'Belanja - PKL Subuh Berkah')

@section('content')



    <!-- 🔍 SEARCH & FILTER SECTION -->
    <section class="bg-white shadow-md sticky top-[52px] sm:top-[60px] z-40">
        <div class="container mx-auto px-3 sm:px-4 py-3 sm:py-4">
            <form action="{{ route('shop.index') }}" method="GET">

                <!-- Search Box with Buttons -->
                <div class="flex gap-2 mb-3 md:mb-0">
                    <div class="flex-1 relative">
                        <input type="text" name="search" value="{{ $searchTerm }}"
                            placeholder="Cari produk atau nama toko..."
                            class="w-full px-3 sm:px-4 py-2.5 sm:py-3 pl-9 sm:pl-10 pr-3 sm:pr-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm sm:text-base min-h-[44px]">
                        <i class="fas fa-search absolute left-3 top-3.5 sm:top-4 text-gray-400 text-sm sm:text-base"></i>
                    </div>

                    <!-- Filter Button (Mobile) -->
                    <button type="button" id="filter-toggle-btn"
                        class="md:hidden bg-[#b59356] text-white px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg hover:bg-[#a08044] transition min-w-[44px] min-h-[44px]">
                        <i class="fas fa-filter"></i>
                    </button>

                    <!-- Search Button -->
                    <button type="submit"
                        class="bg-[#b59356] text-white px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 rounded-lg hover:bg-[#a08044] transition min-w-[44px] min-h-[44px]">
                        <i class="fas fa-search md:mr-2"></i>
                        <span class="hidden md:inline">Cari</span>
                    </button>
                </div>

                <!-- Filter Kategori (Hidden on mobile by default) -->
                <div id="filter-categories" class="hidden md:flex gap-2 flex-wrap mt-4 md:mt-4">
                    <a href="{{ route('shop.index') }}"
                        class="px-4 py-2 rounded-lg border {{ !$selectedKategori ? 'bg-[#b59356] text-white border-[#b59356]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 hover:border-[#b59356]/40 hover:shadow-sm' }} transition-all duration-200 text-sm hover:-translate-y-0.5">
                        <i class="fas fa-th mr-2"></i>Semua
                    </a>
                    @foreach ($kategoris as $kat)
                        <a href="{{ route('shop.index', ['kategori' => $kat, 'search' => $searchTerm, 'toko' => $selectedToko]) }}"
                            class="px-4 py-2 rounded-lg border {{ $selectedKategori === $kat ? 'bg-[#b59356] text-white border-[#b59356]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 hover:border-[#b59356]/40 hover:shadow-sm' }} transition-all duration-200 capitalize text-sm hover:-translate-y-0.5">
                            @if ($kat === 'makanan')
                                <i class="fas fa-utensils mr-2"></i>
                            @elseif($kat === 'minuman')
                                <i class="fas fa-mug-hot mr-2"></i>
                            @elseif($kat === 'snack')
                                <i class="fas fa-cookie mr-2"></i>
                            @else
                                <i class="fas fa-star mr-2"></i>
                            @endif
                            {{ $kat }}
                        </a>
                    @endforeach
                </div>

                <!-- Filter Nama Toko -->
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-xs sm:text-sm font-semibold text-gray-600 uppercase tracking-wide">
                            <i class="fas fa-store mr-1 text-[#b59356]"></i>Nama Toko
                        </p>
                        @if ($selectedToko)
                            <a href="{{ route('shop.index', ['kategori' => $selectedKategori, 'search' => $searchTerm]) }}" class="text-xs text-red-500 hover:underline">
                                Hapus filter toko
                            </a>
                        @endif
                    </div>
                    <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-thin">
                        <a href="{{ route('shop.index', ['kategori' => $selectedKategori, 'search' => $searchTerm]) }}"
                            class="whitespace-nowrap px-4 py-2 rounded-full border transition-all duration-200 text-sm hover:-translate-y-0.5 hover:shadow-sm {{ !$selectedToko ? 'bg-[#b59356] text-white border-[#b59356]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 hover:border-[#b59356]/40' }}">
                            Semua Toko
                        </a>
                        @forelse ($namaTokos as $namaToko)
                            <a href="{{ route('shop.index', ['kategori' => $selectedKategori, 'search' => $searchTerm, 'toko' => $namaToko]) }}"
                                class="whitespace-nowrap px-4 py-2 rounded-full border transition-all duration-200 text-sm hover:-translate-y-0.5 hover:shadow-sm {{ $selectedToko === $namaToko ? 'bg-[#b59356] text-white border-[#b59356]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 hover:border-[#b59356]/40' }}">
                                {{ $namaToko }}
                            </a>
                        @empty
                            <span class="whitespace-nowrap px-4 py-2 rounded-full border border-gray-200 bg-gray-50 text-gray-500 text-sm">
                                Belum ada toko
                            </span>
                        @endforelse
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- 📊 INFO BAR -->
    <section class="bg-gradient-to-r from-blue-50 to-indigo-50 py-3">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between text-sm flex-wrap gap-2">
                <div class="flex items-center gap-2 text-gray-700">
                    <i class="fas fa-info-circle text-blue-500"></i>
                    <span>Menampilkan <strong>{{ $produks->total() }}</strong> produk marketplace hari
                        ini</span>
                </div>
                @if ($searchTerm)
                    <div class="text-gray-600">
                        <i class="fas fa-filter text-green-500 mr-1"></i>
                        Pencarian: <strong>"{{ $searchTerm }}"</strong>
                        <a href="{{ route('shop.index') }}" class="ml-2 text-red-500 hover:underline">
                            <i class="fas fa-times"></i> Hapus
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- 🛍️ PRODUCT GRID -->
    <section class="container mx-auto px-4 py-8">

        @if ($produks->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-16 animate-fadeIn">
                <i class="fas fa-shopping-basket text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-600 mb-2">Belum Ada Produk</h3>
                <p class="text-gray-500">
                    @if ($searchTerm)
                        Tidak ada produk yang cocok dengan pencarian "{{ $searchTerm }}"
                    @elseif($selectedKategori)
                        Tidak ada produk di kategori {{ $selectedKategori }} saat ini
                    @else
                        Belum ada produk yang tersedia saat ini
                    @endif
                </p>
                <a href="{{ route('shop.index') }}"
                    class="mt-4 inline-block bg-[#b59356] text-white px-6 py-3 rounded-lg hover:bg-[#a08044] transition">
                    <i class="fas fa-refresh mr-2"></i>Tampilkan Semua Produk
                </a>
            </div>
        @else
            <!-- Product Cards Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                @foreach ($produks as $produk)
                    <div class="bg-white rounded-lg sm:rounded-xl shadow-md overflow-hidden card-hover animate-fadeIn relative group {{ $produk->status_toko !== 'buka' ? 'grayscale opacity-80' : '' }}">
                        <!-- Product Image -->
                        <a href="{{ route('shop.show', $produk->slug) }}" class="block relative h-32 sm:h-40 md:h-48 bg-gray-200 overflow-hidden group/card">
                            @if ($produk->foto_produk)
                                <img src="{{ $produk->foto_url }}" alt="{{ $produk->nama_produk }}"
                                    class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-300"
                                    onerror="this.src='{{ asset('img/no-image.png') }}'">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                    <i class="fas fa-image text-gray-400 text-4xl"></i>
                                </div>
                            @endif

                            <!-- Badge Kategori -->
                            <div class="absolute top-2 left-2">
                                <span class="badge-kategori bg-white text-gray-800 shadow-md capitalize">
                                    @if ($produk->kategori === 'makanan')
                                        <i class="fas fa-utensils mr-1"></i>
                                    @elseif($produk->kategori === 'minuman')
                                        <i class="fas fa-mug-hot mr-1"></i>
                                    @elseif($produk->kategori === 'snack')
                                        <i class="fas fa-cookie mr-1"></i>
                                    @else
                                        <i class="fas fa-star mr-1"></i>
                                    @endif
                                    {{ $produk->kategori }}
                                </span>
                            </div>

                            <!-- Stock Badge -->
                            @if (!$produk->is_in_stock)
                                <div class="absolute top-2 right-2">
                                    <span class="badge-kategori bg-red-500 text-white shadow-md transition-transform duration-200 group-hover/card:scale-105">
                                        <i class="fas fa-times-circle mr-1"></i>Habis
                                    </span>
                                </div>
                            @endif

                            @if ($produk->status_toko !== 'buka')
                                <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                                    <span class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-semibold tracking-wide text-white {{ $produk->status_toko === 'belum_buka' ? 'bg-orange-500' : 'bg-red-600' }}">
                                        {{ $produk->label_status_toko }}
                                    </span>
                                </div>
                            @endif
                        </a>

                        <!-- Product Info -->
                        <div class="p-2.5 sm:p-3 md:p-4 transition-colors duration-200 group-hover:bg-gray-50">
                            <!-- Product Name -->
                            <h3 class="font-bold text-sm sm:text-base md:text-lg text-gray-800 mb-1 line-clamp-2 hover:text-[#b59356] transition-colors">
                                <a href="{{ route('shop.show', $produk->slug) }}">
                                    {{ $produk->nama_produk }}
                                </a>
                            </h3>

                            <!-- Space Info -->
                            <div class="flex items-center text-xs sm:text-sm text-gray-600 mb-1 sm:mb-2 hover:text-[#b59356] transition-colors">
                                <i class="fas fa-store mr-1 text-[#b59356] text-xs"></i>
                                <a href="{{ route('shop.show', $produk->slug) }}" class="truncate hover:text-[#b59356] transition-colors">
                                    {{ $produk->nama_space }}
                                </a>
                            </div>

                            <!-- Price & Stock -->
                            <div class="flex items-center justify-between mb-2 sm:mb-3">
                                <div>
                                    <p class="text-base sm:text-lg md:text-2xl font-bold text-[#b59356]">
                                        {{ $produk->harga_format }}
                                    </p>
                                    <p class="text-[10px] sm:text-xs text-gray-500">per {{ $produk->satuan }}</p>
                                </div>
                                <div class="text-right">
                                    <p
                                        class="text-[10px] sm:text-xs md:text-sm font-semibold {{ $produk->is_in_stock ? 'text-green-600' : 'text-red-600' }}">
                                        @if ($produk->is_in_stock)
                                            <i class="fas fa-check-circle mr-1 hidden sm:inline"></i>{{ $produk->stok }}
                                        @else
                                            <i class="fas fa-times-circle mr-1"></i>Habis
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div>
                                @auth
                                    @if (Auth::user()->role === 'pembeli' && $produk->is_in_stock && $produk->status_toko === 'buka')
                                        <a href="{{ route('shop.show', $produk->slug) }}"
                                            class="block w-full bg-[#b59356] text-white text-center py-2 sm:py-2.5 rounded-lg hover:bg-[#a08044] hover:shadow-md transition-all duration-200 font-medium text-xs sm:text-sm md:text-base min-h-[44px] flex items-center justify-center">
                                            <i class="fas fa-eye mr-1 sm:mr-2"></i><span class="hidden sm:inline">Detail Produk</span><span class="sm:hidden">Detail</span>
                                        </a>
                                    @else
                                        <a href="{{ route('shop.show', $produk->slug) }}"
                                            class="block w-full bg-gray-100 text-gray-700 text-center py-2 rounded-lg hover:bg-gray-200 hover:shadow-sm transition-all duration-200 font-medium">
                                            <i class="fas fa-eye mr-1"></i>Lihat Detail
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('shop.show', $produk->slug) }}"
                                        class="block w-full bg-[#b59356] text-white text-center py-2 rounded-lg hover:bg-[#a08044] hover:shadow-md transition-all duration-200 font-medium">
                                        <i class="fas fa-eye mr-1"></i>Lihat Detail
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $produks->appends(request()->query())->links() }}
            </div>
        @endif
    </section>

@endsection

@section('scripts')
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Filter Toggle (Mobile)
        document.getElementById('filter-toggle-btn')?.addEventListener('click', function() {
            const filterCategories = document.getElementById('filter-categories');
            filterCategories.classList.toggle('hidden');
            filterCategories.classList.toggle('flex');
        });

        // Add to Cart Function
        function addToCart(produkId) {
            @guest
            window.location.href = "{{ route('pembeli.login') }}";
            return;
        @endguest

        fetch("{{ route('cart.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    produk_id: produkId,
                    jumlah: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                showToast('Produk berhasil ditambahkan ke keranjang!', 'success');
                updateCartCount();
            })
            .catch(error => {
                showToast('Gagal menambahkan ke keranjang', 'error');
                console.error('Error:', error);
            });
        }
    </script>
@endsection
