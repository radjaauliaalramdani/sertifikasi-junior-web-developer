<x-admin-layout>
    @section('title', 'Edit Foto Galeri')

    <div class="mb-8">
        <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center gap-2 text-zinc-600 hover:text-primary-600 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
        <h1 class="text-2xl font-bold text-zinc-900">Edit Foto Galeri</h1>
        <p class="text-zinc-600 mt-1">Edit informasi foto "{{ $gallery->title }}"</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="form-label">Judul <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}" class="form-input @error('title') border-red-500 @enderror" required>
                @error('title')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Gambar</label>
                <div class="mb-3">
                    <img src="{{ Storage::url($gallery->image) }}" alt="{{ $gallery->title }}" class="max-h-48 rounded-lg">
                    <p class="text-xs text-zinc-500 mt-1">Gambar saat ini</p>
                </div>
                <input type="file" id="image" name="image" accept="image/*" class="block w-full text-sm text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                <p class="text-xs text-zinc-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
                @error('image')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-input">{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-zinc-100">
                <button type="submit" class="btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Foto
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
