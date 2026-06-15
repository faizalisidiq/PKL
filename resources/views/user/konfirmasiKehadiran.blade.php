@extends('master.masterUser')
@section('title', 'Konfirmasi Kehadiran')
@section('content')

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-[#f3ede2] flex items-center justify-center p-4 sm:p-6" x-data="kehadiranForm()">

        <div class="w-full max-w-lg rounded-2xl bg-white/95 backdrop-blur shadow-2xl ring-1 ring-slate-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] px-6 py-5 text-white">
                <h1 class="text-2xl font-bold text-center">Konfirmasi Kehadiran</h1>
                <p class="text-center text-sm text-white/90 mt-1">Pilih status yang sesuai untuk hari ini</p>
            </div>

            <div class="p-6 sm:p-8">
            <div class="mb-6 text-center">
                <div class="inline-flex items-center gap-2 rounded-full bg-[#b59356]/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#8b6a2f] mb-3">
                    Menu Kehadiran
                </div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Konfirmasi Kehadiran</h2>
                <p class="mt-1 text-sm text-slate-600">Gunakan halaman ini untuk mengirim status hadir atau libur.</p>
            </div>

            <!-- Informasi User -->
            <div class="mb-6">
                <p class="text-gray-600 mb-2">Nama: <span class="font-semibold">{{ $user->name }}</span></p>
                <p class="text-gray-600 mb-2">Lapak: <span class="font-semibold">
                        @if ($user->rombongs && $user->rombongs->first() && $user->rombongs->first()->lapak)
                            {{ $user->rombongs->first()->lapak->nama_lapak }}
                        @elseif($user->rombong && $user->rombong->lapak)
                            {{ $user->rombong->lapak->nama_lapak }}
                        @else
                            Lapak tidak ditemukan
                        @endif
                    </span></p>
                <p class="text-gray-600">Tanggal: <span class="font-semibold">{{ date('d/m/Y') }}</span></p>

                @if (isset($statusKonfirmasi) && isset($statusKonfirmasi['pesan']))
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-blue-700"><strong>Status:</strong> {{ $statusKonfirmasi['pesan'] }}</p>
                    </div>
                @endif
            </div>

            <!-- Jika user sudah konfirmasi hari ini - tampilkan status sukses saja (HIJAU/MERAH sesuai status) -->
            @if (isset($sudah_konfirmasi) && $sudah_konfirmasi)
                <div
                    class="text-center p-4 rounded-lg mb-6 
                {{ $status_hari_ini === 'masuk' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                    @if ($status_hari_ini === 'masuk')
                        <div class="text-green-600 font-bold text-xl mb-2">✅ Konfirmasi MASUK Berhasil</div>
                        <p class="text-green-700">{{ $statusKonfirmasi['pesan'] }}</p>
                    @else
                        <div class="text-red-600 font-bold text-xl mb-2">❌ Konfirmasi LIBUR Berhasil</div>
                        <p class="text-red-700">{{ $statusKonfirmasi['pesan'] }}</p>
                    @endif
                </div>

                <!-- Jika belum konfirmasi tapi tidak bisa konfirmasi (waktu belum tiba, dll) -->
            @elseif (isset($statusKonfirmasi) && !$statusKonfirmasi['bisa_konfirmasi'])
                <div class="text-center p-4 bg-red-50 border border-red-200 rounded-lg mb-6">
                    @switch($statusKonfirmasi['status'])
                        @case('sudah_konfirmasi')
                        @case('sudah_masuk')

                        @case('sudah_libur')
                            <p class="text-red-600">✅ Anda sudah melakukan konfirmasi hari ini</p>
                        @break

                        @case('menunggu_giliran')
                            <p class="text-red-600">⏳ Belum tiba giliran Anda untuk konfirmasi</p>
                        @break

                        @default
                            <p class="text-red-600">❌ Tidak dapat melakukan konfirmasi saat ini</p>
                    @endswitch
                </div>
            @else
                <!-- Tombol Konfirmasi -->
                <div class="flex gap-4 justify-center mb-4" x-show="!status">
                    <button @click="konfirmasi('masuk')"
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold shadow transition disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="loading || status">
                        <span x-show="!loading">Konfirmasi MASUK</span>
                        <span x-show="loading">Memproses...</span>
                    </button>

                    <button @click="konfirmasi('libur')"
                        class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold shadow transition disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="loading || status">
                        <span x-show="!loading">Konfirmasi LIBUR</span>
                        <span x-show="loading">Memproses...</span>
                    </button>
                </div>

                <!-- Pesan Sukses / Error -->
                <div x-show="status || errorMessage" x-transition class="text-center mt-4">
                    <!-- Pesan Sukses -->
                    <div x-show="status === 'masuk'" class="p-4 bg-green-50 border border-green-200 rounded-lg mb-4">
                        <p class="text-green-600 font-bold text-xl">✅ Konfirmasi MASUK berhasil</p>
                        <p class="text-green-700 mt-2">Status kehadiran Anda telah tercatat.</p>
                    </div>

                    <div x-show="status === 'libur'" class="p-4 bg-red-50 border border-red-200 rounded-lg mb-4">
                        <p class="text-red-600 font-bold text-xl">❌ Konfirmasi LIBUR berhasil</p>
                        <p class="text-red-700 mt-2">Status kehadiran Anda telah tercatat.</p>
                    </div>

                    <!-- Pesan Error -->
                    <div x-show="errorMessage" class="p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-600 font-semibold" x-text="errorMessage"></p>
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection

@section('scripts')
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function kehadiranForm() {
            return {
                status: null,
                loading: false,
                errorMessage: '',

                async konfirmasi(type) {
                    this.loading = true;
                    this.errorMessage = '';
                    this.status = null; // Reset status sebelum request

                    try {
                        const url = "{{ route('kehadiran.wa-konfirmasi.submit', $token) }}";
                        const response = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                status: type
                            })
                        });

                        const data = await response.json();

                        console.log('Response:', data); // Debug log

                        if (response.ok && data.success) {
                            // Sukses - tampilkan pesan sukses
                            this.status = type;
                            this.errorMessage = '';

                            // Redirect ke halaman login setelah 2 detik
                            setTimeout(() => {
                                window.location.href = "{{ route('user.login') }}";
                            }, 2000);
                        } else {
                            // Error - tampilkan pesan error
                            this.errorMessage = data.message || 'Terjadi kesalahan saat konfirmasi';
                            this.status = null;
                        }
                    } catch (error) {
                        // Network error
                        this.errorMessage = 'Terjadi kesalahan koneksi. Silakan coba lagi.';
                        this.status = null;
                        console.error('Error:', error);
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
@endsection
