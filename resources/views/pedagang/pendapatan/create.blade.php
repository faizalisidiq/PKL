@extends('master.masterUser')
@section('title', 'Tambah Pendapatan')

@section('content')
    <div class="page-content min-h-screen bg-gray-100 flex flex-col pb-20 md:pb-6">
        <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white shadow-lg relative overflow-hidden">
            <div class="absolute inset-0 bg-black/5"></div>
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>

            <div class="relative z-10 px-4 sm:px-6 py-3 sm:py-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <a href="{{ route('pedagang.pendapatan.index') }}"
                       class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center flex-shrink-0 hover:bg-white/15 transition">
                        <x-heroicon-o-arrow-left class="w-5 h-5 sm:w-6 sm:h-6" />
                    </a>
                    <div>
                        <h1 class="text-base sm:text-xl font-semibold tracking-tight text-white">Tambah Pendapatan</h1>
                        <p class="text-white/80 text-xs sm:text-sm font-medium mt-0.5">Catat penjualan cash Anda</p>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-3 sm:p-4 md:p-5 lg:p-6">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <form action="{{ route('pedagang.pendapatan.store') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Tanggal Pendapatan --}}
                        <div>
                            <label for="tanggal_pendapatan" class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Pendapatan <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="tanggal_pendapatan" name="tanggal_pendapatan"
                                   value="{{ old('tanggal_pendapatan', now()->toDateString()) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#b59356] focus:border-transparent @error('tanggal_pendapatan') border-red-500 @enderror"
                                   required>
                            @error('tanggal_pendapatan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nominal --}}
                        <div>
                            <label for="nominal" class="block text-sm font-medium text-gray-700 mb-2">
                                Nominal (Rp) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="nominal" name="nominal"
                                   value="{{ old('nominal') }}"
                                   placeholder="Contoh: 50000"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#b59356] focus:border-transparent @error('nominal') border-red-500 @enderror"
                                   min="1000" step="1000" required>
                            @error('nominal')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">Minimum Rp 1.000</p>
                        </div>

                        {{-- Keterangan --}}
                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">
                                Keterangan (Opsional)
                            </label>
                            <textarea id="keterangan" name="keterangan" rows="3"
                                      placeholder="Contoh: Penjualan nasi goreng 5 porsi, es teh 3 gelas"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#b59356] focus:border-transparent @error('keterangan') border-red-500 @enderror">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Info Box --}}
                        <div class="rounded-xl bg-blue-50 border border-blue-200 p-4 text-sm text-blue-800">
                            <p class="font-semibold mb-1">💡 Tips Pencatatan</p>
                            <ul class="list-disc list-inside space-y-1 text-xs">
                                <li>Catat penjualan cash setiap hari untuk akurat</li>
                                <li>Cantumkan detail produk/menu jika perlu</li>
                                <li>Minimal nominal yang bisa dicatat adalah Rp 1.000</li>
                            </ul>
                        </div>

                        {{-- Buttons --}}
                        <div class="flex gap-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('pedagang.pendapatan.index') }}"
                               class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium text-center">
                                Batal
                            </a>
                            <button type="submit"
                                    class="flex-1 px-6 py-3 bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white rounded-xl hover:shadow-lg transition font-medium">
                                Simpan Pendapatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
