<x-user-layout>
    @section('title', 'Ajukan Langganan - ' . $service->name)

    <div class="mb-8">
        <a href="{{ route('user.services.index') }}" class="inline-flex items-center gap-2 text-zinc-600 hover:text-primary-600 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Layanan
        </a>
        <h1 class="text-2xl font-bold text-zinc-900">Ajukan Langganan</h1>
        <p class="text-zinc-600 mt-1">Isi form berikut untuk mengajukan langganan layanan</p>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-6">
                @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    {{ session('error') }}
                </div>
                @endif

                <form action="{{ route('user.subscribe.store', $service) }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="notes" class="form-label">Catatan / Permintaan Khusus</label>
                        <textarea id="notes" name="notes" rows="5" class="form-input @error('notes') border-red-500 @enderror" placeholder="Tuliskan kebutuhan atau pertanyaan Anda tentang layanan ini...">{{ old('notes') }}</textarea>
                        <p class="text-xs text-zinc-500 mt-1">Opsional. Maksimal 1000 karakter.</p>
                        @error('notes')
                        <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Kirim Pengajuan
                    </button>
                </form>
            </div>
        </div>

        <!-- Service Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                <h2 class="text-lg font-semibold text-zinc-900 mb-4">Ringkasan Layanan</h2>
                
                @if($service->image)
                <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" class="w-full h-48 object-cover rounded-lg mb-4">
                @endif
                
                <h3 class="font-bold text-xl text-zinc-900">{{ $service->name }}</h3>
                <p class="text-2xl font-bold text-primary-600 mt-2">{{ $service->formatted_price }}</p>
                
                <div class="mt-4 pt-4 border-t border-zinc-100">
                    <p class="text-sm text-zinc-600">{{ Str::limit($service->description, 150) }}</p>
                </div>
                
                <div class="mt-4 p-4 bg-yellow-50 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm text-yellow-800">Pengajuan Anda akan diproses oleh tim kami dalam 1-2 hari kerja.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-user-layout>
