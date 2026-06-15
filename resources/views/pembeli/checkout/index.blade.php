@extends('master.masterPembeli')

@section('title', 'Checkout - PKL Subuh Berkah')

@section('content')

    <!-- CHECKOUT PAGE -->
    <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6 md:py-8 mb-16 lg:mb-0">
        
        <!-- Header -->
        <div class="mb-4 sm:mb-6">
            <div class="flex items-center gap-2 sm:gap-3 mb-2">
                <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-[#b59356] p-2 -ml-2">
                    <i class="fas fa-arrow-left text-lg sm:text-xl"></i>
                </a>
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800">
                    <i class="fas fa-cash-register mr-2 text-[#b59356]"></i>Checkout Pesanan
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-gray-600 ml-8 sm:ml-10">Pastikan detail pesanan Anda sudah benar sebelum melanjutkan pembayaran</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- LEFT SIDE: Order Items -->
            <div class="lg:col-span-2 space-y-4">
                
                <!-- 📋 Ringkasan Pesanan per Pedagang -->
                @foreach($orderSummary as $index => $summary)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden animate-fadeIn">
                        <!-- Pedagang Header -->
                        <div class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white px-3 sm:px-4 py-2.5 sm:py-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-bold text-sm sm:text-base md:text-lg flex items-center gap-2">
                                        <i class="fas fa-store"></i>
                                        <span class="truncate">{{ $summary['pedagang']->nama }}</span>
                                    </h3>
                                    <p class="text-xs sm:text-sm opacity-90 truncate">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        {{ $summary['lapak']->nama_lapak ?? 'Lapak ' . $summary['lapak']->nomor_lapak }}
                                    </p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-xs sm:text-sm opacity-90">Subtotal</p>
                                    <p class="font-bold text-sm sm:text-base md:text-xl whitespace-nowrap">{{ $summary['subtotal_format'] }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Items List -->
                        <div class="p-3 sm:p-4 space-y-3">
                            @foreach($summary['items'] as $item)
                                <div class="flex gap-2 sm:gap-3 md:gap-4 pb-3 border-b last:border-b-0">
                                    <!-- Product Image -->
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                                        @if($item->produk->foto_produk)
                                            <img src="{{ $item->produk->foto_url }}" 
                                                 alt="{{ $item->produk->nama_produk }}"
                                                 class="w-full h-full object-cover"
                                                 onerror="this.src='{{ asset('img/no-image.png') }}'">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-image text-gray-300 text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Product Info -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-sm sm:text-base text-gray-800 mb-1 line-clamp-2">{{ $item->produk->nama_produk }}</h4>
                                        <p class="text-xs sm:text-sm text-gray-600 mb-2">{{ $item->harga_satuan_format }} × {{ $item->jumlah }} {{ $item->produk->satuan }}</p>
                                        @if($item->catatan)
                                            <p class="text-xs text-gray-500 italic">
                                                <i class="fas fa-sticky-note mr-1"></i>{{ $item->catatan }}
                                            </p>
                                        @endif
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="text-right flex-shrink-0">
                                        <p class="font-bold text-[#b59356] text-sm sm:text-base whitespace-nowrap">{{ $item->subtotal_format }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

            </div>

            <!-- RIGHT SIDE: Checkout Form & Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-4 sm:p-6 sticky top-20">
                    
                    <h3 class="text-lg sm:text-xl font-bold mb-4 text-gray-800 flex items-center gap-2">
                        <i class="fas fa-receipt text-[#b59356]"></i>
                        <span>Detail Pembayaran</span>
                    </h3>

                    <div class="mb-4 rounded-2xl border border-[#b59356]/20 bg-gradient-to-r from-[#b59356]/10 to-[#CFB47D]/10 p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-white text-[#b59356] flex items-center justify-center shadow-sm flex-shrink-0">
                                <i class="fas fa-building text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs uppercase tracking-wide text-gray-500">Merchant Checkout</p>
                                <p class="font-bold text-gray-800 truncate">{{ $midtransMerchantName }}</p>
                                <p class="text-xs text-gray-500 mt-1">Popup pembayaran Midtrans akan muncul saat tombol diklik.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Checkout -->
                    <form action="{{ route('pembeli.checkout.process') }}" method="POST" id="checkoutForm">
                        @csrf
                        <input type="hidden" name="payment_reference" value="{{ $paymentReference }}">

                        <!-- Informasi Pembeli -->
                        <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-600 mb-1">Pembeli</p>
                            <p class="font-semibold text-gray-800">{{ Auth::user()->nama }}</p>
                            <p class="text-sm text-gray-600">{{ Auth::user()->no_telp }}</p>
                            @if(Auth::user()->alamat)
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-map-marker-alt mr-1"></i>{{ Auth::user()->alamat }}
                                </p>
                            @endif
                        </div>

                        <!-- Catatan -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-comment mr-1 text-[#b59356]"></i>Catatan (Opsional)
                            </label>
                            <textarea 
                                name="catatan" 
                                rows="3" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent @error('catatan') border-red-500 @enderror"
                                placeholder="Tambahkan catatan untuk pedagang..."
                                maxlength="500"
                            >{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Divider -->
                        <hr class="my-4">

                        <!-- Total Ringkasan -->
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Total Item</span>
                                <span class="font-semibold">{{ collect($orderSummary)->sum(fn($s) => $s['items']->sum('jumlah')) }} item</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Jumlah Pedagang</span>
                                <span class="font-semibold">{{ count($orderSummary) }} pedagang</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold text-gray-800 pt-2 border-t">
                                <span>Total Pembayaran</span>
                                <span class="text-[#b59356]">{{ $grandTotalFormat }}</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="button" 
                            id="submitBtn"
                            class="w-full bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white py-3 rounded-xl font-bold hover:shadow-lg transition-all duration-300 hover:scale-[1.02] active:scale-[0.99]"
                        >
                            <i class="fas fa-lock mr-2"></i>Konfirmasi & Bayar
                        </button>

                        <!-- Info -->
                        <div class="mt-4 p-3 bg-amber-50 rounded-lg border border-amber-200">
                            <p class="text-xs text-amber-800">
                                <i class="fas fa-info-circle mr-1"></i>
                                Dengan klik "Konfirmasi & Bayar", Anda menyetujui pesanan ini akan diproses oleh pedagang. Pedagang akan memberitahu waktu pengambilan pesanan.
                            </p>
                        </div>
                    </form>

                </div>
            </div>

        </div>

    </div>

@endsection

@section('scripts')
@if(!empty($snapToken))
<script src="{{ $midtransIsProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
@endif
<script>
    const checkoutForm = document.getElementById('checkoutForm');
    const submitBtn = document.getElementById('submitBtn');
    const snapToken = @json($snapToken);

    function submitCheckoutForm() {
        if (!checkoutForm) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
        checkoutForm.submit();
    }

    submitBtn?.addEventListener('click', function () {
        if (!snapToken || typeof window.snap === 'undefined') {
            submitCheckoutForm();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Membuka Pembayaran...';

        window.snap.pay(snapToken, {
            onSuccess: function () {
                submitCheckoutForm();
            },
            onPending: function () {
                submitCheckoutForm();
            },
            onError: function () {
                alert('Pembayaran Midtrans gagal atau dibatalkan. Silakan coba lagi.');
                submitCheckoutForm();
            },
            onClose: function () {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-lock mr-2"></i>Konfirmasi & Bayar';
            }
        });
    });
</script>
@endsection
