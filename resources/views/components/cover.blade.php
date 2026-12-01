@props(['product' => null, 'label' => 'Cover'])

@if ($product && $product->cover_url)
    <img src="{{ $product->cover_url }}" alt="{{ $product->title }}"
         {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center bg-linear-to-br from-brand to-pink px-4 text-center text-sm font-medium text-white']) }}>
        {{ $product?->title ?? $label }}
    </div>
@endif
