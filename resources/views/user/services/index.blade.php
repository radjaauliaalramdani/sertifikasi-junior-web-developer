<x-user-layout>
    @section('title', 'Daftar Layanan')

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-zinc-900">Daftar Layanan</h1>
        <p class="text-zinc-600 mt-1">Pilih layanan yang sesuai dengan kebutuhan Anda</p>
    </div>

    @if($services->isEmpty())
        <div class="text-center py-12 bg-white rounded-xl border border-zinc-200 shadow-sm">
            <div class="w-16 h-16 bg-zinc-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
            <h2 class="text-xl font-semibold text-zinc-900 mb-2">Belum ada layanan</h2>
            <p class="text-zinc-500">Layanan akan segera tersedia.</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
            <div class="bg-white rounded-xl shadow-sm border border-zinc-200 overflow-hidden hover:shadow-md transition-shadow flex flex-col h-full">
                @if($service->image)
                <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" class="w-full h-48 object-cover">
                @else
                <div class="w-full h-48 bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center">
                    <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                @endif
                
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex-grow">
                        <h3 class="text-xl font-bold text-zinc-900 mb-2">{{ $service->name }}</h3>
                        <p class="text-primary-600 font-bold text-lg mb-4">{{ $service->formatted_price }}</p>
                        <p class="text-zinc-600 text-sm mb-6 line-clamp-3">{{ $service->description }}</p>
                    </div>

                    <a href="{{ route('user.subscribe.create', $service) }}" class="btn-primary w-full justify-center mt-auto">
                        Ajukan Langganan
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</x-user-layout>
