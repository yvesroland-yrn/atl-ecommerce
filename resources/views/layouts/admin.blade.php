<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Administration') · {{ config('shop.name') }} Admin</title>
    @include('partials.assets', ['admin' => true])
</head>
<body class="bg-page text-slate-800 min-h-screen" x-data="{ side: false }">
@php
    $pending = \App\Models\Order::where('status', 'en_attente')->count();
    $newQuotes = \App\Models\QuoteRequest::where('status', 'nouveau')->count();
    $wholesalePending = \App\Models\User::where('account_type', 'grossiste')->where('wholesale_status', 'en_attente')->count();
    $stockAlerts = \App\Models\Product::lowStock()->count();
    $menu = [
        [null, 'Boutique en ligne'],
        ['admin.dashboard', 'Tableau de bord', 'admin.dashboard', '<path d="M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 3v6h8V3z"/>', 0],
        ['admin.orders.index', 'Commandes', 'admin.orders.*', '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/>', $pending],
        ['admin.quotes.index', 'Devis', 'admin.quotes.*', '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h4"/>', $newQuotes],
        ['admin.products.index', 'Produits', 'admin.products.*', '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>', 0],
        ['admin.categories.index', 'Catégories', 'admin.categories.*', '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>', 0],
        ['admin.projects.index', 'Réalisations', 'admin.projects.*', '<path d="M3 21h18M5 21V10l7-5 7 5v11"/><path d="M10 21v-6h4v6"/>', 0],
        ['admin.customers.index', 'Clients & grossistes', 'admin.customers.*', '<circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M17 11a3 3 0 1 0 0-6M22 21a6 6 0 0 0-5-5.9"/>', $wholesalePending],
        [null, 'Gestion de stock'],
        ['admin.stock.index', 'Stock & alertes', 'admin.stock.index', '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="M12 12v9M3 8l9 4 9-4"/><path d="M7.5 5.5 16.5 10"/>', $stockAlerts],
        ['admin.stock.movements', 'Mouvements', 'admin.stock.movements|admin.stock.entry*|admin.stock.exit*', '<path d="M7 4v16M3 8l4-4 4 4M17 20V4M13 16l4 4 4-4"/>', 0],
        ['admin.stock.inventory', 'Inventaire', 'admin.stock.inventory*', '<path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/>', 0],
        ['admin.sales.index', 'Vente au comptoir', 'admin.sales.*', '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M7 20h10M12 16v4M7 9h4M7 12h2"/>', 0],
        ['admin.suppliers.index', 'Fournisseurs', 'admin.suppliers.*', '<path d="M1 7h13v10H1zM14 10h4l3 3v4h-7z"/><circle cx="5.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/>', 0],
    ];
@endphp

<div x-show="side" x-cloak x-transition.opacity class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden" @click="side = false"></div>
<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-950 text-slate-300 flex flex-col transition-transform lg:translate-x-0" :class="side ? 'translate-x-0' : '-translate-x-full'">
    <a href="{{ route('admin.dashboard') }}" class="px-5 pt-6 pb-5 border-b border-white/10 block" aria-label="Tableau de bord">
        <x-logo tone="white" class="h-11 w-auto" />
        <span class="mt-2 inline-block text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300">Administration</span>
    </a>
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5 text-sm">
        @foreach($menu as $item)
            @if($item[0] === null)
                <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500 first:pt-0">{{ $item[1] }}</p>
                @continue
            @endif
            @php([$route, $label, $pattern, $icon, $count] = $item)
            @php($active = request()->routeIs(...explode('|', $pattern)))
            <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl px-3 py-2 transition {{ $active ? 'bg-white text-brand-800 font-semibold shadow' : 'hover:bg-white/10 hover:text-white' }}">
                <svg viewBox="0 0 24 24" class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                <span class="flex-1">{{ $label }}</span>
                @if($count)<span class="min-w-6 h-6 px-1.5 grid place-items-center rounded-full bg-amber-400 text-slate-900 text-xs font-bold">{{ $count }}</span>@endif
            </a>
        @endforeach
    </nav>
    <div class="p-4 border-t border-white/10 space-y-2 text-sm">
        <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-white/10 hover:text-white">
            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 3h7v7M10 14 21 3M21 14v7H3V3h7"/></svg> Voir la boutique
        </a>
        <div class="flex items-center gap-3 px-3 pt-2">
            <span class="w-9 h-9 rounded-full bg-white/10 grid place-items-center font-bold text-white">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
            <div class="min-w-0 flex-1"><p class="text-white font-medium truncate">{{ auth()->user()->name }}</p><p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="p-2 rounded-lg hover:bg-white/10 hover:text-white" title="Déconnexion" aria-label="Déconnexion"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg></button></form>
        </div>
    </div>
</aside>

<div class="lg:pl-64 min-h-screen flex flex-col">
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="px-4 sm:px-8 py-3 flex items-center gap-3">
            <button class="lg:hidden icon-btn" @click="side = true" aria-label="Ouvrir le menu"><svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <h1 class="text-xl font-bold text-slate-900 truncate">@yield('title')</h1>
            <div class="ml-auto flex gap-2">@yield('actions')</div>
        </div>
    </header>
    <main class="flex-1 px-4 sm:px-8 py-6">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
{{-- Confirmation avant suppression / annulation (déclenchée par x-admin.actions) --}}
<div x-data="{ open: false, url: '', name: '', warning: '', label: 'Supprimer', method: 'DELETE' }"
     @confirm-action.window="Object.assign($data, $event.detail, { open: true }); $nextTick(() => $refs.cancel.focus())"
     @keydown.escape.window="open = false" x-show="open" x-cloak class="fixed inset-0 z-[60] grid place-items-center p-4">
    <div class="absolute inset-0 bg-slate-900/50" @click="open = false"></div>
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl p-6" x-show="open" x-transition role="dialog" aria-modal="true">
        <div class="flex gap-4">
            <span class="w-11 h-11 shrink-0 grid place-items-center rounded-full bg-red-100 text-red-600">
                <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/></svg>
            </span>
            <div class="min-w-0">
                <h2 class="text-lg font-bold" x-text="label + ' ?'"></h2>
                <p class="text-sm text-slate-600 mt-1">Vous allez <span x-text="label.toLowerCase()"></span> <b x-text="name"></b>.</p>
                <p class="text-sm text-amber-700 bg-amber-50 rounded-lg px-3 py-2 mt-3" x-show="warning" x-text="warning"></p>
                <p class="text-xs text-slate-500 mt-3" x-show="label === 'Supprimer'">Cette action est définitive.</p>
            </div>
        </div>
        <form method="POST" :action="url" class="mt-6 flex justify-end gap-2">
            @csrf
            <input type="hidden" name="_method" :value="method">
            <button type="button" class="btn-light" x-ref="cancel" @click="open = false">Retour</button>
            <button class="btn-danger" x-text="label"></button>
        </form>
    </div>
</div>
</body>
</html>
