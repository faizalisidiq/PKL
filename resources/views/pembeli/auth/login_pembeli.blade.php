@extends('master.masterPembeliAuth')
@section('title', 'Login Pembeli - PSB Mart')

@section('content')

    <div class="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-5xl mx-auto">
            {{-- grid layout --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                {{-- Left Side - Branding --}}
                <div class="flex flex-col items-center lg:items-start text-center lg:text-left space-y-6">
                    {{-- Logo --}}
                    <div class="flex justify-center lg:justify-start w-full">
                        <img src="{{asset('img/logo.png')}}" alt="logo" class="w-40 h-40 lg:w-64 lg:h-64 object-contain drop-shadow-xl">
                    </div>
                    
                    {{-- Branding Text --}}
                    <div class="space-y-3">
                        <h1 class="text-4xl lg:text-5xl font-bold text-[#b59356]">
                            PSB Mart
                        </h1>
                        <p class="text-lg lg:text-xl text-gray-700 font-medium">
                            🛒 Marketplace Kuliner PKL
                        </p>
                    </div>
                </div>

                {{-- Right Side - form section --}}
                <div class="w-full">
                    <div class="bg-white rounded-2xl shadow-2xl p-8 lg:p-10">
                        {{-- Header Form --}}
                        <div class="text-center mb-8">
                            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Selamat Datang!</h2>
                            <p class="text-gray-600">Silakan login untuk melanjutkan belanja</p>
                        </div>

                        <form action="{{ route('pembeli.login.submit') }}" method="POST" class="space-y-6">
                            @csrf

                            {{-- pesan sukses dari register atau reset password --}}
                            @if (session('success') || session('status'))
                                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <span>{{ session('success') ?? session('status') }}</span>
                                    </div>
                                </div>
                            @endif

                            {{-- Pesan error umum --}}
                            @if (session('error'))
                                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        <span>{{ session('error') }}</span>
                                    </div>
                                </div>
                            @endif

                            {{-- pesan error validasi --}}
                            @if ($errors->any())
                                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg">
                                    @foreach ($errors->all() as $error)
                                        <p class="flex items-center">
                                            <i class="fas fa-times-circle mr-2"></i>
                                            {{ $error }}
                                        </p>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Input Nomor email --}}
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fa-solid fa-envelope text-[#b59356] mr-1"></i>
                                    Email
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                    </span>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        placeholder="Contoh: user@example.com"
                                        class="w-full pl-12 pr-4 py-3 rounded-lg border-2 border-gray-200
                                        focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                        transition duration-200
                                        @error('email') border-red-500 @enderror"
                                        required autofocus>
                                </div>
                                @error('email ')
                                    <p class="text-red-500 text-xs mt-2 ml-1">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Input Password --}}
                            <div>
                                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-lock text-[#b59356] mr-1"></i>
                                    Password
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                    </span>
                                    <input type="password" id="password" name="password" placeholder="Masukkan password"
                                        class="w-full pl-12 pr-4 py-3 rounded-lg border-2 border-gray-200
                                        focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                        transition duration-200
                                        @error('password') border-red-500 @enderror"
                                        required>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-xs mt-2 ml-1">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Tombol Login --}}
                            <button type="submit"
                                class="w-full bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white font-bold py-3.5 px-4 rounded-lg 
                                hover:from-[#a08347] hover:to-[#b59356] transform hover:scale-[1.02] transition duration-200 shadow-lg">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login Sekarang
                            </button>

                            {{-- Divider --}}
                            <div class="relative my-6">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-300"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-4 bg-white text-gray-500">atau</span>
                                </div>
                            </div>

                            {{-- Links --}}
                            <div class="space-y-3 text-center text-sm">
                                <p class="text-gray-600">
                                    Belum punya akun? 
                                    <a href="{{ route('pembeli.register.create') }}" class="text-[#b59356] hover:text-[#a08347] font-semibold hover:underline">
                                        Daftar disini
                                    </a>
                                </p>
                                <p>
                                    <a href="{{ route('password.direct.form') }}" class="text-blue-600 hover:text-blue-800 hover:underline">
                                        <i class="fas fa-key mr-1"></i>Lupa password?
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection