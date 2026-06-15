@extends('master.masterAdmin')
@section('title', 'Tambah User')
@section('content')

    <div class="space-y-6">
        <div class="max-w-4xl mx-auto">
            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('admin.user.index') }}"
                    class="lg:hidden inline-flex items-center text-[#b59356] hover:text-[#a38346] transition-colors duration-200 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Daftar User
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Tambah User Baru</h1>
                <p class="text-gray-600 mt-2">Tambahkan user baru ke dalam sistem</p>
            </div>

            {{-- Card Form --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                {{-- Card Header --}}
                <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Form Tambah User</h2>
                </div>

                {{-- Card Body --}}
                <div class="p-6">
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <h3 class="text-red-800 font-medium">Terjadi kesalahan:</h3>
                            </div>
                            <ul class="mt-2 list-disc list-inside text-red-700 text-sm">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf

                        {{-- Informasi Dasar --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Nama --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356] transition-colors duration-200"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email (Opsional)</label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356] transition-colors duration-200"
                                    placeholder="user@example.com">
                            </div>
                        </div>

                        {{-- Alamat --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                            <textarea name="alamat" rows="3"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356] transition-colors duration-200 resize-none"
                                placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                        </div>

                        {{-- Kontak dan Usaha --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- No. Telepon --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                                <div class="relative">
                                    <input type="text" name="no_telp" value="{{ old('no_telp') }}"
                                        pattern="^62[0-9]{9,13}$" placeholder="62812xxxxxxxx"
                                        title="Format: 62 diikuti 9-13 digit angka"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356] transition-colors duration-200 @error('no_telp') border-red-500 @enderror"
                                        required>
                                    @error('no_telp')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <p class="text-gray-500 text-xs mt-2">Format: 62xxxxxxxxxxx (contoh: 6281234567890)</p>
                            </div>

                            {{-- Nama Jualan --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Usaha/Jualan</label>
                                <input type="text" name="nama_jualan" value="{{ old('nama_jualan') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356] transition-colors duration-200"
                                    placeholder="Nama usaha atau jualan" required>
                            </div>
                        </div>

                        {{-- Foto Rombong --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Foto Rombong <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label for="foto_rombong"
                                    class="relative flex flex-col items-center justify-center w-full h-40 sm:h-48 md:h-56 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all duration-200 overflow-hidden">

                                    {{-- Placeholder --}}
                                    <div id="upload_placeholder_rombong"
                                        class="absolute inset-0 flex flex-col items-center justify-center px-4 py-6 z-10">
                                        <svg class="w-10 h-10 sm:w-12 sm:h-12 mb-3 text-gray-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <p class="mb-2 text-sm sm:text-base text-gray-500 text-center">
                                            <span class="font-semibold">Klik untuk upload</span>
                                            <span class="hidden sm:inline"> atau drag and drop</span>
                                        </p>
                                        <p class="text-xs sm:text-sm text-gray-500">PNG, JPG, JPEG (Max. 2MB)</p>
                                    </div>

                                    {{-- Preview --}}
                                    <div id="preview_rombong" class="absolute inset-0 z-20 hidden">
                                        <img id="img_preview_rombong" src="" alt="Preview Rombong"
                                            class="w-full h-full object-cover">
                                        <div
                                            class="absolute inset-0 bg-black/0 hover:bg-black/40 transition-all duration-200 flex items-center justify-center z-30">
                                            <div
                                                class="text-center opacity-0 hover:opacity-100 transition-opacity duration-200">
                                                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white mx-auto mb-2" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span class="text-white text-xs sm:text-sm font-medium">Klik untuk ubah
                                                    foto</span>
                                            </div>
                                        </div>
                                    </div>

                                    <input type="file" id="foto_rombong" name="foto_rombong" class="hidden"
                                        accept="image/png,image/jpeg,image/jpg" required>
                                </label>
                            </div>
                            <p id="file_info_rombong" class="mt-2 text-xs sm:text-sm text-gray-600 hidden"></p>
                            @error('foto_rombong')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Foto KTP --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Foto KTP <span class="text-gray-500 text-xs">(opsional)</span>
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label for="foto_ktp"
                                    class="relative flex flex-col items-center justify-center w-full h-40 sm:h-48 md:h-56 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all duration-200 overflow-hidden">

                                    {{-- Placeholder --}}
                                    <div id="upload_placeholder_ktp"
                                        class="absolute inset-0 flex flex-col items-center justify-center px-4 py-6 z-10">
                                        <svg class="w-10 h-10 sm:w-12 sm:h-12 mb-3 text-gray-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <p class="mb-2 text-sm sm:text-base text-gray-500 text-center">
                                            <span class="font-semibold">Klik untuk upload</span>
                                            <span class="hidden sm:inline"> atau drag and drop</span>
                                        </p>
                                        <p class="text-xs sm:text-sm text-gray-500">PNG, JPG, JPEG (Max. 2MB)</p>
                                    </div>

                                    {{-- Preview --}}
                                    <div id="preview_ktp" class="absolute inset-0 z-20 hidden">
                                        <img id="img_preview_ktp" src="" alt="Preview KTP"
                                            class="w-full h-full object-cover">
                                        <div
                                            class="absolute inset-0 bg-black/0 hover:bg-black/40 transition-all duration-200 flex items-center justify-center z-30">
                                            <div
                                                class="text-center opacity-0 hover:opacity-100 transition-opacity duration-200">
                                                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white mx-auto mb-2"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span class="text-white text-xs sm:text-sm font-medium">Klik untuk ubah
                                                    foto</span>
                                            </div>
                                        </div>
                                    </div>

                                    <input type="file" id="foto_ktp" name="foto_ktp" class="hidden"
                                        accept="image/png,image/jpeg,image/jpg">
                                </label>
                            </div>
                            <p id="file_info_ktp" class="mt-2 text-xs sm:text-sm text-gray-600 hidden"></p>
                            @error('foto_ktp')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Password --}}
                            <div>
                                <label for="password" class="block text-sm font-medium mb-1">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="password" name="password" minlength="6"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356] transition-colors duration-200 @error('password') border-red-500 @enderror"
                                        placeholder="Minimal 6 karakter" required>
                                    <button type="button" onclick="togglePassword('password')"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors duration-200">
                                        <svg id="eye-password" class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        <svg id="eye-slash-password" class="h-5 w-5 hidden" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L12 12m6.121-6.121A10.05 10.05 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.05 10.05 0 01-1.563 3.029m-5.858-.908L12 12m-6.121-6.121L12 12">
                                            </path>
                                        </svg>
                                    </button>
                                    @error('password')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <p class="text-gray-500 text-xs mt-2">Minimal 6 karakter</p>
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" minlength="6"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356] transition-colors duration-200 @error('password_confirmation') border-red-500 @enderror"
                                        placeholder="Ulangi password" required>
                                    <button type="button" onclick="togglePassword('password_confirmation')"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors duration-200">
                                        <svg id="eye-password_confirmation" class="h-5 w-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        <svg id="eye-slash-password_confirmation" class="h-5 w-5 hidden" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L12 12m6.121-6.121A10.05 10.05 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.05 10.05 0 01-1.563 3.029m-5.858-.908L12 12m-6.121-6.121L12 12">
                                            </path>
                                        </svg>
                                    </button>
                                    @error('password_confirmation')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Lapak --}}
                        <div>
                            <label for="lapak_asli_id" class="block text-sm font-medium mb-1">
                                Pilih Space/Lapak yang Diinginkan <span class="text-red-500">*</span>
                            </label>
                            <select id="lapak_asli_id" name="lapak_asli_id" required
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 
                                    focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                    @error('lapak_asli_id') border-red-500 @enderror">
                                <option value="">-- Pilih Space/Lapak --</option>
                                @php
                                    // Ambil semua lapak dengan count
                                    $lapaks = \App\Models\Lapak::withCount([
                                        'rombongs' => function ($query) {
                                            $query->whereHas('user', function ($q) {
                                                $q->whereIn('status', ['approve', 'disetujui']);
                                            });
                                        },
                                    ])
                                        ->get()
                                        ->toArray();

                                    // Filter hanya lapak yang mengandung pattern "Space [angka]"
                                    $lapaks = array_filter($lapaks, function ($lapak) {
                                        return preg_match('/^space\s*#?(\d+)$/i', $lapak['nama_lapak']);
                                    });

                                    // Urutkan berdasarkan nomor space
                                    usort($lapaks, function ($a, $b) {
                                        preg_match('/^space\s*#?(\d+)$/i', $a['nama_lapak'], $matchA);
                                        preg_match('/^space\s*#?(\d+)$/i', $b['nama_lapak'], $matchB);

                                        $numA = (int) $matchA[1];
                                        $numB = (int) $matchB[1];

                                        return $numA - $numB;
                                    });

                                    $lapaks = collect($lapaks);
                                @endphp

                                @foreach ($lapaks as $lapak)
                                    @php
                                        $maxKuota = 3;
                                        $jumlahAnggota = $lapak['rombongs_count'];
                                        $sisaKuota = $maxKuota - $jumlahAnggota;
                                        $statusKetersediaan = '';
                                        $iconKetersediaan = '';

                                        if ($sisaKuota <= 0) {
                                            $statusKetersediaan = 'Penuh';
                                            $iconKetersediaan = '🔴';
                                            $disabled = true;
                                        } elseif ($sisaKuota == 1) {
                                            $statusKetersediaan = 'Sisa 1 Kuota';
                                            $iconKetersediaan = '🟠';
                                            $disabled = false;
                                        } elseif ($sisaKuota == 2) {
                                            $statusKetersediaan = 'Sisa 2 Kuota';
                                            $iconKetersediaan = '🟡';
                                            $disabled = false;
                                        } else {
                                            $statusKetersediaan = 'Sisa 3 Kuota';
                                            $iconKetersediaan = '🟢';
                                            $disabled = false;
                                        }
                                    @endphp
                                    <option value="{{ $lapak['lapak_id'] }}"
                                        {{ old('lapak_asli_id') == $lapak['lapak_id'] ? 'selected' : '' }}
                                        {{ $disabled ? 'disabled' : '' }}>
                                        {{ $iconKetersediaan }} {{ $lapak['nama_lapak'] }} - {{ $statusKetersediaan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lapak_asli_id')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-2">
                                💡 Space yang Anda pilih akan menjadi lapak tetap Anda setelah disetujui admin. Maksimal
                                3 anggota per space.
                            </p>
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#b59356] focus:border-[#b59356] transition-colors duration-200 @error('status') border-red-500 @enderror"
                                required>
                                <option value="">-- Pilih Status --</option>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="approve" {{ old('status') == 'approve' ? 'selected' : '' }}>Approved
                                </option>
                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected
                                </option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-gray-500 text-xs mt-2">Status user untuk sistem approval</p>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.user.index') }}"
                                class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200 font-medium">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white rounded-lg hover:from-[#a38346] hover:to-[#c4a464] transition-all duration-200 font-medium shadow-sm hover:shadow-md">
                                Simpan User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldName) {
            const passwordField = document.querySelector(`input[name="${fieldName}"]`);
            const eyeIcon = document.getElementById(`eye-${fieldName}`);
            const eyeSlashIcon = document.getElementById(`eye-slash-${fieldName}`);

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeSlashIcon.classList.remove('hidden');
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeSlashIcon.classList.add('hidden');
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const fileInput = document.getElementById('foto_rombong');
            const previewImage = document.getElementById('preview-image');
            const previewContainer = document.getElementById('preview-container');
            const placeholder = document.getElementById('upload-placeholder');

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        previewImage.src = event.target.result;
                        previewImage.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                        previewContainer.classList.remove('opacity-0');
                    };
                    reader.readAsDataURL(file);
                }
            });
        });

        // Real-time validation for phone number
        document.querySelector('input[name="no_telp"]').addEventListener('input', function(e) {
            const value = e.target.value;
            const isValid = /^62[0-9]{9,13}$/.test(value);

            if (value && !isValid) {
                e.target.classList.add('border-red-500');
                e.target.classList.remove('border-green-500');
            } else if (value && isValid) {
                e.target.classList.add('border-green-500');
                e.target.classList.remove('border-red-500');
            } else {
                e.target.classList.remove('border-red-500', 'border-green-500');
            }
        });

        // Real-time validation for password
        document.querySelector('input[name="password"]').addEventListener('input', function(e) {
            const value = e.target.value;
            const isValid = value.length >= 6;

            if (value && !isValid) {
                e.target.classList.add('border-red-500');
                e.target.classList.remove('border-green-500');
            } else if (value && isValid) {
                e.target.classList.add('border-green-500');
                e.target.classList.remove('border-red-500');
            } else {
                e.target.classList.remove('border-red-500', 'border-green-500');
            }
        });

        // Password confirmation validation
        document.querySelector('input[name="password_confirmation"]').addEventListener('input', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = e.target.value;

            if (confirmPassword && password !== confirmPassword) {
                e.target.classList.add('border-red-500');
                e.target.classList.remove('border-green-500');
            } else if (confirmPassword && password === confirmPassword) {
                e.target.classList.add('border-green-500');
                e.target.classList.remove('border-red-500');
            } else {
                e.target.classList.remove('border-red-500', 'border-green-500');
            }
        });

        function handleFilePreview(inputId, previewId, imgId, placeholderId, infoId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            const img = document.getElementById(imgId);
            const placeholder = document.getElementById(placeholderId);
            const info = document.getElementById(infoId);

            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) { // max 2MB
                        alert('Ukuran file maksimal 2MB');
                        input.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        img.src = event.target.result;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                        info.textContent = `File: ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                        info.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                    info.classList.add('hidden');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            handleFilePreview('foto_rombong', 'preview_rombong', 'img_preview_rombong',
                'upload_placeholder_rombong', 'file_info_rombong');
            handleFilePreview('foto_ktp', 'preview_ktp', 'img_preview_ktp', 'upload_placeholder_ktp',
                'file_info_ktp');
        });
    </script>


    <style>
        /* Custom styling for better appearance */
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(181, 147, 86, 0.2);
        }

        /* Smooth transitions */
        * {
            transition-property: color, background-color, border-color, transform, box-shadow;
            transition-duration: 200ms;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
@endsection
