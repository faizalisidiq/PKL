@extends('master.masterAdmin')
@section('title', 'Kelola Iuran - ' . $tanggalSabtu->format('d/m/Y'))
@section('content')

    <div class="space-y-6">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.iuran.index') }}"
                            class="lg:hidden inline-flex items-center gap-2 bg-white text-gray-700 px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50 transition-all duration-200 border border-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            <span class="font-medium">Kembali</span>
                        </a>
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Kelola Iuran</h1>
                            <p class="text-sm text-gray-500 mt-1">
                                Sabtu, {{ $tanggalSabtu->locale('id')->isoFormat('D MMMM YYYY') }}
                            </p>
                            <p class="text-xs text-gray-400">Hanya anggota yang terdaftar sebelum tanggal ini</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <form action="{{ route('admin.iuran.simpan', $tanggalSabtu->format('Y-m-d')) }}" method="POST">
                    @csrf

                    <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
                        <p class="font-semibold mb-1">Iuran tetap hanya untuk slot utama</p>
                        <p>Halaman ini mencatat iuran bulanan Rp 5.000 hanya untuk anggota dengan urutan 1. Iuran operasional Rp 3.000 tidak dicatat di sini karena sudah masuk otomatis saat slot sementara dibuat.</p>
                        <p class="mt-2 pt-2 border-t border-blue-200"><span class="font-semibold">Pembayaran:</span> Centang user untuk mencatat pembayaran <strong>CASH</strong>. Pembayaran via <strong>QRIS</strong> otomatis tercatat dari Midtrans.</p>
                    </div>

                    {{-- Keterangan --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan (Opsional)</label>
                        <textarea name="keterangan" rows="2"
                            class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                            placeholder="Tambahkan keterangan jika perlu...">{{ old('keterangan') }}</textarea>
                    </div>

                    {{-- Daftar Anggota Wajib Bayar --}}
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Daftar Anggota Wajib Bayar</h3>
                            <span class="text-sm text-gray-500">{{ count($users) }} anggota</span>
                        </div>

                        @if (count($users) > 0)
                            <div class="grid gap-3">
                                @foreach ($users as $user)
                                    <div
                                        class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <input type="checkbox" name="user_ids[]" value="{{ $user->user_id }}"
                                                id="user_{{ $user->user_id }}"
                                                {{ isset($iuranExisting[$user->user_id]) && $iuranExisting[$user->user_id] === 'lunas' ? 'checked' : '' }}
                                                class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">

                                            <label for="user_{{ $user->user_id }}"
                                                class="flex items-center gap-3 cursor-pointer">
                                                <div
                                                    class="w-10 h-10 bg-gradient-to-r from-[#b59356] to-[#d4a574] rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                                    {{ substr($user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                                    <div class="text-sm text-gray-500">
                                                        {{ $user->rombong->nama_rombong ?? '-' }} •
                                                        {{ $user->rombong->lapak->nama_lapak ?? '-' }}
                                                    </div>
                                                    <div class="text-xs text-gray-400 mt-1">
                                                        Terdaftar:
                                                        {{ $user->created_at->locale('id')->isoFormat('D MMMM YYYY') }}
                                                    </div>
                                                </div>
                                            </label>
                                        </div>

                                        <div class="text-right">
                                            <div class="text-sm font-medium text-gray-900">Rp 5.000</div>
                                            <div class="text-xs text-gray-500">Per orang</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                </svg>
                                <p class="text-gray-500">Tidak ada anggota yang wajib bayar untuk tanggal ini</p>
                                <p class="text-sm text-gray-400 mt-1">Semua anggota terdaftar setelah tanggal
                                    {{ $tanggalSabtu->format('d/m/Y') }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Action Buttons --}}
                    @if (count($users) > 0)
                        <div class="flex flex-col sm:flex-row gap-3 justify-end pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.iuran.index') }}"
                                class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all font-medium">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white px-6 py-3 rounded-xl shadow-lg hover:shadow-lg hover:from-[#a38346] hover:to-[#b59356] transition-all font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Simpan Data Iuran
                            </button>
                        </div>
                    @endif
                </form>
            </div>

        </div>
    </div>

@endsection
