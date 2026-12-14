@extends('layouts.admin')
@section('title', 'Sortie de stock')
@section('content')
<form method="POST" action="{{ route('admin.stock.exit.store') }}" class="card p-6 grid sm:grid-cols-2 gap-4 max-w-3xl">
    @csrf
    <div class="sm:col-span-2">
        <label class="label">Produit *</label>
        <select class="input" name="product_id" required>
            <option value="">Choisir…</option>
            @foreach($products as $p)<option value="{{ $p->id }}" @selected(old('product_id', $selected) == $p->id)>{{ $p->title }}{{ $p->sku ? ' · '.$p->sku : '' }} (stock {{ $p->stock }})</option>@endforeach
        </select>
        <p class="text-xs text-slate-500 mt-1">Les ventes en ligne et au comptoir sortent le stock automatiquement : utilisez ceci pour la casse, les pertes, les retours ou les transferts.</p>
    </div>
    <div><label class="label">Quantité *</label><input class="input" type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" required></div>
    <div><label class="label">Motif *</label><select class="input" name="reason" required>@foreach($reasons as $r)<option @selected(old('reason') === $r)>{{ $r }}</option>@endforeach</select></div>
    <div class="sm:col-span-2"><label class="label">Précision</label><input class="input" name="note" value="{{ old('note') }}" placeholder="ex. carton abîmé à la livraison"></div>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-dark">Enregistrer la sortie</button><a href="{{ route('admin.stock.index') }}" class="btn-light">Annuler</a></div>
</form>
@endsection
