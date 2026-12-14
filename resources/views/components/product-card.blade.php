@props(['product'])
<div class="group bg-white rounded-xl border border-slate-200/80 hover:border-slate-300 hover:shadow-[0_4px_16px_-4px_rgba(16,24,40,0.10)] transition p-2.5 flex flex-col h-full">
    <a href="{{ route('product.show', $product) }}" class="block relative">
        <x-cover :product="$product" class="rounded-lg!" />
        @unless($product->inStock())<span class="absolute top-3 right-3 badge bg-red-100 text-red-700">Rupture</span>@endunless
    </a>
    <div class="px-1.5 pt-3 flex-1">
        <a href="{{ route('product.show', $product) }}" class="font-medium text-slate-900 leading-snug line-clamp-2 min-h-[2.6em] hover:text-brand-700" title="{{ $product->title }}">{{ $product->title }}</a>
        <p class="text-xs text-slate-400 truncate mt-0.5">Réf : <span class="font-medium text-slate-500">{{ $product->sku ?? '—' }}</span>@if($product->brand) · {{ $product->brand }}@endif</p>
    </div>
    <div class="mx-1.5 mt-3 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
        <div class="leading-tight">
            <span class="font-semibold text-slate-900 tabular-nums">{{ fcfa($product->price) }}</span>
            @if($product->old_price && $product->old_price > $product->price)<span class="block text-[11px] text-slate-400 line-through">{{ fcfa($product->old_price) }}</span>@endif
            @if(auth()->user()?->isWholesaler() && $product->hasWholesalePrice())<span class="block text-[11px] font-semibold text-indigo-700">Gros : {{ fcfa($product->wholesale_price) }} (min. {{ $product->wholesale_min_qty }})</span>@endif
        </div>
        @if($product->inStock())
            <form method="POST" action="{{ route('cart.add', $product) }}">@csrf
                <button class="w-10 h-10 grid place-items-center rounded-lg bg-brand-700 text-white hover:bg-brand-800 transition-colors" title="Ajouter au panier" aria-label="Ajouter au panier">
                    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.6 12.2a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.1L21 8H6.2M12 9.5v4M10 11.5h4"/></svg>
                </button>
            </form>
        @else
            <a href="{{ route('quotes.create', ['produit' => $product->slug]) }}" class="w-10 h-10 grid place-items-center rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors" title="Demander un devis">
                <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h4"/></svg>
            </a>
        @endif
    </div>
</div>
