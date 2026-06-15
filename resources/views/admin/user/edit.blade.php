@extends('master.masterAdmin')
@section('title', 'Edit User')
@section('content')
    <div class="space-y-6">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <a href="{{ route('admin.user.index') }}"
                    class="lg:hidden inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar User
                </a>
                <h2 class="text-3xl font-bold text-gray-900">Edit Data User</h2>
                <p class="text-gray-600 mt-1">Perbarui informasi user dan data rombong</p>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg shadow-sm animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg shadow-sm">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-red-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="flex-1">
                            <p class="text-red-800 font-medium mb-2">Terdapat kesalahan:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $err)
                                    <li class="text-red-700">{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Form Card - Data User -->
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden mb-6">
                <form action="{{ route('admin.user.update', $user->user_id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="p-8 space-y-6">
                        <!-- Informasi Personal Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b-2 border-yellow-500">
                                Informasi Personal
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Nama -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nama Lengkap
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all"
                                        placeholder="Masukkan nama lengkap" required>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Email
                                    </label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all"
                                        placeholder="email@example.com">
                                </div>

                                <!-- No Telepon -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        No. Telepon
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all"
                                        placeholder="08xxxxxxxxxx" required>
                                </div>

                                <!-- Alamat -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Alamat Lengkap
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="alamat" rows="3"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all resize-none"
                                        placeholder="Masukkan alamat lengkap" required>{{ old('alamat', $user->alamat) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Rombong Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b-2 border-yellow-500">
                                Informasi Rombong
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Nama Jualan -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nama Jualan
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="nama_jualan"
                                        value="{{ old('nama_jualan', $user->rombong->nama_jualan ?? '') }}"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all"
                                        placeholder="Contoh: Nasi Goreng Pak Bambang" required>
                                </div>

                                <!-- Foto Rombong -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Foto Rombong
                                    </label>

                                    @if ($user->rombong && $user->rombong->foto_rombong)
                                        <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                            <p class="text-sm text-gray-600 mb-3">Foto saat ini:</p>
                                            <img src="{{ asset('storage/' . $user->rombong->foto_rombong) }}"
                                                alt="Foto Rombong"
                                                class="w-40 h-40 object-cover rounded-lg shadow-md border-2 border-gray-200">
                                        </div>
                                    @endif

                                    <div class="relative">
                                        <input type="file" name="foto_rombong" accept="image/*"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100">
                                        <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, JPEG (Maks. 2MB)</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b-2 border-yellow-500">
                                Status Akun
                            </h3>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Status Akun
                                    <span class="text-red-500">*</span>
                                </label>
                                <select name="status"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all bg-white"
                                    required>
                                    <option value="approve" {{ $user->status == 'approve' ? 'selected' : '' }}>
                                        ✓ Approved (Disetujui)
                                    </option>
                                    <option value="rejected" {{ $user->status == 'rejected' ? 'selected' : '' }}>
                                        ✗ Rejected (Ditolak)
                                    </option>
                                </select>
                                <p class="mt-2 text-xs text-gray-500">Status ini menentukan apakah user dapat mengakses
                                    sistem</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="px-8 py-6 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row justify-end gap-3">
                        <a href="{{ route('admin.user.index') }}"
                            class="px-6 py-2.5 rounded-lg bg-white border-2 border-gray-300 text-gray-700 font-medium hover:bg-gray-50 hover:border-gray-400 transition-all text-center">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-yellow-500 to-yellow-600 text-white font-medium hover:from-yellow-600 hover:to-yellow-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Update Data User
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Form Card - Status Kehadiran (TERPISAH) -->
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                <form action="{{ route('admin.user.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="update_type" value="kehadiran">

                    <div class="p-8 space-y-6">
                        <!-- Status Kehadiran Hari Ini -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b-2 border-blue-500">
                                Status Kehadiran Hari Ini
                            </h3>

                            <!-- Info Kehadiran Saat Ini -->
                            @php
                                $kehadiranHariIni = $user
                                    ->kehadiran()
                                    ->whereDate('tanggal', now()->toDateString())
                                    ->first();
                            @endphp

                            @if ($kehadiranHariIni)
                                <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
                                    <p class="text-sm text-blue-800">
                                        <span class="font-semibold">Status saat ini:</span>
                                        <span class="uppercase font-bold">{{ $kehadiranHariIni->status }}</span>
                                    </p>
                                    <p class="text-xs text-blue-600 mt-1">
                                        Terakhir diupdate:
                                        {{ $kehadiranHariIni->waktu_konfirmasi ? $kehadiranHariIni->waktu_konfirmasi->format('d/m/Y H:i') : '-' }}
                                    </p>
                                </div>
                            @else
                                <div class="mb-4 p-4 bg-gray-50 border-l-4 border-gray-400 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <span class="font-semibold">Status:</span> Belum ada data kehadiran hari ini
                                    </p>
                                </div>
                            @endif

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Ubah Status Kehadiran
                                <span class="text-red-500">*</span>
                            </label>
                            <select name="status_kehadiran"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-white"
                                required>
                                <option value="masuk"
                                    {{ optional($kehadiranHariIni)->status == 'masuk' ? 'selected' : '' }}>
                                    ✓ Masuk
                                </option>
                                <option value="libur"
                                    {{ optional($kehadiranHariIni)->status == 'libur' ? 'selected' : '' }}>
                                    ✗ Libur
                                </option>
                            </select>
                            <p class="mt-2 text-xs text-gray-500">
                                Admin dapat mengatur status kehadiran untuk hari ini ({{ now()->format('d F Y') }})
                            </p>
                        </div>
                    </div>

                    <!-- Action Button untuk Kehadiran -->
                    <div class="px-8 py-6 bg-gray-50 border-t border-gray-200 flex justify-end">
                        <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium hover:from-blue-600 hover:to-blue-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Update Status Kehadiran
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
    </style>
@endsection
