@extends('layouts.admin')
@section('title', 'Vente '.$sale->number)
@section('actions')
    <a href="{{ route('admin.sales.receipt', $sale) }}" target="_blank" class="btn-light">🖨 Ticket</a>
    <a href="{{ route('admin.sales.create') }}" class="btn-primary">+ Nouvelle vente</a>
@endsection
@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="card lg:col-span-2 overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>Produit</th><th class="text-right">Prix</th><th class="text-right">Qté</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @foreach($sale->items as $item)
                <tr><td>{{ $item->product?->title }}</td><td class="text-right">{{ fcfa($item->unit_price) }}</td><td class="text-right">{{ $item->quantity }}</td><td class="text-right font-semibold">{{ fcfa($item->line_total) }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="card p-5 space-y-2 text-sm self-start">
        @if($sale->isCancelled())<p class="badge bg-red-100 text-red-700">Annulée le {{ $sale->cancelled_at->format('d/m/Y H:i') }}</p>@endif
        <div class="flex justify-between"><span class="text-slate-500">Date</span><span>{{ $sale->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Vendeur</span><span>{{ $sale->user?->name }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Client</span><span>{{ $sale->customer_name ?? '—' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Paiement</span><span>{{ $sale->paymentLabel() }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Sous-total</span><span>{{ fcfa($sale->subtotal) }}</span></div>
        @if($sale->discount)<div class="flex justify-between"><span class="text-slate-500">Remise</span><span>− {{ fcfa($sale->discount) }}</span></div>@endif
        <div class="flex justify-between text-lg font-extrabold border-t pt-2"><span>Total</span><span>{{ fcfa($sale->total) }}</span></div>
        @if($sale->payment_method === 'especes')<div class="flex justify-between text-slate-500"><span>Reçu / rendu</span><span>{{ fcfa($sale->amount_paid) }} / {{ fcfa($sale->change_due) }}</span></div>@endif
        @unless($sale->isCancelled())
            <x-admin.actions class="justify-start! pt-3" :delete="route('admin.sales.cancel', $sale)" delete-label="Annuler" delete-method="POST" :name="'la vente '.$sale->number" warning="Les articles seront remis en stock. La vente reste dans l'historique, marquée annulée." />
        @endunless
    </div>
</div>
@endsection
