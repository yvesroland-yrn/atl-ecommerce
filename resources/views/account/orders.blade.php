@extends('account.layout')
@section('title', 'Mes commandes')
@section('account')
<h1 class="text-2xl font-bold mb-4">Mes commandes</h1>
@if($orders->isEmpty())
    <div class="card p-8 text-center text-slate-500">Vous n'avez pas encore passé de commande. <a href="{{ route('catalog') }}" class="text-brand-700 underline">Voir le catalogue</a></div>
@else
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>N°</th><th>Date</th><th>Articles</th><th>Total</th><th>Statut</th></tr></thead>
        <tbody>
        @foreach($orders as $o)
            <tr>
                <td><a href="{{ route('account.orders.show', $o) }}" class="font-mono text-brand-700 hover:underline whitespace-nowrap">{{ $o->number }}</a></td>
                <td>{{ $o->created_at->format('d/m/Y') }}</td><td>{{ $o->items_count }}</td><td class="font-semibold">{{ fcfa($o->total) }}</td>
                <td><span class="badge {{ $o->statusClass() }}">{{ $o->statusLabel() }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endif
@endsection
