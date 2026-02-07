<x-admin-layout>
    @section('title', 'Tambah Layanan')

    <div class="mb-8">
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-2 text-zinc-600 hover:text-primary-600 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
        <h1 class="text-2xl font-bold text-zinc-900">Tambah Layanan</h1>
        <p class="text-zinc-600 mt-1">Tambahkan layanan baru untuk ditampilkan di website</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="form-label">Nama Layanan <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-input @error('name') border-red-500 @enderror" placeholder="Contoh: Internet Broadband" required>
                @error('name')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="4" class="form-input @error('description') border-red-500 @enderror" placeholder="Jelaskan layanan Anda..." required>{{ old('description') }}</textarea>
                @error('description')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="price" class="form-label">Harga (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}" class="form-input" placeholder="Kosongkan jika custom">
                </div>
                <div>
                    <label for="icon" class="form-label">Icon (SVG path atau class)</label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon') }}" class="form-input" placeholder="Contoh: wifi, server">
                </div>
            </div>

            <div>
                <label for="image" class="form-label">Gambar</label>
                <input type="file" id="image" name="image" accept="image/*" class="block w-full text-sm text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                <p class="text-xs text-zinc-500 mt-1">Format: JPG, PNG, WebP. Maksimal 2MB.</p>
                @error('image')
                <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-zinc-300 text-primary-600 focus:ring-primary-500">
                <label for="is_active" class="text-sm text-zinc-700">Aktifkan layanan</label>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-zinc-100">
                <button type="submit" class="btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Layanan
                </button>
                <a href="{{ route('admin.services.index') }}" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
