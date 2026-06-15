@extends('master.masterAdmin')
@section('tittle', 'Edit Keuangan')
@section('content')

    <div class="space-y-6">
        <div class="max-w-3xl mx-auto">
            <!-- Header Section -->
            <div class="mb-8">
                <a href="{{ route('admin.keuangan.index') }}"
                    class="lg:hidden inline-flex items-center text-sm text-gray-600 hover:text-gray-900 transition-colors mb-4">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Keuangan
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Edit Data Keuangan</h1>
                <p class="mt-2 text-sm text-gray-600">Perbarui informasi transaksi keuangan</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-8">
                    <form action="{{ route('admin.keuangan.update', $keuangan->keuangan_id) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Tanggal Field -->
                        <div class="space-y-2">
                            <label for="tanggal" class="block text-sm font-semibold text-gray-700">
                                Tanggal Transaksi
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="date" id="tanggal" name="tanggal"
                                    value="{{ old('tanggal', $keuangan->tanggal) }}" max="{{ date('Y-m-d') }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('tanggal') border-red-500 @enderror"
                                    required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                            @error('tanggal')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jenis Field -->
                        <div class="space-y-2">
                            <label for="jenis" class="block text-sm font-semibold text-gray-700">
                                Jenis Transaksi
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select id="jenis" name="jenis"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg appearance-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('jenis') border-red-500 @enderror"
                                    required>
                                    <option value="">Pilih jenis transaksi</option>
                                    <option value="pemasukan"
                                        {{ old('jenis', $keuangan->jenis) == 'pemasukan' ? 'selected' : '' }}>
                                        💰 Pemasukan
                                    </option>
                                    <option value="pengeluaran"
                                        {{ old('jenis', $keuangan->jenis) == 'pengeluaran' ? 'selected' : '' }}>
                                        💸 Pengeluaran
                                    </option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                            @error('jenis')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah Field -->
                        <div class="space-y-2">
                            <label for="jumlah" class="block text-sm font-semibold text-gray-700">
                                Jumlah
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-medium">Rp</span>
                                </div>
                                <input type="text" id="jumlah_display"
                                    value="{{ old('jumlah', number_format($keuangan->jumlah, 0, ',', '.')) }}"
                                    placeholder="0"
                                    class="w-full pl-14 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('jumlah') border-red-500 @enderror"
                                    required>
                                <input type="hidden" id="jumlah" name="jumlah"
                                    value="{{ old('jumlah', $keuangan->jumlah) }}">
                            </div>
                            @error('jumlah')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const displayInput = document.getElementById('jumlah_display');
                                const hiddenInput = document.getElementById('jumlah');

                                // Format number to Rupiah format
                                function formatRupiah(angka) {
                                    let number_string = angka.replace(/[^,\d]/g, '').toString();
                                    let split = number_string.split(',');
                                    let sisa = split[0].length % 3;
                                    let rupiah = split[0].substr(0, sisa);
                                    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                                    if (ribuan) {
                                        let separator = sisa ? '.' : '';
                                        rupiah += separator + ribuan.join('.');
                                    }

                                    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                                    return rupiah;
                                }

                                // Format on input
                                displayInput.addEventListener('input', function(e) {
                                    let value = e.target.value;

                                    // Format display
                                    e.target.value = formatRupiah(value);

                                    // Update hidden input (remove dots for database)
                                    let numericValue = value.replace(/\./g, '').replace(/,/g, '.');
                                    hiddenInput.value = numericValue;
                                });

                                // Prevent non-numeric input
                                displayInput.addEventListener('keypress', function(e) {
                                    if (!/[0-9,]/.test(e.key) && e.key !== 'Backspace' && e.key !== 'Delete') {
                                        e.preventDefault();
                                    }
                                });
                            });
                        </script>

                        <!-- Keterangan Field -->
                        <div class="space-y-2">
                            <label for="keterangan" class="block text-sm font-semibold text-gray-700">
                                Keterangan
                                <span class="text-red-500">*</span>
                            </label>
                            <textarea id="keterangan" name="keterangan" rows="4" placeholder="Masukkan deskripsi transaksi..."
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none @error('keterangan') border-red-500 @enderror"
                                required>{{ old('keterangan', $keuangan->keterangan) }}</textarea>
                            @error('keterangan')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Upload Foto Bukti -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">
                                📸 Foto Bukti (Opsional)
                            </label>

                            @if ($keuangan->foto_bukti)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-2">Foto saat ini:</p>
                                    <div class="relative inline-block">
                                        <img src="{{ asset('public/img/bukti_keuangan/' . $keuangan->foto_bukti) }}"
                                            alt="Bukti"
                                            class="h-32 w-auto rounded-lg border-2 border-gray-300 object-cover cursor-pointer hover:opacity-80 transition"
                                            onclick="viewCurrentImage('{{ asset('img/bukti_keuangan/' . $keuangan->foto_bukti) }}')">
                                        <button type="button"
                                            onclick="viewCurrentImage('{{ asset('img/bukti_keuangan/' . $keuangan->foto_bukti) }}')"
                                            class="absolute top-2 right-2 bg-blue-500 text-white rounded-full p-1.5 hover:bg-blue-600 transition shadow-lg">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Klik untuk memperbesar</p>
                                </div>
                            @endif

                            <div class="flex items-center gap-3">
                                <input type="file" id="foto_bukti_edit" name="foto_bukti" accept="image/*"
                                    class="hidden" onchange="previewImageEdit(this)">

                                <button type="button" onclick="document.getElementById('foto_bukti_edit').click()"
                                    class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>{{ $keuangan->foto_bukti ? 'Ganti Foto' : 'Pilih/Ambil Foto' }}</span>
                                </button>

                                <span id="file_name_edit" class="text-sm text-gray-500">
                                    {{ $keuangan->foto_bukti ? 'File baru belum dipilih' : 'Belum ada file dipilih' }}
                                </span>
                            </div>

                            <!-- Preview New Image -->
                            <div id="preview_container_edit" class="mt-3 hidden">
                                <p class="text-sm text-gray-600 mb-2">Preview foto baru:</p>
                                <img id="preview_image_edit" src="" alt="Preview"
                                    class="h-32 w-auto rounded-lg border-2 border-blue-300 object-cover">
                                <button type="button" onclick="removeImageEdit()"
                                    class="mt-2 text-sm text-red-600 hover:text-red-800">
                                    ❌ Hapus Foto Baru
                                </button>
                            </div>

                            @error('foto_bukti')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <script>
                            function previewImageEdit(input) {
                                const fileName = document.getElementById('file_name_edit');
                                const previewContainer = document.getElementById('preview_container_edit');
                                const previewImage = document.getElementById('preview_image_edit');

                                if (input.files && input.files[0]) {
                                    const reader = new FileReader();

                                    reader.onload = function(e) {
                                        previewImage.src = e.target.result;
                                        previewContainer.classList.remove('hidden');
                                        fileName.textContent = input.files[0].name;
                                    }

                                    reader.readAsDataURL(input.files[0]);
                                }
                            }

                            function removeImageEdit() {
                                const fileInput = document.getElementById('foto_bukti_edit');
                                const fileName = document.getElementById('file_name_edit');
                                const previewContainer = document.getElementById('preview_container_edit');

                                fileInput.value = '';
                                fileName.textContent = '{{ $keuangan->foto_bukti ? 'File baru belum dipilih' : 'Belum ada file dipilih' }}';
                                previewContainer.classList.add('hidden');
                            }

                            function viewCurrentImage(imageUrl) {
                                const modal = document.createElement('div');
                                modal.id = 'imageModalEdit';
                                modal.className = 'fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4';
                                modal.onclick = function() {
                                    modal.remove();
                                };

                                modal.innerHTML = `
                                    <div class="relative max-w-4xl max-h-full" onclick="event.stopPropagation()">
                                        <button onclick="this.closest('#imageModalEdit').remove()" 
                                                class="absolute -top-10 right-0 text-white hover:text-gray-300 text-3xl font-bold">
                                            &times;
                                        </button>
                                        <img src="${imageUrl}" alt="Bukti Transaksi" 
                                             class="max-w-full max-h-[90vh] rounded-lg shadow-2xl">
                                    </div>
                                `;

                                document.body.appendChild(modal);
                            }
                        </script>

                        <!-- Info Card -->
                        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        <span class="font-semibold">Catatan:</span> Tanggal transaksi tidak boleh melebihi
                                        hari ini.
                                        Pastikan semua data diisi dengan benar sebelum menyimpan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-200">
                            <button type="submit"
                                class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transform transition-all hover:scale-[1.02] active:scale-[0.98] shadow-lg">
                                <span class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Simpan Perubahan
                                </span>
                            </button>
                            <a href="{{ route('admin.keuangan.index') }}"
                                class="flex-1 bg-white text-gray-700 px-6 py-3 rounded-lg font-semibold border-2 border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transform transition-all hover:scale-[1.02] active:scale-[0.98]">
                                <span class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Batal
                                </span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>


        </div>
    </div>

@endsection
