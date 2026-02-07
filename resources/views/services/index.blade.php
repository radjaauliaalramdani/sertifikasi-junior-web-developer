<x-public-layout>
    @section('title', 'Layanan - PT Solusi Net Nusantara')

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-br from-zinc-900 to-zinc-800 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Layanan Kami</h1>
            <p class="text-xl text-zinc-300 max-w-2xl mx-auto">
                Solusi konektivitas lengkap untuk mendukung pertumbuhan bisnis Anda.
            </p>
        </div>
    </section>

    <!-- Services -->
    <section class="py-20 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($services->isEmpty())
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-zinc-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-zinc-900 mb-2">Belum ada layanan</h2>
                <p class="text-zinc-500">Layanan akan segera tersedia.</p>
            </div>
            @else
            <div class="space-y-16">
                @foreach($services as $index => $service)
                <div class="flex flex-col {{ $index % 2 == 0 ? 'lg:flex-row' : 'lg:flex-row-reverse' }} items-center gap-12 animate-slide-up" style="animation-delay: {{ $index * 100 }}ms">
                    <!-- Image -->
                    <div class="lg:w-1/2">
                        @if($service->image)
                        <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" class="w-full rounded-2xl shadow-xl">
                        @else
                        <div class="w-full aspect-video bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center">
                            <svg class="w-24 h-24 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Content -->
                    <div class="lg:w-1/2">
                        <h2 class="text-3xl font-bold text-zinc-900 mb-4">{{ $service->name }}</h2>
                        <p class="text-lg text-zinc-600 mb-6">{{ Str::limit($service->description, 300) }}</p>
                        
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-2xl font-bold text-primary-600">{{ $service->formatted_price }}</span>
                        </div>
                        
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('services.show', $service->slug) }}" class="btn-primary">
                                Lihat Detail
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                            @auth
                            @if(auth()->user()->role === 'user')
                            <a href="{{ route('user.subscribe.create', $service) }}" class="btn-outline">
                                Ajukan Langganan
                            </a>
                            @endif
                            @else
                            <a href="{{ route('login') }}" class="btn-outline">
                                Login untuk Berlangganan
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6">
                Butuh Solusi Khusus?
            </h2>
            <p class="text-lg text-zinc-600 mb-8 max-w-2xl mx-auto">
                Hubungi tim kami untuk konsultasi gratis dan temukan solusi terbaik untuk kebutuhan bisnis Anda.
            </p>
            <a href="{{ route('contact') }}" class="btn-primary text-base px-8 py-4">
                Konsultasi Gratis
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </section>
</x-public-layout>
