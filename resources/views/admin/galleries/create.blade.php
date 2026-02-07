<x-admin-layout>
    @section('title', 'Tambah Foto Galeri')

    <div class="mb-8">
        <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center gap-2 text-zinc-600 hover:text-primary-600 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
        <h1 class="text-2xl font-bold text-zinc-900">Tambah Foto Galeri</h1>
        <p class="text-zinc-600 mt-1">Upload foto baru untuk galeri perusahaan</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="form-label">Judul <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-input @error('title') border-red-500 @enderror" placeholder="Contoh: Instalasi PT ABC" required>
                @error('title')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="form-label">Gambar <span class="text-red-500">*</span></label>
                <div class="mt-1" x-data="{ preview: null }">
                    <div x-show="preview" class="mb-3">
                        <img :src="preview" class="max-h-48 rounded-lg">
                    </div>
                    <input type="file" id="image" name="image" accept="image/*" required 
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="block w-full text-sm text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                </div>
                <p class="text-xs text-zinc-500 mt-1">Format: JPG, PNG, WebP. Maksimal 2MB.</p>
                @error('image')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-input" placeholder="Deskripsi singkat tentang foto ini...">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-zinc-100">
                <button type="submit" class="btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Upload Foto
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
