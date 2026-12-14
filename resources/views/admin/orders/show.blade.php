@extends('layouts.admin')
@section('title', 'Commande '.$order->number)
@section('actions')
    <x-admin.actions :edit="route('admin.orders.edit', $order)" :delete="route('admin.orders.destroy', $order)" :name="'la commande '.$order->number"
        :warning="in_array($order->status, ['annulee', 'livree']) ? null : 'Cette commande n\'est pas terminée : ses articles seront remis en stock avant la suppression.'" />
@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2">@include('partials.order-detail')</div>
    <div class="space-y-4">
        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="card p-5 space-y-3">
            @csrf @method('PATCH')
            <h2 class="font-semibold">Statut de la commande</h2>
            @if($order->status === 'annulee')
                <p class="text-sm text-red-700">Commande annulée : les articles ont été remis en stock.</p>
            @else
                <select name="status" class="input">
                    @foreach(\App\Models\Order::STATUSES as $k => [$label])<option value="{{ $k }}" @selected($order->status === $k)>{{ $label }}</option>@endforeach
                </select>
                <button class="btn-primary w-full">Mettre à jour</button>
                <p class="text-xs text-slate-500">Passer en « Annulée » remet automatiquement les articles en stock.</p>
            @endif
        </form>
        <div class="card p-5 text-sm space-y-2">
            <h2 class="font-semibold">Client</h2>
            <p>{{ $order->user->name }}<br><span class="text-slate-500">{{ $order->user->email }}</span></p>
            <a class="btn-light w-full" href="tel:{{ $order->phoneTel() }}">📞 Appeler {{ $order->phone }}</a>
            <a class="btn-light w-full" target="_blank" rel="noopener" href="{{ $order->phoneWhatsapp('Bonjour, c\'est '.config('shop.name').' au sujet de votre commande '.$order->number.'.') }}">💬 WhatsApp</a>
        </div>
    </div>
</div>
@endsection
