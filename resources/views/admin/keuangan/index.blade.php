@extends('master.masterAdmin')
@section('title', 'Keuangan')
@section('content')

    <div class="space-y-6">
        {{-- Tombol Kembali --}}
        <a href="{{ route('admin.dashboard') }}"
            class="lg:hidden flex items-center gap-2 text-gray-600 hover:text-[#b59356] transition-colors duration-200 group mb-4">
            <div class="p-2 rounded-lg bg-white shadow-sm group-hover:shadow-md transition-shadow duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </div>
            <span class="font-medium">Kembali ke Dashboard</span>
        </a>
        <div class="mb-8">
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-2 mt-2">Manajemen Keuangan</h1>
        </div>

        {{-- Ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div
                class="bg-gradient-to-br from-green-200 to-green-50 p-4 rounded-xl text-center shadow flex flex-col items-center">
                <div class="bg-green-500 text-white rounded-full p-2 mb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 0V4m0 16v-4" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-green-800">Total Pemasukan</h3>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
            </div>
            <div
                class="bg-gradient-to-br from-red-200 to-red-50 p-4 rounded-xl text-center shadow flex flex-col items-center">
                <div class="bg-red-500 text-white rounded-full p-2 mb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 16c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm0 0v4m0-16v4" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-red-800">Total Pengeluaran</h3>
                <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
            </div>
            <div
                class="bg-gradient-to-br from-blue-200 to-blue-50 p-4 rounded-xl text-center shadow flex flex-col items-center">
                <div class="bg-blue-500 text-white rounded-full p-2 mb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m0 0l-4-4m4 4l4-4" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-blue-800">Saldo</h3>
                <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Notifikasi Popup Menarik --}}
        @if ($errors->any())
            <div id="popup-notif" class="fixed inset-0 flex items-center justify-center z-50">
                <div
                    class="relative bg-gradient-to-br from-red-400 to-red-600 text-white rounded-2xl shadow-2xl px-8 py-6 flex flex-col items-center animate-fade-in-up">
                    <div class="mb-2">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"
                                fill="none" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 9l-6 6m0-6l6 6" />
                        </svg>
                    </div>
                    <strong class="text-lg">{{ $errors->first() }}</strong>
                    <button onclick="closePopupNotif()"
                        class="absolute top-2 right-2 text-white hover:text-red-200 text-2xl leading-none font-bold px-2 py-1 rounded-full bg-red-500/30 hover:bg-red-500/60 transition">
                        &times;
                    </button>
                </div>
                <div class="fixed inset-0 bg-black opacity-30"></div>
            </div>
        @endif

        @if (session('success'))
            <div id="popup-notif" class="fixed inset-0 flex items-center justify-center z-50">
                <div
                    class="relative bg-gradient-to-br from-green-400 to-green-600 text-white rounded-2xl shadow-2xl px-8 py-6 flex flex-col items-center animate-fade-in-up">
                    <div class="mb-2">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"
                                fill="none" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <strong class="text-lg">{{ session('success') }}</strong>
                    <button onclick="closePopupNotif()"
                        class="absolute top-2 right-2 text-white hover:text-green-200 text-2xl leading-none font-bold px-2 py-1 rounded-full bg-green-500/30 hover:bg-green-500/60 transition">
                        &times;
                    </button>
                </div>
                <div class="fixed inset-0 bg-black opacity-30"></div>
            </div>
        @endif

        <script>
            function closePopupNotif() {
                const notif = document.getElementById('popup-notif');
                if (notif) notif.remove();
            }
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(closePopupNotif, 2500);
            });
            // Animasi fade-in-up
            if (!document.getElementById('notif-anim-style')) {
                const style = document.createElement('style');
                style.id = 'notif-anim-style';
                style.innerHTML = `
    .animate-fade-in-up {
        opacity: 0;
        transform: translateY(40px) scale(0.98);
        animation: fadeInUpNotif 0.5s forwards;
    }
    @keyframes fadeInUpNotif {
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    `;
                document.head.appendChild(style);
            }
        </script>

        {{-- Tambah Data --}}
        <div class="bg-white p-6 rounded-xl shadow-lg mb-6">
            <h3 class="font-semibold mb-4 text-lg text-gray-700">Tambah Data Keuangan</h3>
            <form action="{{ route('admin.keuangan.store') }}" method="POST" enctype="multipart/form-data"
                class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                @csrf
                <input type="date" name="tanggal" max="{{ date('Y-m-d') }}"
                    class="border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#b59356]" required>

                <select name="jenis" class="border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#b59356]"
                    required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-medium">Rp</span>
                    </div>
                    <input type="text" id="jumlah_display" placeholder="0"
                        class="border border-gray-300 p-2 pl-12 rounded focus:ring-2 focus:ring-[#b59356] w-full" required>
                    <input type="hidden" id="jumlah" name="jumlah">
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

                <textarea name="keterangan"
                    class="border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#b59356] resize-y min-h-[40px] max-h-[200px] w-full"
                    placeholder="Keterangan" rows="1"></textarea>

                <!-- Upload Foto Bukti -->
                <div class="col-span-1 sm:col-span-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        📸 Foto Bukti (Opsional)
                    </label>
                    <div class="flex items-center gap-3">
                        <input type="file" id="foto_bukti" name="foto_bukti" accept="image/*" class="hidden"
                            onchange="previewImage(this)">

                        <button type="button" onclick="document.getElementById('foto_bukti').click()"
                            class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pilih/Ambil Foto</span>
                        </button>

                        <span id="file_name" class="text-sm text-gray-500">Belum ada file dipilih</span>
                    </div>

                    <!-- Preview Image -->
                    <div id="preview_container" class="mt-3 hidden">
                        <img id="preview_image" src="" alt="Preview"
                            class="h-32 w-auto rounded-lg border-2 border-gray-300 object-cover">
                        <button type="button" onclick="removeImage()"
                            class="mt-2 text-sm text-red-600 hover:text-red-800">
                            ❌ Hapus Foto
                        </button>
                    </div>
                </div>

                <script>
                    function previewImage(input) {
                        const fileName = document.getElementById('file_name');
                        const previewContainer = document.getElementById('preview_container');
                        const previewImage = document.getElementById('preview_image');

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

                    function removeImage() {
                        const fileInput = document.getElementById('foto_bukti');
                        const fileName = document.getElementById('file_name');
                        const previewContainer = document.getElementById('preview_container');

                        fileInput.value = '';
                        fileName.textContent = 'Belum ada file dipilih';
                        previewContainer.classList.add('hidden');
                    }
                </script>

                <button type="submit"
                    class="col-span-1 sm:col-span-4 bg-[#b59356] hover:bg-[#CFB47D] text-white px-4 py-2 rounded mt-2 font-semibold shadow transition">
                    Simpan
                </button>
            </form>
        </div>

        {{-- List Data --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-separate border-spacing-0 text-sm sm:text-base md:text-lg">
                <thead class="bg-[#f6ecd9] text-gray-800">
                    <tr>
                        <th class="border-b-2 border-[#e2d3b6] px-4 py-3 text-left sticky top-0 z-10 bg-[#f6ecd9]">Tanggal
                        </th>
                        <th class="border-b-2 border-[#e2d3b6] px-4 py-3 text-left sticky top-0 z-10 bg-[#f6ecd9]">Jenis
                        </th>
                        <th class="border-b-2 border-[#e2d3b6] px-4 py-3 text-left sticky top-0 z-10 bg-[#f6ecd9]">Jumlah
                        </th>
                        <th class="border-b-2 border-[#e2d3b6] px-4 py-3 text-left sticky top-0 z-10 bg-[#f6ecd9]">
                            Keterangan</th>
                        <th class="border-b-2 border-[#e2d3b6] px-4 py-3 text-center sticky top-0 z-10 bg-[#f6ecd9]">
                            Bukti</th>
                        <th class="border-b-2 border-[#e2d3b6] px-4 py-3 text-left sticky top-0 z-10 bg-[#f6ecd9]">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($keuangans as $item)
                        <tr class="transition hover:bg-[#f9f5ee] {{ $loop->even ? 'bg-[#f5f5f4]' : 'bg-white' }}">
                            <td class="px-4 py-3 font-medium text-gray-700 whitespace-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10m-9 4h6" />
                                    </svg>
                                    {{ $item->tanggal }}
                                </span>
                            </td>
                            <td class="px-4 py-3 capitalize">
                                <span
                                    class="inline-block px-2 py-1 rounded-full text-xs font-semibold
                {{ $item->jenis == 'pemasukan' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $item->jenis }}
                                </span>
                            </td>
                            <td
                                class="px-4 py-3 font-semibold {{ $item->jenis == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">{{ $item->keterangan }}</td>
                            <td class="px-4 py-3 text-center">
                                @if ($item->foto_bukti)
                                    <button
                                        onclick="viewImage('{{ asset('public/img/bukti_keuangan/' . $item->foto_bukti) }}')"
                                        class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg shadow-sm transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span class="text-xs font-medium">Lihat</span>
                                    </button>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-row flex-wrap gap-2">
                                    <a href="{{ route('admin.keuangan.edit', $item->keuangan_id) }}"
                                        class="inline-flex items-center gap-1 bg-yellow-200 hover:bg-yellow-300 text-yellow-900 px-2 py-1 rounded shadow transition w-max text-xs sm:text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.232 5.232l3.536 3.536M9 11l6 6M3 17v4h4l11-11a2 2 0 0 0-2.828-2.828L3 17z" />
                                        </svg>
                                        <span class="hidden sm:inline">Edit</span>
                                    </a>
                                    <form action="{{ route('admin.keuangan.destroy', $item->keuangan_id) }}"
                                        method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 bg-red-100 hover:bg-red-200 text-red-700 px-2 py-1 rounded shadow transition w-max text-xs sm:text-sm"
                                            onclick="return confirm('Yakin hapus data ini?')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            <span class="hidden sm:inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($keuangans->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center p-4 text-gray-500">Belum ada data</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Modal View Image -->
        <div id="imageModal" class="hidden fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4"
            onclick="closeModal()">
            <div class="relative max-w-4xl max-h-full" onclick="event.stopPropagation()">
                <button onclick="closeModal()"
                    class="absolute -top-10 right-0 text-white hover:text-gray-300 text-3xl font-bold">
                    &times;
                </button>
                <img id="modalImage" src="" alt="Bukti Transaksi"
                    class="max-w-full max-h-[90vh] rounded-lg shadow-2xl">
            </div>
        </div>

        <script>
            function viewImage(imageUrl) {
                document.getElementById('modalImage').src = imageUrl;
                document.getElementById('imageModal').classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('imageModal').classList.add('hidden');
            }

            // Close modal dengan ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeModal();
                }
            });
        </script>
    </div>
@endsection
