<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="PT Solusi Net Nusantara - Koneksi Andal untuk Bisnis yang Tumbuh. Layanan internet broadband, instalasi jaringan, dan maintenance profesional.">
        <meta name="keywords" content="internet, broadband, jaringan, instalasi, maintenance, IT support">
        
        <title>@yield('title', 'PT Solusi Net Nusantara - Koneksi Andal untuk Bisnis yang Tumbuh')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine.js for interactions -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-zinc-50">
        <!-- Skip to main content for accessibility -->
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-primary-600 text-white px-4 py-2 rounded-lg z-50">
            Skip to main content
        </a>
        
        <!-- Navbar -->
        @include('components.public.navbar')

        <!-- Main Content -->
        <main id="main-content">
            {{ $slot }}
        </main>

        <!-- Footer -->
        @include('components.public.footer')
        
        @stack('scripts')
    </body>
</html>
