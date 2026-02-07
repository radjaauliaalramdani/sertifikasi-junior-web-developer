<x-public-layout>
    @section('title', 'PT Solusi Net Nusantara - Koneksi Andal untuk Bisnis yang Tumbuh')

    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden hero-gradient">
        <!-- Animated Background Blobs -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-0 -left-4 w-72 h-72 bg-primary-300 rounded-full mix-blend-multiply filter blur-xl opacity-40 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-4000"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 bg-primary-200 rounded-full filter blur-3xl opacity-30 animate-pulse-slow"></div>
        </div>
        
        <!-- Grid Pattern Overlay -->
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23000000&quot; fill-opacity=&quot;1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="text-center lg:text-left animate-slide-in-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-primary-100 to-primary-50 text-primary-700 rounded-full text-sm font-medium mb-6 glow-red-hover transition-all duration-300">
                        <span class="w-2 h-2 bg-primary-600 rounded-full animate-pulse"></span>
                        Melayani Sejak 2015
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-zinc-900 leading-tight mb-6">
                        Koneksi <span class="gradient-text">Andal</span> untuk Bisnis yang 
                        <span class="relative inline-block">
                            <span class="relative z-10">Tumbuh</span>
                            <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 12" fill="none">
                                <path d="M2 8C50 2 150 2 198 8" stroke="#dc2626" stroke-width="4" stroke-linecap="round" class="animate-pulse-slow"/>
                            </svg>
                        </span>
                    </h1>
                    
                    <p class="text-lg text-zinc-600 mb-8 max-w-xl mx-auto lg:mx-0">
                        PT Solusi Net Nusantara menyediakan layanan internet broadband, instalasi jaringan, dan maintenance profesional untuk mendukung transformasi digital bisnis Anda.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('contact') }}" class="btn-primary text-base px-8 py-4 glow-red glow-red-hover transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            Konsultasi Gratis
                        </a>
                        <a href="{{ route('services.index') }}" class="btn-outline text-base px-8 py-4 group">
                            Lihat Layanan
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <!-- Hero Image/Illustration -->
                <div class="relative hidden lg:block animate-slide-in-right">
                    <div class="relative z-10">
                        <div class="glass-card p-8 glow-red-hover transition-all duration-500">
                            <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600&h=400&fit=crop" 
                                 alt="Network Infrastructure" 
                                 class="w-full h-80 object-cover rounded-xl shadow-lg"
                                 loading="lazy">
                        </div>
                    </div>
                    <!-- Floating Elements -->
                    <div class="absolute -top-4 -right-4 glass-card p-4 animate-float z-20">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-100 to-green-200 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-zinc-900">99.9% Uptime</p>
                                <p class="text-xs text-zinc-500">Guaranteed SLA</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -left-4 glass-card p-4 animate-float animation-delay-200 z-20">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-primary-200 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-zinc-900">Up to 1 Gbps</p>
                                <p class="text-xs text-zinc-500">Super Fast Speed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Image -->
                <div class="relative">
                    <div class="relative z-10">
                        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=600&h=500&fit=crop" 
                             alt="Tim Solusi Net Nusantara" 
                             class="w-full h-96 object-cover rounded-2xl shadow-2xl"
                             loading="lazy">
                    </div>
                    <div class="absolute -z-10 top-8 left-8 w-full h-full bg-primary-100 rounded-2xl"></div>
                </div>
                
                <!-- Content -->
                <div>
                    <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Tentang Kami</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mt-3 mb-6">
                        Partner Terpercaya untuk Solusi Jaringan Anda
                    </h2>
                    <p class="text-zinc-600 mb-6 leading-relaxed">
                        <strong>PT Solusi Net Nusantara</strong> adalah perusahaan penyedia layanan internet dan solusi jaringan yang berdiri sejak 2015. Dengan pengalaman lebih dari 8 tahun, kami telah melayani ratusan klien dari berbagai sektor industri.
                    </p>
                    <p class="text-zinc-600 mb-8 leading-relaxed">
                        Tim teknisi bersertifikat kami siap memberikan layanan terbaik dengan standar industri internasional. Kami berkomitmen untuk menyediakan koneksi yang andal, cepat, dan aman untuk mendukung pertumbuhan bisnis Anda.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-zinc-700">Berlisensi Resmi</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-zinc-700">Support 24/7</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-zinc-700">Tim Profesional</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-zinc-700">Garansi Layanan</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('profile.company') }}" class="btn-primary">
                        Selengkapnya
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="section-header">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Layanan Kami</span>
                <h2 class="section-title mt-3">Solusi Lengkap untuk Kebutuhan Jaringan</h2>
                <p class="section-description">
                    Kami menyediakan berbagai layanan profesional untuk memenuhi kebutuhan konektivitas bisnis Anda.
                </p>
            </div>
            
            <!-- Dynamic Services -->
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                @foreach($services as $service)
                <div class="relative glass-card p-8 card-hover group border-t-4 border-primary-500 overflow-hidden flex flex-col">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary-100 rounded-full -translate-y-1/2 translate-x-1/2 opacity-50"></div>
                    <div class="relative z-10 flex-1">
                        @if($service->image)
                            <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" class="w-16 h-16 object-cover rounded-2xl mb-6 shadow-lg shadow-primary-500/20">
                        @else
                            <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-primary-500/30">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                </svg>
                            </div>
                        @endif
                        
                        <h3 class="text-xl font-bold text-zinc-900 mb-3">{{ $service->name }}</h3>
                        <p class="text-zinc-600 mb-6 line-clamp-3">{{ $service->description }}</p>
                    </div>
                    <div class="mt-auto pt-4">
                         <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-lg font-medium transition-all shadow-md hover:shadow-lg w-full justify-center">
                            Lihat Paket
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-primary-600 font-semibold hover:text-primary-700 transition-colors">
                    Lihat Semua Layanan
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-20 bg-white border-t border-zinc-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header mb-12">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Galeri</span>
                <h2 class="section-title mt-3">Dokumentasi Kegiatan Kami</h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($galleries as $gallery)
                <div class="group relative overflow-hidden rounded-xl aspect-square shadow-sm hover:shadow-md transition-all">
                    @if($gallery->image)
                        <img src="{{ Storage::url($gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-zinc-100 flex items-center justify-center">
                            <span class="text-zinc-400">No Image</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <h4 class="text-white font-semibold text-lg">{{ $gallery->title }}</h4>
                            @if($gallery->description)
                                <p class="text-white/80 text-sm mt-1 line-clamp-2">{{ $gallery->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
             <div class="text-center mt-12">
                <a href="{{ route('gallery') }}" class="btn-outline">
                    Lihat Galeri Lengkap
                </a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-20 bg-gradient-to-br from-primary-700 via-primary-800 to-primary-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row gap-12">
                <div class="lg:w-4/12">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">Mengapa Solusi Net Nusantara?</h2>
                    <p class="text-primary-100 text-lg mb-8">Partner teknologi terpercaya untuk bisnis Anda sejak 2015.</p>
                    <a href="{{ route('profile.company') }}" class="inline-flex items-center gap-2 bg-white text-primary-700 px-6 py-3 rounded-lg font-semibold hover:bg-primary-50 transition-all">
                        Tentang Kami
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                <div class="lg:w-8/12 grid md:grid-cols-2 gap-8">
                    <div class="flex gap-4">
                        <div class="bg-primary-500/30 rounded-xl p-3 h-12 w-12 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Koneksi Super Cepat</h3>
                            <p class="text-primary-100">Kecepatan hingga 1 Gbps dengan latency rendah untuk kebutuhan bisnis yang demanding.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="bg-primary-500/30 rounded-xl p-3 h-12 w-12 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Uptime 99.9% SLA</h3>
                            <p class="text-primary-100">Jaminan koneksi stabil dengan kompensasi jika tidak memenuhi SLA.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="bg-primary-500/30 rounded-xl p-3 h-12 w-12 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Support 24/7</h3>
                            <p class="text-primary-100">Tim teknis siap membantu kapan saja dengan response time < 2 jam.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="bg-primary-500/30 rounded-xl p-3 h-12 w-12 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Tim Bersertifikat</h3>
                            <p class="text-primary-100">Teknisi tersertifikasi dengan pengalaman 8+ tahun di industri.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-20 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header mb-12">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Testimoni</span>
                <h2 class="section-title mt-3">Apa Kata Klien Kami?</h2>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 mb-12">
                <!-- Testimonial 1 - Government -->
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-zinc-100 hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <blockquote class="text-zinc-700 mb-6">"Koneksi internet dari Solusi Net sangat stabil. Selama 2 tahun kerja sama, downtime hampir tidak pernah terjadi. Response time tim support juga sangat cepat."</blockquote>
                    <div class="flex items-center gap-3 pt-4 border-t border-zinc-100">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Avatar" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-semibold text-zinc-900">Ahmad Fauzi, S.Kom</p>
                            <p class="text-sm text-zinc-500">Kepala IT - Dinas Kominfo</p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 - Enterprise -->
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-zinc-100 hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <blockquote class="text-zinc-700 mb-6">"Instalasi jaringan di 3 cabang kami berjalan lancar. Tim profesional dan harga kompetitif. Sekarang semua kantor terhubung dengan aman."</blockquote>
                    <div class="flex items-center gap-3 pt-4 border-t border-zinc-100">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Avatar" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-semibold text-zinc-900">Diana Kartika</p>
                            <p class="text-sm text-zinc-500">CTO - PT Maju Bersama</p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 3 - Private -->
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-zinc-100 hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <blockquote class="text-zinc-700 mb-6">"Maintenance bulanan sangat membantu. Tidak perlu khawatir lagi soal jaringan. Tim selalu proaktif dan komunikatif."</blockquote>
                    <div class="flex items-center gap-3 pt-4 border-t border-zinc-100">
                        <img src="https://randomuser.me/api/portraits/men/67.jpg" alt="Avatar" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-semibold text-zinc-900">Rudi Hartono</p>
                            <p class="text-sm text-zinc-500">Owner - Rumah Sakit Sehat</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Badge -->
            <div class="bg-white rounded-2xl border border-zinc-200 p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="text-2xl font-bold text-zinc-900 mb-2">Jaringan Anda Aman Bersama Kami</h3>
                    <p class="text-zinc-600">Infrastruktur tersertifikasi dengan enkripsi end-to-end dan monitoring 24/7.</p>
                </div>
                <div class="flex items-center gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-xs font-medium text-zinc-600">SSL Secure</span>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-emerald-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-xs font-medium text-zinc-600">ISO 27001</span>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-sky-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <svg class="w-8 h-8 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <span class="text-xs font-medium text-zinc-600">Encrypted</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-12">
                <div class="lg:w-4/12">
                    <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">FAQ</span>
                    <h2 class="text-4xl font-bold text-zinc-900 mt-3 mb-6">Pertanyaan yang Sering Ditanyakan</h2>
                    <p class="text-zinc-600">Temukan jawaban untuk pertanyaan umum seputar layanan kami.</p>
                </div>
                <div class="lg:w-8/12" id="faq-accordion">
                    <div class="faq-item border border-zinc-200 rounded-xl mb-4 overflow-hidden bg-white hover:border-primary-300 transition-colors">
                        <button class="faq-toggle flex justify-between items-center w-full p-6 text-left">
                            <span class="text-lg font-semibold text-zinc-900">Apa layanan utama Solusi Net Nusantara?</span>
                            <svg class="faq-icon w-5 h-5 text-zinc-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="p-6 pt-0 text-zinc-600">Kami menyediakan layanan internet broadband berkecepatan tinggi hingga 1 Gbps, instalasi jaringan LAN/Fiber Optik, maintenance & support 24/7, serta solusi keamanan jaringan untuk bisnis.</div>
                        </div>
                    </div>
                    <div class="faq-item border border-zinc-200 rounded-xl mb-4 overflow-hidden bg-white hover:border-primary-300 transition-colors">
                        <button class="faq-toggle flex justify-between items-center w-full p-6 text-left">
                            <span class="text-lg font-semibold text-zinc-900">Berapa lama proses instalasi jaringan?</span>
                            <svg class="faq-icon w-5 h-5 text-zinc-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="p-6 pt-0 text-zinc-600">Proses instalasi umumnya membutuhkan 1-5 hari kerja tergantung kompleksitas dan skala proyek. Tim kami akan melakukan survey terlebih dahulu untuk memberikan estimasi yang akurat.</div>
                        </div>
                    </div>
                    <div class="faq-item border border-zinc-200 rounded-xl mb-4 overflow-hidden bg-white hover:border-primary-300 transition-colors">
                        <button class="faq-toggle flex justify-between items-center w-full p-6 text-left">
                            <span class="text-lg font-semibold text-zinc-900">Apakah ada jaminan uptime?</span>
                            <svg class="faq-icon w-5 h-5 text-zinc-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="p-6 pt-0 text-zinc-600">Ya, kami memberikan jaminan SLA uptime 99.9%. Jika terjadi downtime di luar batas yang dijanjikan, pelanggan berhak mendapatkan kompensasi sesuai ketentuan kontrak.</div>
                        </div>
                    </div>
                    <div class="faq-item border border-zinc-200 rounded-xl mb-4 overflow-hidden bg-white hover:border-primary-300 transition-colors">
                        <button class="faq-toggle flex justify-between items-center w-full p-6 text-left">
                            <span class="text-lg font-semibold text-zinc-900">Bagaimana cara menghubungi support?</span>
                            <svg class="faq-icon w-5 h-5 text-zinc-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="p-6 pt-0 text-zinc-600">Tim support kami tersedia 24/7 melalui WhatsApp, telepon, dan email. Response time kami kurang dari 2 jam untuk masalah kritis.</div>
                        </div>
                    </div>
                    <div class="faq-item border border-zinc-200 rounded-xl overflow-hidden bg-white hover:border-primary-300 transition-colors">
                        <button class="faq-toggle flex justify-between items-center w-full p-6 text-left">
                            <span class="text-lg font-semibold text-zinc-900">Apakah tersedia paket untuk UMKM?</span>
                            <svg class="faq-icon w-5 h-5 text-zinc-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="p-6 pt-0 text-zinc-600">Tentu! Kami memiliki paket khusus UMKM dengan harga terjangkau tanpa mengorbankan kualitas. Hubungi kami untuk konsultasi gratis.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-white border-t border-zinc-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center p-6">
                    <div class="text-4xl md:text-5xl font-bold mb-2 text-primary-600 counter-value" data-target="500" data-suffix="+">0</div>
                    <div class="text-zinc-600 font-medium">Klien Puas</div>
                </div>
                <div class="text-center p-6">
                    <div class="text-4xl md:text-5xl font-bold mb-2 text-primary-600 counter-value" data-target="8" data-suffix="+">0</div>
                    <div class="text-zinc-600 font-medium">Tahun Pengalaman</div>
                </div>
                <div class="text-center p-6">
                    <div class="text-4xl md:text-5xl font-bold mb-2 text-primary-600">99.9%</div>
                    <div class="text-zinc-600 font-medium">Uptime SLA</div>
                </div>
                <div class="text-center p-6">
                    <div class="text-4xl md:text-5xl font-bold mb-2 text-primary-600">24/7</div>
                    <div class="text-zinc-600 font-medium">Technical Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-white border-t border-zinc-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6">
                Siap Meningkatkan Konektivitas Bisnis Anda?
            </h2>
            <p class="text-lg text-zinc-600 mb-8 max-w-2xl mx-auto">
                Konsultasikan kebutuhan jaringan Anda dengan tim ahli kami. Dapatkan solusi terbaik yang sesuai dengan budget dan kebutuhan bisnis Anda.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}" class="btn-primary text-base px-8 py-4 shadow-lg shadow-primary-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Hubungi Kami
                </a>
                <a href="https://wa.me/6281234567890" class="btn-whatsapp text-base px-8 py-4 shadow-lg shadow-green-500/30">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div>
    </section>

    <script src="/js/homepage.js"></script>
</x-public-layout>
