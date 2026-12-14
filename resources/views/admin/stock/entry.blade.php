@extends('layouts.admin')
@section('title', 'Entrée de stock')
@section('content')
<form method="POST" action="{{ route('admin.stock.entry.store') }}" class="card p-6 grid sm:grid-cols-2 gap-4 max-w-3xl"
      x-data="{ products: @js($products->keyBy('id')), id: '{{ old('product_id', $selected ?: '') }}', get p() { return this.products[this.id] } }">
    @csrf
    <div class="sm:col-span-2">
        <label class="label">Produit *</label>
        <select class="input" name="product_id" x-model="id" required>
            <option value="">Choisir…</option>
            @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->title }}{{ $p->sku ? ' · '.$p->sku : '' }} (stock {{ $p->stock }})</option>@endforeach
        </select>
        <p class="text-xs text-slate-500 mt-1" x-show="p" x-text="p ? 'Stock actuel : ' + p.stock : ''"></p>
    </div>
    <div><label class="label">Quantité reçue *</label><input class="input" type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" required></div>
    <div><label class="label">Prix d'achat unitaire (FCFA)</label><input class="input" type="number" min="0" name="unit_price" value="{{ old('unit_price') }}" :placeholder="p && p.purchase_price ? 'dernier : ' + p.purchase_price : ''"></div>
    <div>
        <label class="label">Fournisseur</label>
        <select class="input" name="supplier_id"><option value="">—</option>@foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id') == $s->id)>{{ $s->name }}</option>@endforeach</select>
    </div>
    <div><label class="label">Motif / n° de bon</label><input class="input" name="reason" value="{{ old('reason') }}" placeholder="Livraison fournisseur"></div>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary">Enregistrer l'entrée</button><a href="{{ route('admin.stock.index') }}" class="btn-light">Annuler</a></div>
</form>
@endsection
