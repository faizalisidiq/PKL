@extends('master.masterPembeli')
@section('title', 'Riwayat Pesanan - PKL Subuh Berkah')
@section('content')

<div class="container mx-auto px-4 py-8">
    
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
            <i class="fas fa-receipt mr-2 text-[#b59356]"></i>Riwayat Pesanan
        </h1>
        <p class="text-gray-600">Lihat dan kelola semua pesanan Anda</p>
    </div>

    <!-- Filter Status -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <div class="flex items-center gap-2 overflow-x-auto">
            <button onclick="filterOrders('all')" class="filter-btn active px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition">
                <i class="fas fa-list mr-1"></i>Semua
            </button>
            <button onclick="filterOrders('pending')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition">
                <i class="fas fa-clock mr-1"></i>Pending
            </button>
            <button onclick="filterOrders('process')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition">
                <i class="fas fa-sync mr-1"></i>Diproses
            </button>
            <button onclick="filterOrders('ready')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition">
                <i class="fas fa-check-circle mr-1"></i>Siap Diambil
            </button>
            <button onclick="filterOrders('completed')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition">
                <i class="fas fa-box mr-1"></i>Selesai
            </button>
            <button onclick="filterOrders('canceled')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition">
                <i class="fas fa-times-circle mr-1"></i>Dibatalkan
            </button>
        </div>
    </div>

    @if($orders->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-md p-12 text-center animate-fadeIn">
            <i class="fas fa-receipt text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-600 mb-2">Belum Ada Pesanan</h3>
            <p class="text-gray-500 mb-6">Anda belum pernah melakukan pemesanan</p>
            <a href="{{ route('shop.index') }}" class="inline-block bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition">
                <i class="fas fa-shopping-bag mr-2"></i>Mulai Belanja
            </a>
        </div>
    @else
        <!-- Orders List -->
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="order-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition animate-fadeIn" data-status="{{ $order->status }}">
                    
                    <!-- Order Header -->
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-4 md:px-6 py-4 border-b">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs text-gray-500">Order Number</span>
                                        <span class="font-bold text-gray-800">#{{ $order->order_number }}</span>
                                    </div>
                                    <div class="flex items-center gap-4 text-sm text-gray-600">
                                        <span>
                                            <i class="far fa-calendar mr-1"></i>
                                            {{ $order->tanggal_order->format('d M Y, H:i') }}
                                        </span>
                                        <span>
                                            <i class="fas fa-store mr-1 text-[#b59356]"></i>
                                            {{ $order->pedagang->nama }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status Badge -->
                            <div>
                                @if($order->status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>Menunggu Konfirmasi
                                    </span>
                                @elseif($order->status === 'process')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                        <i class="fas fa-sync fa-spin mr-1"></i>Sedang Diproses
                                    </span>
                                @elseif($order->status === 'ready')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>Siap Diambil
                                    </span>
                                @elseif($order->status === 'completed')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        <i class="fas fa-box mr-1"></i>Selesai
                                    </span>
                                @elseif($order->status === 'canceled')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>Dibatalkan
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="px-4 md:px-6 py-4">
                        <div class="space-y-3">
                            @foreach($order->orderItems->take(3) as $item)
                                <div class="flex gap-3 items-center">
                                    <!-- Product Image -->
                                    <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                                        @if($item->produk?->foto_produk)
                                            <img src="{{ $item->produk?->foto_url }}" 
                                                 alt="{{ $item->produk?->nama_produk ?? $item->nama_produk ?? 'Produk' }}"
                                                 class="w-full h-full object-cover"
                                                 onerror="this.src='{{ asset('img/no-image.png') }}'">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-image text-gray-300 text-xl"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Product Info -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-gray-800 truncate">{{ $item->produk?->nama_produk ?? $item->nama_produk ?? 'Produk tidak tersedia' }}</h4>
                                        <p class="text-sm text-gray-600">{{ $item->jumlah }} {{ $item->produk?->satuan ?? '-' }} × {{ $item->harga_satuan_format }}</p>
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="text-right">
                                        <p class="font-semibold text-[#b59356]">{{ $item->subtotal_format }}</p>
                                    </div>
                                </div>
                            @endforeach

                            @if($order->orderItems->count() > 3)
                                <div class="text-center py-2 border-t">
                                    <p class="text-sm text-gray-500">
                                        + {{ $order->orderItems->count() - 3 }} produk lainnya
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Order Footer -->
                    <div class="bg-gray-50 px-4 md:px-6 py-4 border-t">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-3">
                            <div class="flex items-center gap-4 text-sm">
                                <div>
                                    <span class="text-gray-600">Total Item:</span>
                                    <span class="font-semibold ml-1">{{ $order->orderItems->sum('jumlah') }}</span>
                                </div>
                                <div class="hidden md:block w-px h-4 bg-gray-300"></div>
                                <div>
                                    <span class="text-gray-600">Total Harga:</span>
                                    <span class="font-bold text-[#b59356] text-lg ml-1">{{ $order->total_harga_format }}</span>
                                </div>
                            </div>

                            <div class="flex gap-2 w-full md:w-auto">
                                <a href="{{ route('pembeli.orders.show', $order->order_id) }}" 
                                   class="flex-1 md:flex-none bg-[#b59356] text-white px-4 py-2 rounded-lg hover:bg-[#a08044] transition text-center">
                                    <i class="fas fa-eye mr-1"></i>Lihat Detail
                                </a>
                                
                                @if($order->status === 'pending')
                                    <form action="{{ route('pembeli.orders.cancel', $order->order_id) }}" method="POST" class="flex-1 md:flex-none" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="w-full bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                                            <i class="fas fa-times mr-1"></i>Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <!-- Pagination Info -->
        <div class="mt-6 text-center text-sm text-gray-600">
            Menampilkan {{ $orders->count() }} dari {{ $orders->count() }} pesanan
        </div>
    @endif

</div>

@endsection

@section('scripts')
<script>
    // Filter Orders by Status
    function filterOrders(status) {
        const cards = document.querySelectorAll('.order-card');
        const buttons = document.querySelectorAll('.filter-btn');
        
        // Update active button
        buttons.forEach(btn => {
            btn.classList.remove('active', 'bg-[#b59356]', 'text-white');
            btn.classList.add('bg-gray-100', 'text-gray-700');
        });
        event.target.classList.add('active', 'bg-[#b59356]', 'text-white');
        event.target.classList.remove('bg-gray-100', 'text-gray-700');
        
        // Filter cards
        let visibleCount = 0;
        cards.forEach(card => {
            const cardStatus = card.dataset.status;
            if (status === 'all' || cardStatus === status) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show empty state if no results
        if (visibleCount === 0) {
            showEmptyState(status);
        } else {
            hideEmptyState();
        }
    }

    function showEmptyState(status) {
        const container = document.querySelector('.space-y-4');
        const existing = document.getElementById('filter-empty-state');
        if (existing) existing.remove();

        const statusLabels = {
            'pending': 'Menunggu Konfirmasi',
            'process': 'Sedang Diproses',
            'ready': 'Siap Diambil',
            'completed': 'Selesai',
            'canceled': 'Dibatalkan'
        };

        const emptyState = document.createElement('div');
        emptyState.id = 'filter-empty-state';
        emptyState.className = 'bg-white rounded-xl shadow-md p-12 text-center';
        emptyState.innerHTML = `
            <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
            <h3 class="text-xl font-bold text-gray-600 mb-2">Tidak Ada Pesanan</h3>
            <p class="text-gray-500">Tidak ada pesanan dengan status "${statusLabels[status]}"</p>
        `;
        container.appendChild(emptyState);
    }

    function hideEmptyState() {
        const existing = document.getElementById('filter-empty-state');
        if (existing) existing.remove();
    }

    // Initialize active filter button style
    document.addEventListener('DOMContentLoaded', function() {
        const activeBtn = document.querySelector('.filter-btn.active');
        if (activeBtn) {
            activeBtn.classList.add('bg-[#b59356]', 'text-white');
            activeBtn.classList.remove('bg-gray-100', 'text-gray-700');
        }
        
        // Add base styles to non-active buttons
        document.querySelectorAll('.filter-btn:not(.active)').forEach(btn => {
            btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
        });
    });
</script>
@endsection