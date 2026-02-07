<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-zinc-900 bg-zinc-50 min-h-screen flex flex-col items-center justify-center p-6 relative overflow-hidden">
    <!-- Subtle Grid Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
    
    <!-- Content -->
    <div class="w-full max-w-md text-center relative z-10 flex flex-col items-center bg-white border border-zinc-200 shadow-xl shadow-zinc-200/50 rounded-2xl p-8 sm:p-10 animate-fade-in-up">
        @yield('content')
    </div>
    
    <!-- Update Code -->
    <div class="absolute bottom-6 text-center">
        <p class="text-[10px] text-zinc-400 font-medium font-mono">CODE: @yield('code')</p>
    </div>

    @stack('scripts')
</body>
</html>
