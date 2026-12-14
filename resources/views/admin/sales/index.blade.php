@extends('layouts.admin')
@section('title', 'Vente au comptoir')
@section('actions')<a href="{{ route('admin.sales.create') }}" class="btn-primary">+ Nouvelle vente</a>@endsection
@section('content')
<div class="grid sm:grid-cols-2 gap-4 mb-4">
    <div class="card p-5"><p class="text-xs uppercase tracking-wide text-slate-500">Ventes en boutique aujourd'hui</p><p class="text-3xl font-extrabold mt-1">{{ $todayCount }}</p></div>
    <div class="card p-5"><p class="text-xs uppercase tracking-wide text-slate-500">Encaissé aujourd'hui</p><p class="text-3xl font-extrabold mt-1">{{ fcfa($todayTotal) }}</p></div>
</div>
<form class="card p-4 mb-4 flex flex-wrap gap-3">
    <input class="input flex-1 min-w-48" name="q" value="{{ request('q') }}" placeholder="N° de vente ou client">
    <select class="input w-auto!" name="status"><option value="">Toutes</option><option value="validee" @selected(request('status') === 'validee')>Validées</option><option value="annulee" @selected(request('status') === 'annulee')>Annulées</option></select>
    <button class="btn-dark">Filtrer</button>
</form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>N°</th><th>Date</th><th>Client</th><th>Articles</th><th>Paiement</th><th class="text-right">Total</th><th>Vendeur</th><th></th></tr></thead>
        <tbody>
        @forelse($sales as $s)
            <tr class="hover:bg-slate-50 {{ $s->isCancelled() ? 'opacity-60' : '' }}">
                <td><a class="font-mono text-brand-700 hover:underline" href="{{ route('admin.sales.show', $s) }}">{{ $s->number }}</a>@if($s->isCancelled()) <span class="badge bg-red-100 text-red-700">Annulée</span>@endif</td>
                <td class="text-slate-500">{{ $s->created_at->format('d/m H:i') }}</td>
                <td>{{ $s->customer_name ?? '—' }}</td>
                <td>{{ $s->items_count }}</td>
                <td>{{ $s->paymentLabel() }}</td>
                <td class="text-right font-semibold">{{ fcfa($s->total) }}</td>
                <td class="text-xs text-slate-500">{{ $s->user?->name }}</td>
                <td><x-admin.actions :show="route('admin.sales.show', $s)" :delete="$s->isCancelled() ? null : route('admin.sales.cancel', $s)" delete-label="Annuler" delete-method="POST" :name="'la vente '.$s->number"
                    warning="Les articles seront remis en stock. La vente reste dans l'historique, marquée annulée." >
                    <a href="{{ route('admin.sales.receipt', $s) }}" target="_blank" class="act-btn text-slate-600 hover:bg-slate-100" title="Ticket">🖨 <span>Ticket</span></a>
                </x-admin.actions></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-slate-500 py-8">Aucune vente au comptoir pour l'instant.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $sales->links() }}</div>
@endsection
