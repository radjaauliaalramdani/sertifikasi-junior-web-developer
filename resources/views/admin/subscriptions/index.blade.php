<x-admin-layout>
    @section('title', 'Pengajuan Langganan')

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Pengajuan Langganan</h1>
            <p class="text-zinc-600 mt-1">Kelola pengajuan langganan dari user</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.subscriptions.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ !request('status') ? 'bg-primary-600 text-white' : 'bg-white text-zinc-700 hover:bg-zinc-100' }}">
            Semua
        </a>
        <a href="{{ route('admin.subscriptions.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-zinc-700 hover:bg-zinc-100' }}">
            Pending
        </a>
        <a href="{{ route('admin.subscriptions.index', ['status' => 'approved']) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'approved' ? 'bg-green-600 text-white' : 'bg-white text-zinc-700 hover:bg-zinc-100' }}">
            Disetujui
        </a>
        <a href="{{ route('admin.subscriptions.index', ['status' => 'rejected']) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('status') === 'rejected' ? 'bg-red-600 text-white' : 'bg-white text-zinc-700 hover:bg-zinc-100' }}">
            Ditolak
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-zinc-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Layanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Alamat & Lokasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Catatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-zinc-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($subscriptions as $subscription)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-zinc-900">{{ $subscription->user->name }}</div>
                            <div class="text-sm text-zinc-500">{{ $subscription->user->email }}</div>
                            <div class="text-xs text-zinc-400 mt-1">{{ $subscription->user->userDetail->phone_number ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-900">
                            {{ $subscription->service->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-zinc-500 max-w-xs">
                            <div class="truncate w-48" title="{{ $subscription->user->userDetail->address ?? '-' }}">
                                {{ $subscription->user->userDetail->address ?? '-' }}
                            </div>
                            @if($subscription->user->userDetail && $subscription->user->userDetail->google_maps_link)
                            <button onclick="showLocation('{{ $subscription->user->userDetail->google_maps_link }}', '{{ $subscription->user->name }}', '{{ $subscription->user->userDetail->address ?? '' }}')" class="text-blue-600 hover:text-blue-800 text-xs mt-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a\8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Lihat Lokasi
                            </button>
                            @endif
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
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if($subscription->isPending())
                                <button type="button" onclick="confirmApprove({{ $subscription->id }})" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Setujui">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                                <form id="approve-form-{{ $subscription->id }}" action="{{ route('admin.subscriptions.approve', $subscription) }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                                <button type="button" onclick="confirmReject({{ $subscription->id }})" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Tolak">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                                <form id="reject-form-{{ $subscription->id }}" action="{{ route('admin.subscriptions.reject', $subscription) }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                                @endif
                                <button onclick="confirmDelete({{ $subscription->id }})" class="p-2 text-zinc-500 hover:text-red-600 hover:bg-zinc-50 rounded-lg transition-colors" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                                <form id="delete-form-{{ $subscription->id }}" action="{{ route('admin.subscriptions.destroy', $subscription) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-zinc-500">
                            Tidak ada pengajuan {{ request('status') ? 'dengan status '.request('status') : '' }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Location Modal -->
    <div id="locationModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeLocationModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Lokasi Pelanggan
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 mb-2">
                                    Nama: <span id="modalUser" class="font-medium text-gray-900"></span><br>
                                    Alamat: <span id="modalAddress" class="font-medium text-gray-900"></span>
                                </p>
                                <div class="relative w-full h-96 bg-gray-100 rounded-lg overflow-hidden">
                                    <iframe 
                                        id="mapsFrame"
                                        width="100%" 
                                        height="100%" 
                                        style="border:0" 
                                        loading="lazy" 
                                        allowfullscreen 
                                        src="">
                                    </iframe>
                                </div>
                                <div class="mt-2 text-right">
                                    <a id="mapsLink" href="#" target="_blank" class="text-sm text-blue-600 hover:text-blue-500 hover:underline">
                                        Buka di Google Maps App &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="closeLocationModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function showLocation(link, name, address) {
            document.getElementById('modalUser').textContent = name;
            document.getElementById('modalAddress').textContent = address;
            document.getElementById('mapsLink').href = link;
            
            // Extract coordinates or search query from link to embed
            // This is a simple implementation. For full robustness, might need more parsing
            // or just use the link if it's embeddable, but usually standard share links aren't directly embeddable as iframes without modification.
            // For now, let's try to use the link as src if it's an embed link, or fallback to a button if not.
            // Actually, best way is to search if we don't have embed API.
            
            // LET'S SIMPLIFY: Just showing the link in iframe might not work due to X-Frame-Options.
            // Start with a button to open in new tab is safer if we don't have API key.
            // BUT user asked for "ada modal yang isinya ... dan google maps". 
            // If it's a "pin point" usually it's a URL.
            // I will try to embed output=embed version.
            
            let embedUrl = link;
            if (link.includes('maps.google.com') || link.includes('google.com/maps')) {
                if (!link.includes('output=embed')) {
                    embedUrl = link + (link.includes('?') ? '&' : '?') + 'output=embed';
                }
            } else if (link.includes('goo.gl') || link.includes('maps.app.goo.gl')) {
                // Short links need expansion or just open in new tab. 
                // Embedding short links directly often fails.
                // For this iteration, I'll set iframe src but if it fails (refused to connect), user has the "Open in App" button.
            }

            document.getElementById('mapsFrame').src = embedUrl;
            document.getElementById('locationModal').classList.remove('hidden');
        }

        function closeLocationModal() {
            document.getElementById('locationModal').classList.add('hidden');
            document.getElementById('mapsFrame').src = '';
        }

        function confirmApprove(id) {
            Swal.fire({
                title: 'Setujui Pengajuan?',
                text: 'Anda yakin ingin menyetujui pengajuan langganan ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('approve-form-' + id).submit();
                }
            });
        }

        function confirmReject(id) {
            Swal.fire({
                title: 'Tolak Pengajuan?',
                text: 'Anda yakin ingin menolak pengajuan langganan ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('reject-form-' + id).submit();
                }
            });
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Pengajuan?',
                text: 'Anda yakin ingin menghapus pengajuan ini? Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
    @endpush
</x-admin-layout>
