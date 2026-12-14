@extends('layouts.shop')
@section('content')
@php
    $slides = [
        ['eyebrow' => 'Climatisation', 'title' => 'Restez au frais', 'accent' => 'avec ATL Electronics', 'text' => 'Climatiseurs split et Inverter, livrés et installés par nos techniciens, avec garantie 24 mois.', 'cta' => 'Voir les climatiseurs', 'url' => route('catalog.category', 'climatisation'), 'from' => '#0b0542', 'to' => '#1800a6', 'slug' => 'climatisation', 'product' => 'climatiseur-split-15-cv-inverter'],
        ['eyebrow' => 'TV & électroménager', 'title' => 'Équipez votre maison,', 'accent' => 'au meilleur prix', 'text' => 'Téléviseurs, réfrigérateurs, congélateurs et machines à laver, livrés à Abidjan ou à retirer gratuitement.', 'cta' => 'Voir le catalogue', 'url' => route('catalog'), 'from' => '#13086b', 'to' => '#3517c9', 'slug' => 'tv-audio'],
        ['eyebrow' => 'Nos réalisations', 'title' => 'Des projets', 'accent' => 'livrés clés en main', 'text' => 'Climatisation de bureaux, centrales solaires, équipement d’hôtels : découvrez ce que nous avons réalisé.', 'cta' => 'Voir nos réalisations', 'url' => route('projects.index'), 'from' => '#0f172a', 'to' => '#15038a', 'slug' => 'energie-solaire'],
    ];
@endphp

@php
    // Photo de chaque diapositive : un produit (ou un projet) réel du catalogue.
    $slidePhoto = function (array $s) {
        if ($s['slug'] === 'energie-solaire') {
            return \App\Models\Project::published()->latest('completed_on')->get()->first(fn ($p) => $p->imageSrc())?->imageSrc();
        }
        // Photo choisie pour le bandeau (sans marque concurrente visible), sinon le premier produit de la catégorie.
        if (! empty($s['product']) && ($p = \App\Models\Product::where('slug', $s['product'])->first()) && $p->imageSrc()) {
            return $p->imageSrc();
        }
        $cat = \App\Models\Category::where('slug', $s['slug'])->first();

        return $cat?->products()->published()->orderByDesc('is_featured')->get()->first(fn ($p) => $p->imageSrc())?->imageSrc();
    };
@endphp
<section class="max-w-7xl mx-auto px-4 pt-4" x-data="{ i: 0, n: {{ count($slides) }}, t: null, go(k) { this.i = (k + this.n) % this.n }, start() { this.t = setInterval(() => this.go(this.i + 1), 7000) } }" x-init="start()" @mouseenter="clearInterval(t)" @mouseleave="start()">
    <div class="relative overflow-hidden rounded-xl bg-brand-800 h-[31rem] sm:h-[26rem] md:h-[22rem]">
        @foreach($slides as $k => $s)
            @php $photo = $slidePhoto($s); @endphp
            <div x-show="i === {{ $k }}" x-transition:enter="transition-opacity duration-500" x-transition:enter-start="opacity-0" @if($k) x-cloak @endif class="absolute inset-0 grid md:grid-cols-[1.15fr_1fr]" style="background-color: {{ $s['from'] }}">
                <div class="relative z-10 flex flex-col justify-center px-6 sm:px-12 pt-7 pb-20 md:py-8 order-2 md:order-1">
                    <p class="eyebrow text-amber-300">{{ $s['eyebrow'] }}</p>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[2.75rem] font-bold tracking-tight text-white leading-[1.1]">{{ $s['title'] }} <span class="text-amber-300">{{ $s['accent'] }}</span></h1>
                    <p class="mt-4 text-[15px] leading-relaxed text-white/75 max-w-lg">{{ $s['text'] }}</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ $s['url'] }}" class="btn-accent h-11! px-5!">{{ $s['cta'] }}</a>
                        <a href="{{ route('quotes.create') }}" class="btn hidden sm:inline-flex h-11! px-5! text-white border border-white/25 hover:bg-white/10">Demander un devis</a>
                    </div>
                </div>
                <div class="relative order-1 md:order-2 h-32 md:h-auto">
                    @if($photo)<img src="{{ $photo }}" alt="" class="absolute inset-0 w-full h-full object-cover" @if($k) loading="lazy" @endif>@endif
                </div>
            </div>
        @endforeach
        <div class="absolute z-20 bottom-5 left-6 sm:left-12 flex items-center gap-3">
            <div class="flex gap-1.5">
                @foreach($slides as $k => $s)<button type="button" @click="go({{ $k }})" class="h-1.5 rounded-full bg-white transition-all duration-300" :class="i === {{ $k }} ? 'w-8' : 'w-3 opacity-40 hover:opacity-70'" aria-label="Diapositive {{ $k + 1 }}"></button>@endforeach
            </div>
        </div>
        <div class="absolute z-20 bottom-4 right-4 flex gap-2">
            <button type="button" @click="go(i - 1)" class="w-9 h-9 grid place-items-center rounded-lg bg-white text-slate-800 hover:bg-slate-100 transition-colors" aria-label="Diapositive précédente"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
            <button type="button" @click="go(i + 1)" class="w-9 h-9 grid place-items-center rounded-lg bg-white text-slate-800 hover:bg-slate-100 transition-colors" aria-label="Diapositive suivante"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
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
<section class="max-w-7xl mx-auto px-4 mt-4">
    <div class="flex overflow-x-auto no-scrollbar rounded-xl border border-slate-200/80 bg-white divide-x divide-slate-200/80">
        @foreach($tiles as [$t, $sub, $url, $icon])
            <a href="{{ $url }}" class="flex-1 min-w-52 flex items-center gap-3 px-4 py-4 hover:bg-slate-50 transition-colors">
                <span class="w-10 h-10 shrink-0 grid place-items-center rounded-lg bg-brand-50 text-brand-700"><svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg></span>
                <span class="leading-tight min-w-0"><span class="block text-sm font-semibold text-slate-900 truncate">{{ $t }}</span><span class="block text-xs text-slate-500 truncate">{{ $sub }}</span></span>
            </a>
        @endforeach
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 mt-12">
<div class="space-y-14">

    <section>
        <x-section-head title="Nos catégories" :count="$categories->count().' catégories'" :link="route('catalog')" link-label="Tout le matériel" />
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
            @foreach($categories as $c)
                <a href="{{ route('catalog.category', $c) }}" class="group bg-white rounded-xl p-4 text-center border border-slate-200/80 hover:border-brand-300 transition-colors">
                    <span class="mx-auto w-14 h-14 grid place-items-center rounded-lg bg-brand-50 text-brand-700 group-hover:bg-brand-700 group-hover:text-white transition-colors"><x-cat-icon :slug="$c->slug" class="w-7 h-7" /></span>
                    <span class="block mt-3 text-sm font-medium leading-tight text-slate-900">{{ $c->name }}</span>
                    <span class="block mt-0.5 text-xs text-slate-500 tabular-nums">{{ $c->products_count }} produit(s)</span>
                </a>
            @endforeach
        </div>
    </section>

    <section>
        <a href="{{ route('ac.advisor') }}" class="group grid sm:grid-cols-[auto_1fr_auto] items-center gap-5 rounded-xl bg-brand-800 text-white px-6 py-6 sm:px-8 hover:bg-brand-900 transition-colors">
            <span class="w-12 h-12 grid place-items-center rounded-lg bg-white/10 text-amber-300">
                <svg viewBox="0 0 24 24" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 2v20M4.9 4.9l14.2 14.2M2 12h20M4.9 19.1 19.1 4.9"/></svg>
            </span>
            <span>
                <span class="eyebrow text-amber-300 block">Assistant climatisation · gratuit</span>
                <span class="block mt-1 text-xl sm:text-2xl font-semibold tracking-tight">Quelle puissance pour votre pièce ? Réponse en 30 secondes.</span>
                <span class="block text-sm text-white/70 mt-1">Surface, soleil, nombre de personnes : on calcule les BTU et on vous propose le bon climatiseur ATL.</span>
            </span>
            <span class="btn-accent justify-self-start sm:justify-self-auto">Calculer maintenant <svg viewBox="0 0 24 24" class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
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
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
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

    <section class="rounded-xl border border-slate-200 bg-white p-8 md:p-10 grid md:grid-cols-[1fr_auto] items-center gap-6">
        <div>
            <p class="eyebrow text-brand-700">Projets clés en main</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Vous avez un projet ?</h2>
            <p class="mt-1.5 text-slate-600 max-w-2xl">Étude, devis sous 48 h, fourniture, installation et suivi : décrivez votre besoin en quelques lignes.</p>
        </div>
        <a href="{{ route('quotes.create') }}" class="btn-primary h-12! px-6!">Demander un devis gratuit</a>
    </section>
</div>
</div>
@endsection
