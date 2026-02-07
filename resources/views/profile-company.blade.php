<x-public-layout>
    @section('title', 'Profil Perusahaan - PT Solusi Net Nusantara')

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-br from-primary-600 to-primary-800 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Profil Perusahaan</h1>
            <p class="text-xl text-primary-100 max-w-2xl mx-auto">
                Mengenal lebih dekat PT Solusi Net Nusantara, partner terpercaya untuk solusi jaringan Anda.
            </p>
        </div>
    </section>

    <!-- About Company -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Tentang Kami</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mt-3 mb-6">
                        Lebih dari Sekadar Penyedia Internet
                    </h2>
                    <div class="prose prose-lg text-zinc-600">
                        <p>
                            <strong>PT Solusi Net Nusantara</strong> didirikan pada tahun 2015 dengan visi menjadi penyedia layanan internet dan solusi jaringan terdepan di Indonesia. Berawal dari sebuah kantor kecil dengan tim 5 orang, kini kami telah berkembang menjadi perusahaan yang dipercaya oleh ratusan klien.
                        </p>
                        <p>
                            Kami percaya bahwa konektivitas yang andal adalah fondasi kesuksesan bisnis di era digital. Oleh karena itu, kami berkomitmen untuk menyediakan layanan berkualitas tinggi dengan dukungan teknis profesional.
                        </p>
                        <p>
                            Dengan tim teknisi bersertifikat dan infrastruktur yang terus diperbarui, kami siap menjadi partner terpercaya untuk mendukung transformasi digital bisnis Anda.
                        </p>
                    </div>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=450&fit=crop" 
                         alt="Tim Solusi Net Nusantara" 
                         class="w-full rounded-2xl shadow-2xl"
                         loading="lazy">
                    <div class="absolute -bottom-6 -right-6 bg-primary-600 text-white p-6 rounded-2xl shadow-xl">
                        <div class="text-3xl font-bold">8+</div>
                        <div class="text-primary-100 text-sm">Tahun Melayani</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="py-20 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header mb-16">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Visi & Misi</span>
                <h2 class="section-title mt-3">Komitmen Kami untuk Masa Depan</h2>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Vision -->
                <div class="glass-card p-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-zinc-900 mb-4">Visi</h3>
                    <p class="text-zinc-600 text-lg leading-relaxed">
                        Menjadi penyedia layanan internet dan solusi jaringan terdepan di Indonesia yang dikenal dengan kualitas layanan, inovasi teknologi, dan kepuasan pelanggan yang tinggi.
                    </p>
                </div>
                
                <!-- Mission -->
                <div class="glass-card p-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-zinc-900 mb-4">Misi</h3>
                    <ul class="text-zinc-600 space-y-3">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Menyediakan layanan internet berkecepatan tinggi dengan uptime maksimal</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Memberikan solusi jaringan yang inovatif dan tepat guna</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Mengutamakan kepuasan pelanggan melalui layanan profesional</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Mengembangkan SDM yang kompeten dan berdedikasi tinggi</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header mb-16">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Nilai-Nilai Kami</span>
                <h2 class="section-title mt-3">Fondasi yang Membangun Kepercayaan</h2>
            </div>
            
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Value 1 -->
                <div class="text-center group">
                    <div class="w-20 h-20 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors duration-300">
                        <svg class="w-10 h-10 text-primary-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-2">Integritas</h3>
                    <p class="text-zinc-600">Jujur, transparan, dan bertanggung jawab dalam setiap tindakan</p>
                </div>
                
                <!-- Value 2 -->
                <div class="text-center group">
                    <div class="w-20 h-20 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors duration-300">
                        <svg class="w-10 h-10 text-primary-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-2">Inovasi</h3>
                    <p class="text-zinc-600">Terus berinovasi untuk memberikan solusi terbaik</p>
                </div>
                
                <!-- Value 3 -->
                <div class="text-center group">
                    <div class="w-20 h-20 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors duration-300">
                        <svg class="w-10 h-10 text-primary-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-2">Kolaborasi</h3>
                    <p class="text-zinc-600">Bekerja sama sebagai tim untuk hasil maksimal</p>
                </div>
                
                <!-- Value 4 -->
                <div class="text-center group">
                    <div class="w-20 h-20 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors duration-300">
                        <svg class="w-10 h-10 text-primary-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-2">Kepedulian</h3>
                    <p class="text-zinc-600">Mengutamakan kepuasan dan kebutuhan pelanggan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-zinc-900 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">
                Mari Berkolaborasi Bersama Kami
            </h2>
            <p class="text-lg text-zinc-400 mb-8 max-w-2xl mx-auto">
                Jadilah bagian dari ratusan klien yang telah mempercayakan kebutuhan jaringan mereka kepada kami.
            </p>
            <a href="{{ route('contact') }}" class="btn-primary text-base px-8 py-4">
                Hubungi Kami Sekarang
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </section>
</x-public-layout>
