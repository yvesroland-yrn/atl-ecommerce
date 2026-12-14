@extends('layouts.admin')
@section('title', 'Clients')
@section('content')
<form class="card p-4 mb-4 flex gap-3 max-w-xl"><input class="input" name="q" value="{{ request('q') }}" placeholder="Nom, e-mail ou téléphone"><button class="btn-dark">OK</button></form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Nom</th><th>E-mail</th><th>Téléphone</th><th>Inscrit le</th><th class="text-right">Commandes</th><th class="text-right">Total dépensé</th></tr></thead>
        <tbody>
        @forelse($customers as $c)
            <tr><td class="font-medium">{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->phone ?? '—' }}</td><td>{{ $c->created_at->format('d/m/Y') }}</td>
                <td class="text-right"><a class="hover:underline" href="{{ route('admin.orders.index', ['q' => $c->name]) }}">{{ $c->orders_count }}</a></td><td class="text-right">{{ fcfa($c->spent ?? 0) }}</td></tr>
        @empty
            <tr><td colspan="6" class="text-slate-500 text-center py-6">Aucun client.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $customers->links() }}</div>
@endsection
