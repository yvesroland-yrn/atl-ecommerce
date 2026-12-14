@extends('layouts.shop')
@section('title', $product->title)
@section('description', \Illuminate\Support\Str::limit($product->description, 150))
@section('content')
<div class="max-w-6xl mx-auto px-4 mt-6">
    <nav class="text-sm text-slate-500 mb-6"><a href="{{ route('catalog') }}" class="hover:underline">Catalogue</a>@if($product->category) › <a href="{{ route('catalog.category', $product->category) }}" class="hover:underline">{{ $product->category->name }}</a>@endif</nav>
    <div class="grid grid-cols-1 md:grid-cols-5 gap-10">
        <div class="md:col-span-2"><x-cover :product="$product" size="lg" /></div>
        <div class="md:col-span-3">
            <h1 class="text-3xl font-bold leading-tight">{{ $product->title }}</h1>
            @if($product->brand)<p class="text-lg text-slate-600 mt-1">{{ $product->brand }}@if($product->sku) · <span class="font-mono text-base">{{ $product->sku }}</span>@endif</p>@endif
            @php([$label, $class] = $product->availability())
            <span class="badge {{ $class }} mt-4">{{ $label }}</span>
            <div class="mt-4 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <span class="text-2xl sm:text-3xl font-bold tracking-tight whitespace-nowrap tabular-nums">{{ fcfa($product->price) }}</span>
                @if($product->old_price && $product->old_price > $product->price)<span class="text-base sm:text-lg text-slate-400 line-through whitespace-nowrap">{{ fcfa($product->old_price) }}</span>@endif
            </div>
            <div class="mt-2">
                @if($product->hasWholesalePrice())
                    @if(auth()->user()?->isWholesaler())
                        <p class="inline-flex items-center gap-2 rounded-xl bg-indigo-50 border border-indigo-100 px-3 py-2 text-sm text-indigo-800"><strong>Prix de gros : {{ fcfa($product->wholesale_price) }}</strong> à partir de {{ $product->wholesale_min_qty }} unité(s)</p>
                    @elseif(auth()->user()?->isPendingWholesaler())
                        <p class="text-sm text-slate-500">Votre compte grossiste est en cours de validation : les prix de gros s'afficheront ensuite.</p>
                    @else
                        <p class="text-sm text-slate-500">Revendeur ? <a href="{{ route('register', ['type' => 'grossiste']) }}" class="text-brand-700 font-semibold hover:underline">Créez un compte grossiste</a> pour voir nos prix de gros.</p>
                    @endif
                @endif
            </div>
            @if($product->inStock())
                @if(\App\Http\Controllers\AcAdvisorController::btu($product))
                    <a href="{{ route('ac.advisor') }}" class="mt-5 flex items-center gap-3 rounded-xl bg-brand-50 px-4 py-3 text-sm text-brand-800 hover:bg-brand-100">
                        <span class="text-xl">❄</span><span><b>Est-ce la bonne puissance pour votre pièce ?</b> Vérifiez en 30 secondes avec notre assistant.</span>
                    </a>
                @endif
                <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-6 flex gap-3" x-data="{ q: 1 }">
                    @csrf
                    <div class="flex items-center border border-slate-300 rounded-lg bg-white">
                        <button type="button" class="px-3 py-2" @click="q = Math.max(1, q - 1)">−</button>
                        <input name="quantity" type="number" min="1" max="{{ $product->stock }}" x-model.number="q" class="w-14 text-center outline-none">
                        <button type="button" class="px-3 py-2" @click="q = Math.min({{ $product->stock }}, q + 1)">+</button>
                    </div>
                    <button class="btn-primary text-base px-6">🛒 Ajouter au panier</button>
                </form>
            @else
                <p class="mt-6 text-red-600 font-medium">Cet article est momentanément indisponible. Demandez un devis : nous le commandons pour vous.</p>
            @endif
            <a href="{{ route('quotes.create', ['produit' => $product->slug]) }}" class="btn-light mt-3">📝 Demander un devis (quantité, installation)</a>
            @if($product->description)<div class="mt-8 text-slate-700 leading-relaxed whitespace-pre-line">{{ $product->description }}</div>@endif
            @if($product->specList())
                <h2 class="font-semibold mt-8 mb-2">Caractéristiques</h2>
                <table class="tbl card overflow-hidden"><tbody>
                    @foreach($product->specList() as [$k, $v])<tr><td class="text-slate-500 w-1/3">{{ $k }}</td><td class="font-medium">{{ $v }}</td></tr>@endforeach
                </tbody></table>
            @endif
            <dl class="mt-8 grid grid-cols-2 gap-3 text-sm card p-4">
                @if($product->warranty)<div><dt class="text-slate-500">Garantie</dt><dd class="font-medium">{{ $product->warranty }}</dd></div>@endif
                @if($product->category)<div><dt class="text-slate-500">Catégorie</dt><dd class="font-medium">{{ $product->category->name }}</dd></div>@endif
                <div><dt class="text-slate-500">Livraison</dt><dd class="font-medium">{{ fcfa(config('shop.shipping_fee')) }} ou retrait gratuit</dd></div>
            </dl>
        </div>
    </div>
    @if($related->isNotEmpty())
        <h2 class="text-2xl font-bold mt-16 mb-5">Dans la même catégorie</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">@foreach($related as $p)<x-product-card :product="$p" />@endforeach</div>
    @endif
</div>
@endsection
