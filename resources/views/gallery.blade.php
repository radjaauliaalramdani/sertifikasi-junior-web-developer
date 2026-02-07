<x-public-layout>
    @section('title', 'Galeri - PT Solusi Net Nusantara')

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-br from-primary-600 to-primary-800 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Galeri</h1>
            <p class="text-xl text-primary-100 max-w-2xl mx-auto">
                Dokumentasi proyek dan aktivitas tim Solusi Net Nusantara.
            </p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-20 bg-zinc-50" x-data="{ 
        lightbox: false,
        currentImage: '',
        currentTitle: ''
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($galleryItems->isEmpty())
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-zinc-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-zinc-900 mb-2">Belum ada foto</h2>
                <p class="text-zinc-500">Galeri akan segera tersedia.</p>
            </div>
            @else
            <!-- Gallery Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($galleryItems as $item)
                <div 
                    class="group cursor-pointer"
                    @click="lightbox = true; currentImage = '{{ Storage::url($item->image) }}'; currentTitle = '{{ $item->title }}'"
                >
                    <div class="relative overflow-hidden rounded-2xl bg-white shadow-lg">
                        <img 
                            src="{{ Storage::url($item->image) }}" 
                            alt="{{ $item->title }}" 
                            class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-900/80 via-zinc-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-0 left-0 right-0 p-4">
                                <h3 class="text-white font-semibold text-lg">{{ $item->title }}</h3>
                                @if($item->description)
                                <p class="text-zinc-300 text-sm mt-1">{{ Str::limit($item->description, 50) }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Lightbox Modal -->
        <div 
            x-show="lightbox" 
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click.self="lightbox = false"
            @keydown.escape.window="lightbox = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-900/95 p-4"
        >
            <button 
                @click="lightbox = false" 
                class="absolute top-4 right-4 w-12 h-12 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition-colors"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            
            <div class="max-w-5xl w-full">
                <img 
                    :src="currentImage" 
                    :alt="currentTitle"
                    class="w-full max-h-[80vh] object-contain rounded-lg"
                >
                <h3 x-text="currentTitle" class="text-white text-xl font-semibold mt-4 text-center"></h3>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6">
                Ingin Proyek Anda Tampil di Galeri Kami?
            </h2>
            <p class="text-lg text-zinc-600 mb-8 max-w-2xl mx-auto">
                Hubungi kami dan jadilah bagian dari klien yang puas dengan layanan kami.
            </p>
            <a href="{{ route('contact') }}" class="btn-primary text-base px-8 py-4">
                Hubungi Kami
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </section>
</x-public-layout>

<style>
    [x-cloak] { display: none !important; }
</style>
