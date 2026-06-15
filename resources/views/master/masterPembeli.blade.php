<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'PKL Subuh Berkah')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .badge-kategori {
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-weight: 600;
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

        /* Custom Styles untuk halaman spesifik */
        @yield('styles')
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- 🎯 BREADCRUMB (Optional - bisa di-override per halaman) -->
    @yield('breadcrumb')

    <!-- 📱 HEADER -->
    <header class="bg-gradient-to-r from-[#b59356] to-[#CFB47D] text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-3 sm:px-4 py-3 sm:py-4">
            <div class="flex items-center justify-between">
                <!-- Logo & Title -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <img src="{{asset('img/logo2.png')}}" alt="logo"
                        class="w-12 h-12 sm:w-14 sm:h-14 object-contain filter brightness-0 invert">
                    <div>
                        <h1 class="text-lg sm:text-xl md:text-2xl font-bold">PKL Subuh Berkah</h1>
                        <p class="text-xs sm:text-sm opacity-90 hidden sm:block">Marketplace Kuliner</p>
                    </div>
                </div>

                <!-- Navigation Desktop -->
                <nav class="hidden lg:flex items-center space-x-4 xl:space-x-6">
                    <a href="{{ route('shop.index') }}" 
                       class="hover:text-yellow-200 transition text-sm xl:text-base {{ request()->routeIs('shop.index') ? 'font-semibold border-b-2 border-white' : '' }}">
                        <i class="fas fa-home mr-1 xl:mr-2"></i>Beranda
                    </a>

                    <a href="{{ auth()->check() && Auth::user()->role === 'pembeli' ? route('cart.index') : route('pembeli.login') }}" 
                       class="hover:text-yellow-200 transition text-sm xl:text-base {{ request()->routeIs('cart.*') ? 'font-semibold' : '' }}"
                       title="{{ auth()->check() && Auth::user()->role === 'pembeli' ? 'Keranjang Saya' : 'Login untuk akses keranjang' }}">
                        <span class="relative inline-block">
                            <i class="fas fa-shopping-cart"></i>
                            <span id="cart-count-desktop" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold {{ !(auth()->check() && Auth::user()->role === 'pembeli') ? 'hidden' : '' }}">0</span>
                        </span>
                        <span class="ml-1 xl:ml-2">Keranjang</span>
                    </a>
                    
                    @auth
                        @if(Auth::user()->role === 'pembeli')
                            <a href="{{ route('pembeli.orders.index') }}" 
                               class="hover:text-yellow-200 transition text-sm xl:text-base {{ request()->routeIs('pembeli.orders.*') ? 'font-semibold border-b-2 border-white' : '' }}">
                                <i class="fas fa-receipt mr-1 xl:mr-2"></i>Pesanan
                            </a>
                        @elseif(Auth::user()->role === 'user')
                            <a href="{{ route('user.dashboard') }}" class="hover:text-yellow-200 transition text-sm xl:text-base">
                                <i class="fas fa-store-alt mr-1 xl:mr-2"></i>Dashboard Pedagang
                            </a>
                        @elseif(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-yellow-200 transition text-sm xl:text-base">
                                <i class="fas fa-tachometer-alt mr-1 xl:mr-2"></i>Dashboard Admin
                            </a>
                        @endif
                        
                        <div class="relative" id="profile-dropdown-wrapper">
                            <button id="profile-dropdown-button" type="button" aria-expanded="false"
                                class="flex items-center space-x-1 xl:space-x-2 hover:text-yellow-200 transition text-sm xl:text-base">
                                <i class="fas fa-user-circle text-lg xl:text-xl"></i>
                                <span class="hidden xl:inline">{{ Auth::user()->nama }}</span>
                                <span class="xl:hidden">{{ Str::limit(Auth::user()->nama, 8) }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <!-- Dropdown Menu -->
                            <div id="profile-dropdown-menu" class="hidden absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-lg shadow-xl overflow-hidden z-50">
                                <a href="{{ route('pembeli.profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 text-sm">
                                    <i class="fas fa-user-edit mr-2"></i>Profil
                                </a>
                                <hr>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 text-sm">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('pembeli.login') }}" class="bg-white text-[#b59356] px-3 xl:px-4 py-2 rounded-lg font-semibold hover:bg-yellow-50 transition text-sm xl:text-base">
                            <i class="fas fa-sign-in-alt mr-1 xl:mr-2"></i>Login
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- 📄 MAIN CONTENT -->
    <main class="flex-grow">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="container mx-auto px-4 pt-4">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md animate-fadeIn">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-2xl mr-3"></i>
                        <div>
                            <p class="font-semibold">Berhasil!</p>
                            <p class="text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mx-auto px-4 pt-4">
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md animate-fadeIn">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                        <div>
                            <p class="font-semibold">Error!</p>
                            <p class="text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="container mx-auto px-4 pt-4">
                <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-lg shadow-md animate-fadeIn">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-2xl mr-3"></i>
                        <div>
                            <p class="font-semibold">Info</p>
                            <p class="text-sm">{{ session('info') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Content dari halaman child -->
        @yield('content')
    </main>

    <!-- 📱 FOOTER -->
    @include('partials.pembeli-footer')

    <!-- 📱 BOTTOM NAVIGATION (Mobile Only) -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg lg:hidden z-40">
        <div class="grid {{ auth()->check() && Auth::user()->role === 'pembeli' ? 'grid-cols-4' : 'grid-cols-3' }} h-16">
                    <!-- Beranda -->
                    <a href="{{ route('shop.index') }}" 
                       class="flex flex-col items-center justify-center {{ request()->routeIs('shop.index') ? 'text-[#b59356]' : 'text-gray-600' }} hover:text-[#b59356] transition-colors">
                        <i class="fas fa-home text-xl mb-1"></i>
                        <span class="text-xs font-medium">Beranda</span>
                    </a>
                    
                    <!-- Keranjang -->
                    <a href="{{ auth()->check() && Auth::user()->role === 'pembeli' ? route('cart.index') : route('pembeli.login') }}" 
                       class="flex flex-col items-center justify-center relative {{ request()->routeIs('cart.*') ? 'text-[#b59356]' : 'text-gray-600' }} hover:text-[#b59356] transition-colors">
                        <div class="relative">
                            <i class="fas fa-shopping-cart text-xl mb-1"></i>
                            <span id="cart-count-mobile" class="absolute -top-1 -right-2 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold {{ !(auth()->check() && Auth::user()->role === 'pembeli') ? 'hidden' : '' }}">0</span>
                        </div>
                        <span class="text-xs font-medium">Keranjang</span>
                    </a>

                    @auth
                        @if(Auth::user()->role === 'pembeli')
                            <!-- Pesanan -->
                            <a href="{{ route('pembeli.orders.index') }}" 
                               class="flex flex-col items-center justify-center {{ request()->routeIs('pembeli.orders.*') ? 'text-[#b59356]' : 'text-gray-600' }} hover:text-[#b59356] transition-colors">
                                <i class="fas fa-receipt text-xl mb-1"></i>
                                <span class="text-xs font-medium">Pesanan</span>
                            </a>

                            <!-- Profil -->
                                     <a href="{{ route('pembeli.profile.edit') }}" 
                                         class="flex flex-col items-center justify-center {{ request()->routeIs('pembeli.profile.*') ? 'text-[#b59356]' : 'text-gray-600' }} hover:text-[#b59356] transition-colors">
                                <i class="fas fa-user-circle text-xl mb-1"></i>
                                <span class="text-xs font-medium">Profil</span>
                            </a>
                        @endif
                    @else
                        <!-- Login (guest only) -->
                        <a href="{{ route('pembeli.login') }}" 
                           class="flex flex-col items-center justify-center {{ request()->routeIs('pembeli.login') ? 'text-[#b59356]' : 'text-gray-600' }} hover:text-[#b59356] transition-colors">
                            <i class="fas fa-sign-in-alt text-xl mb-1"></i>
                            <span class="text-xs font-medium">Login</span>
                        </a>
                    @endauth
                </div>
            </nav>

    <!-- 🔔 Toast Notification (Global) -->
    <div id="toast" class="hidden fixed top-20 right-4 bg-green-500 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg shadow-lg z-50 animate-fadeIn text-sm sm:text-base">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="toast-message">Berhasil!</span>
    </div>

    <!-- 🔧 GLOBAL JAVASCRIPT -->
    <script>
        // Global Toast Function
        window.showToast = function(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            toastMessage.textContent = message;
            toast.classList.remove('bg-green-500', 'bg-red-500', 'bg-blue-500', 'hidden');
            
            if (type === 'success') {
                toast.classList.add('bg-green-500');
            } else if (type === 'error') {
                toast.classList.add('bg-red-500');
            } else {
                toast.classList.add('bg-blue-500');
            }
            
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        };

        // Update Cart Count Badge
        window.updateCartCount = function() {
            @auth
                @if(Auth::user()->role === 'pembeli')
                    fetch("{{ route('cart.summary') }}")
                        .then(response => response.json())
                        .then(data => {
                            // Update all cart count badges
                            const cartCountElements = [
                                document.getElementById('cart-count-desktop'),
                                document.getElementById('cart-count-mobile'),
                                document.getElementById('cart-count') // legacy
                            ];
                            
                            cartCountElements.forEach(el => {
                                if (el) {
                                    el.textContent = data.total_items || 0;
                                    if (data.total_items > 0) {
                                        el.classList.remove('hidden');
                                    }
                                }
                            });
                        })
                        .catch(error => console.error('Error updating cart:', error));
                @endif
            @endauth
        };

        // Load cart count on page load
        window.addEventListener('DOMContentLoaded', function() {
            updateCartCount();

            const dropdownButton = document.getElementById('profile-dropdown-button');
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownWrapper = document.getElementById('profile-dropdown-wrapper');

            if (dropdownButton && dropdownMenu && dropdownWrapper) {
                dropdownButton.addEventListener('click', function(event) {
                    event.preventDefault();
                    const isHidden = dropdownMenu.classList.contains('hidden');
                    dropdownMenu.classList.toggle('hidden');
                    dropdownButton.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                });

                document.addEventListener('click', function(event) {
                    if (!dropdownWrapper.contains(event.target)) {
                        dropdownMenu.classList.add('hidden');
                        dropdownButton.setAttribute('aria-expanded', 'false');
                    }
                });

                document.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape') {
                        dropdownMenu.classList.add('hidden');
                        dropdownButton.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });

        // Auto-hide flash messages
        setTimeout(() => {
            document.querySelectorAll('[class*="bg-green-100"], [class*="bg-red-100"], [class*="bg-blue-100"]').forEach(el => {
                if (el.textContent.includes('Berhasil') || el.textContent.includes('Error') || el.textContent.includes('Info')) {
                    el.style.transition = 'opacity 0.5s';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 500);
                }
            });
        }, 5000);
    </script>

    <!-- Custom Scripts dari halaman child -->
    @yield('scripts')

</body>
</html>
