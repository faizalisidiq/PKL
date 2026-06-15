@extends('master.masterAdmin')
@section('title', 'Lapak Anggota')
@section('content')

    <style>
        .checkbox-container {
            max-height: 200px;
            overflow-y: auto;
        }

        .anggota-item {
            transition: all 0.2s ease;
        }

        .anggota-item:hover {
            background-color: #f8fafc;
        }
    </style>

    <div class="space-y-6">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard') }}"
                            class="lg:hidden inline-flex items-center gap-2 bg-white text-gray-700 px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50 transition-all duration-200 border border-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            <span class="font-medium">Kembali</span>
                        </a>
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Kelola Lapak Anggota</h1>
                            <p class="text-sm text-gray-500 mt-1">Kelola lapak dan anggota paguyuban</p>
                        </div>
                    </div>
            </div>

            <!-- Alert -->
            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Button Tambah Lapak -->
            <div class="mb-6">
                <button onclick="document.getElementById('formTambah').classList.toggle('hidden')"
                    class="bg-[#b59356] text-white px-4 py-2 rounded-lg shadow hover:bg-[#a08347] transition duration-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Lapak
                </button>
            </div>

            <!-- Form Tambah Lapak -->
            <div id="formTambah" class="hidden bg-white rounded-xl shadow-lg p-6 mb-8">
                <h3 class="text-lg font-semibold mb-4">Tambah Lapak Baru</h3>
                <form action="{{ route('admin.lapak.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Lapak <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lapak" required
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#b59356]"
                            placeholder="Masukkan nama lapak">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Posisi / Deskripsi Lokasi</label>
                        <textarea name="posisi_lapak" rows="3"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#b59356]"
                            placeholder="Contoh: Depan gerbang, sebelah kanan pintu masuk, dekat toilet"></textarea>
                        <p class="text-xs text-gray-500 mt-1">Gunakan deskripsi singkat agar Space mudah dipahami saat dipetakan.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Pilih Anggota (Opsional)</label>
                        <div class="border rounded p-3 max-h-40 overflow-y-auto bg-gray-50">
                            @forelse($rombongs as $rombong)
                                <div class="flex items-center mb-2">
                                    <input type="checkbox" name="rombong_ids[]" value="{{ $rombong->rombong_id }}"
                                        id="rombong_{{ $rombong->rombong_id }}" class="mr-2">
                                    <label for="rombong_{{ $rombong->rombong_id }}" class="text-sm">
                                        {{ $rombong->nama_jualan }} - {{ $rombong->user->name ?? 'Tanpa User' }}
                                        <span class="text-gray-500">({{ ucfirst($rombong->jenis ?? 'tetap') }})</span>
                                    </label>
                                </div>
                            @empty
                                <p class="text-gray-500 text-sm">Belum ada rombong tersedia</p>
                            @endforelse
                        </div>
                        <p class="text-xs text-gray-500 mt-1">💡 Anda bisa membuat lapak kosong dan menambah anggota nanti
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit"
                            class="bg-[#b59356] text-white px-4 py-2 rounded hover:bg-[#a08347] transition duration-200">
                            Simpan Lapak
                        </button>
                        <button type="button" onclick="document.getElementById('formTambah').classList.add('hidden')"
                            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition duration-200">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Lapak -->
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            <!-- header tabel -->
            <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-6 py-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                            <!-- Ubah viewBox dari "0 0 20 20" ke "0 0 24 24" dan gunakan stroke -->
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">Detail Lapak & Anggota</h2>
                        </div>
                    </div>
                </div>
            </div>
    
    <!-- Desktop Table View -->
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full table-auto">
            <thead class="bg-gray-50">
                <tr class="border-b border-gray-200">
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Nama Lapak</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Anggota</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($lapaks as $lapak)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- Nama Lapak -->
                        <td class="px-6 py-4 text-center align-middle">
                            <div class="font-medium text-gray-900">{{ $lapak->nama_lapak }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ $lapak->posisi_lapak ?: 'Posisi belum diatur' }}</div>
                            <div class="text-xs text-gray-500 mt-1">ID: {{ $lapak->lapak_id }}</div>
                        </td>

                        <!-- Anggota -->
                        <td class="px-6 py-4 text-center align-middle">
                            @if ($lapak->rombongs->count() > 0)
                                <div class="space-y-2">
                                    @foreach ($lapak->rombongs as $rombong)
                                        <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg border border-gray-200">
                                            <div class="text-sm">
                                                <span class="font-medium text-gray-900">{{ $rombong->nama_jualan }}</span><br>
                                                <span class="text-gray-600">{{ $rombong->user->name ?? 'Tanpa User' }}</span>
                                            </div>
                                            <form method="POST"
                                                action="{{ route('admin.lapak.remove-anggota') }}"
                                                class="inline"
                                                onsubmit="return confirm('Yakin hapus anggota ini dari lapak?')">
                                                @csrf
                                                <input type="hidden" name="lapak_id" value="{{ $lapak->lapak_id }}">
                                                <input type="hidden" name="rombong_id" value="{{ $rombong->rombong_id }}">
                                                <button type="submit"
                                                    class="bg-red-100 hover:bg-red-200 text-red-600 hover:text-red-800 w-7 h-7 rounded-lg text-sm flex items-center justify-center transition-all shadow-sm"
                                                    title="Hapus anggota">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                                <button
                                    onclick="document.getElementById('formTambahAnggota-{{ $lapak->lapak_id }}').classList.toggle('hidden')"
                                    class="mt-3 text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambah Anggota
                                </button>
                            @else
                                <div class="text-center py-4">
                                    <span class="text-gray-500 text-sm block mb-3">Belum ada anggota</span>
                                    <button
                                        onclick="document.getElementById('formTambahAnggota-{{ $lapak->lapak_id }}').classList.toggle('hidden')"
                                        class="px-4 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-medium hover:from-blue-600 hover:to-blue-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all inline-flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Tambah Anggota
                                    </button>
                                </div>
                            @endif
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4 text-center align-middle">
                            @if ($lapak->rombongs->count() > 0)
                                <div class="space-y-2">
                                    @foreach ($lapak->rombongs as $rombong)
                                        <div class="flex flex-col">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                                {{ $rombong->jenis == 'tetap' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                                {{ ucfirst($rombong->jenis) }}
                                            </span>
                                            @if ($rombong->berlaku_hingga)
                                                <span class="mt-1 text-xs text-gray-500">
                                                    s/d {{ \Carbon\Carbon::parse($rombong->berlaku_hingga)->format('d/m/Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-500 text-sm">-</span>
                            @endif
                        </td>

                        <!-- Aksi -->
                        <td class="px-6 py-4 text-center align-middle">
                            <div class="flex gap-2">
                                <button type="button"
                                    onclick="document.getElementById('formEdit-{{ $lapak->lapak_id }}').classList.toggle('hidden')"
                                    class="px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg text-sm font-medium transition-all">
                                    Edit
                                </button>
                                <form method="POST" 
                                      action="{{ route('admin.lapak.destroy', $lapak->lapak_id) }}"
                                      onsubmit="return confirm('Yakin hapus lapak ini?')" 
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm font-medium transition-all">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Form Tambah Anggota (Inline) -->
                    <tr id="formTambahAnggota-{{ $lapak->lapak_id }}" class="hidden">
                        <td colspan="4" class="px-6 py-4 bg-gray-50">
                            <div class="bg-white shadow-xl rounded-2xl overflow-hidden animate-fade-in">
                                <div class="p-6 space-y-6">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b-2 border-yellow-500">
                                            Tambah Anggota ke {{ $lapak->nama_lapak }}
                                        </h3>
                                    </div>

                                    <form action="{{ route('admin.lapak.add-anggota') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="lapak_id" value="{{ $lapak->lapak_id }}">
                                        
                                        <div class="mb-6">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Anggota:</label>
                                            <div class="border border-gray-300 rounded-lg p-4 max-h-40 overflow-y-auto bg-gray-50">
                                                @php
                                                    $availableRombongs = $rombongs->whereNotIn(
                                                        'rombong_id',
                                                        $lapak->rombongs->pluck('rombong_id'),
                                                    );
                                                @endphp
                                                @forelse($availableRombongs as $rombong)
                                                    <div class="flex items-center mb-2">
                                                        <input type="checkbox" 
                                                               name="rombong_ids[]"
                                                               value="{{ $rombong->rombong_id }}"
                                                               id="add_rombong_{{ $lapak->lapak_id }}_{{ $rombong->rombong_id }}"
                                                               class="mr-2">
                                                        <label for="add_rombong_{{ $lapak->lapak_id }}_{{ $rombong->rombong_id }}" class="text-sm">
                                                            {{ $rombong->nama_jualan }} - {{ $rombong->user->name ?? 'Tanpa User' }}
                                                            <span class="text-gray-500">({{ ucfirst($rombong->jenis ?? 'tetap') }})</span>
                                                        </label>
                                                    </div>
                                                @empty
                                                    <p class="text-gray-500 text-sm">Semua anggota sudah ada di lapak atau tidak ada anggota tersedia</p>
                                                @endforelse
                                            </div>
                                        </div>
                                        
                                        <div class="flex gap-3">
                                            <button type="submit"
                                                class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-yellow-500 to-yellow-600 text-white font-medium hover:from-yellow-600 hover:to-yellow-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                                                <span class="flex items-center">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    Tambah Anggota
                                                </span>
                                            </button>
                                            <button type="button"
                                                onclick="document.getElementById('formTambahAnggota-{{ $lapak->lapak_id }}').classList.add('hidden')"
                                                class="px-6 py-2.5 rounded-lg bg-white border-2 border-gray-300 text-gray-700 font-medium hover:bg-gray-50 hover:border-gray-400 transition-all">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Form Edit (Inline) -->
                    <tr id="formEdit-{{ $lapak->lapak_id }}" class="hidden">
                        <td colspan="4" class="px-6 py-4 bg-gray-50">
                            <div class="bg-white shadow-xl rounded-2xl overflow-hidden animate-fade-in">
                                <div class="p-6 space-y-6">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b-2 border-yellow-500">
                                            Edit {{ $lapak->nama_lapak }}
                                        </h3>
                                    </div>

                                    <form action="{{ route('admin.lapak.update', $lapak->lapak_id) }}" method="POST" class="space-y-6">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lapak</label>
                                            <input type="text" 
                                                   name="nama_lapak"
                                                   value="{{ $lapak->nama_lapak }}"
                                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Posisi / Deskripsi Lokasi</label>
                                            <textarea name="posisi_lapak" rows="3"
                                                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all"
                                                      placeholder="Contoh: Di sebelah kiri pintu masuk, deretan depan">{{ $lapak->posisi_lapak }}</textarea>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kelola Anggota Lapak</label>
                                            <div class="border border-gray-300 rounded-lg p-4 max-h-48 overflow-y-auto bg-gray-50">
                                                @foreach ($rombongs as $rombong)
                                                    <div class="flex items-center mb-2">
                                                        <input type="checkbox" 
                                                               name="rombong_ids[]"
                                                               value="{{ $rombong->rombong_id }}"
                                                               id="edit_rombong_{{ $lapak->lapak_id }}_{{ $rombong->rombong_id }}"
                                                               {{ $lapak->rombongs->contains('rombong_id', $rombong->rombong_id) ? 'checked' : '' }}
                                                               class="mr-2">
                                                        <label for="edit_rombong_{{ $lapak->lapak_id }}_{{ $rombong->rombong_id }}" class="text-sm">
                                                            {{ $rombong->nama_jualan }} - {{ $rombong->user->name ?? 'Tanpa User' }}
                                                            <span class="text-gray-500">({{ ucfirst($rombong->jenis ?? 'tetap') }})</span>
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <p class="mt-2 text-xs text-gray-500">Centang untuk menambah, hilangkan centang untuk menghapus anggota</p>
                                        </div>
                                        
                                        <div class="flex gap-3">
                                            <button type="submit"
                                                class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-yellow-500 to-yellow-600 text-white font-medium hover:from-yellow-600 hover:to-yellow-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                                                <span class="flex items-center">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    Simpan Perubahan
                                                </span>
                                            </button>
                                            <button type="button"
                                                onclick="document.getElementById('formEdit-{{ $lapak->lapak_id }}').classList.add('hidden')"
                                                class="px-6 py-2.5 rounded-lg bg-white border-2 border-gray-300 text-gray-700 font-medium hover:bg-gray-50 hover:border-gray-400 transition-all">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-12">
                            <div class="text-gray-500">
                                <p class="text-lg font-medium">Belum ada lapak</p>
                                <p class="text-sm mt-1">Klik tombol "Tambah Lapak Baru" untuk memulai</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="lg:hidden divide-y divide-gray-200">
        @forelse($lapaks as $lapak)
            <div class="p-4 hover:bg-gray-50 transition-colors">
                <!-- Header Card -->
                <div class="mb-4">
                    <h4 class="font-bold text-gray-900 text-lg">{{ $lapak->nama_lapak }}</h4>
                    <p class="text-xs text-gray-600 mt-1">{{ $lapak->posisi_lapak ?: 'Posisi belum diatur' }}</p>
                    <p class="text-xs text-gray-500 mt-1">ID: {{ $lapak->lapak_id }}</p>
                </div>

                <!-- Anggota Section -->
                <div class="mb-4">
                    <h5 class="text-sm font-semibold text-gray-700 mb-2">Anggota:</h5>
                    @if ($lapak->rombongs->count() > 0)
                        <div class="space-y-2 mb-3">
                            @foreach ($lapak->rombongs as $rombong)
                                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900 text-sm">{{ $rombong->nama_jualan }}</p>
                                            <p class="text-xs text-gray-600">{{ $rombong->user->name ?? 'Tanpa User' }}</p>
                                        </div>
                                        <form method="POST"
                                            action="{{ route('admin.lapak.remove-anggota') }}"
                                            onsubmit="return confirm('Yakin hapus anggota ini dari lapak?')">
                                            @csrf
                                            <input type="hidden" name="lapak_id" value="{{ $lapak->lapak_id }}">
                                            <input type="hidden" name="rombong_id" value="{{ $rombong->rombong_id }}">
                                            <button type="submit"
                                                class="bg-red-100 hover:bg-red-200 text-red-600 w-7 h-7 rounded-lg flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                    <!-- Status -->
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        {{ $rombong->jenis == 'tetap' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">

                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Posisi / Deskripsi Lokasi</label>
                                                    <textarea name="posisi_lapak" rows="3"
                                                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-yellow-500"
                                                              placeholder="Contoh: Di sebelah kanan pintu masuk">{{ $lapak->posisi_lapak }}</textarea>
                                                </div>

                                        {{ ucfirst($rombong->jenis) }}
                                    </span>
                                    @if ($rombong->berlaku_hingga)
                                        <span class="ml-2 text-xs text-gray-500">
                                            s/d {{ \Carbon\Carbon::parse($rombong->berlaku_hingga)->format('d/m/Y') }}
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <button
                            onclick="document.getElementById('formTambahAnggota-{{ $lapak->lapak_id }}').classList.toggle('hidden')"
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Anggota
                        </button>
                    @else
                        <div class="text-center py-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-500 text-sm mb-3">Belum ada anggota</p>
                            <button
                                onclick="document.getElementById('formTambahAnggota-{{ $lapak->lapak_id }}').classList.toggle('hidden')"
                                class="px-4 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-medium inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Anggota
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2 pt-3 border-t border-gray-200">
                    <button type="button"
                        onclick="document.getElementById('formEdit-{{ $lapak->lapak_id }}').classList.toggle('hidden')"
                        class="flex-1 px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg text-sm font-medium transition-all">
                        Edit
                    </button>
                    <form method="POST" 
                          action="{{ route('admin.lapak.destroy', $lapak->lapak_id) }}"
                          onsubmit="return confirm('Yakin hapus lapak ini?')" 
                          class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm font-medium transition-all">
                            Hapus
                        </button>
                    </form>
                </div>

                <!-- Form Tambah Anggota (Mobile) -->
                <div id="formTambahAnggota-{{ $lapak->lapak_id }}" class="hidden mt-4 animate-fade-in">
                    <div class="bg-white border-2 border-yellow-500 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Tambah Anggota</h4>
                        <form action="{{ route('admin.lapak.add-anggota') }}" method="POST">
                            @csrf
                            <input type="hidden" name="lapak_id" value="{{ $lapak->lapak_id }}">
                            
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Anggota:</label>
                                <div class="border border-gray-300 rounded-lg p-3 max-h-40 overflow-y-auto bg-gray-50">
                                    @php
                                        $availableRombongs = $rombongs->whereNotIn(
                                            'rombong_id',
                                            $lapak->rombongs->pluck('rombong_id'),
                                        );
                                    @endphp
                                    @forelse($availableRombongs as $rombong)
                                        <div class="flex items-center mb-2">
                                            <input type="checkbox" 
                                                   name="rombong_ids[]"
                                                   value="{{ $rombong->rombong_id }}"
                                                   id="add_rombong_mobile_{{ $lapak->lapak_id }}_{{ $rombong->rombong_id }}"
                                                   class="mr-2">
                                            <label for="add_rombong_mobile_{{ $lapak->lapak_id }}_{{ $rombong->rombong_id }}" class="text-sm">
                                                {{ $rombong->nama_jualan }} - {{ $rombong->user->name ?? 'Tanpa User' }}
                                            </label>
                                        </div>
                                    @empty
                                        <p class="text-gray-500 text-sm">Tidak ada anggota tersedia</p>
                                    @endforelse
                                </div>
                            </div>
                            
                            <div class="flex gap-2">
                                <button type="submit"
                                    class="flex-1 px-4 py-2 rounded-lg bg-gradient-to-r from-yellow-500 to-yellow-600 text-white text-sm font-medium">
                                    Tambah
                                </button>
                                <button type="button"
                                    onclick="document.getElementById('formTambahAnggota-{{ $lapak->lapak_id }}').classList.add('hidden')"
                                    class="flex-1 px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Form Edit (Mobile) -->
                <div id="formEdit-{{ $lapak->lapak_id }}" class="hidden mt-4 animate-fade-in">
                    <div class="bg-white border-2 border-yellow-500 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Edit Lapak</h4>
                        <form action="{{ route('admin.lapak.update', $lapak->lapak_id) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lapak</label>
                                <input type="text" 
                                       name="nama_lapak"
                                       value="{{ $lapak->nama_lapak }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-yellow-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Kelola Anggota</label>
                                <div class="border border-gray-300 rounded-lg p-3 max-h-40 overflow-y-auto bg-gray-50">
                                    @foreach ($rombongs as $rombong)
                                        <div class="flex items-center mb-2">
                                            <input type="checkbox" 
                                                   name="rombong_ids[]"
                                                   value="{{ $rombong->rombong_id }}"
                                                   id="edit_rombong_mobile_{{ $lapak->lapak_id }}_{{ $rombong->rombong_id }}"
                                                   {{ $lapak->rombongs->contains('rombong_id', $rombong->rombong_id) ? 'checked' : '' }}
                                                   class="mr-2">
                                            <label for="edit_rombong_mobile_{{ $lapak->lapak_id }}_{{ $rombong->rombong_id }}" class="text-sm">
                                                {{ $rombong->nama_jualan }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="flex gap-2">
                                <button type="submit"
                                    class="flex-1 px-4 py-2 rounded-lg bg-gradient-to-r from-yellow-500 to-yellow-600 text-white text-sm font-medium">
                                    Simpan
                                </button>
                                <button type="button"
                                    onclick="document.getElementById('formEdit-{{ $lapak->lapak_id }}').classList.add('hidden')"
                                    class="flex-1 px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm font-medium">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <div class="text-gray-500">
                    <p class="text-lg font-medium">Belum ada lapak</p>
                    <p class="text-sm mt-1">Klik tombol "Tambah Lapak Baru" untuk memulai</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

        </div>
    </div>

@endsection
