@extends('layouts.app')

@section('title', 'Favorit Saya - PlayPort')

@section('header')
    <h1 class="text-4xl font-bold">Favorit Saya</h1>
    <p class="mt-2 text-white/80">Gim yang kamu simpan.</p>
@endsection

@section('overlap')
    @if ($products->isEmpty())
        <div class="card space-y-3 p-8">
            <p class="text-brand/80">Kamu belum menyimpan gim apa pun.</p>
            <div><a href="{{ route('catalog') }}" class="btn btn-pink">Jelajahi Katalog</a></div>
        </div>
    @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endif
@endsection
