@extends('layouts.app')

@php $isEdit = $product->exists; @endphp

@section('title', ($isEdit ? 'Ubah' : 'Tambah') . ' Produk - PlayPort')

@section('header')
    <h1 class="text-4xl font-bold">{{ $isEdit ? 'Ubah Produk' : 'Tambah Produk' }}</h1>
@endsection

@section('overlap')
    <form method="POST"
          action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="grid gap-8 lg:grid-cols-3">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="card space-y-5 p-7 lg:col-span-2">
            <div>
                <label for="title" class="label">Judul Gim</label>
                <input id="title" name="title" type="text" value="{{ old('title', $product->title) }}" class="input" required>
                @error('title') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="label">Kategori</label>
                    <select id="category_id" name="category_id" class="input" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="label">Status</label>
                    <select id="status" name="status" class="input" required>
                        <option value="rilis" @selected(old('status', $product->status) === 'rilis')>Rilis</option>
                        <option value="segera" @selected(old('status', $product->status) === 'segera')>Segera Hadir</option>
                    </select>
                    @error('status') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="itch_url" class="label">Link itch.io</label>
                <input id="itch_url" name="itch_url" type="url" value="{{ old('itch_url', $product->itch_url) }}" class="input" placeholder="https://akun.itch.io/nama-gim">
                @error('itch_url') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="github_url" class="label">Link GitHub (opsional)</label>
                <input id="github_url" name="github_url" type="url" value="{{ old('github_url', $product->github_url) }}" class="input" placeholder="https://github.com/akun/nama-gim">
                @error('github_url') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="controls" class="label">Cara bermain / kontrol (pisahkan dengan koma)</label>
                <input id="controls" name="controls" type="text" value="{{ old('controls', $product->controls) }}" class="input" placeholder="W A S D = Bergerak, Spasi = Lompat, Esc = Jeda">
                @error('controls') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="label">Deskripsi</label>
                <textarea id="description" name="description" rows="6" class="input" placeholder="Tulis deskripsi gim...">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-6">
            <div class="card space-y-4 border-2 border-dashed border-pink p-6">
                <img id="preview" src="{{ $product->cover_url }}" alt="Preview cover"
                     class="{{ $product->cover_url ? '' : 'hidden' }} aspect-video w-full rounded-xl object-cover">
                <div id="placeholder"
                     class="{{ $product->cover_url ? 'hidden' : 'flex' }} aspect-video w-full items-center justify-center rounded-xl bg-linear-to-br from-brand to-pink text-sm font-medium text-white">
                    Preview Cover
                </div>

                <div>
                    <label for="cover" class="label">Upload gambar cover</label>
                    <input id="cover" name="cover" type="file" accept="image/png,image/jpeg,image/webp" class="input">
                    <p class="mt-1 text-xs text-brand/60">PNG, JPG, atau WEBP, maksimal 2 MB.</p>
                    @error('cover') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="card space-y-3 p-6">
                <label for="screenshots" class="label">Screenshot (maks. 3 gambar)</label>
                <input id="screenshots" name="screenshots[]" type="file" multiple accept="image/png,image/jpeg,image/webp" class="input">
                <p class="text-xs text-brand/60">Memilih file baru akan menggantikan screenshot lama.</p>
                @error('screenshots') <p class="field-error">{{ $message }}</p> @enderror
                @error('screenshots.*') <p class="field-error">{{ $message }}</p> @enderror

                @if ($isEdit && count($product->screenshot_urls))
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($product->screenshot_urls as $url)
                            <img src="{{ $url }}" alt="Screenshot" class="aspect-video w-full rounded-lg object-cover">
                        @endforeach
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="remove_screenshots" value="1" class="rounded border-brand/30"> Hapus semua screenshot
                    </label>
                @endif
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-light">Batal</a>
                <button type="submit" class="btn btn-pink">Simpan Produk</button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('cover').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const img = document.getElementById('preview');
        img.src = URL.createObjectURL(file);
        img.className = 'aspect-video w-full rounded-xl object-cover';
        document.getElementById('placeholder').className = 'hidden';
    });
</script>
@endpush
