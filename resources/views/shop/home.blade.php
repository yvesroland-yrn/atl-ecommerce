@extends('layouts.shop')
@section('content')
<section class="bg-gradient-to-br from-slate-900 via-slate-800 to-sky-900 text-white">
    <div class="max-w-7xl mx-auto px-4 py-14 md:py-20 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <p class="text-amber-400 font-semibold text-sm">{{ config('shop.tagline') }}</p>
            <h1 class="text-4xl md:text-5xl font-extrabold mt-3 leading-tight">Le bon matériel, et l'équipe pour réaliser votre projet.</h1>
            <p class="mt-4 text-slate-300 text-lg">Achetez votre matériel en ligne, ou confiez-nous votre projet : étude, fourniture, installation et suivi.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('catalog') }}" class="btn-primary text-base px-6 py-3">Voir le matériel</a>
                <a href="{{ route('quotes.create') }}" class="btn text-base px-6 py-3 border border-white/30 hover:bg-white/10">Demander un devis</a>
            </div>
        </div>
        <div class="hidden md:grid grid-cols-2 gap-4">
            @foreach($featured->take(4) as $p)<x-cover :product="$p" class="{{ $loop->odd ? '' : 'translate-y-6' }}" />@endforeach
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-12">
    <h2 class="text-2xl font-bold mb-5">Nos catégories de matériel</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach($categories as $c)
            <a href="{{ route('catalog.category', $c) }}" class="card p-4 hover:border-amber-400 hover:shadow transition">
                <p class="font-semibold">{{ $c->name }}</p>
                <p class="text-xs text-slate-500">{{ $c->products_count }} produit(s)</p>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-14">
    <div class="flex items-end justify-between mb-5"><h2 class="text-2xl font-bold">Produits phares</h2><a href="{{ route('catalog') }}" class="text-sm text-amber-700 hover:underline">Tout le matériel →</a></div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($featured as $p)<x-product-card :product="$p" />@endforeach
    </div>
</section>

@if($projects->isNotEmpty())
<section class="bg-slate-900 text-white mt-16 py-14">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-6">
            <div><h2 class="text-2xl font-bold">Nos dernières réalisations</h2><p class="text-slate-400 text-sm">Des projets livrés clés en main pour nos clients.</p></div>
            <a href="{{ route('projects.index') }}" class="text-sm text-amber-400 hover:underline">Toutes les réalisations →</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 text-slate-800">
            @foreach($projects as $project)<x-project-card :project="$project" />@endforeach
        </div>
    </div>
</section>
@endif

<section class="max-w-7xl mx-auto px-4 mt-14">
    <h2 class="text-2xl font-bold mb-5">Meilleures ventes</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
        @foreach($bestSellers as $p)<x-product-card :product="$p" />@endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-14 grid sm:grid-cols-4 gap-4">
    <div class="card p-5"><p class="font-semibold">1. Étude</p><p class="text-sm text-slate-600 mt-1">Visite, analyse de vos besoins et conseil sur le bon matériel.</p></div>
    <div class="card p-5"><p class="font-semibold">2. Devis</p><p class="text-sm text-slate-600 mt-1">Un devis détaillé sous 48 h, sans engagement.</p></div>
    <div class="card p-5"><p class="font-semibold">3. Fourniture et installation</p><p class="text-sm text-slate-600 mt-1">Matériel garanti, posé par nos techniciens.</p></div>
    <div class="card p-5"><p class="font-semibold">4. Suivi</p><p class="text-sm text-slate-600 mt-1">Maintenance et service après-vente.</p></div>
</section>

<section class="max-w-7xl mx-auto px-4 mt-10">
    <div class="rounded-2xl bg-amber-500 text-slate-900 p-8 md:p-10 flex flex-col md:flex-row md:items-center gap-6 justify-between">
        <div><h2 class="text-2xl font-extrabold">Vous avez un projet ?</h2><p class="mt-1">Décrivez-le en quelques lignes : nous vous rappelons avec une proposition chiffrée.</p></div>
        <a href="{{ route('quotes.create') }}" class="btn-dark text-base px-6 py-3">Demander un devis gratuit</a>
    </div>
</section>
@endsection
