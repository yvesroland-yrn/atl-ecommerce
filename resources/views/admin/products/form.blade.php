@extends('layouts.admin')
@section('title', $product->exists ? 'Modifier le produit' : 'Nouveau produit')
@section('content')
<form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="card p-6 grid md:grid-cols-3 gap-4 max-w-5xl">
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
    <div><label class="label">Stock *</label><input class="input" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
    <div class="md:col-span-3" x-data="{ url: @js(old('image_url', $product->image_url)) }"><label class="label">URL de la photo du produit</label><input class="input" type="url" name="image_url" x-model="url" placeholder="https://… (collez le lien d'une photo ; vide = icône de la catégorie)"><p class="text-xs text-slate-500 mt-1">Astuce : envoyez la photo sur un hébergeur d'images (ex. Cloudinary, ImgBB) puis collez son lien ici.</p><img x-show="url" x-cloak :src="url" alt="Aperçu" class="mt-2 h-32 rounded-lg object-cover border border-slate-200"></div>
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
