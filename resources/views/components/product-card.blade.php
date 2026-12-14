@props(['product'])
<div class="group flex flex-col">
    <a href="{{ route('product.show', $product) }}" class="block transition group-hover:-translate-y-1"><x-cover :product="$product" /></a>
    <div class="mt-3 flex-1">
        <a href="{{ route('product.show', $product) }}" class="font-semibold leading-snug line-clamp-2 hover:text-amber-700">{{ $product->title }}</a>
        <p class="text-sm text-slate-500 truncate">{{ $product->brand ?? ' ' }}@if($product->sku) · {{ $product->sku }}@endif</p>
    </div>
    <div class="mt-2 flex items-center justify-between gap-2">
        <div>
            <span class="font-bold">{{ fcfa($product->price) }}</span>
            @if($product->old_price && $product->old_price > $product->price)<span class="block text-xs text-slate-400 line-through">{{ fcfa($product->old_price) }}</span>@endif
        </div>
        @if($product->inStock())
            <form method="POST" action="{{ route('cart.add', $product) }}">@csrf<button class="btn-primary px-3! py-1.5!" title="Ajouter au panier" aria-label="Ajouter au panier">🛒 +</button></form>
        @else
            <span class="badge bg-red-100 text-red-700">Rupture</span>
        @endif
    </div>
</div>
