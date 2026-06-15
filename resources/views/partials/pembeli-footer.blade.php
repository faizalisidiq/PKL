<footer class="bg-gray-800 text-white mt-12 sm:mt-16 py-6 sm:py-8 mb-16 lg:mb-0">
    <div class="container mx-auto px-3 sm:px-4 text-center">

        <div class="pt-4 mb-4">
            <h3 class="text-base sm:text-lg font-bold">PSB - PKL Subuh Berkah</h3>
            <p class="text-xs sm:text-sm text-white/90">Sistem Manajemen Pedagang Kaki Lima Subuh Berkah</p>
            <p class="text-xs sm:text-sm opacity-75">&copy; {{ date('Y') }} PKL Subuh Berkah. All rights
                reserved.</p>
        </div>

        <div class="flex flex-wrap justify-center gap-3 sm:gap-4">
            <a href="{{ route('pembeli.login') }}"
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