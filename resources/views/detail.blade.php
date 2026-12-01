@extends('layouts.app')

@section('title', $product->title . ' - PlayPort')

@section('header')
    <p class="text-sm text-white/70">
        <a href="{{ route('catalog') }}" class="underline decoration-pink underline-offset-4">Katalog</a>
        / {{ $product->title }}
    </p>
    <h1 class="mt-3 text-4xl font-bold">{{ $product->title }}</h1>
@endsection

@section('overlap')
    <div class="grid gap-8 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <x-cover :product="$product" class="aspect-video w-full rounded-2xl" />

            @if (count($product->screenshot_urls))
                <div class="grid grid-cols-3 gap-4">
                    @foreach ($product->screenshot_urls as $url)
                        <img src="{{ $url }}" alt="Screenshot {{ $product->title }}" class="aspect-video w-full rounded-xl object-cover">
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="card h-fit space-y-4 p-7">
            <div class="flex flex-wrap gap-2">
                <span class="chip chip-pink">{{ $product->category->name }}</span>
                <span class="chip {{ $product->is_rilis ? 'chip-blue' : 'chip-soft' }}">{{ $product->status_label }}</span>
            </div>

            <h2 class="text-3xl font-bold">{{ $product->title }}</h2>
            <p class="text-sm leading-relaxed text-brand/70">{{ Str::limit($product->description ?? 'Belum ada deskripsi.', 160) }}</p>

            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-brand/70">Platform</dt><dd class="font-semibold">Windows (PC)</dd></div>
                <div class="flex justify-between"><dt class="text-brand/70">Ditambahkan</dt><dd class="font-semibold">{{ $product->created_at->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-brand/70">Kategori</dt><dd class="font-semibold">{{ $product->category->name }}</dd></div>
                <div class="flex justify-between">
                    <dt class="text-brand/70">Rating</dt>
                    <dd class="font-semibold">{{ $avgRating ? '★ '.number_format($avgRating, 1).' ('.$reviews->count().')' : 'Belum ada' }}</dd>
                </div>
            </dl>

            @if ($product->is_rilis && $product->itch_url)
                <a href="{{ $product->itch_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-pink w-full">Mainkan di itch.io</a>
            @else
                <span class="btn btn-disabled w-full">Segera Hadir</span>
            @endif

            @if ($product->github_url)
                <a href="{{ $product->github_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline w-full">Lihat Kode di GitHub</a>
            @endif

            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline w-full">Ubah Produk</a>
                @else
                    <form method="POST" action="{{ route('favorites.toggle', $product) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline w-full">
                            {{ $isFavorite ? '♥ Hapus dari Favorit' : '♡ Simpan ke Favorit' }}
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline w-full">Masuk untuk simpan favorit</a>
            @endauth
        </aside>
    </div>
@endsection

@section('content')
    <section class="space-y-3">
        <h2 class="text-2xl font-bold">Deskripsi Gim</h2>
        <p class="max-w-3xl leading-relaxed text-brand/80">{{ $product->description ?: 'Belum ada deskripsi.' }}</p>
    </section>

    @if (count($product->controls_list))
        <section class="mt-12 space-y-4">
            <h2 class="text-2xl font-bold">Cara Bermain</h2>
            <div class="flex flex-wrap gap-3">
                @foreach ($product->controls_list as $control)
                    <span class="chip chip-soft px-4 py-2 text-sm">{{ $control }}</span>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-12 space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <h2 class="text-2xl font-bold">Ulasan</h2>
            <p class="text-sm text-brand/70">
                {{ $avgRating ? '★ '.number_format($avgRating, 1).' dari '.$reviews->count().' ulasan' : 'Belum ada ulasan' }}
            </p>
        </div>

        @auth
            @unless (auth()->user()->isAdmin())
                <form method="POST" action="{{ route('reviews.store', $product) }}" class="card max-w-2xl space-y-4 p-6">
                    @csrf
                    <h3 class="font-bold">{{ $myReview ? 'Ubah ulasanmu' : 'Tulis ulasan' }}</h3>
                    <div>
                        <label for="rating" class="label">Rating</label>
                        <select id="rating" name="rating" class="input" required>
                            <option value="">Pilih rating</option>
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected(old('rating', $myReview?->rating) == $i)>{{ str_repeat('★', $i) }} ({{ $i }})</option>
                            @endfor
                        </select>
                        @error('rating') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="comment" class="label">Komentar (opsional)</label>
                        <textarea id="comment" name="comment" rows="3" class="input" placeholder="Ceritakan pengalamanmu bermain...">{{ old('comment', $myReview?->comment) }}</textarea>
                        @error('comment') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn btn-pink">Kirim Ulasan</button>
                </form>
            @endunless
        @else
            <p class="text-sm text-brand/70"><a href="{{ route('login') }}" class="font-semibold underline decoration-pink decoration-2 underline-offset-4">Masuk</a> untuk menulis ulasan.</p>
        @endauth

        <div class="space-y-4">
            @forelse ($reviews as $review)
                <div class="card max-w-2xl p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold">{{ $review->user->name }}</p>
                            <p class="text-sm text-pink">{{ str_repeat('★', $review->rating) }}<span class="text-brand/25">{{ str_repeat('★', 5 - $review->rating) }}</span></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-brand/60">{{ $review->created_at->format('d M Y') }}</span>
                            @auth
                                @if (auth()->user()->isAdmin() || auth()->id() === $review->user_id)
                                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                    @if ($review->comment)
                        <p class="mt-3 text-sm text-brand/80">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-brand/70">Jadilah yang pertama memberi ulasan.</p>
            @endforelse
        </div>
    </section>

    @if ($others->isNotEmpty())
        <section class="mt-14 space-y-6">
            <h2 class="text-3xl font-bold">Gim Lainnya</h2>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($others as $other)
                    <x-product-card :product="$other" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
