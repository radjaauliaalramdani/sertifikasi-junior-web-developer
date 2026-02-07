<x-public-layout>
    @section('title', $service->name . ' - PT Solusi Net Nusantara')

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <!-- Animated Background Blobs -->
        <div class="absolute inset-0 overflow-hidden -z-10 bg-zinc-50">
            <div class="absolute top-0 -left-4 w-72 h-72 bg-primary-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-yellow-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
            
            <!-- Grid Pattern -->
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23000000&quot; fill-opacity=&quot;1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm text-zinc-500 mb-8 animate-slide-in-left">
                <a href="{{ route('home') }}" class="hover:text-primary-600 transition-colors">Beranda</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('services.index') }}" class="hover:text-primary-600 transition-colors">Layanan</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-zinc-900 font-medium">{{ $service->name }}</span>
            </nav>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-slide-in-left">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-zinc-900 leading-tight mb-6">
                        <span class="gradient-text">{{ $service->name }}</span>
                    </h1>
                    <p class="text-xl text-zinc-600 leading-relaxed mb-8">
                        {{ Str::limit($service->description, 200) }}
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-lg shadow-sm border border-zinc-100">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-sm font-medium text-zinc-700">Garansi Kepuasan</span>
                        </div>
                        <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-lg shadow-sm border border-zinc-100">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-medium text-zinc-700">Support 24/7</span>
                        </div>
                    </div>
                </div>
                
                @if($service->image)
                <div class="relative animate-slide-in-right hidden lg:block">
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary-600 to-primary-400 rounded-3xl transform rotate-3 scale-95 opacity-20 filter blur-xl"></div>
                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" class="relative rounded-3xl shadow-2xl w-full object-cover transform transition-transform hover:scale-[1.02] duration-500">
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-15 bg-zinc-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-20">
            <div class="grid lg:grid-cols-3 gap-10">
                <!-- Left Column -->
                <div class="lg:col-span-2 space-y-8">
                    @if($service->image)
                    <div class="lg:hidden rounded-2xl overflow-hidden shadow-xl mb-8">
                        <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" class="w-full">
                    </div>
                    @endif

                    <div class="glass-card p-8 md:p-10 bg-white/80 backdrop-blur">
                        <h2 class="text-2xl font-bold text-zinc-900 mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-primary-100 flex items-center justify-center text-primary-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            Detail Layanan
                        </h2>
                        <div class="prose prose-lg prose-red max-w-none text-zinc-600">
                            {!! nl2br(e($service->description)) !!}
                        </div>
                    </div>

                    <!-- FAQ or Additional Info could go here -->
                </div>
                
                <!-- Right Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 space-y-6">
                        <!-- Order Card -->
                        <div class="glass-card p-6 bg-white border border-primary-100 shadow-xl shadow-primary-900/5 relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary-500 to-primary-700"></div>
                            
                            <div class="text-center mb-8 mt-2">
                                <p class="text-sm font-semibold text-zinc-500 uppercase tracking-wider mb-2">Mulai Dari</p>
                                <div class="flex items-center justify-center gap-1">
                                    <span class="text-4xl font-bold text-zinc-900">{{ $service->formatted_price }}</span>
                                    <span class="text-zinc-500 text-sm font-medium self-end mb-1">/bulan</span>
                                </div>
                            </div>
                            
                            <div class="space-y-4">
                                @auth
                                    @if(auth()->user()->role === 'user')
                                    <a href="{{ route('user.subscribe.create', $service) }}" class="btn-primary w-full justify-center text-lg py-3 shadow-lg shadow-primary-500/20">
                                        Pesan Sekarang
                                    </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn-primary w-full justify-center text-lg py-3 shadow-lg shadow-primary-500/20">
                                        Login untuk Pesan
                                    </a>
                                @endauth


                            </div>

                            <p class="text-xs text-center text-zinc-400 mt-6">
                                *Harga dapat berubah sewaktu-waktu tanpa pemberitahuan
                            </p>
                        </div>

                        <!-- Other Services -->
                        @if($otherServices->isNotEmpty())
                        <div class="glass-card p-6 bg-white/50">
                            <h3 class="font-bold text-zinc-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                Layanan Lainnya
                            </h3>
                            <div class="space-y-3">
                                @foreach($otherServices as $other)
                                <a href="{{ route('services.show', $other->slug) }}" class="flex items-center justify-between p-3 rounded-xl bg-white border border-zinc-100 hover:border-primary-200 hover:shadow-md transition-all group">
                                    <span class="font-medium text-zinc-700 group-hover:text-primary-700 transition-colors">{{ $other->name }}</span>
                                    <svg class="w-4 h-4 text-zinc-400 group-hover:text-primary-500 transform group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
