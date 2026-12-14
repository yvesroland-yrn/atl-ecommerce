@extends('layouts.admin')
@section('title', 'Inventaire')
@section('content')
<form class="card p-4 mb-4 flex flex-wrap gap-3">
    <input class="input flex-1 min-w-48" name="q" value="{{ request('q') }}" placeholder="Nom, marque, référence">
    <select class="input w-auto!" name="category"><option value="">Toutes les catégories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select>
    <button class="btn-dark">Filtrer</button>
</form>
<form method="POST" action="{{ route('admin.stock.inventory.store') }}" class="card overflow-x-auto">
    @csrf
    <div class="px-5 py-4 text-sm text-slate-600">Saisissez la quantité comptée en rayon ou en entrepôt. Laissez vide ce que vous n'avez pas compté. Chaque écart crée un ajustement dans l'historique.</div>
    <table class="tbl">
        <thead><tr><th>Produit</th><th>Catégorie</th><th class="text-right">Stock théorique</th><th class="w-40">Quantité comptée</th></tr></thead>
        <tbody>
        @foreach($products as $p)
            <tr x-data="{ v: '' }">
                <td class="font-medium">{{ $p->title }}<div class="text-xs text-slate-500">{{ $p->sku }}</div></td>
                <td>{{ $p->category?->name ?? '—' }}</td>
                <td class="text-right font-semibold">{{ $p->stock }}</td>
                <td><input class="input" type="number" min="0" name="counts[{{ $p->id }}]" x-model="v" :class="v !== '' && +v !== {{ $p->stock }} ? 'border-amber-400! bg-amber-50' : ''"></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="p-4 flex justify-end"><button class="btn-primary">Valider l'inventaire</button></div>
</form>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
