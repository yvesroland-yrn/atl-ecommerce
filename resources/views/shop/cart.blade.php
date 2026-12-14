@extends('layouts.shop')
@section('title', 'Panier')
@section('content')
<div class="max-w-5xl mx-auto px-4 mt-6">
    <h1 class="text-3xl font-bold mb-6">Mon panier</h1>
    @if($lines->isEmpty())
        <div class="card p-10 text-center">
            <p class="text-slate-500">Votre panier est vide.</p>
            <a href="{{ route('catalog') }}" class="btn-primary mt-4">Découvrir le catalogue</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <div class="lg:col-span-2 card divide-y divide-slate-100">
                @foreach($lines as $line)
                    <div class="p-4 flex flex-wrap sm:flex-nowrap gap-x-4 gap-y-3 items-center">
                        <a href="{{ route('product.show', $line->product) }}" class="w-16 shrink-0"><x-cover :product="$line->product" size="sm" /></a>
                        <div class="flex-1 min-w-[calc(100%-5rem)] sm:min-w-0">
                            <a href="{{ route('product.show', $line->product) }}" class="font-medium text-slate-900 hover:text-brand-700">{{ $line->product->title }}</a>
                            <p class="text-sm text-slate-500">{{ fcfa($line->unit_price) }}@if($line->wholesale) <span class="badge bg-indigo-100 text-indigo-700">Prix de gros</span>@endif · {{ $line->product->stock }} en stock</p>
                            @if(auth()->user()?->isWholesaler() && $line->product->hasWholesalePrice() && ! $line->wholesale)<p class="text-xs text-indigo-700">Prix de gros {{ fcfa($line->product->wholesale_price) }} à partir de {{ $line->product->wholesale_min_qty }} unités</p>@endif
                        </div>
                        <form method="POST" action="{{ route('cart.update', $line->product) }}" class="flex items-center gap-1 ml-20 sm:ml-0">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" min="0" max="{{ $line->product->stock }}" value="{{ $line->quantity }}" class="input w-16! text-center" onchange="this.form.submit()" aria-label="Quantité">
                        </form>
                        <p class="flex-1 sm:flex-none sm:w-32 text-right font-semibold whitespace-nowrap tabular-nums">{{ fcfa($line->total) }}</p>
                        <form method="POST" action="{{ route('cart.remove', $line->product) }}">@csrf @method('DELETE')<button class="text-slate-400 hover:text-red-600 px-2" aria-label="Retirer">✕</button></form>
                    </div>
                @endforeach
            </div>
            <div class="card p-5 space-y-3">
                <div class="flex justify-between"><span>Sous-total</span><span class="font-semibold">{{ fcfa($subtotal) }}</span></div>
                <p class="text-xs text-slate-500">Frais de livraison calculés à l'étape suivante ({{ fcfa(config('shop.shipping_fee')) }} ou gratuit en retrait boutique).</p>
                <a href="{{ route('checkout') }}" class="btn-primary w-full py-3 text-base">Passer la commande</a>
                <a href="{{ route('catalog') }}" class="btn-light w-full">Continuer mes achats</a>
            </div>
        </div>
    @endif
</div>
@endsection
