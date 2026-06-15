@extends('master.masterUser')
@section('title', 'Register')

@section('content')

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-[#f3ede2] flex items-center py-8 sm:py-12">
        <div class="w-full max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-8 lg:gap-12">

                <!-- Logo Section -->
                <div class="flex flex-col items-center justify-center text-center gap-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#8b6a2f] shadow-sm ring-1 ring-slate-200">
                        Registrasi User
                    </div>
                    <img src="{{ asset('img/logo.png') }}" alt="logo" class="w-40 h-40 sm:w-52 sm:h-52 lg:w-80 lg:h-80 object-contain drop-shadow-2xl">
                    <div class="max-w-md space-y-2">
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Buat akun dengan mudah</h1>
                        <p class="text-sm sm:text-base text-slate-600">Isi data sekali, lalu gunakan untuk akses fitur user, riwayat, dan layanan yang tersedia.</p>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="w-full" x-data="{ step: 1 }">
                    <form action="{{ route('user.register.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-5 bg-white/95 backdrop-blur rounded-2xl shadow-2xl ring-1 ring-slate-200 p-5 sm:p-6 lg:p-8">
                        @csrf

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                                {{ session('error') }}
                            </div>
                        @endif

                        <!-- STEP 1 -->
                        <div x-show="step === 1" x-transition>
                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium mb-1">Nama Lengkap <span
                                        class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    minlength="2" maxlength="255"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="block text-sm font-medium mb-1">
                                    Email <span class="text-gray-400 text-xs">(opsional)</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 
                                    focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                    @error('email') border-red-500 @enderror"
                                    placeholder="contoh@gmail.com">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <!-- No WhatsApp dengan prefix 62 permanent -->
                            <div class="mb-4">
                                <label for="no_telp" class="block text-sm font-medium mb-1">
                                    No. WhatsApp <span class="text-red-500">*</span>
                                </label>
                                <div class="relative flex items-center">
                                    <!-- Prefix 62 (permanent dan disabled) -->
                                    <div
                                        class="absolute left-0 top-0 h-full flex items-center pl-4 pr-2 bg-gray-100 border-r border-gray-300 rounded-l-lg pointer-events-none z-10">
                                        <span class="text-gray-700 font-medium">+62</span>
                                    </div>

                                    <!-- Input untuk nomor setelah 62 -->
                                    <input type="text" id="no_telp_display" name="no_telp_display"
                                        value="{{ old('no_telp') ? ltrim(substr(old('no_telp'), 2), '0') : '' }}" required
                                        placeholder="81234567890" maxlength="13" inputmode="numeric"
                                        class="w-full pl-20 pr-4 py-2 rounded-lg border border-gray-300
                                            focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                            @error('no_telp') border-red-500 @enderror"
                                        x-model="phoneNumber" @input="handlePhoneInput"
                                        :class="{
                                            'border-green-500': fields.no_telp.valid && fields.no_telp.touched,
                                            'border-red-500': !fields.no_telp.valid && fields.no_telp.touched
                                        }">

                                    <!-- Hidden input untuk submit (dengan prefix 62) -->
                                    <input type="hidden" id="no_telp" name="no_telp" :value="'62' + phoneNumber">
                                </div>

                                <div class="mt-1 text-sm" x-show="!fields.no_telp.valid && fields.no_telp.touched" x-cloak>
                                    <p class="text-red-500" x-text="fields.no_telp.error"></p>
                                </div>

                                <p class="mt-1 text-sm text-gray-500">
                                    Masukkan nomor tanpa angka 0 di depan. Contoh: 81234567890
                                </p>

                                @error('no_telp')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="mb-4">
                                <label for="alamat" class="block text-sm font-medium mb-1">Alamat Rumah <span
                                        class="text-red-500">*</span></label>
                                <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" required
                                    minlength="5" maxlength="255" placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                @error('alamat') border-red-500 @enderror">
                                @error('alamat')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password dengan Validasi Kuat -->
                            <div class="mb-4">
                                <label for="password" class="block text-sm font-medium mb-1">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="password" id="password" name="password" required minlength="8"
                                        placeholder="Minimal 8 karakter"
                                        class="w-full px-4 py-2 pr-12 rounded-lg border border-gray-300 
            focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
            @error('password') border-red-500 @enderror">

                                    <!-- Toggle Password Visibility -->
                                    <button type="button" id="togglePassword"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600 hover:text-gray-800">
                                        <svg id="eyeIcon" class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        <svg id="eyeSlashIcon" class="h-5 w-5 hidden" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                                            </path>
                                        </svg>
                                    </button>
                                </div>

                                <!-- Password Strength Indicators -->
                                <div id="password-feedback" class="mt-2 p-3 bg-gray-50 rounded-lg border border-gray-200"
                                    style="display: none;">
                                    <p class="text-xs font-semibold text-gray-700 mb-2">Password harus mengandung:</p>
                                    <ul class="space-y-1 text-xs">
                                        <li id="password-length" class="text-red-500">✗ Minimal 8 karakter</li>
                                        <li id="password-uppercase" class="text-red-500">✗ Huruf besar (A-Z)</li>
                                        <li id="password-lowercase" class="text-red-500">✗ Huruf kecil (a-z)</li>
                                        <li id="password-number" class="text-red-500">✗ Angka (0-9)</li>
                                        <li id="password-special" class="text-red-500">✗ Karakter khusus (!@#$%^&*)</li>
                                    </ul>
                                </div>

                                @error('password')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="mb-6">
                                <label for="password_confirmation" class="block text-sm font-medium mb-1">
                                    Konfirmasi Password <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        required minlength="8" placeholder="Masukkan password kembali"
                                        class="w-full px-4 py-2 pr-12 rounded-lg border border-gray-300 
            focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent">

                                    <!-- Toggle Password Confirmation Visibility -->
                                    <button type="button" id="togglePasswordConfirm"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600 hover:text-gray-800">
                                        <svg id="eyeIconConfirm" class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        <svg id="eyeSlashIconConfirm" class="h-5 w-5 hidden" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                                            </path>
                                        </svg>
                                    </button>
                                </div>

                                <!-- Password Match Feedback -->
                                <div id="password-match-feedback"
                                    class="mt-2 p-2 bg-gray-50 rounded border border-gray-200" style="display: none;">
                                    <p id="password-match" class="text-xs"></p>
                                </div>
                            </div>

                            <div class="pt-2">
                                <button type="button" @click="validateStep1() && (step = 2)"
                                    class="w-full bg-[#b59356] text-white font-semibold py-2 px-4 rounded-lg hover:bg-[#a08347] transition duration-200">
                                    Lanjut ke Pertanyaan
                                </button>
                            </div>
                        </div>

                        <!-- STEP 2 -->
                        <div x-show="step === 2" x-transition>
                            <!-- Pertanyaan 1 - Checkbox -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium mb-3">
                                    Untuk meningkatkan penghasilanmu, Kamu ingin belajar ilmu apa? <span
                                        class="text-red-500">*</span>
                                </label>

                                <div class="space-y-2" id="pertanyaan1-group">
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" id="pemasaran" name="pertanyaan1[]" value="pemasaran"
                                            class="rounded border-gray-300 text-[#b59356] focus:ring-[#b59356]"
                                            {{ in_array('Pemasaran', old('pertanyaan1', [])) ? 'checked' : '' }}>
                                        <label for="pemasaran">Pemasaran</label>
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" id="produksi" name="pertanyaan1[]" value="produksi"
                                            class="rounded border-gray-300 text-[#b59356] focus:ring-[#b59356]"
                                            {{ in_array('Produksi', old('pertanyaan1', [])) ? 'checked' : '' }}>
                                        <label for="produksi">Produksi</label>
                                    </div>

                                    <input type="text" placeholder="Lainnya (opsional)" name="pertanyaan1_custom"
                                        id="lainnya" value="{{ old('pertanyaan1_custom') }}" maxlength="50"
                                        class="w-full px-4 py-2 rounded-lg border border-gray-300 
                                    focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent">
                                </div>
                                @error('pertanyaan1')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Pertanyaan 2 - Nama Jualan -->
                            <div class="mb-6">
                                <label for="nama_jualan" class="block text-sm font-medium mb-1">
                                    Nama Jualan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="nama_jualan" name="nama_jualan"
                                    value="{{ old('nama_jualan') }}"
                                    placeholder="Contoh: Bakso Pak Joko, Nasi Goreng Bu Ani" required
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 
        focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
        @error('nama_jualan') border-red-500 @enderror">
                                @error('nama_jualan')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">
                                    Masukkan nama dagangan/jualan Anda
                                </p>
                            </div>

                            <!-- Pertanyaan 3 - Date -->
                            <div class="mb-6">
                                <label for="mulai_jual" class="block text-sm font-medium mb-1">
                                    Sudah berjualan di PSB sejak kapan? <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="mulai_jual" name="mulai_jual" value="{{ old('mulai_jual') }}"
                                    required max="{{ date('Y-m-d') }}"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                @error('mulai_jual') border-red-500 @enderror">
                                @error('mulai_jual')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Pertanyaan 4 - Radio -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium mb-3">
                                    Penjaga lapak? <span class="text-red-500">*</span>
                                </label>

                                <div class="space-y-2">
                                    <div class="flex items-center space-x-2">
                                        <input type="radio" id="sendiri" name="penjaga_stand" value="Saya Sendiri"
                                            required class="rounded border-gray-300 text-[#b59356] focus:ring-[#b59356]"
                                            {{ old('penjaga_stand') == 'Saya Sendiri' ? 'checked' : '' }}>
                                        <label for="sendiri">Saya Sendiri</label>
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        <input type="radio" id="karyawan" name="penjaga_stand" value="Karyawan"
                                            class="rounded border-gray-300 text-[#b59356] focus:ring-[#b59356]"
                                            {{ old('penjaga_stand') == 'Karyawan' ? 'checked' : '' }}>
                                        <label for="karyawan">Karyawan</label>
                                    </div>
                                </div>
                                @error('penjaga_stand')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="lapak_id_pilihan" class="block text-sm font-medium mb-1">
                                    Pilih Space/Lapak yang Diinginkan <span class="text-red-500">*</span>
                                </label>
                                <select id="lapak_id_pilihan" name="lapak_id_pilihan" required
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 
                                    focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                    @error('lapak_id_pilihan') border-red-500 @enderror">
                                    <option value="">-- Pilih Space/Lapak --</option>
                                    @php
                                        // Ambil semua lapak dengan jumlah anggota
                                        $lapaks = \App\Models\Lapak::withCount([
                                            'rombongs' => function ($query) {
                                                $query->whereHas('user', function ($q) {
                                                    $q->whereIn('status', ['approve', 'disetujui']);
                                                });
                                            },
                                        ])->get();

                                        // ✅ FILTER: Hanya ambil lapak dengan nama "Space #XX" atau "Space XX"
                                        $spaceLapaks = [];

                                        foreach ($lapaks as $lapak) {
                                            // Cek apakah nama mengandung pattern "Space #XX" atau "Space XX"
                                            if (preg_match('/^space\s*#?(\d+)$/i', $lapak->nama_lapak, $match)) {
                                                // Ini adalah Space - simpan dengan nomor untuk sorting
                                                $spaceLapaks[] = [
                                                    'lapak' => $lapak,
                                                    'nomor' => (int) $match[1],
                                                ];
                                            }
                                            // Lapak lain (bukan Space) TIDAK ditampilkan
                                        }

                                        // Urutkan Space berdasarkan nomor
                                        usort($spaceLapaks, function ($a, $b) {
                                            return $a['nomor'] - $b['nomor'];
                                        });

                                        // Ambil hanya lapak dari array yang sudah diurutkan
                                        $lapaksFinal = array_column($spaceLapaks, 'lapak');
                                    @endphp

                                    @foreach ($lapaksFinal as $lapak)
                                        @php
                                            $maxKuota = 3; // Hardcode tanpa kolom database

                                            // 🔧 PERBAIKAN: Hitung user tetap + pending di waiting list
                                            $jumlahDenganAsal = \App\Models\rombong::where(
                                                'lapak_asli_id',
                                                $lapak->lapak_id,
                                            )->count();

                                            // Case 2: Hitung yang lapak_id_asal NULL tapi sedang di lapak ini sebagai tetap
                                            $jumlahTanpaAsal = \App\Models\rombong::whereNull('lapak_asli_id')
                                                ->where('lapak_id', $lapak->lapak_id)
                                                ->where('jenis', 'tetap')
                                                ->count();

                                            $jumlahTetap = $jumlahDenganAsal + $jumlahTanpaAsal;

                                            $jumlahPending = \App\Models\WaitingList::where(
                                                'lapak_id',
                                                $lapak->lapak_id,
                                            )
                                                ->where('status', 'pending')
                                                ->count();

                                            $totalTerisi = $jumlahTetap + $jumlahPending;
                                            $sisaKuota = $maxKuota - $totalTerisi;

                                            $statusKetersediaan = '';
                                            $iconKetersediaan = '';

                                            // Validasi: Jika sisa kuota < 1, berarti penuh (tidak bisa daftar lagi)
                                            if ($sisaKuota < 1) {
                                                $statusKetersediaan = 'Penuh (Kapasitas: ' . $maxKuota . ')';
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
                                                $statusKetersediaan = 'Sisa ' . $sisaKuota . ' Kuota';
                                                $iconKetersediaan = '🟢';
                                                $disabled = false;
                                            }
                                        @endphp
                                        <option value="{{ $lapak->lapak_id }}"
                                            {{ old('lapak_id_pilihan') == $lapak->lapak_id ? 'selected' : '' }}
                                            {{ $disabled ? 'disabled' : '' }}>
                                            {{ $iconKetersediaan }} {{ $lapak->nama_lapak }} - {{ $statusKetersediaan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lapak_id_pilihan')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 mt-2">
                                    💡 Space yang Anda pilih akan menjadi lapak tetap Anda setelah disetujui admin. Maksimal
                                    3 anggota per space.
                                </p>
                            </div>

                            <div class="mb-6">
                                <label for="foto_ktp" class="block text-sm font-medium mb-1">
                                    Foto KTP <span class="text-gray-500 text-xs">(opsional)</span>
                                </label>

                                <!-- Preview Image Container KTP -->
                                <div id="preview-ktp-container" class="mb-3 hidden">
                                    <img id="preview-ktp-image" src="" alt="Preview KTP"
                                        class="w-full h-48 object-cover rounded-lg border-2 border-gray-300">
                                    <button type="button" onclick="clearImageKTP()"
                                        class="mt-2 text-sm text-red-600 hover:text-red-800">
                                        ❌ Hapus Foto KTP
                                    </button>
                                </div>

                                <!-- File Input KTP - Hidden, untuk galeri -->
                                <input type="file" id="foto_ktp" name="foto_ktp"
                                    accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewImageKTP(this)"
                                    class="hidden">

                                <!-- Dua Tombol Pilihan Upload -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <!-- Tombol Pilih dari Galeri -->
                                    <button type="button" onclick="document.getElementById('foto_ktp').click()"
                                        class="w-full px-4 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg 
                                        transition duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        📁 Pilih dari Galeri
                                    </button>

                                    <!-- Tombol Ambil dari Kamera -->
                                    <button type="button" onclick="openCameraKTP()"
                                        class="w-full px-4 py-3 bg-[#b59356] hover:bg-[#a08347] text-white font-medium rounded-lg 
                                        transition duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        📷 Ambil dari Kamera
                                    </button>
                                </div>

                                @error('foto_ktp')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror


                            </div>

                            <div class="mb-6">
                                <label for="foto_rombong" class="block text-sm font-medium mb-1">
                                    Foto Toko/Rombong <span class="text-red-500">*</span>
                                </label>

                                <!-- Preview Image Container Rombong -->
                                <div id="preview-rombong-container" class="mb-3 hidden">
                                    <img id="preview-rombong-image" src="" alt="Preview Rombong"
                                        class="w-full h-48 object-cover rounded-lg border-2 border-gray-300">
                                    <button type="button" onclick="clearImageRombong()"
                                        class="mt-2 text-sm text-red-600 hover:text-red-800">
                                        ❌ Hapus Foto
                                    </button>
                                </div>

                                <!-- File Input Rombong - Hidden, untuk galeri -->
                                <input type="file" id="foto_rombong" name="foto_rombong"
                                    accept="image/jpeg,image/png,image/jpg,image/gif" required
                                    onchange="previewImageRombong(this)" class="hidden">

                                <!-- Dua Tombol Pilihan Upload -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <!-- Tombol Pilih dari Galeri -->
                                    <button type="button" onclick="document.getElementById('foto_rombong').click()"
                                        class="w-full px-4 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg 
                                        transition duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        📁 Pilih dari Galeri
                                    </button>

                                    <!-- Tombol Ambil dari Kamera -->
                                    <button type="button" onclick="openCameraRombong()"
                                        class="w-full px-4 py-3 bg-[#b59356] hover:bg-[#a08347] text-white font-medium rounded-lg 
                                        transition duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        📷 Ambil dari Kamera
                                    </button>
                                </div>

                                @error('foto_rombong')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror


                            </div>

                            <!-- Persetujuan Iuran Harian (Wajib) - Dipindah ke paling bawah -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium mb-3">
                                    Persetujuan Iuran Harian <span class="text-red-500">*</span>
                                </label>

                                <div class="space-y-3 p-4 bg-blue-50 rounded-lg border-2 border-blue-400">
                                    <div class="flex items-start space-x-3">
                                        <input type="checkbox" id="iuran_5000" name="pertanyaan2" value="5000"
                                            required
                                            class="mt-1 rounded border-gray-300 text-[#b59356] focus:ring-[#b59356]"
                                            {{ old('pertanyaan2') == '5000' ? 'checked' : '' }}>
                                        <label for="iuran_5000" class="flex-1 cursor-pointer">
                                            <span class="font-bold text-gray-900">Saya menyetujui iuran harian sebesar Rp
                                                5.000</span>
                                            <p class="text-xs text-gray-700 mt-1 font-medium">
                                                ⚠️ Persetujuan ini WAJIB untuk melanjutkan pendaftaran. Iuran ini digunakan
                                                untuk keperluan kas bersama dan operasional pasar.
                                            </p>
                                        </label>
                                    </div>
                                </div>

                                @error('pertanyaan2')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tombol -->
                            <div class="flex gap-3 pt-2">
                                <button type="button" @click="step = 1"
                                    class="w-1/2 bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg hover:bg-gray-400 transition duration-200">
                                    Kembali
                                </button>
                                <button type="submit" onclick="return validateStep2()"
                                    class="w-1/2 bg-[#b59356] text-white font-semibold py-2 px-4 rounded-lg hover:bg-[#a08347] transition duration-200">
                                    Daftar Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>

    <script>
        // Validasi real-time untuk nomor telepon
        document.addEventListener('DOMContentLoaded', function() {
            const noTelpDisplay = document.getElementById('no_telp_display');
            const noTelpHidden = document.getElementById('no_telp');
            const passwordInput = document.getElementById('password');
            const passwordConfirmInput = document.getElementById('password_confirmation');

            // Format dan validasi nomor telepon untuk input dengan prefix +62
            if (noTelpDisplay) {
                noTelpDisplay.addEventListener('input', function(e) {
                    let value = e.target.value;

                    // Hapus semua karakter non-digit
                    value = value.replace(/\D/g, '');

                    // Jika dimulai dengan 0, hapus 0
                    if (value.startsWith('0')) {
                        value = value.substring(1);
                    }

                    // Batasi panjang maksimal 13 digit (setelah 62)
                    if (value.length > 13) {
                        value = value.substring(0, 13);
                    }

                    e.target.value = value;

                    // Update hidden input dengan prefix 62
                    if (noTelpHidden) {
                        noTelpHidden.value = '62' + value;
                    }

                    // Validasi format (62 + 8 di awal + 8-12 digit lagi = 628xxxxxxxx)
                    const fullNumber = '62' + value;
                    const isValid = /^628[0-9]{8,12}$/.test(fullNumber);

                    if (value.length > 0) {
                        if (value.length < 9) {
                            e.target.setCustomValidity('Nomor minimal 9 digit setelah 62');
                        } else if (!value.startsWith('8')) {
                            e.target.setCustomValidity(
                                'Nomor harus dimulai dengan 8 (contoh: 81234567890)');
                        } else if (!isValid) {
                            e.target.setCustomValidity(
                                'Format nomor WhatsApp tidak valid. Contoh: 81234567890');
                        } else {
                            e.target.setCustomValidity('');
                        }
                    } else {
                        e.target.setCustomValidity('');
                    }
                });
            }

            // Validasi konfirmasi password
            function validatePasswordMatch() {
                if (passwordConfirmInput.value !== passwordInput.value) {
                    passwordConfirmInput.setCustomValidity('Password tidak cocok');
                    return false;
                } else {
                    passwordConfirmInput.setCustomValidity('');
                    return true;
                }
            }

            // Validasi password yang kuat
            function validatePasswordStrength(password) {
                const checks = {
                    length: password.length >= 8,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /[0-9]/.test(password),
                    special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
                };

                // Update UI indicators
                const lengthCheck = document.getElementById('password-length');
                const uppercaseCheck = document.getElementById('password-uppercase');
                const lowercaseCheck = document.getElementById('password-lowercase');
                const numberCheck = document.getElementById('password-number');
                const specialCheck = document.getElementById('password-special');
                const feedback = document.getElementById('password-feedback');

                if (password.length > 0 && feedback) {
                    feedback.style.display = 'block';

                    // Update setiap indikator
                    if (lengthCheck) {
                        lengthCheck.className = checks.length ? 'text-green-500' : 'text-red-500';
                        lengthCheck.innerHTML = checks.length ? '✓ Minimal 8 karakter' : '✗ Minimal 8 karakter';
                    }

                    if (uppercaseCheck) {
                        uppercaseCheck.className = checks.uppercase ? 'text-green-500' : 'text-red-500';
                        uppercaseCheck.innerHTML = checks.uppercase ? '✓ Huruf besar (A-Z)' : '✗ Huruf besar (A-Z)';
                    }

                    if (lowercaseCheck) {
                        lowercaseCheck.className = checks.lowercase ? 'text-green-500' : 'text-red-500';
                        lowercaseCheck.innerHTML = checks.lowercase ? '✓ Huruf kecil (a-z)' : '✗ Huruf kecil (a-z)';
                    }

                    if (numberCheck) {
                        numberCheck.className = checks.number ? 'text-green-500' : 'text-red-500';
                        numberCheck.innerHTML = checks.number ? '✓ Angka (0-9)' : '✗ Angka (0-9)';
                    }

                    if (specialCheck) {
                        specialCheck.className = checks.special ? 'text-green-500' : 'text-red-500';
                        specialCheck.innerHTML = checks.special ? '✓ Karakter khusus (!@#$%^&*)' :
                            '✗ Karakter khusus (!@#$%^&*)';
                    }
                } else if (feedback) {
                    feedback.style.display = 'none';
                }

                // Return true jika semua validasi terpenuhi
                return checks.length && checks.uppercase && checks.lowercase && checks.number && checks.special;
            }

            // Validasi password match feedback
            function updatePasswordMatchFeedback() {
                const isMatch = passwordInput.value === passwordConfirmInput.value;
                const matchCheck = document.getElementById('password-match');
                const feedback = document.getElementById('password-match-feedback');

                if (matchCheck && feedback) {
                    if (passwordConfirmInput.value.length > 0) {
                        feedback.style.display = 'block';
                        if (isMatch) {
                            matchCheck.className = 'text-green-500';
                            matchCheck.textContent = '✓ Password cocok';
                        } else {
                            matchCheck.className = 'text-red-500';
                            matchCheck.textContent = '✗ Password tidak cocok';
                        }
                    } else {
                        feedback.style.display = 'none';
                    }
                }
            }

            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const passwordField = document.getElementById('password');
                    const eyeIcon = document.getElementById('eyeIcon');
                    const eyeSlashIcon = document.getElementById('eyeSlashIcon');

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

            // Toggle password confirmation visibility
            const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
            if (togglePasswordConfirm) {
                togglePasswordConfirm.addEventListener('click', function() {
                    const passwordField = document.getElementById('password_confirmation');
                    const eyeIcon = document.getElementById('eyeIconConfirm');
                    const eyeSlashIcon = document.getElementById('eyeSlashIconConfirm');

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

            // Event listeners untuk password
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    const isValid = validatePasswordStrength(this.value);

                    if (this.value.length > 0 && !isValid) {
                        this.setCustomValidity('Password harus memenuhi semua kriteria keamanan');
                    } else {
                        this.setCustomValidity('');
                    }

                    // Update password match feedback jika konfirmasi sudah diisi
                    if (passwordConfirmInput && passwordConfirmInput.value) {
                        updatePasswordMatchFeedback();
                        validatePasswordMatch();
                    }
                });
            }

            if (passwordConfirmInput) {
                passwordConfirmInput.addEventListener('input', function() {
                    updatePasswordMatchFeedback();
                    validatePasswordMatch();
                });
            }
        });

        // Validasi Step 1
        function validateStep1() {
            const requiredFields = ['name', 'no_telp', 'alamat', 'password', 'password_confirmation'];
            let isValid = true;
            let errorMessage = '';

            for (let fieldId of requiredFields) {
                const field = document.getElementById(fieldId);
                if (!field.value.trim()) {
                    isValid = false;
                    errorMessage = 'Semua field wajib diisi';
                    field.focus();
                    break;
                }
            }

            // Validasi khusus nomor telepon (sekarang dengan format 62 + minimal 9 digit)
            const noTelp = document.getElementById('no_telp').value;
            if (!/^628[0-9]{8,12}$/.test(noTelp)) {
                isValid = false;
                errorMessage = 'Format nomor WhatsApp tidak valid. Gunakan format: 6281234567890';
                const noTelpDisplay = document.getElementById('no_telp_display');
                if (noTelpDisplay) {
                    noTelpDisplay.focus();
                }
            }

            // Validasi password strength
            const password = document.getElementById('password').value;
            const passwordChecks = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
            };

            if (!passwordChecks.length || !passwordChecks.uppercase || !passwordChecks.lowercase ||
                !passwordChecks.number || !passwordChecks.special) {
                isValid = false;
                errorMessage =
                    'Password harus mengandung minimal 8 karakter, huruf besar, huruf kecil, angka, dan karakter khusus';
                document.getElementById('password').focus();
            }

            // Validasi password match
            const passwordConfirm = document.getElementById('password_confirmation').value;
            if (password !== passwordConfirm) {
                isValid = false;
                errorMessage = 'Konfirmasi password tidak cocok';
                document.getElementById('password_confirmation').focus();
            }

            if (!isValid) {
                alert(errorMessage);
            }

            return isValid;
        }

        // Validasi Step 2
        function validateStep2() {
            let isValid = true;
            let errorMessage = '';

            // Validasi pertanyaan 1
            const pertanyaan1Checkboxes = document.querySelectorAll('input[name="pertanyaan1[]"]:checked');
            const pertanyaan1Custom = document.querySelector('input[name="pertanyaan1_custom"]');

            if (pertanyaan1Custom) {
                const pertanyaan1CustomValue = pertanyaan1Custom.value.trim();
                if (pertanyaan1Checkboxes.length === 0 && !pertanyaan1CustomValue) {
                    isValid = false;
                    errorMessage =
                        'Pilih minimal satu opsi atau isi kolom lainnya untuk pertanyaan tentang ilmu yang ingin dipelajari';
                }
            }

            // Validasi pertanyaan 2 - Persetujuan iuran (WAJIB)
            const iuranCheckbox = document.getElementById('iuran_5000');
            if (iuranCheckbox && !iuranCheckbox.checked) {
                isValid = false;
                errorMessage = 'Anda WAJIB menyetujui iuran harian sebesar Rp 5.000 untuk melanjutkan pendaftaran';
            }

            // Validasi nama jualan
            const namaJualan = document.getElementById('nama_jualan');
            if (namaJualan && !namaJualan.value.trim()) {
                isValid = false;
                errorMessage = 'Nama jualan wajib diisi';
            }

            // Validasi tanggal mulai jual
            const mulaiJual = document.getElementById('mulai_jual');
            if (mulaiJual) {
                if (!mulaiJual.value) {
                    isValid = false;
                    errorMessage = 'Tanggal mulai berjualan wajib diisi';
                } else {
                    const today = new Date();
                    const selectedDate = new Date(mulaiJual.value);
                    if (selectedDate > today) {
                        isValid = false;
                        errorMessage = 'Tanggal mulai berjualan tidak boleh di masa depan';
                    }
                }
            }

            // Validasi penjaga stand
            const penjagaStand = document.querySelector('input[name="penjaga_stand"]:checked');
            if (document.querySelector('input[name="penjaga_stand"]') && !penjagaStand) {
                isValid = false;
                errorMessage = 'Pilihan penjaga lapak wajib dipilih';
            }

            // Validasi lapak pilihan
            const lapakPilihan = document.getElementById('lapak_id_pilihan').value;
            if (!lapakPilihan) {
                isValid = false;
                errorMessage = 'Pilih space/lapak yang diinginkan';
            }

            // // Validasi foto KTP
            // const fotoKTP = document.getElementById('foto_ktp').files;
            // if (!fotoKTP || fotoKTP.length === 0) {
            //     isValid = false;
            //     errorMessage = 'Foto KTP wajib diupload';
            // }

            // Validasi foto rombong
            const fotoRombong = document.getElementById('foto_rombong').files;
            if (!fotoRombong || fotoRombong.length === 0) {
                isValid = false;
                errorMessage = 'Foto toko/rombong wajib diupload';
            }

            if (!isValid) {
                alert(errorMessage);
                return false;
            }

            // Konfirmasi sebelum submit
            return confirm('Apakah data yang Anda masukkan sudah benar? Data akan dikirim untuk persetujuan admin.');
        }

        // Preview Image KTP
        function previewImageKTP(input) {
            const previewContainer = document.getElementById('preview-ktp-container');
            const previewImage = document.getElementById('preview-ktp-image');

            if (input.files && input.files[0]) {
                const file = input.files[0];

                // Validasi ukuran file (maksimal 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file KTP terlalu besar! Maksimal 2MB.');
                    input.value = '';
                    previewContainer.classList.add('hidden');
                    return;
                }

                // Validasi tipe file
                if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
                    alert('Format file KTP tidak didukung! Gunakan JPG, JPEG, atau PNG.');
                    input.value = '';
                    previewContainer.classList.add('hidden');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        // Clear Image KTP
        function clearImageKTP() {
            const input = document.getElementById('foto_ktp');
            const previewContainer = document.getElementById('preview-ktp-container');
            const previewImage = document.getElementById('preview-ktp-image');

            input.value = '';
            previewImage.src = '';
            previewContainer.classList.add('hidden');
        }

        // Preview Image Rombong
        function previewImageRombong(input) {
            const previewContainer = document.getElementById('preview-rombong-container');
            const previewImage = document.getElementById('preview-rombong-image');

            if (input.files && input.files[0]) {
                const file = input.files[0];

                // Validasi ukuran file (maksimal 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file foto rombong terlalu besar! Maksimal 2MB.');
                    input.value = '';
                    previewContainer.classList.add('hidden');
                    return;
                }

                // Validasi tipe file
                if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
                    alert('Format file foto rombong tidak didukung! Gunakan JPG, JPEG, atau PNG.');
                    input.value = '';
                    previewContainer.classList.add('hidden');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        // Clear Image Rombong
        function clearImageRombong() {
            const input = document.getElementById('foto_rombong');
            const previewContainer = document.getElementById('preview-rombong-container');
            const previewImage = document.getElementById('preview-rombong-image');

            input.value = '';
            previewImage.src = '';
            previewContainer.classList.add('hidden');
        }

        // Fungsi untuk membuka kamera KTP (menggunakan input file dengan capture)
        function openCameraKTP() {
            // Buat input file sementara dengan atribut capture
            const tempInput = document.createElement('input');
            tempInput.type = 'file';
            tempInput.accept = 'image/*';
            tempInput.capture = 'environment'; // Menggunakan kamera belakang

            tempInput.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validasi ukuran file
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file KTP terlalu besar! Maksimal 2MB.');
                        return;
                    }

                    // Validasi tipe file
                    if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
                        alert('Format file KTP tidak didukung! Gunakan JPG, JPEG, atau PNG.');
                        return;
                    }

                    // Transfer file ke input asli
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    document.getElementById('foto_ktp').files = dataTransfer.files;

                    // Trigger preview
                    previewImageKTP(document.getElementById('foto_ktp'));
                }
            };

            tempInput.click();
        }

        // Fungsi untuk membuka kamera Rombong
        function openCameraRombong() {
            // Buat input file sementara dengan atribut capture
            const tempInput = document.createElement('input');
            tempInput.type = 'file';
            tempInput.accept = 'image/*';
            tempInput.capture = 'environment'; // Menggunakan kamera belakang

            tempInput.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validasi ukuran file
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file foto rombong terlalu besar! Maksimal 2MB.');
                        return;
                    }

                    // Validasi tipe file
                    if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
                        alert('Format file foto rombong tidak didukung! Gunakan JPG, JPEG, atau PNG.');
                        return;
                    }

                    // Transfer file ke input asli
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    document.getElementById('foto_rombong').files = dataTransfer.files;

                    // Trigger preview
                    previewImageRombong(document.getElementById('foto_rombong'));
                }
            };

            tempInput.click();
        }
    </script>

@endsection
