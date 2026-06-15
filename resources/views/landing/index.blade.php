<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PSB - PKL Subuh Berkah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out;
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .lane-card {
            position: relative;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .lane-card:hover {
            transform: translateY(-2px);
        }

        .lane-track {
            background-image: linear-gradient(90deg, rgba(181, 147, 86, 0.14) 0%, rgba(181, 147, 86, 0.08) 100%);
        }

        .denah-wrapper {
            overflow-x: auto;
            overflow-y: visible;
            background: #eef1f5;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
    </style>
    <script>
        function landingPageData() {
            return {
                showModal: false,
                selectedRombong: {},
                recordingAttendance: false,
                attendanceMessage: '',
                attendanceSuccess: false,
                isUserLoggedIn: @json(Auth::check()),

                openRombongModal(namaJualan, nama, foto, statusLabel, userId, lapakId, status) {
                    this.selectedRombong = {
                        nama_jualan: namaJualan,
                        nama,
                        foto,
                        status_label: statusLabel,
                        user_id: userId,
                        lapak_id: lapakId,
                        status,
                        lapak_saat_ini: '',
                        total_masuk: 0
                    };
                    this.attendanceMessage = '';
                    this.showModal = true;
                },

                async recordAttendance(status) {
                    if (!this.isUserLoggedIn) {
                        window.location.href = '{{ route('user.login') }}';
                        return;
                    }

                    this.recordingAttendance = true;
                    this.attendanceMessage = '';

                    try {
                        const response = await fetch('{{ route('user.api.landing.kehadiran.record') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                            },
                            body: JSON.stringify({
                                status
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.attendanceSuccess = true;
                            this.attendanceMessage = data.message;
                            this.selectedRombong.status = status;

                            setTimeout(() => {
                                this.showModal = false;
                                window.location.reload();
                            }, 2000);
                        } else {
                            this.attendanceSuccess = false;
                            this.attendanceMessage = data.message || 'Terjadi kesalahan';
                        }
                    } catch (error) {
                        this.attendanceSuccess = false;
                        this.attendanceMessage = 'Error: ' + error.message;
                    } finally {
                        this.recordingAttendance = false;
                    }
                }
            };
        }

        function lapakCard(lapakId, lapakName) {
            return {};
        }
    </script>
</head>

<body class="bg-gray-100" x-data="landingPageData()">
    <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white shadow-lg relative overflow-hidden">
        <div class="absolute inset-0 bg-black/5"></div>
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>

        <div class="relative z-10 px-4 sm:px-6 py-3 sm:py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div
                        class="w-12 h-12 sm:w-14 sm:h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg border border-white/20 transform hover:scale-105 transition-transform duration-300">
                        <img src="{{ asset('img/logo2.png') }}" alt="logo"
                            class="w-7 h-7 sm:w-8 sm:h-8 object-contain filter brightness-0 invert">
                    </div>
                    <div>
                        <h1 class="text-lg sm:text-xl font-semibold tracking-tight text-white">PSB - PKL Subuh Berkah
                        </h1>
                        <p class="text-white/80 text-xs sm:text-sm font-medium mt-0.5">Tata Letak Space PKL Subuh Berkah
                        </p>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('user.login') }}"
                        class="px-3 sm:px-4 py-2 text-white hover:text-white/80 font-semibold transition text-sm sm:text-base">
                        Login
                    </a>
                    <a href="{{ route('user.register.create') }}"
                        class="px-4 sm:px-6 py-2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-lg font-semibold transition shadow-md text-sm sm:text-base border border-white/30">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </header>

    <section class="py-8 sm:py-12 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-8">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-3 text-gray-900 drop-shadow-md">
                    Selamat Datang di PKL Subuh Berkah
                </h2>
                <p class="text-base sm:text-lg md:text-xl text-gray-700 max-w-2xl mx-auto">
                    Pantau tata letak space dan ketersediaan lapak pedagang secara real-time
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 max-w-4xl mx-auto">
                <div
                    class="bg-gradient-to-r from-[#b59356] to-[#d4a574] backdrop-blur-sm rounded-2xl p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-white/50">
                    <div class="flex flex-col items-center justify-center text-center">
                        <div class="text-3xl sm:text-4xl font-bold text-white mb-2">{{ $totalLapak ?? 0 }}</div>
                        <div class="text-sm sm:text-base text-white font-medium">Total Lapak</div>
                    </div>
                </div>
                <div
                    class="bg-gradient-to-r from-[#166534] to-[#22c55e] backdrop-blur-sm rounded-2xl p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-white/50">
                    <div class="flex flex-col items-center justify-center text-center">
                        <div class="text-3xl sm:text-4xl font-bold text-white mb-2">{{ $lapakTerisi ?? 0 }}</div>
                        <div class="text-sm sm:text-base text-white font-medium">Lapak Terisi</div>
                    </div>
                </div>
                <div
                    class="bg-gradient-to-r from-[#b91c1c] to-[#ef4444] backdrop-blur-sm rounded-2xl p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-white/50">
                    <div class="flex flex-col items-center justify-center text-center">
                        <div class="text-3xl sm:text-4xl font-bold text-white mb-2">{{ $lapakKosong ?? 0 }}</div>
                        <div class="text-sm sm:text-base text-white font-medium">Lapak Kosong</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 sm:py-6 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-3xl shadow-xl border border-gray-200 p-4 sm:p-6 lg:p-8 animate-fadeIn">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-6">
                    <div>
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#b59356]/10 text-[#8a6a2f] text-xs font-semibold mb-3">
                            Produk Terlaris
                        </div>
                        <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">
                            Lihat Produk yang Paling Sering Dibeli
                        </h3>
                        <p class="mt-2 text-sm sm:text-base text-gray-600 max-w-2xl">
                            Daftar ini diurutkan dari total pembelian terbanyak, jadi produk yang tampil memang yang
                            paling diminati pembeli.
                        </p>
                    </div>

                    <a href="{{ route('shop.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-3 rounded-xl bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5 w-full sm:w-auto">
                        Lihat Semua di Shop
                    </a>
                </div>

                @if (!empty($produkPopuler) && count($produkPopuler) > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                        @foreach ($produkPopuler as $produk)
                            <a href="{{ route('shop.index') }}"
                                class="group block rounded-2xl border border-gray-200 bg-gradient-to-b from-white to-gray-50 overflow-hidden shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                                <div class="relative aspect-square bg-gray-100 overflow-hidden">
                                    <img src="{{ $produk['foto_url'] }}" alt="{{ $produk['nama_produk'] }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        onerror="this.src='{{ asset('img/logo2.png') }}'">
                                </div>

                                <div class="p-3 sm:p-4">
                                    <p class="text-[11px] sm:text-xs text-[#8a6a2f] font-semibold mb-1 truncate">
                                        {{ $produk['nama_toko'] }}
                                    </p>
                                    <h4 class="text-sm sm:text-base font-bold text-gray-900 leading-snug mb-1"
                                        style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                        {{ $produk['nama_produk'] }}
                                    </h4>
                                    <p class="text-xs sm:text-sm text-[#b59356] font-bold">
                                        Rp {{ number_format($produk['harga'] ?? 0, 0, ',', '.') }}
                                    </p>
                                    @if (!empty($produk['total_terjual']))
                                        <p class="mt-1 text-[11px] sm:text-xs text-gray-500">
                                            Terjual {{ $produk['total_terjual'] }}x
                                        </p>
                                    @endif
                                    <div
                                        class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 group-hover:text-[#b59356] transition-colors">
                                        Lihat di Shop
                                        <span aria-hidden="true">→</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-6 text-center">
                        <p class="text-sm sm:text-base text-gray-600">Belum ada produk populer untuk ditampilkan.</p>
                        <a href="{{ route('shop.index') }}"
                            class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#b59356] text-white font-semibold">
                            Buka Shop
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <main class="container mx-auto px-4 py-8 sm:py-12">

        <div class="grid grid-cols-1 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-5 sm:p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-[#b59356]/10 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#b59356]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900">Mekanisme Berdagang</h3>
                </div>
                <div class="space-y-4 text-sm sm:text-base text-gray-700">
                    <div class="border-l-4 border-[#b59356] pl-3">
                        <h4 class="font-bold text-gray-900 mb-1">Status Keanggotaan</h4>
                        <p class="mb-2">Terdapat dua jenis keanggotaan:</p>
                        <ul class="space-y-1 ml-2 text-sm">
                            <li><span class="font-semibold">Anggota Tetap:</span> Semua pedagang yang terdaftar di PKL
                                Subuh Berkah dengan lapak tetap.</li>
                            <li><span class="font-semibold">Anggota Sementara:</span> Pedagang tetap lain yang berjualan
                                di lapak orang lain untuk menggantikan pedagang yang sedang libur atau tidak berjualan.
                                Keesokan harinya, mereka kembali ke lapak asal mereka.</li>
                        </ul>
                    </div>

                    <div class="border-l-4 border-green-500 pl-3">
                        <h4 class="font-bold text-gray-900 mb-1">Mekanisme Urutan Penjualan</h4>
                        <p class="mb-2">Hak menjual ditentukan berdasarkan <span class="font-semibold">urutan posisi
                                rombong di lapak</span>:</p>
                        <ul class="space-y-2 ml-2">
                            <li class="flex items-start gap-2">
                                <span class="text-yellow-500 font-bold text-lg">●</span>
                                <span><span class="font-semibold">Urutan 1 (GILIRAN):</span> Berhak konfirmasi
                                    masuk/libur. Jika tidak konfirmasi sebelum jam cutoff, otomatis dianggap
                                    LIBUR.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-gray-400 font-bold text-lg">●</span>
                                <span><span class="font-semibold">Urutan 2+ (MENUNGGU):</span> Hanya bisa menjual jika
                                    urutan sebelumnya mengkonfirmasi LIBUR (dalam window 30 menit).</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-red-500 font-bold text-lg">●</span>
                                <span><span class="font-semibold">Ada yang MASUK:</span> Jika ada urutan lain yang
                                    sudah mengkonfirmasi MASUK, urutan berikutnya tidak bisa menjual hari ini.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="border-l-4 border-blue-500 pl-3">
                        <h4 class="font-bold text-gray-900 mb-1">Lokasi & Jadwal Operasional</h4>
                        <p class="mb-1"><span class="font-semibold">Lokasi:</span> Sepanjang Bahu Jalan GOR Rangga
                            Jaya, Anoraga, Tuban</p>
                        <p class="mb-1 text-xs text-gray-600">(Dari Patung [BARAT] sampai depan Belikopi [TIMUR])</p>
                        <p><span class="font-semibold">Jadwal:</span> Senin-Sabtu pukul 05:00 - 09:00 WIB</p>
                    </div>

                    <div class="border-l-4 border-purple-500 pl-3">
                        <h4 class="font-bold text-gray-900 mb-1">Kewajiban Anggota</h4>
                        <ul class="space-y-1.5">
                            <li class="flex items-start gap-2">
                                <span class="text-purple-500 font-bold">✓</span>
                                <span>Membayar iuran mingguan sesuai ketentuan</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-purple-500 font-bold">✓</span>
                                <span>Menjaga kebersihan dan keindahan area lapak</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-purple-500 font-bold">✓</span>
                                <span>Mematuhi peraturan internal PKL Subuh Berkah</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-5 sm:py-6 border-b border-gray-200">
                <div class="mb-5 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <div class="flex items-start gap-3 mb-3">
                                <span class="text-2xl">←</span>
                                <div>
                                    <p class="font-bold text-gray-900">BARAT (Kiri)</p>
                                    <p class="text-sm text-gray-600">Dimulai dari Patung</p>
                                </div>
                            </div>
                        </div>
                        <div class="hidden sm:block h-16 w-px bg-blue-200"></div>
                        <div class="flex-1">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">→</span>
                                <div>
                                    <p class="font-bold text-gray-900">TIMUR (Kanan)</p>
                                    <p class="text-sm text-gray-600">Berakhir di Belikopi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-blue-200 text-center">
                        <p class="text-sm font-medium text-blue-900">📍 Lokasi: Sepanjang Bahu Jalan GOR Rangga Jaya
                            Anoraga Tuban</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-[#b59356] to-[#d4a574] rounded-2xl flex items-center justify-center shadow-lg transform hover:scale-105 transition-transform duration-300">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Space Pedagang</h3>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                                <span class="font-semibold text-[#b59356]">{{ count($lapaks ?? []) }}</span> lapak tersedia
                                •
                                <span class="text-green-600 font-semibold">BARAT ← → TIMUR</span>
                            </p>
                        </div>
                    </div>

                    <div class="w-full sm:w-auto bg-white rounded-xl border border-gray-200 p-3 shadow-sm">
                        <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-x-4 gap-y-2 text-xs">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 bg-green-500 rounded-full shadow-sm"></span>
                                <span class="text-gray-700 font-medium">Masuk</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 bg-yellow-400 rounded-full shadow-sm"></span>
                                <span class="text-gray-700 font-medium">Giliran</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 bg-red-400 rounded-full shadow-sm"></span>
                                <span class="text-gray-700 font-medium">Libur</span>
                            </div>
                            <div class="flex items-center gap-1.5 sm:pl-3 sm:border-l border-gray-300">
                                <svg class="w-3.5 h-3.5 text-[#b59356]" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <span class="text-gray-700 font-medium">Tetap</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-700 font-medium">Sementara</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- map view --}}
            <div class="p-6 border-b">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">
                        Visual Denah Pedagang
                    </h3>
                </div>

                <div class="w-full bg-[#f8fafc] rounded-xl overflow-x-auto py-8 px-4 border border-gray-200 shadow-inner">
                    @php
                        $lapakCount = count($lapaks ?? []);
                        // Lebar map dinamis. Setidaknya 1600px karena space pedagang diperbesar.
                        $calculatedMapWidth = max(1600, 270 + ($lapakCount * 60) + 120 + 250);
                    @endphp
                    <div class="relative h-[700px] mx-auto bg-[#fdfdfd] shadow-sm rounded-lg overflow-hidden border border-gray-300 font-sans" style="min-width: {{ $calculatedMapWidth }}px; width: {{ $calculatedMapWidth }}px;">
            
                        <!-- Arah Mata Angin -->
                        <div class="absolute left-[40px] top-[40px] w-[80px] h-[80px] z-30 opacity-80 pointer-events-none">
                            <div class="absolute left-1/2 top-0 bottom-0 w-[2px] bg-gray-800 -translate-x-1/2"></div>
                            <div class="absolute top-1/2 left-0 right-0 h-[2px] bg-gray-800 -translate-y-1/2"></div>
                            <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-0 h-0 border-l-[5px] border-r-[5px] border-b-[10px] border-l-transparent border-r-transparent border-b-gray-800"></div>
                            <div class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-0 h-0 border-l-[5px] border-r-[5px] border-t-[10px] border-l-transparent border-r-transparent border-t-gray-800"></div>
                            <div class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-1/2 w-0 h-0 border-t-[5px] border-b-[5px] border-r-[10px] border-t-transparent border-b-transparent border-r-gray-800"></div>
                            <div class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-1/2 w-0 h-0 border-t-[5px] border-b-[5px] border-l-[10px] border-t-transparent border-b-transparent border-l-gray-800"></div>
                            <span class="absolute -top-[22px] left-1/2 -translate-x-1/2 font-bold text-sm text-gray-800">U</span>
                            <span class="absolute -bottom-[22px] left-1/2 -translate-x-1/2 font-bold text-sm text-gray-800">S</span>
                            <span class="absolute -left-[22px] top-1/2 -translate-y-1/2 font-bold text-sm text-gray-800">B</span>
                            <span class="absolute -right-[22px] top-1/2 -translate-y-1/2 font-bold text-sm text-gray-800">T</span>
                        </div>
            
                        <!-- Jalan Utama dan Persimpangan -->
                        <div class="absolute left-[170px] top-0 w-[60px] h-[350px] bg-[#cbd5e1] border-x-[3px] border-[#475569] z-10">
                            <div class="absolute left-1/2 top-0 bottom-0 border-l-[2.5px] border-white border-dashed -translate-x-1/2 opacity-70"></div>
                            <span class="absolute left-1/2 top-[50px] -translate-x-1/2 -rotate-90 whitespace-nowrap font-bold text-gray-700 text-sm tracking-widest uppercase">Jl. Pantura</span>
                        </div>
            
                        <div class="absolute left-[170px] top-[350px] bottom-0 w-[60px] bg-[#cbd5e1] border-x-[3px] border-[#475569] z-10">
                            <div class="absolute left-1/2 top-0 bottom-0 border-l-[2.5px] border-white border-dashed -translate-x-1/2 opacity-70"></div>
                            <span class="absolute left-1/2 bottom-[80px] -translate-x-1/2 -rotate-90 whitespace-nowrap font-bold text-gray-700 text-sm tracking-widest uppercase">Jl. Al-Falah</span>
                        </div>
            
                        <div class="absolute left-0 top-[320px] w-[170px] h-[60px] bg-[#cbd5e1] border-y-[3px] border-[#475569] z-10">
                            <div class="absolute top-1/2 left-0 right-0 border-t-[2.5px] border-white border-dashed -translate-y-1/2 opacity-70"></div>
                            <span class="absolute top-1/2 left-[40px] -translate-y-1/2 whitespace-nowrap font-bold text-gray-700 text-sm tracking-widest uppercase">Jl. Letda</span>
                        </div>
            
                        <div class="absolute left-[230px] right-0 top-[320px] h-[60px] bg-[#cbd5e1] border-y-[3px] border-[#475569] z-10">
                            <div class="absolute top-1/2 left-0 right-0 border-t-[2.5px] border-white border-dashed -translate-y-1/2 opacity-70"></div>
                            <span class="absolute top-1/2 left-[150px] -translate-y-1/2 whitespace-nowrap font-bold text-gray-700 text-sm tracking-widest uppercase">Jl. Sunan Kalijogo</span>
                        </div>
            
                        <div class="absolute left-[870px] top-[380px] bottom-0 w-[60px] bg-[#cbd5e1] border-x-[3px] border-[#475569] z-10">
                            <div class="absolute left-1/2 top-0 bottom-0 border-l-[2.5px] border-white border-dashed -translate-x-1/2 opacity-70"></div>
                            <span class="absolute left-1/2 top-[100px] -translate-x-1/2 -rotate-90 whitespace-nowrap font-bold text-gray-700 text-sm tracking-widest uppercase">Jl. Walisongo</span>
                        </div>
            
                        <!-- Bunderan -->
                        <div class="absolute left-[200px] top-[350px] -translate-x-1/2 -translate-y-1/2 w-[110px] h-[110px] bg-[#cbd5e1] rounded-full border-[3px] border-[#475569] z-20 flex items-center justify-center">
                            <div class="w-[50px] h-[50px] bg-[#fdfdfd] rounded-full border-[3px] border-[#475569] shadow-inner"></div>
                        </div>
            
                        <!-- GOR RANGGA JAYA -->
                        <div class="absolute left-[270px] top-[110px] w-[300px] h-[100px] z-20 bg-gradient-to-b from-blue-100 to-blue-50 border-[3px] border-[#475569] rounded-t-full shadow-sm flex flex-col items-center justify-center overflow-hidden">
                            <div class="absolute top-0 w-full h-[45%] bg-[#93c5fd] border-b-[3px] border-[#475569]"></div>
                            <div class="absolute bottom-0 w-full h-[55%] flex justify-between px-8 pt-4">
                                 <div class="w-8 h-full bg-white border-x-[3px] border-t-[3px] border-[#475569]"></div>
                                 <div class="w-16 h-3/4 mt-auto bg-orange-100 border-x-[3px] border-t-[3px] border-[#475569] flex justify-center">
                                     <div class="w-6 h-full bg-orange-200 border-x-[2px] border-[#475569]"></div>
                                 </div>
                                 <div class="w-8 h-full bg-white border-x-[3px] border-t-[3px] border-[#475569]"></div>
                            </div>
                            <div class="absolute z-10 -mt-6 bg-white px-3 py-1 border-[2px] border-[#475569] rounded-sm text-center">
                                <h2 class="font-semibold text-xs text-gray-600 uppercase tracking-wide leading-tight">GOR Rangga<br>Jaya Anoraga</h2>
                            </div>
                        </div>
            
                        <!-- CONTAINER SPACE LAPAK 1-dst. (mulai left-270 px) -->
                        <div class="absolute left-[270px] top-[230px] z-30 flex items-center px-0 w-max" style="gap: 15px;">
                            @php
                                $colors = ['bg-red-500', 'bg-blue-500', 'bg-yellow-400', 'bg-green-500', 'bg-purple-500', 'bg-orange-500', 'bg-pink-500'];
                            @endphp
                            @forelse ($lapaks ?? [] as $lapak)
                                @php $color = $colors[$loop->index % count($colors)]; @endphp
                                <!-- w-[45px] dan gap 15px => setiap space butuh 60px. Sehingga space 1 sampai 10 butuh 600px. -->
                                <div class="flex-shrink-0 w-[45px] h-[75px] flex flex-col group relative cursor-pointer hover:-translate-y-2 hover:scale-110 transition-all shadow-md hover:shadow-xl" title="{{ $lapak['nama_lapak'] ?? 'Space' }}">
                                    <!-- Tooltip hover -->
                                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[12px] font-semibold px-2 py-1 rounded opacity-0 group-hover:opacity-100 whitespace-nowrap z-50 pointer-events-none transition-opacity">
                                        {{ $lapak['nama_lapak'] ?? 'Space' }}
                                    </div>
                                    <div class="h-[55%] {{ $color }} border-2 border-[#334155]" style="clip-path: polygon(15% 0%, 85% 0%, 100% 100%, 0% 100%);"></div>
                                    <div class="h-[45%] bg-white border-2 border-t-0 border-[#334155] flex items-center justify-center overflow-hidden">
                                        <span class="text-sm font-extrabold text-gray-800">{{ $loop->iteration }}</span>
                                    </div>
                                </div>

                                @if ($loop->iteration == 10)
                                    <!-- Spacer selebar Jl Walisongo agar urutan setelah 10 muncul di timur Jl. Walisongo -->
                                    <div class="flex-shrink-0 w-[60px] h-[75px] opacity-0 pointer-events-none"></div>
                                @endif

                                @if ($loop->iteration == 12)
                                    <!-- Tempat Parkir 1 -->
                                    <div class="flex-shrink-0 w-[45px] h-[75px] bg-blue-600 border-2 border-[#334155] shadow-sm flex items-center justify-center text-white font-bold text-lg pointer-events-none" title="Tempat Parkir">P</div>
                                    <!-- Tempat Parkir 2 -->
                                    <div class="flex-shrink-0 w-[45px] h-[75px] bg-blue-600 border-2 border-[#334155] shadow-sm flex items-center justify-center text-white font-bold text-lg pointer-events-none" title="Tempat Parkir">P</div>
                                @endif
                            @empty
                                <div class="w-[300px] h-[75px] flex items-center justify-center bg-gray-50 border-2 border-dashed border-gray-400 rounded-lg">
                                    <span class="text-sm font-medium text-gray-500">Belum ada data space</span>
                                </div>
                            @endforelse
                        </div>
            
                        <!-- SMP N 5 TUBAN (Area di sebelah Selatan) -->
                        <div class="absolute left-[270px] top-[410px] w-[180px] h-[100px] z-20 bg-gradient-to-br from-[#e0f2fe] to-[#bae6fd] border-[2px] border-[#475569] shadow-sm flex items-center justify-center overflow-hidden opacity-90">
                            <div class="absolute top-0 w-full h-[30%] bg-[#7dd3fc] border-b-[2px] border-[#475569] flex justify-center opacity-80">
                                <div class="w-10 h-full bg-[#38bdf8] border-x-[2px] border-[#475569]"></div>
                            </div>
                            <div class="absolute bottom-2 w-full flex justify-center">
                                 <div class="w-[85%] h-[60px] border-[2px] border-[#475569] flex">
                                      <div class="w-1/3 h-full bg-white/60 border-r-[2px] border-[#475569]"></div>
                                      <div class="w-1/3 h-full bg-white/80 z-10 flex flex-col justify-end items-center">
                                          <div class="w-6 h-8 border-t-[2px] border-x-[2px] border-[#475569] flex">
                                              <div class="w-1/2 h-full border-r-[1px] border-[#475569]"></div>
                                          </div>
                                      </div>
                                      <div class="w-1/3 h-full bg-white/60 border-l-[2px] border-[#475569]"></div>
                                 </div>
                            </div>
                            <div class="absolute z-20 bg-white px-3 py-1.5 border-[2px] border-[#475569] rounded-sm shadow-sm text-center">
                                <h2 class="font-semibold text-[10px] text-gray-700 uppercase tracking-widest leading-snug">SMP N 5<br>Tuban</h2>
                            </div>
                        </div>
            
                        <!-- BATALYON INFANTERI (Memanjang mengikuti sisa Jalan jika map melebar) -->
                        <div class="absolute left-[950px] top-[410px] w-[260px] h-[100px] z-20 bg-[#dcfce3] border-[2px] border-[#475569] shadow-sm flex flex-col items-center justify-center overflow-hidden rounded-md opacity-90">
                            <!-- Background decoration -->
                            <div class="absolute right-0 top-3 bottom-3 w-12 bg-[#bbf7d0] border-l-[2px] border-[#475569]"></div>
                            <div class="absolute left-3 top-3 w-20 bottom-3 bg-[#bbf7d0] border-[2px] border-[#475569]"></div>
                            
                            <!-- Label Batalyon -->
                            <div class="absolute z-20 bg-white px-4 py-2 border-[2px] border-[#475569] rounded-sm shadow-sm text-center">
                                <h2 class="font-semibold text-xs text-gray-700 uppercase tracking-widest leading-snug">Batalyon<br>Infanteri</h2>
                            </div>
                        </div>
            
                        <!-- SATU ATAP -->
                        <div class="absolute right-[40px] top-[230px] w-[50px] h-[50px] z-20 bg-gray-50 flex flex-col items-center justify-center shadow-sm hover:scale-105 transition-transform opacity-90">
                            <div class="w-full h-[45%] bg-[#94a3b8] border-[2px] border-[#475569]" style="clip-path: polygon(20% 0%, 80% 0%, 100% 100%, 0% 100%);"></div>
                            <div class="h-[55%] w-full bg-white border-[2px] border-t-0 border-[#475569] flex flex-col items-center justify-center gap-1.5 pb-1">
                                <span class="text-[8px] font-bold text-gray-700 leading-none">Satu<br>Atap</span>
                            </div>
                        </div>
            
                    </div>
                </div>
                </div>

            <div class="lane-track px-4 sm:px-6 py-5 sm:py-6">
                <div class="relative pt-6 md:pt-8">
                    <div
                        class="hidden md:block absolute left-2 right-2 top-1/2 h-1 -translate-y-1/2 bg-gradient-to-r from-[#b59356] via-[#d9c08d] to-[#b59356] rounded-full z-0">
                    </div>
                    <div
                        class="relative z-10 flex gap-3 md:gap-4 overflow-x-auto pb-4 px-1 scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
                        @foreach ($lapaks ?? [] as $index => $lapak)
                            @php
                                $headerGradient = 'bg-gradient-to-r from-[#b59356] to-[#d4a574]';
                                $borderColor = 'border-gray-200';
                                $parkirCardClass = 'bg-gradient-to-b from-gray-50 to-white';
                            @endphp

                            <div class="lane-card flex-shrink-0 w-[132px] sm:w-[140px] md:w-[150px] {{ $parkirCardClass }} border-2 {{ $borderColor }} rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden"
                                data-lapak-id="{{ $lapak['lapak_id'] }}" x-data="lapakCard('{{ $lapak['lapak_id'] }}', '{{ $lapak['nama_lapak'] }}')">
                                <div class="{{ $headerGradient }} text-white px-3 py-2 rounded-t-lg">
                                    <h4 class="text-sm font-bold text-center truncate"
                                        title="{{ $lapak['nama_lapak'] }}">
                                        {{ Str::limit($lapak['nama_lapak'], 12) }}
                                    </h4>
                                    <p class="text-[11px] text-center text-white/80 mt-0.5 truncate"
                                        title="{{ $lapak['posisi_lapak'] ?? 'Posisi belum diatur' }}">
                                        {{ Str::limit($lapak['posisi_lapak'] ?? 'Posisi belum diatur', 24) }}
                                    </p>
                                    <p class="text-xs text-center text-white/80 mt-0.5">
                                        {{ $lapak['jumlah_anggota'] }} Anggota
                                    </p>
                                </div>

                                <div class="p-2 space-y-2 min-h-[120px]">
                                    @if (empty($lapak['rombongs']))
                                        <div class="flex flex-col items-center justify-center py-6 text-gray-400">
                                            <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                </path>
                                            </svg>
                                            <p class="text-[11px] text-center font-medium">Belum ada anggota</p>
                                        </div>
                                    @else
                                        @foreach ($lapak['rombongs'] as $rombong)
                                            @php
                                                $isFirstRombong = $loop->first;
                                                $userStatus = $rombong['user_status'] ?? null;
                                                $statusKehadiran = $rombong['status'] ?? null;
                                                $statusLabel = $rombong['status_label'] ?? '';
                                                $fotoRombong = asset('img/no-image.png');
                                                if (!empty($rombong['foto'])) {
                                                    $pathToCheck = $rombong['foto'];

                                                    if (Str::startsWith($pathToCheck, 'storage/')) {
                                                        $fotoRombong = asset($pathToCheck);
                                                    } elseif (file_exists(public_path($pathToCheck))) {
                                                        $fotoRombong = asset($pathToCheck);
                                                    } else {
                                                        $fotoRombong = asset('storage/' . $pathToCheck);
                                                    }
                                                }

                                                $isTetap =
                                                    ($rombong['jenis'] ?? '') === 'tetap' &&
                                                    ($rombong['lapak_asli_id'] ?? null) == ($lapak['lapak_id'] ?? null);
                                                $isSementara = ($rombong['jenis'] ?? '') === 'sementara';

                                                if ($statusKehadiran === 'masuk') {
                                                    $cardClass = 'bg-green-50 border-green-300 ring-2 ring-green-200';
                                                    $statusText = 'MASUK';
                                                    $statusBadge = 'bg-green-500';
                                                } elseif ($statusKehadiran === 'libur') {
                                                    $cardClass = 'bg-red-50 border-red-300';
                                                    $statusText = 'LIBUR';
                                                    $statusBadge = 'bg-red-400';
                                                } elseif ($statusKehadiran === 'menunggu') {
                                                    if ($isFirstRombong) {
                                                        $cardClass = 'bg-yellow-50 border-yellow-300 animate-pulse';
                                                        $statusText = 'GILIRAN';
                                                        $statusBadge = 'bg-yellow-500';
                                                    } else {
                                                        $cardClass = 'bg-white border-gray-200';
                                                        $statusText = 'MENUNGGU';
                                                        $statusBadge = 'bg-gray-400';
                                                    }
                                                } elseif ($statusKehadiran === 'tidak_aktif' || !$rombong['user_id']) {
                                                    $cardClass = 'bg-gray-100 border-gray-300';
                                                    $statusText = $userStatus === 'pending' ? 'PENDING' : 'TIDAK AKTIF';
                                                    $statusBadge = 'bg-gray-500';
                                                } else {
                                                    $cardClass = 'bg-white border-gray-200';
                                                    $statusText = 'MENUNGGU';
                                                    $statusBadge = 'bg-gray-400';
                                                }

                                                if ($isTetap) {
                                                    $cardClass .= ' ring-2 ring-[#b59356]';
                                                }
                                            @endphp

                                            <div class="relative rounded-xl {{ $cardClass }} p-2 shadow-sm text-center border-2 cursor-pointer hover:shadow-md transition-all"
                                                @click="openRombongModal('{{ $rombong['nama_jualan'] }}', '{{ $rombong['nama'] }}', '{{ $fotoRombong }}', '{{ $statusLabel }}', {{ json_encode($rombong['user_id']) }}, '{{ $lapak['lapak_id'] }}', '{{ $statusKehadiran }}')">
                                                <div
                                                    class="absolute -top-2 -left-2 {{ $statusBadge }} text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center shadow-md z-10">
                                                    {{ $loop->iteration }}
                                                </div>

                                                <div class="flex justify-center mb-2">
                                                    <div
                                                        class="w-14 h-14 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shadow-sm">
                                                        <img src="{{ $fotoRombong }}"
                                                            alt="{{ $rombong['nama_jualan'] ?? '-' }}"
                                                            class="w-full h-full object-cover">
                                                    </div>
                                                </div>

                                                <div class="flex items-center justify-center gap-1 w-full min-w-0"
                                                    title="{{ $rombong['nama_jualan'] ?? '-' }}">
                                                    @if ($isFirstRombong)
                                                        <svg class="w-3 h-3 text-[#b59356] flex-none"
                                                            fill="currentColor" viewBox="0 0 20 20">
                                                            <path
                                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                            </path>
                                                        </svg>
                                                    @endif
                                                    <span
                                                        class="min-w-0 truncate text-xs font-bold text-gray-900">{{ Str::limit($rombong['nama_jualan'] ?? '-', 14) }}</span>
                                                </div>
                                                <p class="text-[11px] text-gray-500 truncate mt-0.5"
                                                    title="{{ $rombong['nama'] ?? '-' }}">
                                                    {{ Str::limit($rombong['nama'] ?? '-', 14) }}
                                                </p>
                                                <div
                                                    class="mt-2 inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold text-white {{ $statusBadge }}">
                                                    <span>{{ $statusText }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @if (empty($lapaks))
            <div class="text-center py-16 bg-white rounded-xl shadow-sm">
                <svg class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 text-gray-300" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                <p class="text-lg sm:text-xl text-gray-600 font-semibold">Belum ada data lapak</p>
                <p class="text-gray-500 mt-2 text-sm sm:text-base">Silakan hubungi admin untuk informasi lebih lanjut
                </p>
            </div>
        @endif

    </main>

    <div x-show="showModal" x-cloak x-transition
        class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-50 p-0 sm:p-4">
        <div class="bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl w-full sm:max-w-md max-h-[90vh] overflow-y-auto relative"
            @click.stop>

            <div
                class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-4 sm:px-6 py-4 sticky top-0 z-10 flex items-center justify-between">
                <h3 class="text-xl font-bold text-white">Detail & Status</h3>
                <button @click="showModal = false" class="text-white hover:text-red-200 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-4 sm:p-6">
                <div class="text-center mb-6">
                    <div class="relative inline-block mb-4">
                        <div
                            class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden border-4 border-[#b59356] shadow-lg bg-gray-100">
                            <img x-bind:src="selectedRombong.foto" alt="Foto Rombong"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                    <h4 class="font-bold text-xl text-gray-900 mb-1" x-text="selectedRombong.nama_jualan"></h4>
                    <p class="text-sm text-gray-600" x-text="'Pemilik: ' + selectedRombong.nama"></p>
                </div>

                <div class="grid grid-cols-3 gap-3 mb-6">
                    <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
                        <p class="text-xs text-green-600 font-medium mb-1">Status</p>
                        <p class="text-sm font-bold text-green-700" x-text="selectedRombong.status_label"></p>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
                        <p class="text-xs text-blue-600 font-medium mb-1">Lapak</p>
                        <p class="text-sm font-bold text-blue-700" x-text="selectedRombong.lapak_saat_ini"></p>
                    </div>
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-center">
                        <p class="text-xs text-amber-600 font-medium mb-1">Total Masuk</p>
                        <p class="text-sm font-bold text-amber-700" x-text="selectedRombong.total_masuk"></p>
                    </div>
                </div>

                <template x-if="isUserLoggedIn">
                    <div class="border-t border-gray-200 pt-6">
                        <h5 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#b59356]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Catat Status Kehadiran
                        </h5>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="recordAttendance('masuk')" :disabled="recordingAttendance"
                                class="px-4 py-3 rounded-lg font-semibold text-white transition-all disabled:opacity-50"
                                :class="selectedRombong.status === 'masuk' ? 'bg-green-500 hover:bg-green-600' :
                                    'bg-green-400 hover:bg-green-500'">
                                <span x-show="!recordingAttendance">✓ MASUK</span>
                                <span x-show="recordingAttendance" class="inline-flex items-center gap-1">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    Proses...
                                </span>
                            </button>
                            <button @click="recordAttendance('libur')" :disabled="recordingAttendance"
                                class="px-4 py-3 rounded-lg font-semibold text-white transition-all disabled:opacity-50"
                                :class="selectedRombong.status === 'libur' ? 'bg-red-500 hover:bg-red-600' :
                                    'bg-red-400 hover:bg-red-500'">
                                <span x-show="!recordingAttendance">✗ LIBUR</span>
                                <span x-show="recordingAttendance" class="inline-flex items-center gap-1">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    Proses...
                                </span>
                            </button>
                        </div>
                        <template x-if="attendanceMessage">
                            <div class="mt-4 p-4 rounded-lg"
                                :class="attendanceSuccess ? 'bg-green-50 border border-green-200' :
                                    'bg-red-50 border border-red-200'">
                                <p :class="attendanceSuccess ? 'text-green-700' : 'text-red-700'"
                                    x-text="attendanceMessage"></p>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="!isUserLoggedIn">
                    <div class="border-t border-gray-200 pt-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
                            <p class="text-sm text-blue-700 mb-4">Silakan login untuk mencatat status kehadiran Anda.
                            </p>
                            <a href="{{ route('user.login') }}"
                                class="inline-flex items-center justify-center px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                                Login Sekarang
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <footer class="bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white mt-12 sm:mt-16 py-6 sm:py-8">
        <div class="container mx-auto px-4 text-center">
            <div class="pt-4 mb-4">
                <h3 class="text-base sm:text-lg font-bold">PSB - PKL Subuh Berkah</h3>
                <p class="text-xs sm:text-sm text-white/90">Sistem Manajemen Pedagang Kaki Lima Subuh Berkah</p>
                <p class="text-xs sm:text-sm opacity-75">&copy; {{ date('Y') }} PKL Subuh Berkah. All rights
                    reserved.</p>
            </div>

            <div class="flex flex-wrap justify-center gap-3 sm:gap-4">
                <a href="{{ route('user.login') }}"
                    class="text-white/80 hover:text-white text-xs sm:text-sm font-medium transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Login
                </a>
                <a href="{{ route('user.register.create') }}"
                    class="text-white/80 hover:text-white text-xs sm:text-sm font-medium transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                        </path>
                    </svg>
                    Daftar Akun
                </a>
            </div>
        </div>
    </footer>

</body>

</html>