@extends('layouts.admin')
@section('title', 'Modifier la commande '.$order->number)
@section('content')
<form method="POST" action="{{ route('admin.orders.update', $order) }}" class="card p-6 grid sm:grid-cols-2 gap-4 max-w-3xl" x-data="{ mode: '{{ old('delivery_method', $order->delivery_method) }}' }">
    @csrf @method('PUT')
    <div><label class="label">Nom du client *</label><input class="input" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required></div>
    <div><label class="label">Téléphone *</label><input class="input" type="tel" name="phone" value="{{ old('phone', $order->phone) }}" required></div>
    <div class="sm:col-span-2">
        <label class="label">Réception</label>
        <div class="flex flex-wrap gap-2">
            @foreach(\App\Models\Order::DELIVERY as $k => $label)
                <label class="flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm cursor-pointer" :class="mode === '{{ $k }}' ? 'border-brand-700 bg-brand-50' : 'border-slate-200'">
                    <input type="radio" name="delivery_method" value="{{ $k }}" x-model="mode" class="accent-brand-700"> {{ $label }}
                </label>
            @endforeach
        </div>
    </div>
    <div x-show="mode === 'livraison'"><label class="label">Adresse</label><input class="input" name="address" value="{{ old('address', $order->address) }}"></div>
    <div x-show="mode === 'livraison'"><label class="label">Ville / commune</label><input class="input" name="city" value="{{ old('city', $order->city) }}"></div>
    <div class="sm:col-span-2"><label class="label">Remarque</label><textarea class="input" rows="3" name="notes">{{ old('notes', $order->notes) }}</textarea></div>
    <p class="sm:col-span-2 text-xs text-slate-500">Les articles et les prix ne se modifient pas ici, pour garder le stock juste. Le statut se change depuis la fiche commande.</p>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary">Enregistrer</button><a href="{{ route('admin.orders.show', $order) }}" class="btn-light">Annuler</a></div>
</form>
@endsection
