@extends('layouts.app')

@section('title', 'PlayPort - Beranda')

@section('header')
    <div class="grid items-center gap-12 py-8 lg:grid-cols-2">
        <div class="space-y-6">
            <span class="chip chip-pink">Studio Gim Indie · Rilis 2026</span>
            <h1 class="text-4xl font-bold leading-tight md:text-6xl">Mainkan Dunia Buatan Kami</h1>
            <p class="max-w-xl text-lg text-white/80">
                PlayPort adalah rumah gim 3D karya studio kami. Jelajahi katalog, baca detailnya,
                lalu mainkan langsung lewat itch.io.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('catalog') }}" class="btn btn-pink">Jelajahi Katalog</a>
                @if ($hero && $hero->itch_url)
                    <a href="{{ $hero->itch_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-white">Mainkan di itch.io</a>
                @endif
            </div>
        </div>

        <x-cover :product="$hero" label="Key Art Gim Unggulan" class="h-72 w-full rounded-2xl md:h-96" />
    </div>
@endsection

@section('overlap')
    <div class="mb-6 flex items-end justify-between">
        <h2 class="text-3xl font-bold">Gim Unggulan</h2>
        <a href="{{ route('catalog') }}" class="text-sm font-semibold underline decoration-pink decoration-2 underline-offset-4">Lihat semua →</a>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($products as $product)
            <x-product-card :product="$product" />
        @empty
            <div class="card p-6 md:col-span-3">Belum ada gim yang dipublikasikan.</div>
        @endforelse
    </div>
@endsection

@section('content')
    <section class="space-y-6">
        <h2 class="text-3xl font-bold">Kategori</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('catalog', ['category' => $category->id]) }}" class="card p-6 transition hover:border-pink">
                    <h3 class="text-xl font-bold">{{ $category->name }}</h3>
                    <p class="mt-1 text-sm text-brand/70">{{ $category->products_count }} gim</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-14 space-y-6">
        <h2 class="text-3xl font-bold">Cara Memainkan</h2>
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ([
                ['1. Pilih gim', 'Buka katalog lalu pilih gim yang kamu suka.'],
                ['2. Klik tautan itch.io', 'Di halaman detail, tekan tombol Mainkan di itch.io.'],
                ['3. Unduh dan mainkan', 'Unduh build Windows (.exe) lalu mulai bermain.'],
            ] as [$title, $text])
                <div class="card p-6">
                    <h3 class="text-lg font-bold">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-brand/70">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
