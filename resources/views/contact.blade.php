<x-public-layout>
    @section('title', 'Hubungi Kami - PT Solusi Net Nusantara')

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-br from-primary-600 to-primary-800 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Hubungi Kami</h1>
            <p class="text-xl text-primary-100 max-w-2xl mx-auto">
                Kami siap membantu kebutuhan jaringan dan konektivitas bisnis Anda.
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-zinc-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-12">
                <!-- Contact Info -->
                <div class="lg:col-span-1">
                    <h2 class="text-2xl font-bold text-zinc-900 mb-6">Informasi Kontak</h2>
                    
                    <div class="space-y-6">
                        <!-- Address -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-zinc-900">Alamat</h3>
                                <p class="text-zinc-600 mt-1">Jl. Teknologi No. 123, Kelurahan Digital, Kecamatan Inovasi, Jakarta Selatan 12345</p>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-zinc-900">Telepon</h3>
                                <a href="tel:+6281234567890" class="text-primary-600 hover:text-primary-700 mt-1 block">+62 812-3456-7890</a>
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-zinc-900">Email</h3>
                                <a href="mailto:radjaauliaalramdani@gmail.com" class="text-primary-600 hover:text-primary-700 mt-1 block">radjaauliaalramdani@gmail.com</a>
                            </div>
                        </div>
                        
                        <!-- Hours -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-zinc-900">Jam Operasional</h3>
                                <p class="text-zinc-600 mt-1">Senin - Jumat: 09:00 - 17:00</p>
                                <p class="text-zinc-600">Sabtu: 09:00 - 13:00</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- WhatsApp CTA -->
                    <div class="mt-8 p-6 glass-card">
                        <h3 class="font-semibold text-zinc-900 mb-3">Butuh Respons Cepat?</h3>
                        <p class="text-zinc-600 text-sm mb-4">Hubungi kami langsung via WhatsApp untuk respons lebih cepat.</p>
                        <a href="https://wa.me/6281234567890" class="btn-primary w-full justify-center bg-green-600 hover:bg-green-700 focus:ring-green-500 shadow-green-600/25">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Chat WhatsApp
                        </a>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="glass-card p-8">
                        <h2 class="text-2xl font-bold text-zinc-900 mb-6">Kirim Pesan</h2>
                        
                        @if(session('success'))
                        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ session('success') }}
                            </div>
                        </div>
                        @endif
                        
                        <form id="contactForm" class="space-y-6" onsubmit="sendMail(event)">
                            <div class="grid sm:grid-cols-2 gap-6">
                                <!-- Name -->
                                <div>
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                                    <input 
                                        type="text" 
                                        id="name" 
                                        name="name" 
                                        class="form-input" 
                                        placeholder="Masukkan nama lengkap"
                                        required
                                    >
                                </div>
                                
                                <!-- Email -->
                                <div>
                                    <label for="email" class="form-label">Email <span class="text-red-500">*</span></label>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        class="form-input" 
                                        placeholder="nama@email.com"
                                        required
                                    >
                                </div>
                            </div>
                            
                            <div class="grid sm:grid-cols-2 gap-6">
                                <!-- Phone -->
                                <div>
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        name="phone" 
                                        class="form-input" 
                                        placeholder="+62 812-xxxx-xxxx"
                                    >
                                </div>
                                
                                <!-- Subject -->
                                <div>
                                    <label for="subject" class="form-label">Subjek <span class="text-red-500">*</span></label>
                                    <input 
                                        type="text" 
                                        id="subject" 
                                        name="subject" 
                                        class="form-input" 
                                        placeholder="Perihal pesan Anda"
                                        required
                                    >
                                </div>
                            </div>
                            
                            <!-- Message -->
                            <div>
                                <label for="message" class="form-label">Pesan <span class="text-red-500">*</span></label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    rows="5"
                                    class="form-input" 
                                    placeholder="Tuliskan pesan atau pertanyaan Anda..."
                                    required
                                ></textarea>
                            </div>
                            
                            <button type="submit" class="btn-primary w-full justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Kirim Pesan via Email
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function sendMail(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            
            const recipient = "radjaauliaalramdani@gmail.com";
            const mailSubject = encodeURIComponent(subject);
            
            const body = `Halo, saya ingin menghubungi Anda.

Detail Kontak:
Nama: ${name}
Email: ${email}
Telepon: ${phone}

Pesan:
${message}`;
            
            const mailBody = encodeURIComponent(body);
            
            window.location.href = `mailto:${recipient}?subject=${mailSubject}&body=${mailBody}`;
        }
    </script>

    <!-- Map Section -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h2 class="text-2xl font-bold text-zinc-900 mb-6 text-center">Lokasi Kami</h2>
            <div class="rounded-2xl overflow-hidden shadow-xl">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.0664493916843!2d106.82681!3d-6.24737!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTQnNTAuNSJTIDEwNsKwNDknMzYuNSJF!5e0!3m2!1sen!2sid!4v1234567890"
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    class="w-full"
                ></iframe>
            </div>
        </div>
    </section>
</x-public-layout>
