@extends('account.layout')
@section('title', 'Commande '.$order->number)
@section('account')
<div class="flex flex-wrap justify-between items-center gap-3 mb-4">
    <h1 class="text-2xl font-bold">Commande {{ $order->number }}</h1>
    @if($order->isCancellable())
        <form method="POST" action="{{ route('account.orders.cancel', $order) }}" onsubmit="return confirm('Annuler cette commande ?')">@csrf<button class="btn-light text-red-600!">Annuler la commande</button></form>
    @endif
</div>
@php($steps = ['en_attente' => 'Reçue', 'confirmee' => 'Confirmée', 'expediee' => 'Expédiée', 'livree' => 'Livrée'])
@if($order->status !== 'annulee')
    @php($current = array_search($order->status, array_keys($steps)))
    <ol class="flex mb-6 text-xs sm:text-sm">
        @foreach($steps as $key => $label)
            <li class="flex-1 text-center">
                <div class="h-2 rounded-full mx-1 {{ $loop->index <= $current ? 'bg-brand-500' : 'bg-slate-200' }}"></div>
                <p class="mt-1 {{ $loop->index <= $current ? 'font-semibold' : 'text-slate-400' }}">{{ $label }}</p>
            </li>
        @endforeach
    </ol>
@endif
@include('partials.order-detail')
@endsection
