<x-admin-layout>
    @section('title', 'Manajemen Galeri')

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Manajemen Galeri</h1>
            <p class="text-zinc-600 mt-1">Kelola foto galeri perusahaan</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Foto
        </a>
    </div>

    @if($galleries->isEmpty())
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="w-16 h-16 bg-zinc-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-zinc-900 mb-2">Belum ada foto</h3>
        <p class="text-zinc-500 mb-6">Mulai tambahkan foto untuk galeri perusahaan</p>
        <a href="{{ route('admin.galleries.create') }}" class="btn-primary">Tambah Foto Pertama</a>
    </div>
    @else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($galleries as $gallery)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden group">
            <div class="relative aspect-square">
                <img src="{{ Storage::url($gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-zinc-700 hover:bg-primary-50 hover:text-primary-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>
                    <button onclick="confirmDelete({{ $gallery->id }}, '{{ $gallery->title }}')" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-zinc-700 hover:bg-red-50 hover:text-red-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-4">
                <h3 class="font-medium text-zinc-900 truncate">{{ $gallery->title }}</h3>
                @if($gallery->description)
                <p class="text-sm text-zinc-500 mt-1 line-clamp-2">{{ $gallery->description }}</p>
                @endif
            </div>
            <form id="delete-form-{{ $gallery->id }}" action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
        @endforeach
    </div>
    @endif

    @push('scripts')
    <script>
        function confirmDelete(id, title) {
            Swal.fire({
                title: 'Hapus Foto?',
                text: `Anda yakin ingin menghapus "${title}"? Tindakan ini tidak dapat dibatalkan.`,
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
