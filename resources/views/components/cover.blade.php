@props(['product', 'size' => 'md'])
@php
    $palettes = [['#0f2a44', '#38bdf8'], ['#1f2937', '#f59e0b'], ['#14532d', '#86efac'], ['#3b0764', '#c4b5fd'], ['#7c2d12', '#fdba74'], ['#134e4a', '#5eead4']];
    [$bg, $fg] = $palettes[$product->id % count($palettes)];
@endphp
<div {{ $attributes->merge(['class' => 'relative aspect-square w-full overflow-hidden rounded-lg shadow-sm bg-slate-100']) }}>
    @if($product->image_url)
        <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
    @else
        <div class="absolute inset-0 flex flex-col justify-between p-4" style="background: {{ $bg }}; color: {{ $fg }}">
            <span class="text-[10px] tracking-[0.2em] uppercase opacity-80">{{ $product->category?->name ?? 'Matériel' }}</span>
            <svg viewBox="0 0 64 64" class="{{ $size === 'lg' ? 'w-28 h-28' : 'w-12 h-12' }} mx-auto opacity-90" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="10" y="18" width="44" height="34" rx="4"/><path d="M22 18v-6h20v6M10 30h44M28 30v6h8v-6"/></svg>
            <div>
                <p class="font-bold leading-tight {{ $size === 'lg' ? 'text-2xl' : 'text-sm' }}">{{ $product->title }}</p>
                @if($product->brand)<p class="mt-1 text-xs opacity-80 uppercase tracking-wider">{{ $product->brand }}</p>@endif
            </div>
        </div>
    @endif
    @if($product->discountPercent())
        <span class="absolute top-2 right-2 badge bg-red-600 text-white">-{{ $product->discountPercent() }} %</span>
    @endif
</div>
