@extends('layouts.admin')
@section('title', 'Tableau de bord')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
    <x-stat label="Commandes du jour" :value="$stats['today_orders']" />
    <x-stat label="En attente" :value="$stats['pending']" hint="à confirmer par téléphone" :tone="$stats['pending'] ? 'red' : 'slate'" />
    <x-stat label="CA du mois" :value="fcfa($stats['month_revenue'])" hint="hors commandes annulées" />
    <x-stat label="Devis à traiter" :value="$stats['new_quotes']" :tone="$stats['new_quotes'] ? 'red' : 'slate'" />
    <x-stat label="Clients" :value="$stats['customers']" :hint="$stats['wholesale_pending'] ? $stats['wholesale_pending'].' grossiste(s) à valider' : null" :tone="$stats['wholesale_pending'] ? 'red' : 'slate'" />
    <x-stat label="Produits en rupture" :value="$stats['out_of_stock']" :tone="$stats['out_of_stock'] ? 'red' : 'slate'" />
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <div class="card overflow-x-auto lg:col-span-2">
        <div class="flex justify-between p-5 pb-3"><h2 class="font-semibold">Dernières commandes</h2><a href="{{ route('admin.orders.index') }}" class="text-sm text-brand-700 hover:underline">Toutes</a></div>
        @include('admin.orders.table', ['orders' => $latestOrders, 'compact' => true])
    </div>
    <div class="space-y-6">
    <div class="card">
        <div class="flex justify-between p-5 pb-3"><h2 class="font-semibold">Dernières demandes de devis</h2><a href="{{ route('admin.quotes.index') }}" class="text-sm text-brand-700 hover:underline">Toutes</a></div>
        <ul class="divide-y divide-slate-100 px-5 pb-4 text-sm">
            @forelse($latestQuotes as $q)
                <li class="py-2 flex justify-between gap-2"><a href="{{ route('admin.quotes.show', $q) }}" class="truncate hover:underline">{{ $q->subject }}<span class="block text-xs text-slate-500">{{ $q->name }}</span></a><span class="badge h-fit {{ $q->statusClass() }}">{{ $q->statusLabel() }}</span></li>
            @empty
                <li class="py-2 text-slate-500">Aucune demande.</li>
            @endforelse
        </ul>
    </div>
    <div class="card">
        <h2 class="font-semibold p-5 pb-3">Stock faible</h2>
        <ul class="divide-y divide-slate-100 px-5 pb-4 text-sm">
            @forelse($lowStock as $p)
                <li class="py-2 flex justify-between gap-2"><a href="{{ route('admin.products.edit', $p) }}" class="truncate hover:underline">{{ $p->title }}</a><span class="font-semibold {{ $p->stock ? 'text-amber-600' : 'text-red-600' }}">{{ $p->stock }}</span></li>
            @empty
                <li class="py-2 text-slate-500">Aucun produit en stock faible.</li>
            @endforelse
        </ul>
    </div>
    </div>
</div>
@endsection
