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
    <div><label class="label">Auteur</label><input class="input" name="author" value="{{ old('author', $product->author) }}"></div>
    <div><label class="label">Éditeur</label><input class="input" name="publisher" value="{{ old('publisher', $product->publisher) }}"></div>
    <div><label class="label">ISBN</label><input class="input" name="isbn" value="{{ old('isbn', $product->isbn) }}"></div>
    <div><label class="label">Prix (FCFA) *</label><input class="input" type="number" min="0" name="price" value="{{ old('price', $product->price) }}" required></div>
    <div><label class="label">Ancien prix (barré)</label><input class="input" type="number" min="0" name="old_price" value="{{ old('old_price', $product->old_price) }}"></div>
    <div><label class="label">Stock *</label><input class="input" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
    <div class="md:col-span-3"><label class="label">URL de l'image (couverture)</label><input class="input" type="url" name="image_url" value="{{ old('image_url', $product->image_url) }}" placeholder="https://… (laisser vide pour une couverture générée)"></div>
    <div class="md:col-span-3"><label class="label">Description</label><textarea class="input" rows="5" name="description">{{ old('description', $product->description) }}</textarea></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $product->is_published))> Publié sur la boutique</label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Mettre en avant (accueil)</label>
    <div class="md:col-span-3 flex gap-2"><button class="btn-primary">Enregistrer</button><a href="{{ route('admin.products.index') }}" class="btn-light">Annuler</a></div>
</form>
@if($product->exists)
<form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-4" onsubmit="return confirm('Supprimer ce produit ?')">@csrf @method('DELETE')<button class="text-sm text-red-600 hover:underline">Supprimer ce produit</button></form>
@endif
@endsection
