@extends('layouts.app')

@section('title', 'Kelola Kategori - PlayPort')

@section('header')
    <h1 class="text-4xl font-bold">Kelola Kategori</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kategori baru" class="input" required>
        <button type="submit" class="btn btn-pink">+ Tambah</button>
    </form>
    @error('name') <p class="field-error mt-3">{{ $message }}</p> @enderror
@endsection

@section('overlap')
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-brand text-white">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Jumlah Produk</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr class="border-t border-brand/10">
                            <td class="px-4 py-3">
                                <form id="edit-{{ $category->id }}" method="POST" action="{{ route('admin.categories.update', $category) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $category->name }}" class="input max-w-xs py-2">
                                </form>
                            </td>
                            <td class="px-4 py-3">{{ $category->products_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <button type="submit" form="edit-{{ $category->id }}" class="btn btn-sm btn-outline">Simpan</button>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                          onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($category->name) }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-8 text-center text-brand/70">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
