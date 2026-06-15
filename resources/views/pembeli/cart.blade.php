@extends('master.masterPembeli')

@section('title', 'Keranjang - PKL Subuh Berkah')

@section('content')

    <div class="min-h-screen bg-[#F3F5F7] py-8 px-4">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-shopping-cart mr-2 text-[#b59356]"></i>
                    Keranjang Belanja
                </h1>
                <p class="text-gray-600">Kelola produk yang ingin Anda beli</p>
            </div>

            {{-- Alert untuk invalid items --}}
            @if ($hasInvalidItems)
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mr-3"></i>
                        <div>
                            <p class="font-semibold text-yellow-800">Perhatian!</p>
                            <p class="text-yellow-700 text-sm">Beberapa produk tidak valid (stok habis/pedagang tutup).
                                Silakan hapus item tersebut.</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (empty($cartData))
                {{-- Empty Cart State --}}
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <i class="fas fa-shopping-cart text-gray-300 text-6xl mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-600 mb-2">Keranjang Kosong</h2>
                    <p class="text-gray-500 mb-6">Belum ada produk di keranjang Anda</p>
                    <a href="{{ route('shop.index') }}"
                        class="inline-block bg-[#b59356] text-white px-6 py-3 rounded-lg hover:bg-[#a08044] transition">
                        <i class="fas fa-store mr-2"></i>Mulai Belanja
                    </a>
                </div>
            @else
                {{-- Cart Content --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- Cart Items (Left Side) --}}
                    <div class="lg:col-span-2 space-y-6">
                        @foreach ($cartData as $cart)
                            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                {{-- Pedagang Header --}}
                <div class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white p-3 sm:p-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
                            <input type="checkbox" 
                                   id="pedagang-{{ $cart['pedagang']->user_id }}"
                                   class="w-4 h-4 sm:w-5 sm:h-5 rounded border-white cursor-pointer flex-shrink-0"
                                   onchange="togglePedagang({{ $cart['pedagang']->user_id }}, this.checked)"
                                   {{ collect($cart['valid_items'])->every(fn($item) => $item->is_selected) ? 'checked' : '' }}>
                            <i class="fas fa-store text-lg sm:text-2xl flex-shrink-0"></i>
                            <div class="min-w-0">
                                <h3 class="font-bold text-sm sm:text-base md:text-lg truncate">{{ $cart['pedagang']->name }}</h3>
                                <p class="text-xs sm:text-sm opacity-90 truncate">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    {{ $cart['lapak']->nama_lapak }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-xs sm:text-sm opacity-90">Subtotal</p>
                            <p class="text-sm sm:text-base md:text-xl font-bold whitespace-nowrap">Rp
                                {{ number_format($cart['subtotal'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>                                {{-- Valid Items --}}
                                @foreach ($cart['valid_items'] as $item)
                                    <div class="p-4 border-b hover:bg-gray-50 transition">
                                        <div class="flex gap-4">
                                            {{-- Checkbox --}}
                                            <div class="flex items-center">
                                                <input type="checkbox" 
                                                       class="w-5 h-5 rounded border-gray-300 cursor-pointer item-checkbox"
                                                       data-cart-id="{{ $item->cart_id }}"
                                                       data-pedagang-id="{{ $cart['pedagang']->user_id }}"
                                                       onchange="toggleItem({{ $item->cart_id }}, this.checked)"
                                                       {{ $item->is_selected ? 'checked' : '' }}>
                                            </div>
                                            
                                            {{-- Product Image --}}
                                            <div class="w-24 h-24 rounded-lg overflow-hidden bg-gray-200 flex-shrink-0">
                                                @if ($item->produk->foto_produk)
                                                    <img src="{{ asset('storage/' . $item->produk->foto_produk) }}"
                                                        alt="{{ $item->produk->nama_produk }}"
                                                        class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center">
                                                        <i class="fas fa-image text-gray-400 text-2xl"></i>
                                                    </div>
                                                @endif
                                            </div>

                            {{-- Product Info --}}
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-sm sm:text-base md:text-lg text-gray-800 mb-1 line-clamp-2">{{ $item->produk->nama_produk }}</h4>
                                <p class="text-[#b59356] font-semibold text-xs sm:text-sm md:text-base mb-2">
                                    Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                    <span class="text-xs text-gray-500">/ {{ $item->produk->satuan }}</span>
                                </p>

                                {{-- Quantity Controls --}}
                                <div class="flex items-center gap-2 sm:gap-3 md:gap-4 flex-wrap">
                                    <div class="flex items-center border-2 border-gray-300 rounded-lg overflow-hidden">
                                        <button
                                            onclick="updateQuantity({{ $item->cart_id }}, {{ $item->jumlah - 1 }})"
                                            class="px-2 sm:px-3 py-1.5 sm:py-2 bg-gray-100 hover:bg-gray-200 transition min-w-[36px] min-h-[36px]">
                                            <i class="fas fa-minus text-xs sm:text-sm"></i>
                                        </button>
                                        <span class="px-3 sm:px-4 md:px-6 py-1.5 sm:py-2 font-semibold text-sm sm:text-base">{{ $item->jumlah }}</span>
                                        <button
                                            onclick="updateQuantity({{ $item->cart_id }}, {{ $item->jumlah + 1 }})"
                                            class="px-2 sm:px-3 py-1.5 sm:py-2 bg-gray-100 hover:bg-gray-200 transition min-w-[36px] min-h-[36px]">
                                            <i class="fas fa-plus text-xs sm:text-sm"></i>
                                        </button>
                                    </div>

                                    {{-- Subtotal --}}
                                    <div class="flex-1 text-right min-w-[80px]">
                                        <p class="text-xs sm:text-sm text-gray-500">Subtotal</p>
                                        <p class="text-sm sm:text-base md:text-xl font-bold text-gray-800 whitespace-nowrap">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>                                                {{-- Catatan --}}
                                                @if ($item->catatan)
                                                    <p class="text-sm text-gray-600 mt-2">
                                                        <i class="fas fa-sticky-note mr-1"></i>
                                                        {{ $item->catatan }}
                                                    </p>
                                                @endif
                                            </div>

                                            {{-- Delete Button --}}
                                            <div>
                                                <button onclick="removeItem({{ $item->cart_id }})"
                                                    class="text-red-500 hover:text-red-700 transition p-2">
                                                    <i class="fas fa-trash text-lg"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Invalid Items --}}
                                @foreach ($cart['invalid_items'] as $item)
                                    <div class="p-4 border-b bg-red-50">
                                        <div class="flex gap-4 opacity-60">
                                            {{-- Product Info --}}
                                            <div class="flex-1">
                                                <h4 class="font-bold text-gray-800 mb-1">{{ $item->produk->nama_produk }}
                                                </h4>
                                                <p class="text-red-600 text-sm font-semibold mb-2">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                                    @if (!$item->produk->is_available)
                                                        Produk tidak tersedia
                                                    @elseif($item->jumlah > $item->produk->stok)
                                                        Stok tidak mencukupi (Tersedia: {{ $item->produk->stok }})
                                                    @else
                                                        Pedagang sedang tutup
                                                    @endif
                                                </p>
                                            </div>
                                            <button onclick="removeItem({{ $item->cart_id }})"
                                                class="text-red-500 hover:text-red-700 transition p-2">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    {{-- Summary (Right Side) --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                            <h3 class="text-xl font-bold mb-4 text-gray-800">Ringkasan Belanja</h3>

                            <div class="space-y-3 mb-6 pb-6 border-b">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Total Produk (Dipilih)</span>
                                    <span class="font-semibold" id="selected-count">
                                        {{ collect($cartData)->sum(fn($c) => collect($c['valid_items'])->where('is_selected', true)->sum('jumlah')) }} item
                                    </span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-500">
                                    <span>Semua Produk</span>
                                    <span>{{ collect($cartData)->sum(fn($c) => collect($c['valid_items'])->sum('jumlah')) }} item</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold text-gray-800 pt-2 border-t">
                                    <span>Total Harga</span>
                                    <span class="text-[#b59356]" id="selected-total">Rp {{ number_format($selectedTotal, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            @if ($selectedTotal > 0)
                                <a href="{{ route('pembeli.checkout.index') }}"
                                    class="block w-full bg-[#b59356] text-white text-center py-4 rounded-lg hover:bg-[#a08044] transition font-bold text-lg shadow-lg">
                                    <i class="fas fa-shopping-bag mr-2"></i>
                                    Checkout
                                </a>
                            @else
                                <button disabled
                                    class="block w-full bg-gray-300 text-gray-500 text-center py-4 rounded-lg cursor-not-allowed font-bold text-lg">
                                    <i class="fas fa-shopping-bag mr-2"></i>
                                    Checkout
                                </button>
                            @endif

                            <a href="{{ route('shop.index') }}"
                                class="block w-full mt-3 bg-gray-100 text-gray-700 text-center py-3 rounded-lg hover:bg-gray-200 transition font-semibold">
                                <i class="fas fa-store mr-2"></i>
                                Lanjut Belanja
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function toggleItem(cartId, isSelected) {
            fetch(`{{ url('/cart') }}/${cartId}/toggle`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ is_selected: isSelected })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Gagal update status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }

        function togglePedagang(pedagangId, isSelected) {
            fetch(`{{ url('/cart/pedagang') }}/${pedagangId}/toggle-all`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ is_selected: isSelected })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Gagal update status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }

        function updateQuantity(cartId, newQuantity) {
            if (newQuantity < 1) {
                if (confirm('Hapus produk dari keranjang?')) {
                    removeItem(cartId);
                }
                return;
            }

            fetch(`{{ url('/cart') }}/${cartId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        jumlah: newQuantity
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Gagal update jumlah');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
        }

        function removeItem(cartId) {
            if (!confirm('Hapus produk dari keranjang?')) return;

            fetch(`{{ url('/cart') }}/${cartId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Gagal menghapus item');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
        }
    </script>
@endsection
