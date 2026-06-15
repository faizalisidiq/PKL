<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    {{-- Tailwind CSS - Gunakan CDN untuk production/cPanel --}}
    @if (config('app.env') === 'production')
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: '#b59356',
                            secondary: '#CFB47D',
                        }
                    }
                }
            }
        </script>
    @else
        {{-- Vite untuk development --}}
        @vite('resources/css/app.css')
    @endif

    {{-- Alpine.js - Load di head dengan defer agar lebih stabil di cPanel --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
</head>

<body>
    @php
        $noAdminShell = trim($__env->yieldContent('no_admin_shell')) === '1';
    @endphp

    @if (!$noAdminShell)
        <div class="min-h-screen bg-slate-100 text-slate-800">
            <div class="flex min-h-screen">
                <aside class="hidden lg:flex lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:w-64 lg:h-screen bg-white border-r border-slate-200 flex-col overflow-hidden">
                    <div class="px-4 py-4 border-b border-slate-200 shrink-0">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#b59356] to-[#CFB47D] flex items-center justify-center text-white font-bold text-xs shrink-0">
                                A
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-500 leading-tight">Admin</p>
                                <h1 class="text-sm font-semibold text-slate-900 leading-tight">Dashboard</h1>
                            </div>
                        </div>
                    </div>

                    <nav class="flex-1 p-3 space-y-1 text-[13px] leading-tight overflow-hidden">
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('admin.user.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.user.*') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            <span>Manajemen User</span>
                        </a>
                        <a href="{{ route('admin.waitinglist') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.waitinglist') || request()->routeIs('admin.anggota.*') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/></svg>
                            <span>Waiting List</span>
                        </a>
                        <a href="{{ route('admin.lapak.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.lapak.*') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2zm-7-4h5v-5h-5v5zm-2-7h-5v5h5v-5zm7-2h5V7h-5v5zM7 5h5v2H7V5z"/></svg>
                            <span>Manajemen Lapak</span>
                        </a>
                        <a href="{{ route('admin.keuangan.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.keuangan.*') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm0-13c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5z"/></svg>
                            <span>Manajemen Keuangan</span>
                        </a>
                        <a href="{{ route('admin.laporan.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.laporan.*') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m4 6V7m4 10v-3M7 21h10a2 2 0 002-2V5l-4-4H7a2 2 0 00-2 2v16a2 2 0 002 2z"/></svg>
                            <span>Laporan</span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.orders.*') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l0.03-.12 0.9-1.63h7.45c0.75 0 1.41-.41 1.75-1.03l3.58-6.49c0.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-0.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s0.89 2 1.99 2 2-.9 2-2-0.9-2-2-2z"/></svg>
                            <span>Monitoring Pesanan</span>
                        </a>
                        <a href="{{ route('admin.pengaduan.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.pengaduan.*') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                            <span>Pengaduan</span>
                        </a>
                        <a href="{{ route('admin.iuran.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition font-medium {{ request()->routeIs('admin.iuran.*') ? 'bg-[#b59356] text-white shadow-md' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zm-5.04-6.71l-2.75 3.54-2.16-2.66c-.22-.29-.67-.28-.89.02-.23.3-.05.75.25.97l2.5 3.06c.25.31.64.31.89 0l3.27-4.24c.21-.27.20-.73-.02-.99-.23-.29-.67-.3-.89-.02z"/></svg>
                            <span>Manajemen Iuran</span>
                        </a>
                    </nav>

                    <div class="px-3 pb-3 pt-2 border-t border-slate-200 shrink-0">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 transition font-medium text-[13px]">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </aside>

                <div class="flex-1 flex flex-col min-h-screen lg:ml-64">
                    <main class="flex-1 px-3 sm:px-6 lg:px-8 py-4 sm:py-6 pb-24 lg:pb-8">
                        @yield('content')
                    </main>

                    <footer class="hidden lg:block border-t border-slate-200 bg-white px-6 py-3 text-center text-[11px] text-slate-500">
                        © {{ now()->year }} Pedagang Kaki Lima Subuh Berkah. All rights reserved.
                    </footer>
                </div>
            </div>

            <!-- Mobile Bottom Navigation -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-gray-200 safe-area-bottom">
                <div class="grid grid-cols-7 gap-0 text-center">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex flex-col items-center justify-center py-3 text-[10px] transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-[#b59356] bg-amber-50' : 'text-gray-600 hover:text-gray-900' }}">
                        <svg class="w-6 h-6 mb-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('admin.user.index') }}"
                        class="flex flex-col items-center justify-center py-3 text-[10px] transition-colors {{ request()->routeIs('admin.user.*') ? 'text-[#b59356] bg-amber-50' : 'text-gray-600 hover:text-gray-900' }}">
                        <svg class="w-6 h-6 mb-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <span>Anggota</span>
                    </a>
                    <a href="{{ route('admin.keuangan.index') }}"
                        class="flex flex-col items-center justify-center py-3 text-[10px] transition-colors {{ request()->routeIs('admin.keuangan.*') ? 'text-[#b59356] bg-amber-50' : 'text-gray-600 hover:text-gray-900' }}">
                        <svg class="w-6 h-6 mb-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm0-13c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5z"/></svg>
                        <span>Keuangan</span>
                    </a>
                    <a href="{{ route('admin.laporan.index') }}"
                        class="flex flex-col items-center justify-center py-3 text-[10px] transition-colors {{ request()->routeIs('admin.laporan.*') ? 'text-[#b59356] bg-amber-50' : 'text-gray-600 hover:text-gray-900' }}">
                        <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m4 6V7m4 10v-3M7 21h10a2 2 0 002-2V5l-4-4H7a2 2 0 00-2 2v16a2 2 0 002 2z"/></svg>
                        <span>Laporan</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}"
                        class="flex flex-col items-center justify-center py-3 text-[10px] transition-colors {{ request()->routeIs('admin.orders.*') ? 'text-[#b59356] bg-amber-50' : 'text-gray-600 hover:text-gray-900' }}">
                        <svg class="w-6 h-6 mb-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l0.03-.12 0.9-1.63h7.45c0.75 0 1.41-.41 1.75-1.03l3.58-6.49c0.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-0.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s0.89 2 1.99 2 2-0.9 2-2-0.9-2-2-2z"/></svg>
                        <span>Pesanan</span>
                    </a>
                    <a href="{{ route('admin.pengaduan.index') }}"
                        class="flex flex-col items-center justify-center py-3 text-[10px] transition-colors {{ request()->routeIs('admin.pengaduan.*') ? 'text-[#b59356] bg-amber-50' : 'text-gray-600 hover:text-gray-900' }}">
                        <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        <span>Pengaduan</span>
                    </a>
                    <button @click="openSidebar = true"
                        class="flex flex-col items-center justify-center py-3 text-[10px] text-gray-600 hover:text-gray-900 transition-colors">
                        <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <span>Menu</span>
                    </button>
                </div>
            </nav>
        </div>
    @else
        @yield('content')
    @endif

    @yield('scripts')
    
     <!-- Popup Image -->
    @guest {{-- Hanya tampilkan jika BELUM login --}}
        <div id="popupOverlay"
            class="fixed inset-0 bg-black/75 z-50 flex items-center justify-center hidden p-4">
            <div class="relative w-full max-w-4xl lg:max-w-5xl xl:max-w-6xl mx-auto">
                <!-- Tombol Close -->
                <button id="closePopup"
                    class="absolute -top-4 -right-4 bg-white rounded-full p-2 shadow-lg hover:bg-gray-100 transition z-10">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>

                <!-- Image Container -->
                <div class="bg-white rounded-lg overflow-hidden shadow-2xl">
                    <img src="{{ asset('img/ecosistem.jpg') }}" alt="Popup Banner"
                        class="w-full h-auto max-h-[80vh] object-contain">

                    <!-- Optional: Tambahkan tombol aksi di bawah gambar -->
                    <div class="p-4 text-center bg-white">
                        <button id="closePopupBottom"
                            class="px-6 py-2 bg-[#b59356] text-white rounded-lg hover:bg-[#a08347] transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const popup = document.getElementById('popupOverlay');
                const closeBtn = document.getElementById('closePopup');
                const closeBottomBtn = document.getElementById('closePopupBottom');

                // Tampilkan popup dengan delay 4 detik (4000 ms)
                setTimeout(() => {
                    popup.classList.remove('hidden');
                    // Tambahkan animasi fade in
                    popup.style.opacity = '0';
                    popup.style.transition = 'opacity 0.3s ease-in-out';

                    setTimeout(() => {
                        popup.style.opacity = '1';
                    }, 10);
                }, 11000); // 4 detik

                // Fungsi untuk menutup popup
                function closePopupFunc() {
                    popup.style.opacity = '0';
                    setTimeout(() => {
                        popup.classList.add('hidden');
                        // Simpan status di localStorage agar tidak muncul lagi
                        localStorage.setItem('popupDismissed', 'true');
                    }, 300);
                }

                // Event listeners untuk tombol close
                closeBtn.addEventListener('click', closePopupFunc);
                closeBottomBtn.addEventListener('click', closePopupFunc);

                // Close popup saat klik di luar gambar
                popup.addEventListener('click', function(e) {
                    if (e.target === popup) {
                        closePopupFunc();
                    }
                });

                // Close popup dengan tombol ESC
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && !popup.classList.contains('hidden')) {
                        closePopupFunc();
                    }
                });

                // Cek apakah popup sudah pernah ditutup
                if (localStorage.getItem('popupDismissed')) {
                    popup.classList.add('hidden');
                }
            });
        </script>
    @endguest
</body>

</html>