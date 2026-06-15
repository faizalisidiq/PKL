@extends('master.masterUser')
@section('title', 'Profile')
@section('content')

    @php
        // SIMPLIFIED VERSION - tanpa pengecekan file_exists yang problematic
        $rombongImageUrl = $rombong->foto_rombong ? url('storage/' . $rombong->foto_rombong) : null;
        $kananImageUrl = $rombong->foto_tetangga_kanan ? url('storage/' . $rombong->foto_tetangga_kanan) : null;
        $kiriImageUrl = $rombong->foto_tetangga_kiri ? url('storage/' . $rombong->foto_tetangga_kiri) : null;

        // Hanya gunakan flag apakah ada path di database, biarkan browser handle 404
        $hasRombongImage = !empty($rombong->foto_rombong);
        $hasKananImage = !empty($rombong->foto_tetangga_kanan);
        $hasKiriImage = !empty($rombong->foto_tetangga_kiri);
    @endphp

    <div class="min-h-screen bg-slate-100 flex flex-col pb-16">
        <!-- Navbar -->
        <header
            class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white p-4 flex justify-between items-center shadow-md">
            <div class="flex items-center gap-3">
                <a href="{{ route('user.dashboard') }}" class="text-white hover:text-gray-200 md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="text-lg font-bold">Profile</h1>
            </div>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <x-heroicon-o-arrow-right-start-on-rectangle class="h-8 w-8 mb-1" fill="none" viewBox="0 0 24 24"
                    stroke="#ffff" />
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </header>

        <!-- Konten Utama -->
        <div class="flex-1 overflow-y-auto p-4 sm:p-5 lg:p-6">
            <div class="max-w-5xl mx-auto w-full">

            <div class="mb-6 text-center">
                {{-- <div class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#8b6a2f] shadow-sm ring-1 ring-slate-200 mb-3">
                    Menu Profil
                </div> --}}
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Profile</h2>
                <p class="mt-1 text-sm sm:text-base text-slate-600">Atur data diri, toko, dan password Anda dari halaman ini.</p>
            </div>

            <!-- Main Form Card -->
            <div class="bg-white/95 backdrop-blur rounded-2xl shadow-2xl ring-1 ring-slate-200 overflow-hidden">
                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">

                    {{-- Error and Success Messages --}}
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl m-6">
                            <strong>Whoops!</strong> Ada beberapa masalah dengan input Anda.
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl m-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl m-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    @csrf
                    @method('PUT')

                    <!-- Photo Upload Section -->
                    <div class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] px-6 py-4">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Upload Foto
                        </h3>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Foto Rombong -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700">Foto Rombong</label>
                            <div
                                class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors">

                                @if ($hasRombongImage)
                                    <!-- Tampilkan gambar dengan fallback JavaScript -->
                                    <div id="current_image_rombong">
                                        <img src="{{ $rombongImageUrl }}?v={{ time() }}"
                                            class="w-full h-32 object-cover rounded-lg mb-3" alt="Foto Rombong"
                                            id="img_rombong" onerror="handleImageError('rombong')">
                                        <p class="text-xs text-gray-500">Foto saat ini</p>
                                    </div>

                                    <!-- Fallback container (hidden by default) -->
                                    <div id="fallback_rombong" class="hidden text-yellow-600 text-sm">
                                        <svg class="mx-auto h-8 w-8 text-yellow-500 mb-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z">
                                            </path>
                                        </svg>
                                        <p>⚠️ Foto tidak dapat dimuat</p>
                                        <button type="button" onclick="reuploadImage('rombong')"
                                            class="mt-1 bg-yellow-500 text-white px-3 py-1 rounded text-xs hover:bg-yellow-600">
                                            Upload Ulang
                                        </button>
                                    </div>
                                @else
                                    <!-- Upload area untuk foto baru -->
                                    <div class="text-gray-400 text-sm" id="upload_placeholder_rombong">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" stroke="currentColor"
                                            fill="none" viewBox="0 0 48 48">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p>Foto rombong belum diupload</p>
                                    </div>
                                @endif

                                <!-- Preview New Image -->
                                <img id="preview_rombong" class="hidden w-full h-32 object-cover rounded-lg mb-3"
                                    alt="Preview Rombong">

                                <!-- Upload Area -->
                                <div class="space-y-3 upload-area" id="upload_area_rombong" style="display: none;">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <input type="file" name="foto_rombong" id="foto_rombong" class="hidden"
                                        accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <label for="foto_rombong" class="cursor-pointer block">
                                        <span class="block text-sm text-gray-600">Klik untuk upload</span>
                                        <span class="block text-xs text-gray-500">PNG, JPG, GIF up to 2MB</span>
                                    </label>
                                    <button type="button"
                                        class="w-full bg-[#CFB47D] text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-[#b59356] transition-colors"
                                        onclick="openCamera('foto_rombong')">
                                        📷 Ambil dari Kamera
                                    </button>
                                </div>

                                <!-- Action Buttons -->
                                <div class="hidden space-y-2" id="action_buttons_rombong">
                                    <div class="flex space-x-2">
                                        <button type="button"
                                            class="flex-1 bg-green-500 text-white px-3 py-1 rounded text-xs font-medium hover:bg-green-600"
                                            id="confirm_rombong">
                                            ✓ OK
                                        </button>
                                        <button type="button"
                                            class="flex-1 bg-red-500 text-white px-3 py-1 rounded text-xs font-medium hover:bg-red-600"
                                            id="cancel_rombong">
                                            ✗ Ganti
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Foto Tetangga Kanan -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700">Foto Tetangga Kanan</label>
                            <div
                                class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-green-400 transition-colors">

                                @if ($hasKananImage)
                                    <div id="current_image_kanan">
                                        <img src="{{ $kananImageUrl }}" class="w-full h-32 object-cover rounded-lg mb-3"
                                            alt="Tetangga Kanan"
                                            onerror="this.style.display='none'; document.getElementById('fallback_kanan').style.display='block';">
                                        <p class="text-xs text-gray-500">Foto saat ini</p>

                                        <!-- Fallback -->
                                        <div id="fallback_kanan" style="display: none;"
                                            class="text-yellow-600 text-xs mt-2">
                                            <p>⚠️ Foto tidak dapat dimuat</p>
                                            <button type="button" onclick="reuploadImage('kanan')"
                                                class="mt-1 bg-yellow-500 text-white px-2 py-1 rounded text-xs">
                                                Upload Ulang
                                            </button>
                                        </div>
                                    </div>
                                @elseif (isset($rombong) && $rombong->foto_tetangga_kanan)
                                    <div class="text-yellow-600 text-sm">
                                        <svg class="mx-auto h-8 w-8 text-yellow-500 mb-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z">
                                            </path>
                                        </svg>
                                        <p>File foto tidak ditemukan di server</p>
                                        <p class="text-xs text-gray-500">Silakan upload ulang foto</p>
                                    </div>
                                @else
                                    <div class="text-gray-400 text-sm">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" stroke="currentColor"
                                            fill="none" viewBox="0 0 48 48">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p>Foto tetangga kanan belum diupload</p>
                                    </div>
                                @endif

                                <!-- Preview New Image -->
                                <img id="preview_tetangga_kanan" class="hidden w-full h-32 object-cover rounded-lg mb-3"
                                    alt="Preview Tetangga Kanan">

                                <!-- Upload Area -->
                                <div class="space-y-3 upload-area" id="upload_area_kanan" style="display: none;">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <input type="file" name="foto_tetangga_kanan" id="foto_tetangga_kanan"
                                        class="hidden" accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <label for="foto_tetangga_kanan" class="cursor-pointer block">
                                        <span class="block text-sm text-gray-600">Klik untuk upload</span>
                                        <span class="block text-xs text-gray-500">PNG, JPG, GIF up to 2MB</span>
                                    </label>
                                    <button type="button"
                                        class="w-full bg-[#CFB47D] text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-[#b59356] transition-colors"
                                        onclick="openCamera('foto_tetangga_kanan')">
                                        📷 Ambil dari Kamera
                                    </button>
                                </div>

                                <!-- Action Buttons -->
                                <div class="hidden space-y-2" id="action_buttons_kanan">
                                    <div class="flex space-x-2">
                                        <button type="button"
                                            class="flex-1 bg-green-500 text-white px-3 py-1 rounded text-xs font-medium hover:bg-green-600"
                                            id="confirm_kanan">
                                            ✓ OK
                                        </button>
                                        <button type="button"
                                            class="flex-1 bg-red-500 text-white px-3 py-1 rounded text-xs font-medium hover:bg-red-600"
                                            id="cancel_kanan">
                                            ✗ Ganti
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Foto Tetangga Kiri -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700">Foto Tetangga Kiri</label>
                            <div
                                class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-purple-400 transition-colors">

                                @if ($hasKiriImage)
                                    <div id="current_image_kiri">
                                        <img src="{{ $kiriImageUrl }}" class="w-full h-32 object-cover rounded-lg mb-3"
                                            alt="Foto Tetangga Kiri"
                                            onerror="this.style.display='none'; document.getElementById('fallback_kiri').style.display='block';">
                                        <p class="text-xs text-gray-500">Foto saat ini</p>

                                        <!-- Fallback -->
                                        <div id="fallback_kiri" style="display: none;"
                                            class="text-yellow-600 text-xs mt-2">
                                            <p>⚠️ Foto tidak dapat dimuat</p>
                                            <button type="button" onclick="reuploadImage('kiri')"
                                                class="mt-1 bg-yellow-500 text-white px-2 py-1 rounded text-xs">
                                                Upload Ulang
                                            </button>
                                        </div>
                                    </div>
                                @elseif (isset($rombong) && $rombong->foto_tetangga_kiri)
                                    <div class="text-yellow-600 text-sm">
                                        <svg class="mx-auto h-8 w-8 text-yellow-500 mb-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z">
                                            </path>
                                        </svg>
                                        <p>File foto tidak ditemukan di server</p>
                                        <p class="text-xs text-gray-500">Silakan upload ulang foto</p>
                                    </div>
                                @else
                                    <div class="text-gray-400 text-sm">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" stroke="currentColor"
                                            fill="none" viewBox="0 0 48 48">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p>Foto tetangga kiri belum diupload</p>
                                    </div>
                                @endif

                                <!-- Preview New Image -->
                                <img id="preview_tetangga_kiri" class="hidden w-full h-32 object-cover rounded-lg mb-3"
                                    alt="Preview Tetangga Kiri">

                                <!-- Upload Area -->
                                <div class="space-y-3 upload-area" id="upload_area_kiri" style="display: none;">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <input type="file" name="foto_tetangga_kiri" id="foto_tetangga_kiri"
                                        class="hidden" accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <label for="foto_tetangga_kiri" class="cursor-pointer block">
                                        <span class="block text-sm text-gray-600">Klik untuk upload</span>
                                        <span class="block text-xs text-gray-500">PNG, JPG, GIF up to 2MB</span>
                                    </label>
                                    <button type="button"
                                        class="w-full bg-[#CFB47D] text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-[#b59356] transition-colors"
                                        onclick="openCamera('foto_tetangga_kiri')">
                                        📷 Ambil dari Kamera
                                    </button>
                                </div>

                                <!-- Action Buttons -->
                                <div class="hidden space-y-2" id="action_buttons_kiri">
                                    <div class="flex space-x-2">
                                        <button type="button"
                                            class="flex-1 bg-green-500 text-white px-3 py-1 rounded text-xs font-medium hover:bg-green-600"
                                            id="confirm_kiri">
                                            ✓ OK
                                        </button>
                                        <button type="button"
                                            class="flex-1 bg-red-500 text-white px-3 py-1 rounded text-xs font-medium hover:bg-red-600"
                                            id="cancel_kiri">
                                            ✗ Ganti
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ... sisa kode form tetap sama ... -->

                    <!-- Form Data Section -->
                    <div class="border-t border-gray-200">
                        <!-- Data Pribadi Section -->
                        <div class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Data Pribadi
                            </h3>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Lengkap -->
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                    </div>
                                    <input type="text" name="name" id="name"
                                        value="{{ old('name', $user->name ?? '') }}"
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('name') border-red-500 @enderror"
                                        placeholder="Masukkan nama lengkap Anda" required minlength="2">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="space-y-2">
                                <label for="email" class="block text-sm font-medium text-gray-700">
                                    Email <span class="text-gray-400 text-xs">(Opsional)</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                            </path>
                                        </svg>
                                    </div>
                                    <input type="email" name="email" id="email"
                                        value="{{ old('email', $user->email ?? '') }}"
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('email') border-red-500 @enderror"
                                        placeholder="nama@email.com">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- No HP -->
                            <div class="space-y-2">
                                <label for="no_telp" class="block text-sm font-medium text-gray-700">
                                    No WhatsApp <span class="text-red-500">*</span>
                                    <span class="text-xs text-gray-500">(Format: 62xxxxxxxxxx)</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                    </div>
                                    <input type="text" name="no_telp" id="no_telp"
                                        value="{{ old('no_telp', $user->no_telp ?? '') }}"
                                        class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('no_telp') border-red-500 @enderror"
                                        placeholder="62812xxxxxxxx" pattern="^62[0-9]{9,13}$"
                                        title="Format: 62 diikuti 9-13 digit angka" maxlength="15" required>

                                    <!-- Status Icon -->
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="phone_status_icon"
                                        style="display: none;">
                                        <svg class="h-5 w-5 text-green-500 hidden" id="phone_valid_icon" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <svg class="h-5 w-5 text-red-500 hidden" id="phone_invalid_icon" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>

                                @error('no_telp')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror

                                <p class="text-xs text-gray-500">
                                    Contoh: 6281234567890 (gunakan kode negara 62 untuk Indonesia)
                                </p>
                            </div>

                            <!-- Alamat -->
                            <div class="space-y-2">
                                <label for="alamat" class="block text-sm font-medium text-gray-700">
                                    Alamat <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute top-3 left-3 flex items-start pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </div>
                                    <textarea name="alamat" id="alamat" rows="3"
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('alamat') border-red-500 @enderror"
                                        placeholder="Masukkan alamat lengkap Anda" required minlength="5">{{ old('alamat', $user->alamat ?? '') }}</textarea>
                                </div>
                                @error('alamat')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Data Usaha Section -->
                    <div class="border-t border-gray-200">
                        <div class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                                Data Usaha
                            </h3>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Jualan -->
                            <div class="space-y-2">
                                <label for="nama_jualan" class="block text-sm font-medium text-gray-700">Nama
                                    Toko</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                            </path>
                                        </svg>
                                    </div>
                                    <input type="text" name="nama_jualan" id="nama_jualan"
                                        value="{{ old('nama_jualan', $user->rombong->nama_jualan ?? '') }}"
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                        placeholder="Masukkan nama jualan Anda">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Change Password Section -->
                    <div class="border-t border-gray-200">
                        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                                Ganti Password
                            </h3>
                            <p class="text-red-100 text-sm mt-1">Kosongkan jika tidak ingin mengubah password</p>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Password Lama -->
                            <div class="space-y-2">
                                <label for="current_password" class="block text-sm font-medium text-gray-700">Password
                                    Lama</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                    </div>
                                    <input type="password" name="current_password" id="current_password"
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200"
                                        placeholder="Masukkan password lama">
                                </div>
                            </div>

                            <!-- Password Baru -->
                            <div class="space-y-2">
                                <label for="new_password" class="block text-sm font-medium text-gray-700">Password
                                    Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                            </path>
                                        </svg>
                                    </div>
                                    <input type="password" name="new_password" id="new_password" minlength="6"
                                        class="block w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200 @error('new_password') border-red-500 @enderror"
                                        placeholder="Masukkan password baru">

                                    <!-- Toggle Password Visibility -->
                                    <button type="button" id="toggleNewPassword"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600 hover:text-gray-800">
                                        <svg id="eyeIconNew" class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        <svg id="eyeSlashIconNew" class="h-5 w-5 hidden" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                                <!-- Simple Password Feedback -->
                                <div id="profile_password_feedback" class="text-sm mt-1" style="display: none;">
                                    <span id="profile_password_length" class="text-red-500">✗ Minimal 6 karakter</span>
                                </div>

                                @error('new_password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Konfirmasi Password Baru -->
                            <div class="md:col-span-2 space-y-2">
                                <label for="new_password_confirmation"
                                    class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <input type="password" name="new_password_confirmation"
                                        id="new_password_confirmation"
                                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200"
                                        placeholder="Ulangi password baru">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                        <div class="flex justify-center gap-3">
                            @if (isset($rombong) && $rombong && $rombong->exists)
                                <button type="button" id="btnEdit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200 shadow-md hover:shadow-lg">
                                    <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                    Edit Profil
                                </button>
                                <button type="submit" id="btnSave"
                                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200 shadow-md hover:shadow-lg hidden">
                                    <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Simpan Perubahan
                                </button>
                            @else
                                <button type="submit"
                                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200 shadow-md hover:shadow-lg">
                                    <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Simpan Profile
                                </button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>



    {{-- =================== MODAL KAMERA =================== --}}
    <div class="fixed inset-0 z-50 hidden" id="cameraModal">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/75 transition-opacity"></div>

        <!-- Modal -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full mx-auto">
                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 rounded-t-2xl">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Ambil Foto
                    </h3>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div class="rounded-lg overflow-hidden bg-gray-100">
                        <video id="cameraStream" autoplay playsinline class="w-full h-auto max-h-64 object-cover"></video>
                    </div>
                    <canvas id="cameraCanvas" class="hidden"></canvas>

                    <!-- Action Buttons -->
                    <div class="flex space-x-3">
                        <button type="button" id="capturePhoto"
                            class="flex-1 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-105">
                            <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Ambil Foto
                        </button>
                        <button type="button" id="closeCamera"
                            class="flex-1 bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-105">
                            <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        // Global camera variables
        let cameraStream = null;
        let currentInputTarget = null;

        // Camera functions
        function openCamera(inputId) {
            currentInputTarget = document.getElementById(inputId);
            if (!currentInputTarget) {
                alert('Target input tidak ditemukan untuk kamera.');
                return;
            }

            const cameraModal = document.getElementById("cameraModal");
            cameraModal.classList.remove("hidden");

            navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'environment'
                    }
                })
                .then(function(stream) {
                    cameraStream = stream;
                    const video = document.getElementById("cameraStream");
                    video.srcObject = stream;
                    video.play().catch(err => console.error('Error playing video:', err));
                })
                .catch(function(err) {
                    console.error('Error accessing camera:', err);
                    alert('Tidak dapat mengakses kamera. Pastikan browser diizinkan mengakses kamera.');
                    closeCamera();
                });
        }

        function closeCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
            const cameraModal = document.getElementById("cameraModal");
            cameraModal.classList.add("hidden");
            const video = document.getElementById("cameraStream");
            if (video) video.srcObject = null;
        }

        // Helper function untuk reupload image
        function reuploadImage(type) {
            const inputId = 'foto_' + (type === 'rombong' ? 'rombong' : type === 'kanan' ? 'tetangga_kanan' :
                'tetangga_kiri');
            const input = document.getElementById(inputId);
            if (input) {
                input.click();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // ... (kode JavaScript lainnya tetap sama seperti yang Anda miliki)
            // =================== EDIT MODE CONTROL ===================
            const btnEdit = document.getElementById("btnEdit");
            const btnSave = document.getElementById("btnSave");
            const formInputs = document.querySelectorAll(
                "form input[type='text'], form input[type='email'], form input[type='password'], form textarea");
            const uploadAreas = document.querySelectorAll(".upload-area");

            // Initially disable form inputs and hide upload areas if edit button exists
            if (btnEdit) {
                formInputs.forEach(input => {
                    if (!input.id.includes('password')) {
                        input.setAttribute("disabled", true);
                    }
                });
                uploadAreas.forEach(area => area.style.display = "none");

                btnEdit.addEventListener("click", function() {
                    formInputs.forEach(input => input.removeAttribute("disabled"));
                    uploadAreas.forEach(area => area.style.display = "block");
                    btnEdit.classList.add("hidden");
                    btnSave.classList.remove("hidden");
                    showUploadAreasForEmptyImages();
                });
            } else {
                uploadAreas.forEach(area => area.style.display = "block");
                showUploadAreasForEmptyImages();
            }

            function showUploadAreasForEmptyImages() {
                const imageConfigs = [{
                        currentImageId: 'current_image_rombong',
                        uploadAreaId: 'upload_area_rombong'
                    },
                    {
                        currentImageId: 'current_image_kanan',
                        uploadAreaId: 'upload_area_kanan'
                    },
                    {
                        currentImageId: 'current_image_kiri',
                        uploadAreaId: 'upload_area_kiri'
                    }
                ];

                imageConfigs.forEach(config => {
                    const currentImage = document.getElementById(config.currentImageId);
                    const uploadArea = document.getElementById(config.uploadAreaId);

                    if (uploadArea) {
                        if (!currentImage || currentImage.style.display === 'none' || !currentImage
                            .querySelector('img')) {
                            uploadArea.style.display = "block";
                        }
                    }
                });
            }

            // =================== IMAGE PREVIEW SETUP ===================
            const configs = [{
                    inputId: 'foto_rombong',
                    previewId: 'preview_rombong',
                    uploadAreaId: 'upload_area_rombong',
                    actionButtonsId: 'action_buttons_rombong',
                    confirmId: 'confirm_rombong',
                    cancelId: 'cancel_rombong',
                    currentImageId: 'current_image_rombong'
                },
                {
                    inputId: 'foto_tetangga_kanan',
                    previewId: 'preview_tetangga_kanan',
                    uploadAreaId: 'upload_area_kanan',
                    actionButtonsId: 'action_buttons_kanan',
                    confirmId: 'confirm_kanan',
                    cancelId: 'cancel_kanan',
                    currentImageId: 'current_image_kanan'
                },
                {
                    inputId: 'foto_tetangga_kiri',
                    previewId: 'preview_tetangga_kiri',
                    uploadAreaId: 'upload_area_kiri',
                    actionButtonsId: 'action_buttons_kiri',
                    confirmId: 'confirm_kiri',
                    cancelId: 'cancel_kiri',
                    currentImageId: 'current_image_kiri'
                }
            ];

            configs.forEach(cfg => setupImagePreview(cfg));

            function setupImagePreview({
                inputId,
                previewId,
                uploadAreaId,
                actionButtonsId,
                confirmId,
                cancelId,
                currentImageId
            }) {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);
                const uploadArea = document.getElementById(uploadAreaId);
                const actionButtons = document.getElementById(actionButtonsId);
                const confirmBtn = document.getElementById(confirmId);
                const cancelBtn = document.getElementById(cancelId);
                const currentImage = document.getElementById(currentImageId);

                if (!input || !preview || !uploadArea || !actionButtons || !confirmBtn || !cancelBtn) {
                    return;
                }

                input.addEventListener('change', function() {
                    if (!input.files || !input.files[0]) return;
                    const file = input.files[0];

                    // Validate file
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar! Maksimal 2MB.');
                        input.value = '';
                        return;
                    }
                    if (!file.type.startsWith('image/')) {
                        alert('File harus berupa gambar!');
                        input.value = '';
                        return;
                    }

                    // Show preview
                    const objectUrl = URL.createObjectURL(file);
                    preview.src = objectUrl;
                    preview.onload = () => URL.revokeObjectURL(objectUrl);

                    if (currentImage) currentImage.style.display = 'none';
                    uploadArea.style.display = 'none';
                    preview.classList.remove('hidden');
                    actionButtons.classList.remove('hidden');
                });

                cancelBtn.addEventListener('click', function() {
                    input.value = '';
                    preview.src = '';
                    preview.classList.add('hidden');
                    actionButtons.classList.add('hidden');

                    if (currentImage) {
                        currentImage.style.display = 'block';
                    } else {
                        uploadArea.style.display = 'block';
                    }
                });

                confirmBtn.addEventListener('click', function() {
                    actionButtons.classList.add('hidden');
                });
            }

            // =================== CAMERA FUNCTIONALITY ===================
            document.getElementById("closeCamera")?.addEventListener("click", closeCamera);

            document.getElementById("capturePhoto")?.addEventListener("click", function() {
                const video = document.getElementById("cameraStream");
                const canvas = document.getElementById("cameraCanvas");
                if (!video || !canvas || !currentInputTarget) {
                    closeCamera();
                    return;
                }

                canvas.width = video.videoWidth || 1280;
                canvas.height = video.videoHeight || 720;

                const ctx = canvas.getContext("2d");
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                canvas.toBlob(function(blob) {
                    if (!blob) {
                        alert('Gagal membuat gambar dari kamera.');
                        return;
                    }
                    const file = new File([blob], 'camera-photo.jpg', {
                        type: 'image/jpeg'
                    });
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    currentInputTarget.files = dataTransfer.files;

                    const event = new Event('change', {
                        bubbles: true
                    });
                    currentInputTarget.dispatchEvent(event);
                }, 'image/jpeg', 0.85);

                closeCamera();
            });

            document.getElementById("cameraModal")?.addEventListener("click", function(e) {
                if (e.target === this) closeCamera();
            });

            // =================== PHONE NUMBER VALIDATION ===================
            const phoneInput = document.getElementById('no_telp');
            const phoneStatusIcon = document.getElementById('phone_status_icon');
            const phoneValidIcon = document.getElementById('phone_valid_icon');
            const phoneInvalidIcon = document.getElementById('phone_invalid_icon');

            if (phoneInput) {
                phoneInput.addEventListener('input', function() {
                    let value = this.value.replace(/\D/g, '');

                    if (value && !value.startsWith('62')) {
                        if (value.startsWith('08')) {
                            value = '62' + value.substring(1);
                        } else if (value.startsWith('8')) {
                            value = '62' + value;
                        } else if (!value.startsWith('62')) {
                            value = '62' + value;
                        }
                    }

                    this.value = value;

                    const pattern = /^62[0-9]{9,13}$/;
                    const isValid = pattern.test(value);

                    if (value.length > 0) {
                        phoneStatusIcon.style.display = 'flex';
                        if (isValid) {
                            phoneValidIcon.classList.remove('hidden');
                            phoneInvalidIcon.classList.add('hidden');
                            this.classList.remove('border-red-500');
                            this.classList.add('border-green-500');
                            this.setCustomValidity('');
                        } else {
                            phoneValidIcon.classList.add('hidden');
                            phoneInvalidIcon.classList.remove('hidden');
                            this.classList.remove('border-green-500');
                            this.classList.add('border-red-500');
                            this.setCustomValidity(
                                'Format nomor WhatsApp harus: 62 diikuti 9-13 digit angka');
                        }
                    } else {
                        phoneStatusIcon.style.display = 'none';
                        this.classList.remove('border-red-500', 'border-green-500');
                    }
                });

                phoneInput.addEventListener('blur', function() {
                    const value = this.value.replace(/\D/g, '');
                    if (value && !value.startsWith('62')) {
                        if (value.startsWith('08')) {
                            this.value = '62' + value.substring(1);
                        } else if (value.startsWith('8')) {
                            this.value = '62' + value;
                        }
                    }
                });
            }

            // =================== PASSWORD VALIDATION ===================
            const newPasswordInput = document.getElementById('new_password');
            const passwordFeedbackDiv = document.getElementById('profile_password_feedback');

            if (newPasswordInput && passwordFeedbackDiv) {
                newPasswordInput.addEventListener('input', function() {
                    this.classList.remove('border-red-500', 'border-green-500');

                    if (this.value.length > 0) {
                        passwordFeedbackDiv.style.display = 'block';
                        const isValid = validateProfilePasswordLength(this.value);

                        if (isValid) {
                            this.classList.add('border-green-500');
                            this.setCustomValidity('');
                        } else {
                            this.classList.add('border-red-500');
                            this.setCustomValidity('Password minimal 6 karakter');
                        }
                    } else {
                        passwordFeedbackDiv.style.display = 'none';
                        this.setCustomValidity('');
                    }
                });
            }

            function validateProfilePasswordLength(password) {
                const isValid = password.length >= 6;
                const lengthCheck = document.getElementById('profile_password_length');

                if (lengthCheck) {
                    if (isValid) {
                        lengthCheck.className = 'text-green-500';
                        lengthCheck.textContent = '✓ Minimal 6 karakter';
                    } else {
                        lengthCheck.className = 'text-red-500';
                        lengthCheck.textContent = '✗ Minimal 6 karakter';
                    }
                }

                return isValid;
            }

            // Toggle new password visibility
            const toggleNewPassword = document.getElementById('toggleNewPassword');
            if (toggleNewPassword) {
                toggleNewPassword.addEventListener('click', function() {
                    const passwordField = document.getElementById('new_password');
                    const eyeIcon = document.getElementById('eyeIconNew');
                    const eyeSlashIcon = document.getElementById('eyeSlashIconNew');

                    if (passwordField.type === 'password') {
                        passwordField.type = 'text';
                        eyeIcon.classList.add('hidden');
                        eyeSlashIcon.classList.remove('hidden');
                    } else {
                        passwordField.type = 'password';
                        eyeIcon.classList.remove('hidden');
                        eyeSlashIcon.classList.add('hidden');
                    }
                });
            }

            // =================== FORM VALIDATION ===================
            const form = document.querySelector('form[action*="profile.update"]');

            if (form) {
                // Real-time validation on input
                ['name', 'alamat', 'email', 'current_password', 'new_password_confirmation'].forEach(fieldId => {
                    const input = document.getElementById(fieldId);
                    if (input) {
                        input.addEventListener('input', function() {
                            this.classList.remove('border-red-500', 'border-green-500');
                            if (this.value.trim()) {
                                this.classList.add('border-green-500');
                            }
                        });
                    }
                });
            }

        }); // end DOMContentLoaded
    </script>
@endsection
