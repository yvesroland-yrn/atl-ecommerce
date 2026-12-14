<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif{{ config('shop.name') }} · {{ config('shop.tagline') }}</title>
    <meta name="description" content="@yield('description', config('shop.name').' : vente de matériel et réalisation de projets. Commandez en ligne ou demandez un devis.')">
    @include('partials.assets')
</head>
<body class="bg-page text-slate-800 min-h-screen flex flex-col" x-data="{ menu: false, cats: false, top: false }" @scroll.window="top = window.scrollY > 600">
@php($cartCount = app(\App\Services\Cart::class)->count())
@php($navCategories = \App\Models\Category::orderBy('position')->get())
<header class="bg-white/95 backdrop-blur border-b border-slate-200/80 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-3">
        <button class="md:hidden icon-btn" @click="menu = !menu" aria-label="Menu">
            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ config('shop.name') }} : accueil"><x-logo class="h-10 sm:h-11 w-auto" /></a>
        <div class="flex-1 hidden md:flex items-center max-w-3xl mx-auto h-11 rounded-lg border border-slate-300 bg-white hover:border-slate-400 focus-within:border-brand-600 focus-within:ring-4 focus-within:ring-brand-600/10 transition-colors">
            <div class="relative" @click.outside="cats = false">
                <button type="button" @click="cats = !cats" class="flex items-center gap-2 pl-4 pr-3 py-2.5 text-sm font-semibold text-slate-800 whitespace-nowrap">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 text-brand-600" fill="currentColor"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="8" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/><rect x="13" y="13" width="8" height="8" rx="1.5"/></svg>
                    Toutes les catégories <span class="text-slate-400 text-xs">▾</span>
                </button>
                <div x-show="cats" x-cloak x-transition class="absolute left-0 mt-2 w-72 bg-white rounded-xl shadow-lg border border-slate-100 p-2 z-40">
                    @foreach($navCategories as $c)
                        <a href="{{ route('catalog.category', $c) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-50 text-sm">
                            <span class="w-8 h-8 grid place-items-center rounded-md bg-brand-50 text-brand-700"><x-cat-icon :slug="$c->slug" class="w-4 h-4" /></span>{{ $c->name }}
                        </a>
                    @endforeach
                    <a href="{{ route('catalog') }}" class="block px-3 py-2 mt-1 border-t border-slate-100 text-sm font-semibold text-brand-700">Tout le matériel →</a>
                </div>
            </div>
            <span class="w-px h-6 bg-slate-200"></span>
            <form action="{{ route('catalog') }}" class="flex-1 flex items-center">
                <svg viewBox="0 0 24 24" class="w-4 h-4 ml-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input name="q" value="{{ request('q') }}" class="flex-1 bg-transparent px-2 py-2.5 text-sm focus:outline-none" placeholder="Rechercher un produit, une marque, une référence…" aria-label="Rechercher">
                <button class="mr-1.5 w-8 h-8 grid place-items-center rounded-md bg-brand-700 text-white hover:bg-brand-800 transition-colors" aria-label="Lancer la recherche">→</button>
            </form>
        </div>
        <nav class="flex items-center gap-2 ml-auto text-sm">
            <a href="{{ route('cart.index') }}" class="icon-btn relative" title="Panier" aria-label="Panier">
                <svg viewBox="0 0 24 24" class="w-5 h-5" fill="currentColor"><path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM2 2h3.3l.9 4H21l-2.7 9.4a2 2 0 0 1-1.9 1.5H8.2a2 2 0 0 1-2-1.6L3.7 4H2z"/></svg>
                @if($cartCount)<span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 grid place-items-center rounded-full bg-amber-400 text-slate-900 text-[11px] font-bold">{{ $cartCount }}</span>@endif
            </a>
            <a href="{{ route('ac.advisor') }}" class="hidden lg:inline-flex items-center gap-1.5 rounded-lg h-10 px-4 font-semibold whitespace-nowrap {{ request()->routeIs('ac.advisor') ? 'bg-brand-700 text-white' : 'bg-brand-50 text-brand-700 hover:bg-brand-100' }}"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M4.9 4.9l14.2 14.2M2 12h20M4.9 19.1 19.1 4.9"/></svg> Quel climatiseur ?</a>
            <a href="{{ route('quotes.create') }}" class="icon-btn hidden sm:grid" title="Demander un devis" aria-label="Demander un devis">
                <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h4"/></svg>
            </a>
            @auth
                @if(auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}" class="btn-light hidden sm:inline-flex">Admin</a>@endif
                <a href="{{ route('account.orders') }}" class="btn-primary px-3! sm:px-5!" title="Mon compte" aria-label="Mon compte"><svg viewBox="0 0 24 24" class="w-5 h-5 sm:hidden" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span class="hidden sm:inline">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span></a>
            @else
                <a href="{{ route('login') }}" class="btn-primary px-3! sm:px-5!" aria-label="Se connecter"><svg viewBox="0 0 24 24" class="w-5 h-5 sm:hidden" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span class="hidden sm:inline">Se connecter</span></a>
            @endauth
        </nav>
    </div>
    <nav class="border-t border-slate-100" :class="menu ? 'block' : 'hidden md:block'">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row md:items-center gap-1 md:gap-1 py-2 text-sm font-medium overflow-x-auto no-scrollbar">
            <form action="{{ route('catalog') }}" class="md:hidden flex my-2"><input name="q" class="input rounded-r-none" placeholder="Rechercher…"><button class="btn-dark rounded-l-none">OK</button></form>
            <a href="{{ route('catalog') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('catalog') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600' }}">Tout le matériel</a>
            @foreach($navCategories as $c)
                <a href="{{ route('catalog.category', $c) }}" class="px-3 py-1.5 rounded-md whitespace-nowrap hover:bg-slate-100 hover:text-slate-900 {{ request()->route('category')?->id === $c->id ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600' }}">{{ $c->name }}</a>
            @endforeach
            <span class="hidden md:block flex-1"></span>
            <a href="{{ route('ac.advisor') }}" class="lg:hidden px-3 py-1.5 rounded-md whitespace-nowrap font-semibold bg-brand-50 text-brand-700">Quel climatiseur ?</a>
            <a href="{{ route('projects.index') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('projects.*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600' }}">Réalisations</a>
            <a href="{{ route('quotes.create') }}" class="px-3 py-1.5 rounded-md whitespace-nowrap bg-amber-400 text-slate-900 font-semibold hover:bg-amber-300">Demander un devis</a>
        </div>
    </nav>
</header>

<main class="flex-1">
    <div class="max-w-7xl mx-auto px-4 pt-4">
        @include('partials.flash')
        @if(auth()->user()?->isPendingWholesaler())
            <div class="mb-3 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-900">Votre compte grossiste ({{ auth()->user()->company }}) est en attente de validation. Vous verrez nos prix de gros dès qu'il sera validé.</div>
        @elseif(auth()->user()?->isWholesaler())
            <div class="mb-3 rounded-xl bg-indigo-50 border border-indigo-100 px-4 py-2.5 text-sm text-indigo-900">Espace grossiste · {{ auth()->user()->company }} : les prix de gros s'appliquent automatiquement à partir des quantités minimum.</div>
        @endif
    </div>
    @yield('content')
</main>

<footer class="bg-brand-950 text-slate-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 py-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-10 text-sm">
        <div>
            <a href="{{ route('home') }}" aria-label="{{ config('shop.name') }} : accueil"><x-logo tone="white" class="h-12 w-auto" /></a>
            <p class="mt-4 text-slate-400">Vente de matériel et réalisation de projets clés en main : étude, fourniture, installation et suivi.</p>
            @if(config('shop.whatsapp'))
            <a href="https://wa.me/{{ config('shop.whatsapp') }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 hover:bg-white/20 px-4 py-2 text-white">
                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.3.5-.4.4c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.2z"/></svg>
                Écrire sur WhatsApp
            </a>
            @endif
        </div>
        <div>
            <p class="font-semibold text-white uppercase tracking-[0.14em] text-xs mb-4">{{ config('shop.name') }}</p>
            <ul class="space-y-2.5">
                <li><a class="hover:text-white" href="{{ route('pages.about') }}">À propos</a></li>
                <li><a class="hover:text-white" href="{{ route('projects.index') }}">Nos réalisations</a></li>
                <li><a class="hover:text-white" href="{{ route('quotes.create') }}">Demander un devis</a></li>
                <li><a class="hover:text-white" href="{{ route('pages.contact') }}">Contact</a></li>
            </ul>
        </div>
        <div>
            <p class="font-semibold text-white uppercase tracking-[0.14em] text-xs mb-4">Informations</p>
            <ul class="space-y-2.5">
                <li><a class="hover:text-white" href="{{ route('pages.terms') }}">Conditions de vente</a></li>
                <li><a class="hover:text-white" href="{{ route('catalog') }}">Tout le matériel</a></li>
                <li><a class="hover:text-white" href="{{ route('account.orders') }}">Suivre ma commande</a></li>
                <li><a class="hover:text-white" href="{{ route('register', ['type' => 'grossiste']) }}">Devenir revendeur (compte grossiste)</a></li>
            </ul>
        </div>
        <div>
            <p class="font-semibold text-white uppercase tracking-[0.14em] text-xs mb-4">Nous trouver</p>
            <ul class="space-y-2.5 text-slate-400">
                <li>{{ config('shop.address') }}</li>
                <li>{{ config('shop.phone') }}</li>
                <li>{{ config('shop.email') }}</li>
                <li>{{ config('shop.hours') }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <p>© {{ date('Y') }} {{ config('shop.name') }}. Tous droits réservés.</p>
            <a href="https://wa.me/2250715085142" target="_blank" rel="noopener" class="flex items-center gap-2 hover:text-white" title="Contacter Codyng sur WhatsApp (07 15 08 51 42)">
                <span class="text-sm">Développé par</span>
                <span class="bg-white rounded-lg px-2 py-1"><img src="{{ asset('images/codyng.webp') }}" alt="Codyng – Web développeur" class="h-14 w-auto"></span>
            </a>
        </div>
    </div>
</footer>
<canvas id="snow" class="fixed inset-0 w-full h-full pointer-events-none z-50" aria-hidden="true" hidden></canvas>
<button id="snow-toggle" type="button" aria-pressed="true" class="fixed bottom-4 left-4 z-40 inline-flex items-center gap-1.5 h-10 rounded-lg bg-white border border-slate-200 shadow-sm px-3 text-sm font-medium text-brand-700 hover:bg-brand-50" title="Neige">
    <span aria-hidden="true">❄</span><span data-label class="hidden sm:inline">Arrêter la neige</span>
</button>
<button x-show="top" x-cloak x-transition @click="window.scrollTo({ top: 0, behavior: 'smooth' })" class="fixed bottom-5 right-5 z-40 w-11 h-11 grid place-items-center rounded-xl bg-amber-400 text-slate-900 shadow-lg hover:bg-amber-300" aria-label="Revenir en haut">
    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 15 6-6 6 6"/></svg>
</button>
</body>
</html>
