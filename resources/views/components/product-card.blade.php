@props(['product'])

<article class="card flex flex-col overflow-hidden">
    <x-cover :product="$product" class="h-44 w-full" />

    <div class="flex flex-1 flex-col gap-2 p-5">
        <div class="flex flex-wrap items-center gap-2">
            <span class="chip chip-soft">{{ $product->category->name }}</span>
            @unless ($product->is_rilis)
                <span class="chip chip-pink">Segera Hadir</span>
            @endunless
        </div>

        <h3 class="text-lg font-bold">{{ $product->title }}</h3>

        <p class="flex-1 text-sm text-brand/70">{{ Str::limit($product->description ?? '', 90) }}</p>

        <a href="{{ route('product.show', $product->slug) }}" class="btn btn-pink mt-2">Lihat Detail</a>
    </div>
</article>
