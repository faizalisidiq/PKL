@extends('master.masterUser')

@section('title', 'Edit Produk')

@section('content')
    <div class="min-h-screen bg-slate-100 flex flex-col pb-16">
    <!-- Navbar -->
    <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white p-4 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-3">
            <a href="{{ route('pedagang.produk.index') }}" class="text-white hover:text-gray-200 md:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-lg font-bold">Edit Produk</h1>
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
            <div class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#8b6a2f] shadow-sm ring-1 ring-slate-200 mb-3">
                Menu Produk
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Edit Produk</h2>
            <p class="mt-1 text-sm sm:text-base text-slate-600">Perbarui informasi produk agar tetap akurat di halaman toko.</p>
        </div>
        
        <!-- Alert Success/Error -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Form Edit Produk -->
        <div class="bg-white rounded-2xl shadow-xl ring-1 ring-slate-200 p-4 sm:p-5 mb-20">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900">Edit Produk</h2>
                <p class="text-sm text-slate-500">Perbarui data produk dengan tampilan yang lebih nyaman di mobile.</p>
            </div>
            <form action="{{ route('pedagang.produk.update', $produk->produk_id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Nama Produk -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="nama_produk" 
                           value="{{ old('nama_produk', $produk->nama_produk) }}"
                           placeholder="Contoh: Nasi Goreng Spesial"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm @error('nama_produk') border-red-500 @enderror"
                           required>
                    @error('nama_produk')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm @error('kategori') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Kategori</option>
                        <option value="makanan" {{ old('kategori', $produk->kategori) === 'makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="minuman" {{ old('kategori', $produk->kategori) === 'minuman' ? 'selected' : '' }}>Minuman</option>
                        <option value="snack" {{ old('kategori', $produk->kategori) === 'snack' ? 'selected' : '' }}>Snack</option>
                        <option value="lainnya" {{ old('kategori', $produk->kategori) === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('kategori')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Harga <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500 text-sm">Rp</span>
                        <input type="number" 
                               name="harga" 
                               value="{{ old('harga', $produk->harga) }}"
                               placeholder="10000"
                               min="0"
                               step="500"
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm @error('harga') border-red-500 @enderror"
                               required>
                    </div>
                    @error('harga')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok & Satuan -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="stok" 
                               value="{{ old('stok', $produk->stok) }}"
                               placeholder="50"
                               min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm @error('stok') border-red-500 @enderror"
                               required>
                        @error('stok')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Satuan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="satuan" 
                               value="{{ old('satuan', $produk->satuan) }}"
                               placeholder="porsi, pcs, gelas"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm @error('satuan') border-red-500 @enderror"
                               required>
                        @error('satuan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Lapak -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Lapak <span class="text-red-500">*</span>
                    </label>
                    <select name="lapak_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm @error('lapak_id') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Lapak</option>
                        @foreach($lapaks as $lapak)
                            <option value="{{ $lapak->lapak_id }}" {{ old('lapak_id', $produk->lapak_id) == $lapak->lapak_id ? 'selected' : '' }}>
                                {{ $lapak->nama_lapak }}
                            </option>
                        @endforeach
                    </select>
                    @error('lapak_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Ketersediaan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status Ketersediaan <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" 
                                   name="is_available" 
                                   value="1" 
                                   {{ old('is_available', $produk->is_available) == 1 ? 'checked' : '' }}
                                   class="mr-2 text-[#b59356] focus:ring-[#b59356]">
                            <span class="text-sm">Tersedia</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" 
                                   name="is_available" 
                                   value="0" 
                                   {{ old('is_available', $produk->is_available) == 0 ? 'checked' : '' }}
                                   class="mr-2 text-gray-500 focus:ring-gray-500">
                            <span class="text-sm">Tidak Tersedia</span>
                        </label>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi Produk
                    </label>
                    <textarea name="deskripsi" 
                              rows="3"
                              placeholder="Deskripsikan produk Anda..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b59356] focus:border-transparent text-sm @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Foto Produk -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Foto Produk
                    </label>
                    
                    <!-- Preview Foto Lama -->
                    @if($produk->foto_produk)
                        <div class="mb-3">
                            <p class="text-xs text-gray-500 mb-2">Foto saat ini:</p>
                            <div class="relative inline-block">
                                <img id="current-image" 
                                     src="{{ asset('storage/' . $produk->foto_produk) }}" 
                                     alt="{{ $produk->nama_produk }}"
                                     class="h-32 object-contain rounded-lg border border-gray-300">
                                <button type="button" 
                                        onclick="document.getElementById('current-image').classList.add('hidden'); this.parentElement.classList.add('hidden');"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Upload Foto Baru -->
                    <div class="mt-2">
                        <input type="file" 
                               name="foto_produk" 
                               id="foto_produk"
                               accept="image/*"
                               class="hidden"
                               onchange="previewImage(event)">
                        <label for="foto_produk" 
                               class="flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                            <div id="preview-container" class="hidden">
                                <img id="preview-image" class="h-36 object-contain rounded-lg">
                            </div>
                            <div id="upload-placeholder" class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                <p class="text-xs text-gray-500">
                                    <span class="font-semibold">Klik untuk upload foto baru</span>
                                </p>
                                <p class="text-xs text-gray-400 mt-1">PNG, JPG, JPEG (Max. 2MB)</p>
                            </div>
                        </label>
                    </div>
                    @error('foto_produk')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-4">
                    <button type="submit" 
                            class="flex-1 bg-[#b59356] hover:bg-[#a08044] text-white px-6 py-3 rounded-lg transition font-medium text-sm">
                        <i class="fas fa-save mr-2"></i>Update Produk
                    </button>
                    <a href="{{ route('pedagang.produk.index') }}" 
                       class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition font-medium text-sm text-center">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
            document.getElementById('preview-container').classList.remove('hidden');
            document.getElementById('upload-placeholder').classList.add('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
