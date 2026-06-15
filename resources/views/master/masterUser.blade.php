<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    
    {{-- ✅ Tailwind CSS - CDN untuk production --}}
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
        @vite('resources/css/app.css')
    @endif
    
    @stack('styles') {{-- ✅ Fleksibilitas CSS custom --}}
    
    {{-- ✅ Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    {{-- ✅ SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    @yield('content')

    <footer class="border-t border-slate-200 bg-white/90 text-center px-4 py-4 text-[11px] sm:text-xs text-slate-500">
        © {{ now()->year }} Pedagang Kaki Lima Subuh Berkah. All rights reserved.
    </footer>

    @yield('scripts')
    
    {{-- ✅ PERTAHANKAN Popup Image --}}
    @guest
        <div id="popupOverlay">...</div>
        <script>...</script>
    @endguest
</body>
</html>