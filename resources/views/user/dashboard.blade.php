<x-user-layout>
    @section('title', 'Dashboard')

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-zinc-900">Dashboard Saya</h1>
        <p class="text-zinc-600 mt-1">Selamat datang, {{ Auth::user()->name }}!</p>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Left Column: Form Pengajuan -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Form Pengajuan Layanan Baru -->
            <div class="bg-white rounded-xl shadow-sm p-6" x-data="subscriptionForm()">
                <h2 class="text-lg font-semibold text-zinc-900 mb-4">Ajukan Langganan Baru</h2>
                
                @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    {{ session('error') }}
                </div>
                @endif

                <form id="subscription-form" x-ref="form" method="POST" :action="formAction" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="service_id" class="form-label">Pilih Layanan <span class="text-red-500">*</span></label>
                        <select 
                            id="service_id" 
                            name="service_id"
                            x-model="selectedServiceId"
                            @change="updateSelectedService()"
                            class="form-input @error('service_id') border-red-500 @enderror"
                            required
                        >
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }} - {{ $service->formatted_price }}</option>
                            @endforeach
                        </select>
                        @error('service_id')
                        <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="form-label">Catatan / Permintaan Khusus</label>
                        <textarea id="notes" name="notes" rows="4" class="form-input @error('notes') border-red-500 @enderror" placeholder="Tuliskan kebutuhan atau pertanyaan Anda tentang layanan ini...">{{ old('notes') }}</textarea>
                        <p class="text-xs text-zinc-500 mt-1">Opsional. Maksimal 1000 karakter.</p>
                        @error('notes')
                        <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center" :disabled="!selectedServiceId" :class="{ 'opacity-50 cursor-not-allowed': !selectedServiceId }">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Kirim Pengajuan
                    </button>
                </form>
            </div>

            <!-- Riwayat Pengajuan -->
            <div class="bg-white rounded-xl shadow-sm">
                <div class="p-6 border-b border-zinc-100">
                    <h2 class="text-lg font-semibold text-zinc-900">Riwayat Pengajuan Saya</h2>
                </div>
                
                @if($subscriptions->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-16 h-16 bg-zinc-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-zinc-900 mb-2">Belum ada pengajuan</h3>
                    <p class="text-zinc-500">Anda belum mengajukan langganan apapun.</p>
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-zinc-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Layanan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Catatan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @foreach($subscriptions as $subscription)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-zinc-900">{{ $subscription->service->name }}</div>
                                    <div class="text-sm text-zinc-500">{{ $subscription->service->formatted_price }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-zinc-500 max-w-xs truncate">
                                    {{ $subscription->notes ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $subscription->status_badge }}">
                                        {{ $subscription->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">
                                    {{ $subscription->created_at->format('d M Y, H:i') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Service Info -->
        <div class="lg:col-span-1">
            <div class="sticky top-24 space-y-6">
                <!-- Selected Service Card -->
                <div class="bg-white rounded-xl shadow-sm p-6" id="service-preview" style="display: none;">
                    <h3 class="text-lg font-semibold text-zinc-900 mb-4">Detail Layanan</h3>
                    
                    <div id="service-image-container" class="mb-4" style="display: none;">
                        <img id="service-image" src="" alt="" class="w-full h-48 object-cover rounded-lg">
                    </div>
                    
                    <h4 id="service-name" class="font-bold text-xl text-zinc-900"></h4>
                    <p id="service-price" class="text-2xl font-bold text-primary-600 mt-2"></p>
                    
                    <div class="mt-4 pt-4 border-t border-zinc-100">
                        <p id="service-description" class="text-sm text-zinc-600"></p>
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

                <!-- Empty State -->
                <div class="bg-gradient-to-br from-primary-50 to-primary-100 rounded-xl p-6 text-center" id="service-empty">
                    <div class="w-16 h-16 bg-primary-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-primary-800 mb-2">Pilih Layanan</h3>
                    <p class="text-primary-600 text-sm">Pilih layanan di form sebelah kiri untuk melihat detailnya di sini.</p>
                </div>

                <!-- Quick Contact -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-semibold text-zinc-900 mb-3">Butuh Bantuan?</h3>
                    <p class="text-zinc-600 text-sm mb-4">Hubungi kami langsung via WhatsApp untuk respons lebih cepat.</p>
                    <a href="https://wa.me/6281234567890" class="btn-whatsapp w-full justify-center">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    @php
        $servicesData = [];
        foreach($services as $service) {
            $servicesData[$service->id] = [
                'id' => $service->id,
                'name' => $service->name,
                'price' => $service->formatted_price,
                'description' => \Illuminate\Support\Str::limit($service->description, 200),
                'image' => $service->image ? \Illuminate\Support\Facades\Storage::url($service->image) : null
            ];
        }
    @endphp

    @push('scripts')
    <script>
        // Services data from backend
        const servicesData = @json($servicesData);

        function subscriptionForm() {
            return {
                selectedServiceId: '',
                formAction: '',
                
                updateSelectedService() {
                    const preview = document.getElementById('service-preview');
                    const empty = document.getElementById('service-empty');
                    
                    // Add safety check for servicesData
                    if (this.selectedServiceId && servicesData && servicesData[this.selectedServiceId]) {
                        const service = servicesData[this.selectedServiceId];
                        // Use ID for route, not slug - matches Laravel route model binding
                        this.formAction = `/user/subscribe/${service.id}`;
                        
                        // Update preview
                        const nameEl = document.getElementById('service-name');
                        const priceEl = document.getElementById('service-price');
                        const descEl = document.getElementById('service-description');
                        
                        if(nameEl) nameEl.textContent = service.name;
                        if(priceEl) priceEl.textContent = service.price;
                        if(descEl) descEl.textContent = service.description;
                        
                        const imageContainer = document.getElementById('service-image-container');
                        const image = document.getElementById('service-image');
                        if (imageContainer && image) {
                            if (service.image) {
                                image.src = service.image;
                                image.alt = service.name;
                                imageContainer.style.display = 'block';
                            } else {
                                imageContainer.style.display = 'none';
                            }
                        }
                        
                        if(preview) preview.style.display = 'block';
                        if(empty) empty.style.display = 'none';
                    } else {
                        this.formAction = '';
                        if(preview) preview.style.display = 'none';
                        if(empty) empty.style.display = 'block';
                    }
                },

                init() {
                    // Optional: Call update on init in case of previous value (e.g. validation error return)
                     this.$watch('selectedServiceId', () => this.updateSelectedService());
                }
            }
        }
    </script>
    @endpush
</x-user-layout>
