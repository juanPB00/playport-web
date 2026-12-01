@extends('layouts.app')

@section('title', 'Kelola Produk - PlayPort')

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-4xl font-bold">Kelola Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-pink">+ Tambah Produk</a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="input">
        <button type="submit" class="btn btn-pink">Cari</button>
    </form>
@endsection

@section('overlap')
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-brand text-white">
                    <tr>
                        <th class="px-4 py-3">Cover</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Link itch.io</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr class="border-t border-brand/10">
                            <td class="px-4 py-3"><x-cover :product="$product" class="h-12 w-20 rounded-lg" /></td>
                            <td class="px-4 py-3 font-semibold">{{ $product->title }}</td>
                            <td class="px-4 py-3">{{ $product->category->name }}</td>
                            <td class="px-4 py-3"><span class="chip {{ $product->is_rilis ? 'chip-blue' : 'chip-pink' }}">{{ $product->status_label }}</span></td>
                            <td class="px-4 py-3">
                                @if ($product->itch_url)
                                    <a href="{{ $product->itch_url }}" target="_blank" rel="noopener noreferrer" class="underline decoration-pink underline-offset-4">Buka</a>
                                @else
                                    <span class="text-brand/50">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          onsubmit="return confirm('Hapus produk &quot;{{ addslashes($product->title) }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-brand/70">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8">{{ $products->links() }}</div>
@endsection
