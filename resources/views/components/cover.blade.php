@props(['product', 'size' => 'md'])
@php
    $palettes = [['#1e3a5f', '#f59e0b'], ['#7c2d12', '#fde68a'], ['#14532d', '#bbf7d0'], ['#4c1d95', '#ddd6fe'], ['#831843', '#fbcfe8'], ['#0f172a', '#fbbf24'], ['#134e4a', '#99f6e4']];
    [$bg, $fg] = $palettes[$product->id % count($palettes)];
@endphp
<div {{ $attributes->merge(['class' => 'relative aspect-[3/4] w-full overflow-hidden rounded-lg shadow-sm bg-slate-100']) }}>
    @if($product->image_url)
        <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
    @else
        <div class="absolute inset-0 flex flex-col justify-between p-4" style="background: {{ $bg }}; color: {{ $fg }}">
            <span class="block h-1 w-10 rounded" style="background: {{ $fg }}"></span>
            <div>
                <p class="font-serif font-bold leading-tight {{ $size === 'lg' ? 'text-3xl' : 'text-base' }}">{{ $product->title }}</p>
                @if($product->author)<p class="mt-2 text-xs opacity-80 uppercase tracking-wider">{{ $product->author }}</p>@endif
            </div>
            <span class="text-[10px] tracking-[0.2em] uppercase opacity-70">Librairie ATL</span>
        </div>
    @endif
    @if($product->discountPercent())
        <span class="absolute top-2 right-2 badge bg-red-600 text-white">-{{ $product->discountPercent() }} %</span>
    @endif
</div>
