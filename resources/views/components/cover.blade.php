@props(['product', 'size' => 'md'])
@php
    $tints = [['#e6f6f8', '#0f7f8c'], ['#eef2ff', '#4338ca'], ['#fef6e7', '#b45309'], ['#ecfdf3', '#15803d'], ['#fdf0f3', '#be185d'], ['#f1f5f9', '#334155']];
    [$bg, $fg] = $tints[($product->category_id ?? $product->id) % count($tints)];
@endphp
<div {{ $attributes->merge(['class' => 'relative aspect-square w-full overflow-hidden rounded-2xl']) }} style="background: {{ $bg }}">
    @if($product->image_url)
        <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="absolute inset-0 h-full w-full object-contain p-3" loading="lazy">
    @else
        <div class="absolute inset-0 grid place-items-center" style="color: {{ $fg }}">
            <x-cat-icon :slug="$product->category?->slug" class="w-1/2 h-1/2 opacity-80" />
        </div>
        @if($product->brand && $size !== 'sm')<span class="absolute bottom-3 left-3 text-[10px] font-bold uppercase tracking-widest bg-white/80 rounded-full px-2 py-0.5" style="color: {{ $fg }}">{{ $product->brand }}</span>@endif
    @endif
    @if($product->discountPercent() && $size !== 'sm')
        <span class="absolute top-3 left-3 badge bg-amber-400 text-slate-900 font-bold">-{{ $product->discountPercent() }} %</span>
    @endif
</div>
