@extends('layouts.admin')
@section('title', $product ? 'Historique : '.$product->title : 'Mouvements de stock')
@section('actions')
    <a href="{{ route('admin.stock.entry', $product ? ['product' => $product->id] : []) }}" class="btn-primary">+ Entrée</a>
    <a href="{{ route('admin.stock.exit', $product ? ['product' => $product->id] : []) }}" class="btn-light">− Sortie</a>
@endsection
@section('content')
<form class="card p-4 mb-4 flex flex-wrap gap-3 items-end">
    @if($product)<input type="hidden" name="product" value="{{ $product->id }}">@endif
    <div><label class="label">Type</label><select class="input w-auto!" name="type"><option value="">Tous</option>@foreach(\App\Models\StockMovement::TYPES as $k => $l)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div><label class="label">Du</label><input class="input" type="date" name="from" value="{{ request('from') }}"></div>
    <div><label class="label">Au</label><input class="input" type="date" name="to" value="{{ request('to') }}"></div>
    <button class="btn-dark">Filtrer</button>
    @if(request()->hasAny(['type', 'from', 'to', 'product']))<a href="{{ route('admin.stock.movements') }}" class="text-sm text-slate-500 hover:underline pb-2">Réinitialiser</a>@endif
    @if($product)<p class="ml-auto text-sm pb-2">Stock actuel : <b class="text-lg">{{ $product->stock }}</b></p>@endif
</form>
<div class="card overflow-x-auto">@include('admin.stock._table')</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
