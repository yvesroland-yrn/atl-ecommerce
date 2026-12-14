@extends('layouts.admin')
@section('title', 'Commandes')
@section('content')
<form class="card p-4 mb-4 flex flex-wrap gap-3">
    <input class="input flex-1 min-w-48" name="q" value="{{ request('q') }}" placeholder="N°, nom ou téléphone">
    <select class="input w-auto!" name="status"><option value="">Tous les statuts</option>
        @foreach(\App\Models\Order::STATUSES as $k => [$label])<option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>@endforeach
    </select>
    <button class="btn-dark">Filtrer</button>
</form>
<div class="card overflow-x-auto">@include('admin.orders.table')</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
