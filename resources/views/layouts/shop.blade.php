<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif{{ config('shop.name') }} · {{ config('shop.tagline') }}</title>
    <meta name="description" content="@yield('description', config('shop.name').' : vente de matériel et réalisation de projets. Commandez en ligne ou demandez un devis.')">
    @include('partials.assets')
</head>
<body class="bg-stone-50 text-slate-800 min-h-screen flex flex-col" x-data="{ menu: false }">
@php($cartCount = app(\App\Services\Cart::class)->count())
<div class="bg-slate-900 text-slate-300 text-xs">
    <div class="max-w-7xl mx-auto px-4 py-2 flex justify-between gap-4">
        <span>📞 {{ config('shop.phone') }} · {{ config('shop.hours') }}</span>
        <span class="hidden sm:inline">🚚 Livraison à Abidjan : {{ fcfa(config('shop.shipping_fee')) }} · Retrait gratuit · Devis sous 48 h</span>
    </div>
</div>
<header class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">
        <button class="md:hidden text-2xl" @click="menu = !menu" aria-label="Menu">☰</button>
        <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
            <span class="w-10 h-10 rounded-xl bg-amber-500 text-slate-900 font-black grid place-items-center text-lg">A</span>
            <span class="leading-tight"><span class="block font-extrabold text-lg">{{ config('shop.name') }}</span><span class="hidden sm:block text-xs text-slate-500">{{ config('shop.tagline') }}</span></span>
        </a>
        <form action="{{ route('catalog') }}" class="flex-1 hidden md:flex max-w-xl mx-auto">
            <input name="q" value="{{ request('q') }}" class="input rounded-r-none" placeholder="Rechercher un produit, une marque, une référence…">
            <button class="btn-dark rounded-l-none">Rechercher</button>
        </form>
        <nav class="flex items-center gap-1 ml-auto text-sm">
            @auth
                @if(auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}" class="btn-light hidden sm:inline-flex">Admin</a>@endif
                <a href="{{ route('account.orders') }}" class="btn px-3 hover:bg-slate-100" title="Mon compte">👤 <span class="hidden lg:inline">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span></a>
            @else
                <a href="{{ route('login') }}" class="btn px-3 hover:bg-slate-100">👤 <span class="hidden lg:inline">Connexion</span></a>
            @endauth
            <a href="{{ route('cart.index') }}" class="btn-primary relative">🛒 <span class="hidden sm:inline">Panier</span>
                @if($cartCount)<span class="absolute -top-2 -right-2 badge bg-slate-900 text-white">{{ $cartCount }}</span>@endif
            </a>
        </nav>
    </div>
    @php($navCategories = \App\Models\Category::orderBy('position')->get())
    <nav class="border-t border-slate-100" :class="menu ? 'block' : 'hidden md:block'">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row md:items-center gap-1 md:gap-6 py-2 text-sm font-medium">
            <form action="{{ route('catalog') }}" class="md:hidden flex my-2"><input name="q" class="input rounded-r-none" placeholder="Rechercher…"><button class="btn-dark rounded-l-none">OK</button></form>
            <a href="{{ route('catalog') }}" class="py-1 hover:text-amber-700">Tout le matériel</a>
            @foreach($navCategories as $c)
                <a href="{{ route('catalog.category', $c) }}" class="py-1 hover:text-amber-700 {{ request()->route('category')?->id === $c->id ? 'text-amber-700' : '' }}">{{ $c->name }}</a>
            @endforeach
            <span class="hidden md:block flex-1"></span>
            <a href="{{ route('projects.index') }}" class="py-1 hover:text-amber-700 {{ request()->routeIs('projects.*') ? 'text-amber-700' : '' }}">Réalisations</a>
            <a href="{{ route('quotes.create') }}" class="py-1 text-amber-700 font-semibold hover:underline">Demander un devis</a>
        </div>
    </nav>
</header>

<main class="flex-1">
    <div class="max-w-7xl mx-auto px-4 pt-4">@include('partials.flash')</div>
    @yield('content')
</main>

<footer class="bg-slate-900 text-slate-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 py-10 grid sm:grid-cols-3 gap-8 text-sm">
        <div>
            <p class="font-bold text-white text-lg">{{ config('shop.name') }}</p>
            <p class="mt-2">Vente de matériel et réalisation de projets clés en main : étude, fourniture, installation et suivi. Commandez en ligne ou demandez un devis.</p>
        </div>
        <div>
            <p class="font-semibold text-white mb-2">Nous trouver</p>
            <p>📍 {{ config('shop.address') }}</p>
            <p>📞 {{ config('shop.phone') }}</p>
            <p>✉️ {{ config('shop.email') }}</p>
            <p>🕗 {{ config('shop.hours') }}</p>
        </div>
        <div>
            <p class="font-semibold text-white mb-2">Informations</p>
            <ul class="space-y-1">
                <li><a class="hover:text-white" href="{{ route('projects.index') }}">Nos réalisations</a></li>
                <li><a class="hover:text-white" href="{{ route('quotes.create') }}">Demander un devis</a></li>
                <li><a class="hover:text-white" href="{{ route('pages.about') }}">À propos</a></li>
                <li><a class="hover:text-white" href="{{ route('pages.contact') }}">Contact</a></li>
                <li><a class="hover:text-white" href="{{ route('pages.terms') }}">Conditions de vente</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <p>© {{ date('Y') }} {{ config('shop.name') }} · Tous droits réservés</p>
            <a href="https://wa.me/2250715085142" target="_blank" rel="noopener" class="flex items-center gap-2 hover:text-white" title="Contacter Codyng sur WhatsApp (07 15 08 51 42)">
                <span class="text-sm">Développé par</span>
                <span class="bg-white rounded-lg px-2 py-1"><img src="{{ asset('images/codyng.webp') }}" alt="Codyng – Web développeur" class="h-14 w-auto"></span>
            </a>
        </div>
    </div>
</footer>
</body>
</html>
