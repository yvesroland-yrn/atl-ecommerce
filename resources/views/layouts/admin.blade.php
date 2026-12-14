<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Administration') · {{ config('shop.name') }} Admin</title>
    @include('partials.assets')
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
@php($pending = \App\Models\Order::where('status', 'en_attente')->count())
@php($newQuotes = \App\Models\QuoteRequest::where('status', 'nouveau')->count())
<header class="bg-slate-900 text-slate-200">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center gap-x-6 gap-y-2">
        <a href="{{ route('admin.dashboard') }}" class="font-bold text-white flex items-center gap-2"><span class="w-8 h-8 rounded-lg bg-amber-500 text-slate-900 grid place-items-center font-black">A</span> {{ config('shop.name') }} · Admin</a>
        <nav class="flex flex-wrap gap-1 text-sm">
            @foreach([['admin.dashboard', 'Tableau de bord', 'admin.dashboard'], ['admin.orders.index', 'Commandes', 'admin.orders.*'], ['admin.products.index', 'Produits', 'admin.products.*'], ['admin.categories.index', 'Catégories', 'admin.categories.*'], ['admin.quotes.index', 'Devis', 'admin.quotes.*'], ['admin.projects.index', 'Réalisations', 'admin.projects.*'], ['admin.customers.index', 'Clients', 'admin.customers.*']] as [$r, $label, $pattern])
                <a href="{{ route($r) }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs($pattern) ? 'bg-slate-700 text-white' : 'hover:bg-slate-800' }}">{{ $label }}@if($r === 'admin.orders.index' && $pending) <span class="badge bg-amber-500 text-slate-900">{{ $pending }}</span>@endif @if($r === 'admin.quotes.index' && $newQuotes) <span class="badge bg-amber-500 text-slate-900">{{ $newQuotes }}</span>@endif</a>
            @endforeach
        </nav>
        <div class="ml-auto flex items-center gap-3 text-sm">
            <a href="{{ route('home') }}" class="hover:text-white" target="_blank">Voir la boutique ↗</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-amber-400 hover:underline">Déconnexion</button></form>
        </div>
    </div>
</header>
<main class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6"><h1 class="text-2xl font-bold">@yield('title')</h1><div class="flex gap-2">@yield('actions')</div></div>
    @include('partials.flash')
    @yield('content')
</main>
</body>
</html>
