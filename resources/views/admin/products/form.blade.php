@extends('layouts.admin')
@section('title', $product->exists ? 'Modifier le produit' : 'Nouveau produit')
@section('content')
<form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="card p-6 grid md:grid-cols-3 gap-4 max-w-5xl">
    @csrf @if($product->exists) @method('PUT') @endif
    <div class="md:col-span-2"><label class="label">Titre *</label><input class="input" name="title" value="{{ old('title', $product->title) }}" required></div>
    <div>
        <label class="label">Catégorie</label>
        <select class="input" name="category_id"><option value="">—</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
    </div>
    <div><label class="label">Marque</label><input class="input" name="brand" value="{{ old('brand', $product->brand) }}"></div>
    <div><label class="label">Référence fabricant</label><input class="input" name="sku" value="{{ old('sku', $product->sku) }}"></div>
    <div><label class="label">Garantie</label><input class="input" name="warranty" value="{{ old('warranty', $product->warranty) }}" placeholder="ex. 12 mois"></div>
    <div><label class="label">Prix (FCFA) *</label><input class="input" type="number" min="0" name="price" value="{{ old('price', $product->price) }}" required></div>
    <div><label class="label">Ancien prix (barré)</label><input class="input" type="number" min="0" name="old_price" value="{{ old('old_price', $product->old_price) }}"></div>
    <div><label class="label">Prix de gros (FCFA)</label><input class="input" type="number" min="0" name="wholesale_price" value="{{ old('wholesale_price', $product->wholesale_price) }}" placeholder="vide = pas de prix de gros"></div>
    <div><label class="label">Quantité minimum (prix de gros)</label><input class="input" type="number" min="1" name="wholesale_min_qty" value="{{ old('wholesale_min_qty', $product->wholesale_min_qty ?? 1) }}"></div>
    <div class="md:col-span-3 rounded-2xl border border-slate-200 p-4 grid md:grid-cols-4 gap-4">
        <p class="md:col-span-4 text-sm font-semibold text-slate-700 flex items-center justify-between">Stock
            @if($product->exists)<span class="font-normal text-xs"><a class="text-brand-700 hover:underline" href="{{ route('admin.stock.entry', ['product' => $product->id]) }}">+ Entrée</a> · <a class="text-brand-700 hover:underline" href="{{ route('admin.stock.exit', ['product' => $product->id]) }}">− Sortie</a> · <a class="text-brand-700 hover:underline" href="{{ route('admin.stock.movements', ['product' => $product->id]) }}">Historique</a></span>@endif
        </p>
        <div><label class="label">{{ $product->exists ? 'Stock actuel *' : 'Stock initial *' }}</label><input class="input" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
        <div><label class="label">Seuil d'alerte</label><input class="input" type="number" min="0" name="alert_threshold" value="{{ old('alert_threshold', $product->alert_threshold ?? 3) }}"></div>
        <div><label class="label">Prix d'achat (FCFA)</label><input class="input" type="number" min="0" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}"></div>
        <div>
            <label class="label">Fournisseur</label>
            <select class="input" name="supplier_id"><option value="">—</option>
                @foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id', $product->supplier_id) == $s->id)>{{ $s->name }}</option>@endforeach
            </select>
        </div>
        @if($product->exists)<p class="md:col-span-4 text-xs text-slate-500">Modifier le stock ici crée un ajustement dans l'historique. Pour une livraison, utilisez plutôt « + Entrée ».</p>@endif
    </div>
    <x-admin.image-field :model="$product" label="Photo du produit" />
    <div class="md:col-span-3"><label class="label">Description</label><textarea class="input" rows="4" name="description">{{ old('description', $product->description) }}</textarea></div>
    <div class="md:col-span-3"><label class="label">Caractéristiques (une par ligne, format « Puissance : 5 kW »)</label><textarea class="input font-mono" rows="5" name="specs">{{ old('specs', $product->specs) }}</textarea></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $product->is_published))> Publié sur la boutique</label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Mettre en avant (accueil)</label>
    <div class="md:col-span-3 flex gap-2"><button class="btn-primary">Enregistrer</button><a href="{{ route('admin.products.index') }}" class="btn-light">Annuler</a></div>
</form>
@if($product->exists)
<form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-4" onsubmit="return confirm('Supprimer ce produit ?')">@csrf @method('DELETE')<button class="text-sm text-red-600 hover:underline">Supprimer ce produit</button></form>
@endif
@endsection
