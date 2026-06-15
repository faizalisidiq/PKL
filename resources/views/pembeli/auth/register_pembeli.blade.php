@extends('master.masterPembeliAuth')
@section('title', 'Register Pembeli')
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
                        <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Daftar Akun Pembeli</h2>
                        <p class="text-gray-600">Silakan isi form berikut untuk membuat akun</p>
                    </div>

                    {{-- Pesan sukses --}}
                    @if (session('success'))
                        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Pesan error umum --}}
                    @if (session('error'))
                        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Pesan error validasi --}}
                    @if ($errors->any())
                        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pembeli.register.store') }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- Nama Lengkap --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user text-[#b59356] mr-1"></i>
                                Nama Lengkap
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                @error('name') border-red-500 @enderror"
                                placeholder="Masukkan nama lengkap">
                            @error('name')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-envelope text-[#b59356] mr-1"></i>
                                Email
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                @error('email') border-red-500 @enderror"
                                placeholder="contoh@email.com">
                            @error('email')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div>
                            <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt text-[#b59356] mr-1"></i>
                                Alamat
                            </label>
                            <textarea name="alamat" id="alamat" rows="2" required 
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                @error('alamat') border-red-500 @enderror"
                                placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nomor WhatsApp --}}
                        <div>
                            <label for="no_telp" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fab fa-whatsapp text-[#b59356] mr-1"></i>
                                Nomor WhatsApp
                            </label>
                            <input type="text" name="no_telp" id="no_telp" value="{{ old('no_telp') }}" required 
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                @error('no_telp') border-red-500 @enderror"
                                placeholder="628xxxxxxxxxx">
                            <p class="text-xs text-gray-500 mt-1">Format: 628xxxxxxxxxx (awali dengan 62)</p>
                            @error('no_telp')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-lock text-[#b59356] mr-1"></i>
                                Password
                            </label>
                            <input type="password" name="password" id="password" required 
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent
                                @error('password') border-red-500 @enderror"
                                placeholder="Minimal 6 karakter">
                            @error('password')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-lock text-[#b59356] mr-1"></i>
                                Konfirmasi Password
                            </label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required 
                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 
                                focus:outline-none focus:ring-2 focus:ring-[#b59356] focus:border-transparent"
                                placeholder="Ulangi password">
                        </div>

                        {{-- Tombol Daftar --}}
                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white font-bold py-3.5 px-4 rounded-lg 
                            hover:from-[#a08347] hover:to-[#b59356] transform hover:scale-[1.02] transition duration-200 shadow-lg">
                            <i class="fas fa-user-plus mr-2"></i>
                            Daftar Sekarang
                        </button>

                        {{-- Link Login --}}
                        <p class="mt-6 text-center text-sm text-gray-600">
                            Sudah punya akun? 
                            <a href="{{ route('pembeli.login') }}" class="text-[#b59356] hover:text-[#a08347] font-semibold hover:underline">
                                Login di sini
                            </a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection