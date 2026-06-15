@extends('master.masterAdmin')
@section('title', 'User Anggota')
@section('content')

    <div class="space-y-6">
        <div class="mx-auto w-full max-w-5xl space-y-6">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Daftar User</h1>
                <p class="text-sm text-gray-500">Kelola semua user terdaftar</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.user.create') }}"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-[#b59356] to-[#d4a574] text-white px-4 py-2 rounded-lg hover:from-[#a38346] hover:to-[#c4a464] transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span class="hidden sm:inline">Tambah User</span>
                    <span class="sm:hidden">Tambah</span>
                </a>

                <a href="{{ route('admin.dashboard') }}"
                    class="lg:hidden bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition">
                    ← Kembali
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <form method="GET" action="{{ route('admin.user.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                <div>
                    <label class="text-xs text-gray-500">Cari Nama</label>
                    <input type="text" name="name" value="{{ request('name') }}" placeholder="Cari berdasarkan nama..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356]">
                </div>

                    <div>
                        <label class="text-xs text-gray-500">Cari Nama Jualan</label>
                        <input type="text" name="nama_jualan" value="{{ request('nama_jualan') }}"
                            placeholder="Cari berdasarkan nama jualan..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356]">
                    </div>

                    <div>
                        <label class="text-xs text-gray-500">Jenis User</label>
                        <select name="jenis_user" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356] bg-white">
                            <option value="">Semua Jenis</option>
                            <option value="pedagang" {{ request('jenis_user') === 'pedagang' ? 'selected' : '' }}>Pedagang</option>
                            <option value="pembeli" {{ request('jenis_user') === 'pembeli' ? 'selected' : '' }}>Pembeli</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-[#b59356] text-white px-4 py-2 rounded-lg hover:bg-[#a38346] transition">
                            Cari
                        </button>
                        <a href="{{ route('admin.user.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                            Reset
                        </a>
                    </div>
            </form>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div id="notif-success"
                class="fixed top-6 right-6 z-50 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 text-white text-base font-semibold bg-gradient-to-r from-green-400 to-green-600 animate-slide-in max-w-md">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
                <button onclick="closeNotif()" class="ml-auto focus:outline-none hover:opacity-80">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        {{-- Table Section --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-4 py-3 border-b bg-gray-50 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">Semua User</h2>
                <p class="text-xs text-gray-500">{{ $allUsers->count() }} user terdaftar</p>
            </div>

                {{-- Desktop Table --}}
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    User</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Alamat</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Kontak</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Jualan</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Foto KTP</th>
                                <th
                                    class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Reminder WA</th>
                                <th
                                    class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($allUsers as $user)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="relative flex-shrink-0">
                                                @if (optional($user->rombong)->foto_rombong)
                                                    <img src="{{ asset('storage/' . optional($user->rombong)->foto_rombong) }}"
                                                        class="w-12 h-12 rounded-full object-cover ring-2 ring-gray-100">
                                                @else
                                                    <div
                                                        class="w-12 h-12 bg-gradient-to-br from-[#b59356] to-[#d4a574] rounded-full flex items-center justify-center text-white font-bold text-lg ring-2 ring-gray-100">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-600 line-clamp-2">{{ $user->alamat }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-900 font-medium">{{ $user->no_telp }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z">
                                                </path>
                                            </svg>
                                            <span
                                                class="text-sm text-gray-600">{{ $user->rombong->nama_jualan ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.user.update', $user->user_id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" onchange="this.form.submit()"
                                                class="text-sm border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-[#b59356] focus:border-transparent transition-all cursor-pointer">
                                                <option value="rejected"
                                                    {{ $user->status == 'rejected' ? 'selected' : '' }}>✗ Rejected</option>
                                                <option value="approve"
                                                    {{ $user->status == 'approve' ? 'selected' : '' }}>
                                                    ✓ Approved</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center">
                                            @if ($user->foto_ktp)
                                                <button
                                                    onclick="showKTPModal('{{ asset('public/' . $user->foto_ktp) }}', '{{ $user->name }}')"
                                                    class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                    Lihat KTP
                                                </button>
                                            @else
                                                <span class="text-sm text-gray-400">Tidak ada</span>
                                            @endif
                                        </div>
                                    </td>
                                    <!-- Kolom Reminder WA -->
                                    <td class="px-6 py-4">
                                        @if ($user->status == 'approve')
                                            @php
                                                $cleanPhone = preg_replace('/[^0-9]/', '', $user->no_telp);
                                                $loginLink = 'https://psb.jussy.me/user/login';

                                                // Pesan Reminder Pagi
                                                $messagePagi = "Selamat pagi {$user->name}!\n\nJangan lupa untuk membuka rombong Anda hari ini.\nSemangat berjualan!\n\nSilakan login melalui tautan berikut:\nhttps://psb.jussy.me/user/login";

                                                // Pesan Reminder Siang
                                                $messageSiang = "Halo {$user->name}!\n\nSudahkah rombong Anda dibuka?\nJangan lewatkan pelanggan di jam ramai ya!\n\nSilakan login melalui tautan berikut:\nhttps://psb.jussy.me/user/login";

                                                // Pesan Reminder Malam/Terakhir
                                                $messageMalam = "Reminder terakhir untuk {$user->name}!\n\nSegera buka rombong Anda jika belum.\nMasih ada waktu untuk berjualan hari ini!\n\nSilakan login melalui tautan berikut:\nhttps://psb.jussy.me/user/login";

                                                // Encode semua pesan agar aman untuk URL
                                                $encodedPagi = rawurlencode($messagePagi);
                                                $encodedSiang = urlencode($messageSiang);
                                                $encodedMalam = urlencode($messageMalam);
                                            @endphp

                                            <div class="flex flex-col gap-1.5">
                                                <!-- Tombol Reminder Pagi -->
                                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $encodedPagi }}"
                                                    target="_blank"
                                                    class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-yellow-700 bg-yellow-50 hover:bg-yellow-100 rounded-md transition-colors"
                                                    title="Kirim Reminder Pagi">
                                                    🌅 Pagi
                                                </a>

                                                <!-- Tombol Reminder Siang -->
                                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $encodedSiang }}"
                                                    target="_blank"
                                                    class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-orange-700 bg-orange-50 hover:bg-orange-100 rounded-md transition-colors"
                                                    title="Kirim Reminder Siang">
                                                    ☀️ Siang
                                                </a>

                                                <!-- Tombol Reminder Malam/Terakhir -->
                                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $encodedMalam }}"
                                                    target="_blank"
                                                    class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-md transition-colors"
                                                    title="Kirim Reminder Terakhir">
                                                    🔔 Jam 11
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">User tidak aktif</span>
                                        @endif
                                    </td>

                                    <!-- Kolom Aksi -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Tombol WhatsApp (tampil untuk semua status) -->
                                            @php
                                                $cleanPhone = preg_replace('/[^0-9]/', '', $user->no_telp);

                                                // Pesan berbeda berdasarkan status
                                                if ($user->status == 'approve') {
                                                    $message = "Halo {$user->name}, akun Anda telah disetujui.\n\nSelamat! Anda sekarang dapat menggunakan layanan kami.\n\nTerima kasih telah bergabung!\n\nSilakan login melalui tautan berikut:\nhttps://psb.jussy.me/user/login";
                                                    $buttonColor = 'text-green-600 hover:bg-green-600';
                                                } else {
                                                    $message = "Halo {$user->name}, mohon maaf akun Anda tidak dapat diaktifkan saat ini. Jika ada pertanyaan, silakan hubungi admin.\n\nSilakan login melalui tautan berikut:\nhttps://psb.jussy.me/user/login";

                                                    $buttonColor = 'text-orange-600 hover:bg-orange-600';
                                                }
                                            @endphp

                                            <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode($message) }}"
                                                target="_blank"
                                                class="inline-flex items-center justify-center w-9 h-9 {{ $buttonColor }} hover:text-white rounded-lg transition-all duration-200"
                                                title="Kirim WhatsApp">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                                                </svg>
                                            </a>

                                            <!-- Tombol Edit -->
                                            <a href="{{ route('admin.user.edit', $user->user_id) }}"
                                                class="inline-flex items-center justify-center w-9 h-9 text-blue-600 hover:text-white hover:bg-blue-600 rounded-lg transition-all duration-200"
                                                title="Edit User">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </a>

                                            <!-- Tombol Delete -->
                                            <button type="button"
                                                onclick="deleteUser({{ $user->user_id }}, '{{ $user->name }}')"
                                                class="inline-flex items-center justify-center w-9 h-9 text-red-600 hover:text-white hover:bg-red-600 rounded-lg transition-all duration-200"
                                                title="Hapus User">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-16">
                                        <div class="flex flex-col items-center gap-3">
                                            <div
                                                class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-gray-600 font-medium">Belum ada user terdaftar</p>
                                                <p class="text-sm text-gray-400 mt-1">Tambahkan user pertama Anda</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="lg:hidden space-y-4">
                    @forelse($allUsers as $user)
                        <div class="bg-white rounded-2xl shadow p-4 divide-y divide-gray-100">
                            {{-- Header: Foto + Nama + Email + No Telp --}}
                            <div class="flex items-center gap-3 pb-3">
                                @if (optional($user->rombong)->foto_rombong)
                                    <img src="{{ asset('storage/' . optional($user->rombong)->foto_rombong) }}"
                                        class="w-14 h-14 rounded-xl object-cover ring-2 ring-gray-100 flex-shrink-0">
                                @else
                                    <div
                                        class="w-12 h-12 bg-gradient-to-br from-[#b59356] to-[#d4a574] rounded-full flex items-center justify-center text-white font-bold text-lg ring-2 ring-gray-100">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                                    <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $user->no_telp }}</p>
                                </div>
                            </div>

                            
                            {{-- Body: Alamat + Jualan --}}
                            <div class="py-3">
                                <p class="text-sm text-gray-600 line-clamp-2"><strong>Alamat:</strong> {{ $user->alamat }}
                                </p>
                                <p class="text-sm text-gray-600 mt-1"><strong>Jualan:</strong>
                                    {{ $user->rombong->nama_jualan ?? '-' }}</p>
                            </div>

                            {{-- Status --}}
                            <div class="py-3">
                                <form action="{{ route('admin.user.update', $user->user_id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()"
                                        class="w-full text-sm border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#b59356] focus:border-transparent cursor-pointer">
                                        <option value="rejected" {{ $user->status == 'rejected' ? 'selected' : '' }}>✗
                                            Rejected</option>
                                        <option value="approve" {{ $user->status == 'approve' ? 'selected' : '' }}>✓
                                            Approved</option>
                                    </select>
                                </form>
                            </div>

                            {{-- Foto KTP --}}
                            <div class="py-3 flex items-center gap-2">
                                <span class="font-medium text-gray-700">Foto KTP:</span>
                                @if ($user->foto_ktp)
                                    <button type="button"
                                        onclick="showKTPModal('{{ asset('storage/' . $user->foto_ktp) }}', '{{ $user->name }}')"
                                        class="inline-flex items-center justify-center w-10 h-10 text-green-600 hover:text-white hover:bg-green-600 rounded-lg border border-green-200 transition-colors duration-200"
                                        title="Lihat KTP">
                                        Lihat
                                    </button>
                                @else
                                    <span class="text-sm text-gray-400">Tidak ada</span>
                                @endif
                            </div>

                            {{-- Reminder WA --}}
                            <div class="py-3">
                                @if ($user->status == 'approve')
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $user->no_telp);
                                        $loginLink = 'https://psb.jussy.me/user/login';

                                        // Pesan Reminder Pagi
                                        $messagePagi = "Selamat pagi {$user->name}!\n\nJangan lupa untuk membuka rombong Anda hari ini.\nSemangat berjualan!\n\nSilakan login melalui tautan berikut:\nhttps://psb.jussy.me/user/login";

                                        // Pesan Reminder Siang
                                        $messageSiang = "Halo {$user->name}!\n\nSudahkah rombong Anda dibuka?\nJangan lewatkan pelanggan di jam ramai ya!\n\nSilakan login melalui tautan berikut:\nhttps://psb.jussy.me/user/login";

                                        // Pesan Reminder Malam/Terakhir
                                        $messageMalam = "Reminder terakhir untuk {$user->name}!\n\nSegera buka rombong Anda jika belum.\nMasih ada waktu untuk berjualan hari ini!\n\nSilakan login melalui tautan berikut:\nhttps://psb.jussy.me/user/login";
                                        $encodedPagi = urlencode($messagePagi);
                                        $encodedSiang = urlencode($messageSiang);
                                        $encodedMalam = urlencode($messageMalam);
                                    @endphp

                                    <div class="flex flex-col gap-2">
                                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $encodedPagi }}"
                                            target="_blank"
                                            class="px-3 py-1.5 text-xs font-medium text-yellow-700 bg-yellow-50 hover:bg-yellow-100 rounded-md text-center">
                                            🌅 Pagi
                                        </a>
                                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $encodedSiang }}"
                                            target="_blank"
                                            class="px-3 py-1.5 text-xs font-medium text-orange-700 bg-orange-50 hover:bg-orange-100 rounded-md text-center">
                                            ☀️ Siang
                                        </a>
                                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $encodedMalam }}"
                                            target="_blank"
                                            class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-md text-center">
                                            🔔 Jam 11
                                        </a>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">User tidak aktif</span>
                                @endif
                            </div>

                            {{-- Aksi --}}
                            <div class="py-3 flex gap-2">
                                <a href="{{ route('admin.user.edit', $user->user_id) }}"
                                    class="flex-1 inline-flex justify-center items-center px-3 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md">
                                    Edit
                                </a>
                                <button type="button" onclick="deleteUser({{ $user->user_id }}, '{{ $user->name }}')"
                                    class="flex-1 inline-flex justify-center items-center px-3 py-1.5 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-md">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-16 text-gray-500">
                            Belum ada user terdaftar
                        </div>
                    @endforelse


            </div>



        </div>
        </div>
    </div>

    {{-- Modal untuk melihat foto KTP --}}
    <div id="ktpModal" class="hidden fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4"
        onclick="closeKTPModal()">
        <div class="relative max-w-4xl w-full" onclick="event.stopPropagation()">
            {{-- Close Button --}}
            <button onclick="closeKTPModal()"
                class="absolute -top-10 right-0 text-white hover:text-gray-300 transition-colors">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>

            {{-- Modal Content --}}
            <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-[#b59356] to-[#d4a574] px-6 py-4">
                    <h3 class="text-xl font-bold text-white" id="ktpModalTitle">Foto KTP</h3>
                </div>

                {{-- Image Container --}}
                <div class="p-6 bg-gray-50">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg">
                        <img id="ktpModalImage" src="" alt="Foto KTP"
                            class="w-full h-auto object-contain max-h-[70vh]">
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                    <a id="ktpDownloadLink" href="" download
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Download
                    </a>
                    <button onclick="closeKTPModal()"
                        class="inline-flex items-center gap-2 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-all">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <style>
        @keyframes slide-in {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: spin 1s linear infinite;
        }
    </style>

    <script>
        function closeNotif() {
            const notif = document.getElementById('notif-success');
            if (notif) {
                notif.style.transform = 'translateX(100%)';
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 300);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(closeNotif, 3000);
        });

        function showKTPModal(imageUrl, userName) {
            const modal = document.getElementById('ktpModal');
            const modalImage = document.getElementById('ktpModalImage');
            const modalTitle = document.getElementById('ktpModalTitle');
            const downloadLink = document.getElementById('ktpDownloadLink');

            modalImage.src = imageUrl;
            modalTitle.textContent = `Foto KTP - ${userName}`;
            downloadLink.href = imageUrl;
            downloadLink.download = `KTP_${userName.replace(/\s/g, '_')}.jpg`;

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeKTPModal() {
            const modal = document.getElementById('ktpModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeKTPModal();
            }
        });

        function deleteUser(userId, userName) {
            if (!confirm('Yakin ingin menghapus user ' + userName + '?')) {
                return;
            }

            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML =
                '<svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

            fetch('/admin/user/' + userId, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        showNotification(data.message || 'Gagal menghapus user!', 'error');
                        btn.disabled = false;
                        btn.innerHTML = originalHTML;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan saat menghapus user!', 'error');
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                });
        }

        function showNotification(message, type) {
            const bgColor = type === 'success' ? 'from-green-400 to-green-600' : 'from-red-400 to-red-600';
            const icon = type === 'success' ?
                '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />' :
                '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />';

            const notif = document.createElement('div');
            notif.className =
                `fixed top-6 right-6 z-50 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 text-white text-base font-semibold bg-gradient-to-r ${bgColor} animate-slide-in max-w-md`;
            notif.innerHTML = `
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    ${icon}
                </svg>
                <span>${message}</span>
            `;

            document.body.appendChild(notif);
            setTimeout(() => {
                notif.style.transform = 'translateX(100%)';
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 300);
            }, 2500);
        }
    </script>

@endsection
