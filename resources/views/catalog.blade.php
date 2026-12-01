@extends('layouts.app')

@section('title', 'Katalog Gim - PlayPort')

@section('header')
    <h1 class="text-4xl font-bold">Katalog Gim</h1>
    <p class="mt-2 text-white/80">Semua gim buatan studio kami. Cari berdasarkan judul atau kategori.</p>

    <form method="GET" action="{{ route('catalog') }}" class="mt-8 flex flex-col gap-3 sm:flex-row">
        @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari gim..." class="input">
        <button type="submit" class="btn btn-pink">Cari</button>
    </form>

    <div class="mt-5 flex flex-wrap gap-2">
        <a href="{{ route('catalog', array_filter(['search' => request('search')])) }}"
           class="chip-link {{ request('category') ? 'border-white/50 text-white hover:bg-white/10' : 'border-pink bg-pink text-brand' }}">
            Semua
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('catalog', array_filter(['search' => request('search'), 'category' => $category->id])) }}"
               class="chip-link {{ (string) request('category') === (string) $category->id ? 'border-pink bg-pink text-brand' : 'border-white/50 text-white hover:bg-white/10' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
@endsection

@section('overlap')
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($products as $product)
            <x-product-card :product="$product" />
        @empty
            <div class="card p-6 md:col-span-3">Gim tidak ditemukan.</div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $products->links() }}
    </div>
@endsection
