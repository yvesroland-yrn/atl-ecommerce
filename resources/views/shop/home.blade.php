@extends('layouts.shop')
@section('content')
<section class="bg-gradient-to-br from-slate-900 via-slate-800 to-amber-900 text-white">
    <div class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <p class="text-amber-400 font-semibold uppercase tracking-wider text-sm">Rentrée, lecture, cadeaux</p>
            <h1 class="text-4xl md:text-5xl font-extrabold mt-3 leading-tight">Vos livres préférés, livrés chez vous.</h1>
            <p class="mt-4 text-slate-300 text-lg">Manuels scolaires, romans africains, jeunesse et papeterie. Commandez en ligne et payez à la livraison ou en boutique.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('catalog') }}" class="btn-primary text-base px-6 py-3">Voir le catalogue</a>
                <a href="{{ route('pages.contact') }}" class="btn text-base px-6 py-3 border border-white/30 hover:bg-white/10">Nous contacter</a>
            </div>
        </div>
        <div class="hidden md:grid grid-cols-3 gap-4 rotate-2">
            @foreach($featured->take(3) as $p)<x-cover :product="$p" class="{{ $loop->index === 1 ? 'translate-y-8' : '' }}" />@endforeach
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-12">
    <h2 class="text-2xl font-bold mb-5">Nos rayons</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach($categories as $c)
            <a href="{{ route('catalog.category', $c) }}" class="card p-4 hover:border-amber-400 hover:shadow transition">
                <p class="font-semibold">{{ $c->name }}</p>
                <p class="text-xs text-slate-500">{{ $c->products_count }} article(s)</p>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-14">
    <div class="flex items-end justify-between mb-5"><h2 class="text-2xl font-bold">Coups de cœur</h2><a href="{{ route('catalog') }}" class="text-sm text-amber-700 hover:underline">Tout voir →</a></div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($featured as $p)<x-product-card :product="$p" />@endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-14">
    <h2 class="text-2xl font-bold mb-5">Meilleures ventes</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
        @foreach($bestSellers as $p)<x-product-card :product="$p" />@endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-14">
    <h2 class="text-2xl font-bold mb-5">Nouveautés</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($latest as $p)<x-product-card :product="$p" />@endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-14 grid sm:grid-cols-3 gap-4">
    <div class="card p-5"><p class="text-2xl">🚚</p><p class="font-semibold mt-2">Livraison à domicile</p><p class="text-sm text-slate-600">{{ fcfa(config('shop.shipping_fee')) }} partout à Abidjan.</p></div>
    <div class="card p-5"><p class="text-2xl">🏪</p><p class="font-semibold mt-2">Retrait gratuit</p><p class="text-sm text-slate-600">Commandez en ligne, récupérez en boutique.</p></div>
    <div class="card p-5"><p class="text-2xl">💵</p><p class="font-semibold mt-2">Paiement à la réception</p><p class="text-sm text-slate-600">Espèces ou Mobile Money à la livraison.</p></div>
</section>
@endsection
