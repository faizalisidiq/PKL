@extends('master.masterUser')
@section('title', 'Login')

@section('content')

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-[#f3ede2] flex items-center py-8 sm:py-12">
        <div class="w-full max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-8 lg:gap-12">

                <!-- Logo Section -->
                <div class="flex flex-col items-center justify-center text-center gap-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#8b6a2f] shadow-sm ring-1 ring-slate-200">
                        Portal Pedagang
                    </div>
                    <img src="{{ asset('img/logo.png') }}" alt="logo" class="w-40 h-40 sm:w-52 sm:h-52 lg:w-80 lg:h-80 object-contain drop-shadow-2xl">
                    <div class="max-w-md space-y-2">
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Masuk ke akun Anda</h1>
                        <p class="text-sm sm:text-base text-slate-600">Akses dashboard, data kehadiran, keuangan, dan menu pedagang dari satu tempat.</p>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="w-full" x-data="{ step: 1 }">
                    <form action="{{ route('user.login.submit') }}" method="POST"
                        class="space-y-5 bg-white/95 backdrop-blur rounded-2xl shadow-2xl ring-1 ring-slate-200 p-5 sm:p-6 lg:p-8">
                        @csrf

                        {{-- pesan sukses dari register atau reset password --}}
                        @if (session('success') || session('status'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                                {{ session('success') ?? session('status') }}
                            </div>
                        @endif

                        {{-- Pesan error umum --}}
                        @if (session('error'))
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- pesan error validasi --}}
                        @if ($errors->any())
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <div>
                            <label for="no_telp" class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                        </path>
                                    </svg>
                                </span>
                                <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp') }}"
                                    placeholder="Contoh: 6281234567890"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 bg-white
                                    focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                    @error('no_telp') border-red-500 @enderror"
                                    required autofocus>
                            </div>
                            @error('no_telp')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </span>
                                <input type="password" id="password" name="password" placeholder="Masukkan password"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 bg-white
                                    focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                    @error('password') border-red-500 @enderror"
                                    required>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            <button type="submit"
                                class="w-full sm:w-auto bg-[#b59356] text-white font-semibold py-3 px-5 rounded-xl hover:bg-[#a08347] transition duration-200 shadow-lg shadow-[#b59356]/20">
                                Login
                            </button>
                        </div>
                        <span class="text-black">Belum punya akun? <a href="{{ route('user.register.create') }}"
                                class="text-blue-500 hover:underline"> Daftar
                                disini</a></span><br>
                        <span class="text-black"><a href="{{ route('password.direct.form') }}"
                                class="text-blue-500 hover:underline">Lupa
                                password</a></span>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>

@endsection
