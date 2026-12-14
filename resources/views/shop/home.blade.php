@extends('layouts.shop')
@section('content')
@php
    $slides = [
        ['eyebrow' => 'Climatisation', 'title' => 'Restez au frais', 'accent' => 'avec ATL Electronics', 'text' => 'Climatiseurs split et Inverter, livrés et installés par nos techniciens, avec garantie 24 mois.', 'cta' => 'Voir les climatiseurs', 'url' => route('catalog.category', 'climatisation'), 'from' => '#0b0542', 'to' => '#1800a6', 'slug' => 'climatisation'],
        ['eyebrow' => 'TV & électroménager', 'title' => 'Équipez votre maison,', 'accent' => 'au meilleur prix', 'text' => 'Téléviseurs, réfrigérateurs, congélateurs et machines à laver, livrés à Abidjan ou à retirer gratuitement.', 'cta' => 'Voir le catalogue', 'url' => route('catalog'), 'from' => '#13086b', 'to' => '#3517c9', 'slug' => 'tv-audio'],
        ['eyebrow' => 'Nos réalisations', 'title' => 'Des projets', 'accent' => 'livrés clés en main', 'text' => 'Climatisation de bureaux, centrales solaires, équipement d’hôtels : découvrez ce que nous avons réalisé.', 'cta' => 'Voir nos réalisations', 'url' => route('projects.index'), 'from' => '#0f172a', 'to' => '#15038a', 'slug' => 'energie-solaire'],
    ];
@endphp

<section class="max-w-7xl mx-auto px-4 pt-2" x-data="{ i: 0, n: {{ count($slides) }}, t: null, go(k) { this.i = (k + this.n) % this.n }, start() { this.t = setInterval(() => this.go(this.i + 1), 6000) } }" x-init="start()" @mouseenter="clearInterval(t)" @mouseleave="start()">
    <div class="relative overflow-hidden rounded-3xl shadow-sm h-64 sm:h-72 md:h-80">
        @foreach($slides as $k => $s)
            <div x-show="i === {{ $k }}" x-transition.opacity.duration.500ms @if($k) x-cloak @endif class="absolute inset-0" style="background: linear-gradient(120deg, {{ $s['from'] }}, {{ $s['to'] }})">
                <svg class="absolute inset-0 w-full h-full opacity-10" aria-hidden="true"><defs><pattern id="g{{ $k }}" width="48" height="48" patternUnits="userSpaceOnUse"><path d="M48 0H0v48" fill="none" stroke="#fff" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(#g{{ $k }})"/></svg>
                <x-cat-icon :slug="$s['slug']" class="hidden md:block absolute right-16 top-1/2 -translate-y-1/2 w-64 h-64 text-white/15" />
                <div class="relative h-full flex flex-col justify-center px-8 sm:px-16 max-w-3xl">
                    <p class="text-amber-300 text-xs font-bold uppercase tracking-[0.2em]">{{ $s['eyebrow'] }}</p>
                    <h1 class="mt-2 text-3xl sm:text-4xl md:text-5xl font-extrabold text-white leading-tight">{{ $s['title'] }} <span class="text-amber-300">{{ $s['accent'] }}</span></h1>
                    <p class="mt-3 text-slate-200 max-w-xl">{{ $s['text'] }}</p>
                    <div class="mt-6"><a href="{{ $s['url'] }}" class="btn-accent px-6! py-3!">{{ $s['cta'] }} →</a></div>
                </div>
            </div>
        @endforeach
        <button type="button" @click="go(i - 1)" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 grid place-items-center rounded-full bg-white/80 hover:bg-white text-slate-800 text-xl shadow" aria-label="Diapositive précédente">‹</button>
        <button type="button" @click="go(i + 1)" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 grid place-items-center rounded-full bg-white/80 hover:bg-white text-slate-800 text-xl shadow" aria-label="Diapositive suivante">›</button>
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-1.5">
            @foreach($slides as $k => $s)<button type="button" @click="go({{ $k }})" class="h-2 rounded-full bg-white transition-all" :class="i === {{ $k }} ? 'w-6' : 'w-2 opacity-50'" aria-label="Diapositive {{ $k + 1 }}"></button>@endforeach
        </div>
    </div>
</section>

@php
    $tiles = [
        ['Quel climatiseur ?', 'Calcul gratuit en 30 s', route('ac.advisor'), '<path d="M12 2v20M4.9 4.9l14.2 14.2M2 12h20M4.9 19.1 19.1 4.9"/>'],
        ['Demander un devis', 'Réponse sous 48 h', route('quotes.create'), '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h4"/>'],
        ['Nos réalisations', 'Projets livrés', route('projects.index'), '<path d="M3 21h18M5 21V10l7-5 7 5v11"/><path d="M10 21v-6h4v6"/>'],
        ['Livraison', fcfa(config('shop.shipping_fee')).' à Abidjan', route('pages.terms'), '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>'],
        ['Paiement', 'À la livraison', route('pages.terms'), '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18M7 15h3"/>'],
        ['Matériel garanti', 'Installation par nos techniciens', route('pages.about'), '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/>'],
    ];
@endphp
<section class="max-w-7xl mx-auto px-4 mt-5">
    <div class="flex gap-3 overflow-x-auto no-scrollbar pb-1">
        @foreach($tiles as [$t, $sub, $url, $icon])
            <a href="{{ $url }}" class="flex-1 min-w-52 flex items-center gap-3 bg-white rounded-2xl px-4 py-3.5 shadow-sm border border-slate-100 hover:border-brand-200 hover:shadow transition">
                <span class="w-10 h-10 shrink-0 grid place-items-center rounded-full bg-brand-700 text-white"><svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg></span>
                <span class="leading-tight min-w-0"><span class="block font-bold text-slate-900 truncate">{{ $t }}</span><span class="block text-xs text-slate-500 truncate">{{ $sub }}</span></span>
            </a>
        @endforeach
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 mt-6">
<div class="panel space-y-12">

    <section>
        <x-section-head title="Nos catégories" :count="$categories->count().' catégories'" :link="route('catalog')" link-label="Tout le matériel" />
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
            @foreach($categories as $c)
                <a href="{{ route('catalog.category', $c) }}" class="group bg-white rounded-2xl p-4 text-center border border-slate-100 shadow-sm hover:border-brand-200 hover:shadow transition">
                    <span class="mx-auto w-14 h-14 grid place-items-center rounded-full bg-brand-50 text-brand-700 group-hover:bg-brand-800 group-hover:text-white transition"><x-cat-icon :slug="$c->slug" class="w-7 h-7" /></span>
                    <span class="block mt-2 text-sm font-semibold leading-tight">{{ $c->name }}</span>
                    <span class="block text-xs text-slate-400">{{ $c->products_count }} produit(s)</span>
                </a>
            @endforeach
        </div>
    </section>

    <section>
        <a href="{{ route('ac.advisor') }}" class="group relative overflow-hidden flex flex-col sm:flex-row sm:items-center gap-4 rounded-3xl bg-linear-to-r from-brand-950 to-brand-700 text-white px-6 py-6 sm:px-8">
            <span class="absolute -right-8 -top-8 w-40 h-40 rounded-full bg-white/5"></span>
            <span class="w-14 h-14 shrink-0 grid place-items-center rounded-2xl bg-amber-400 text-brand-950 text-3xl">❄</span>
            <span class="flex-1">
                <span class="block text-xs font-bold uppercase tracking-wide text-amber-300">Assistant climatisation gratuit</span>
                <span class="block text-xl sm:text-2xl font-extrabold">Quelle puissance pour votre pièce ? Réponse en 30 secondes.</span>
                <span class="block text-sm text-white/75 mt-1">Surface, soleil, nombre de personnes : on calcule les BTU et on vous propose le bon climatiseur ATL.</span>
            </span>
            <span class="btn-accent shrink-0 group-hover:scale-105 transition">Calculer maintenant</span>
        </a>
    </section>

    <section x-data>
        <x-section-head title="Produits phares" :count="$featured->count().' produit(s)'" :link="route('catalog')" scroller="featured" />
        <div x-ref="featured" class="flex gap-4 overflow-x-auto no-scrollbar snap-x scroll-smooth pb-2">
            @foreach($featured as $p)<div class="snap-start shrink-0 w-[46%] sm:w-[31%] lg:w-[23.5%] xl:w-[19%]"><x-product-card :product="$p" /></div>@endforeach
        </div>
    </section>

    @foreach($categories->where('products_count', '>', 0)->take(3) as $c)
        @php($items = $c->products()->published()->latest()->limit(10)->get())
        <section x-data>
            <x-section-head :title="$c->name" :count="$c->products_count.' disponible(s)'" :link="route('catalog.category', $c)" scroller="cat{{ $c->id }}" />
            <div x-ref="cat{{ $c->id }}" class="flex gap-4 overflow-x-auto no-scrollbar snap-x scroll-smooth pb-2">
                @foreach($items as $p)<div class="snap-start shrink-0 w-[46%] sm:w-[31%] lg:w-[23.5%] xl:w-[19%]"><x-product-card :product="$p" /></div>@endforeach
            </div>
        </section>
    @endforeach

    @if($projects->isNotEmpty())
    <section>
        <x-section-head title="Nos dernières réalisations" :count="$projects->count().' projets récents'" :link="route('projects.index')" link-label="Toutes les réalisations" />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($projects as $project)<x-project-card :project="$project" />@endforeach
        </div>
    </section>
    @endif

    <section x-data>
        <x-section-head title="Meilleures ventes" scroller="best" />
        <div x-ref="best" class="flex gap-4 overflow-x-auto no-scrollbar snap-x scroll-smooth pb-2">
            @foreach($bestSellers as $p)<div class="snap-start shrink-0 w-[46%] sm:w-[31%] lg:w-[23.5%] xl:w-[19%]"><x-product-card :product="$p" /></div>@endforeach
        </div>
    </section>

    <section class="rounded-3xl bg-gradient-to-r from-brand-700 to-brand-500 text-white p-8 md:p-10 flex flex-col md:flex-row md:items-center gap-6 justify-between">
        <div>
            <h2 class="text-2xl font-extrabold">Vous avez un projet ?</h2>
            <p class="mt-1 text-brand-50">Étude, devis sous 48 h, fourniture, installation et suivi : décrivez votre besoin en quelques lignes.</p>
        </div>
        <a href="{{ route('quotes.create') }}" class="btn-accent text-base px-6! py-3! shrink-0">Demander un devis gratuit</a>
    </section>
</div>
</div>
@endsection
