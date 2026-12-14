@extends('layouts.admin')
@section('title', 'Stock & alertes')
@section('actions')
    <a href="{{ route('admin.stock.entry') }}" class="btn-primary">+ Entrée de stock</a>
    <a href="{{ route('admin.stock.exit') }}" class="btn-light">− Sortie</a>
@endsection
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="card p-5"><p class="text-xs uppercase tracking-wide text-slate-500">Articles en stock</p><p class="text-3xl font-extrabold mt-1">{{ number_format($units, 0, ',', ' ') }}</p><p class="text-xs text-slate-500 mt-1">Site et boutique (même stock)</p></div>
    <div class="card p-5"><p class="text-xs uppercase tracking-wide text-slate-500">Valeur d'achat</p><p class="text-2xl font-extrabold mt-1">{{ fcfa($valueCost) }}</p><p class="text-xs text-slate-500 mt-1">Valeur de vente : {{ fcfa($valueRetail) }}</p></div>
    <div class="card p-5"><p class="text-xs uppercase tracking-wide text-slate-500">À réapprovisionner</p><p class="text-3xl font-extrabold mt-1 {{ $alerts->count() ? 'text-amber-600' : '' }}">{{ $alerts->count() }}</p><p class="text-xs text-slate-500 mt-1">dont {{ $outCount }} en rupture</p></div>
    <div class="card p-5"><p class="text-xs uppercase tracking-wide text-slate-500">Aujourd'hui</p><p class="text-2xl font-extrabold mt-1"><span class="text-emerald-600">+{{ $todayIn }}</span> <span class="text-slate-300">/</span> <span class="text-red-600">−{{ $todayOut }}</span></p><p class="text-xs text-slate-500 mt-1">entrées / sorties (commandes incluses)</p></div>
</div>

<div class="card mt-6 overflow-x-auto">
    <div class="px-5 py-4 flex items-center justify-between"><h2 class="font-bold">Alertes de réapprovisionnement</h2><span class="text-xs text-slate-500">Stock ≤ seuil d'alerte du produit</span></div>
    <table class="tbl">
        <thead><tr><th>Produit</th><th>Fournisseur</th><th class="text-right">Stock</th><th class="text-right">Seuil</th><th></th></tr></thead>
        <tbody>
        @forelse($alerts as $p)
            <tr>
                <td><a href="{{ route('admin.products.edit', $p) }}" class="font-medium hover:text-brand-700">{{ $p->title }}</a><div class="text-xs text-slate-500">{{ $p->category?->name }} · {{ $p->sku }}</div></td>
                <td>{{ $p->supplier?->name ?? '—' }}@if($p->supplier?->phone)<div class="text-xs text-slate-500">{{ $p->supplier->phone }}</div>@endif</td>
                <td class="text-right font-bold {{ $p->stock === 0 ? 'text-red-600' : 'text-amber-600' }}">{{ $p->stock === 0 ? 'Rupture' : $p->stock }}</td>
                <td class="text-right text-slate-500">{{ $p->alert_threshold }}</td>
                <td class="text-right"><a href="{{ route('admin.stock.entry', ['product' => $p->id]) }}" class="btn-primary text-xs! px-3! py-1.5!">Réapprovisionner</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-emerald-700 py-8">Tout est en stock au-dessus des seuils.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="card mt-6 overflow-x-auto">
    <div class="px-5 py-4 flex items-center justify-between"><h2 class="font-bold">Derniers mouvements</h2><a href="{{ route('admin.stock.movements') }}" class="text-sm text-brand-700 hover:underline">Tout l'historique</a></div>
    @include('admin.stock._table')
</div>
@endsection
