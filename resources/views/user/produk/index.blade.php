@extends('master.masterUser')

@section('title', 'Manajemen Produk')

@section('content')
    <div class="min-h-screen bg-slate-100 flex flex-col pb-16">
    <!-- Navbar -->
    <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white p-4 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-3">
            <a href="{{ route('user.dashboard') }}" class="text-white hover:text-gray-200 md:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-lg font-bold">Manajemen Produk</h1>
        </div>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <x-heroicon-o-arrow-right-start-on-rectangle class="h-8 w-8 mb-1" fill="none" viewBox="0 0 24 24" stroke="#ffff" />
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </header>

    <!-- Konten Utama -->
    <div class="flex-1 overflow-y-auto p-4 sm:p-5 lg:p-6 max-w-6xl mx-auto w-full">
        <div class="mb-6 text-center">
            {{-- <div class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#8b6a2f] shadow-sm ring-1 ring-slate-200 mb-3">
                Menu Produk
            </div> --}}
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Manajemen Produk</h2>
            <p class="mt-1 text-sm sm:text-base text-slate-600">Kelola produk, stok, harga, dan status jualan Anda.</p>
        </div>
        
        <!-- Tombol Tambah Produk -->
        <div class="mb-4">
            <a href="{{ route('pedagang.produk.create') }}" 
               class="bg-[#b59356] hover:bg-[#a08044] text-white px-6 py-3 rounded-xl transition flex items-center justify-center gap-2 shadow-md w-full font-semibold">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Produk Baru</span>
            </a>
        </div>

        <!-- Filter & Search Section -->
        <div class="bg-white rounded-2xl shadow-xl ring-1 ring-slate-200 p-4 sm:p-5 mb-4">
            <form action="{{ route('pedagang.produk.index') }}" method="GET" class="space-y-3">
                <!-- Search -->
                <div>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Cari nama produk..."
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm">
                </div>

                <!-- Status Filter -->
                <div>
                    <select name="status" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak_aktif" {{ request('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" 
                            class="flex-1 bg-[#b59356] hover:bg-[#a08044] text-white px-4 py-2.5 rounded-xl transition text-sm font-medium">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    <a href="{{ route('pedagang.produk.index') }}" 
                        class="flex-1 bg-slate-500 hover:bg-slate-600 text-white px-4 py-2.5 rounded-xl transition text-sm text-center font-medium">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Products List -->
        @if($produks->count() > 0)
            <div class="space-y-3 mb-20">
                @foreach($produks as $produk)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4">
                        <div class="flex gap-3">
                            <!-- Image -->
                            <div class="flex-shrink-0">
                                @if($produk->foto_produk)
                                    <img src="{{ asset('storage/' . $produk->foto_produk) }}" 
                                         alt="{{ $produk->nama_produk }}"
                                         class="w-20 h-20 object-cover rounded-lg">
                                @else
                                    <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-image text-gray-400 text-xl"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-800 mb-1 text-sm">{{ $produk->nama_produk }}</h3>
                                
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded text-xs capitalize">
                                        {{ $produk->kategori }}
                                    </span>
                                    @if($produk->is_available)
                                        <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded text-xs">
                                            <i class="fas fa-check-circle"></i> Aktif
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 bg-gray-100 text-gray-800 rounded text-xs">
                                            <i class="fas fa-times-circle"></i> Tidak Aktif
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="text-base font-bold text-[#b59356] mb-1">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </div>
                                
                                <div class="text-xs text-gray-600">
                                    Stok: 
                                    @if($produk->stok > 10)
                                        <span class="text-green-600 font-semibold">{{ $produk->stok }} {{ $produk->satuan }}</span>
                                    @elseif($produk->stok > 0)
                                        <span class="text-yellow-600 font-semibold">{{ $produk->stok }} {{ $produk->satuan }}</span>
                                    @else
                                        <span class="text-red-600 font-semibold">Habis</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 mt-3 pt-3 border-t border-gray-200">
                            <a href="{{ route('pedagang.produk.edit', $produk->produk_id) }}" 
                               class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition text-center text-xs font-medium">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </a>
                            <form action="{{ route('pedagang.produk.destroy', $produk->produk_id) }}" 
                                  method="POST" 
                                  class="flex-1"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition text-xs font-medium">
                                    <i class="fas fa-trash mr-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4 mb-20">
                {{ $produks->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow p-8 text-center mb-20">
                <div class="inline-block p-4 bg-gray-100 rounded-full mb-3">
                    <i class="fas fa-box-open text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Belum Ada Produk</h3>
                <p class="text-gray-600 text-sm mb-4">
                    @if(request('search') || request('status'))
                        Tidak ada produk yang sesuai dengan filter yang dipilih.
                    @else
                        Mulai tambahkan produk pertama Anda untuk dijual.
                    @endif
                </p>
                @if(request('search') || request('status'))
                    <a href="{{ route('pedagang.produk.index') }}" 
                       class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition text-sm">
                        <i class="fas fa-redo mr-2"></i>Reset Filter
                    </a>
                @else
                    <a href="{{ route('pedagang.produk.create') }}" 
                       class="inline-block bg-[#b59356] hover:bg-[#a08044] text-white px-6 py-2 rounded-lg transition text-sm">
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Produk Sekarang
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection