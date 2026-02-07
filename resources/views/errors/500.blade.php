@extends('errors.layout')

@section('title', 'Terjadi Kesalahan Internal')
@section('code', '500_SERVER_ERROR')

@section('content')
    <!-- Boxed Numbers -->
    <div class="flex gap-3 sm:gap-4 mb-8">
        @foreach(['5', '0', '0'] as $digit)
        <div class="w-16 h-20 sm:w-20 sm:h-24 bg-white rounded-lg border border-zinc-200 shadow-sm flex items-center justify-center relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
            <span class="text-4xl sm:text-5xl font-mono font-bold text-red-600">
                {{ $digit }}
            </span>
        </div>
        @endforeach
    </div>

    <div class="space-y-4 flex flex-col items-center w-full">
        <h2 class="text-xl sm:text-2xl font-bold text-zinc-900 tracking-tight">
            Terjadi Kesalahan Internal
        </h2>
        
        <p class="text-zinc-500 text-sm sm:text-base font-normal max-w-sm mx-auto leading-relaxed">
            Maaf, terjadi kesalahan pada sistem kami. Tim teknis sedang bekerja untuk memperbaikinya.
        </p>

        <div class="pt-4 flex w-full gap-3">
             <button onclick="window.location.reload()" class="flex-1 h-10 rounded-lg bg-red-600 hover:bg-red-700 text-white font-medium shadow-sm transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Muat Ulang
            </button>
            
             <a href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('admin.dashboard') : (Auth::check() ? route('user.dashboard') : route('home')) }}" class="flex-1">
                <button class="w-full h-10 rounded-lg border border-zinc-200 hover:bg-zinc-50 text-zinc-700 font-medium transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    {{ Auth::check() ? 'Dashboard' : 'Beranda' }}
                </button>
            </a>
        </div>
    </div>
@endsection
