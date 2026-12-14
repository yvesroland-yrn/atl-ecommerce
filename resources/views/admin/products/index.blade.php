@extends('layouts.admin')
@section('title', 'Produits')
@section('actions')<a href="{{ route('admin.products.create') }}" class="btn-primary">+ Nouveau produit</a>@endsection
@section('content')
<form class="card p-4 mb-4 flex flex-wrap gap-3">
    <input class="input flex-1 min-w-48" name="q" value="{{ request('q') }}" placeholder="Nom, marque, référence">
    <select class="input w-auto!" name="category"><option value="">Toutes les catégories</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <button class="btn-dark">Filtrer</button>
</form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th></th><th>Titre</th><th>Catégorie</th><th class="text-right">Prix</th><th class="text-right">Stock</th><th>Visibilité</th><th></th></tr></thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td class="w-12"><x-cover :product="$p" size="sm" class="w-10! rounded-lg!" /></td>
                <td><span class="font-medium">{{ $p->title }}</span>@if($p->is_featured) <span class="badge bg-amber-100 text-amber-800">★ Mis en avant</span>@endif<div class="text-xs text-slate-500">{{ $p->brand }} {{ $p->sku }}</div></td>
                <td>{{ $p->category?->name ?? '—' }}</td>
                <td class="text-right">{{ fcfa($p->price) }}</td>
                <td class="text-right font-semibold {{ $p->stock === 0 ? 'text-red-600' : ($p->stock <= 5 ? 'text-amber-600' : '') }}">{{ $p->stock }}</td>
                <td>@if($p->is_published)<span class="badge bg-emerald-100 text-emerald-700">Publié</span>@else<span class="badge bg-slate-200 text-slate-600">Masqué</span>@endif</td>
                <td class="text-right whitespace-nowrap">
                    <a href="{{ route('product.show', $p) }}" target="_blank" class="text-slate-500 hover:underline">Voir</a>
                    <a href="{{ route('admin.products.edit', $p) }}" class="text-brand-700 hover:underline ml-2">Modifier</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
