@extends('layouts.shop')
@section('title', 'Commande')
@section('content')
<div class="max-w-5xl mx-auto px-4 mt-6" x-data="{ mode: '{{ old('delivery_method', 'livraison') }}', fee: {{ $shippingFee }}, subtotal: {{ $subtotal }} }">
    <h1 class="text-3xl font-bold mb-6">Finaliser ma commande</h1>
    @error('cart')<div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">{{ $message }}</div>@enderror
    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        @csrf
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-5">
                <h2 class="font-semibold mb-4">1. Mode de réception</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="card p-4 cursor-pointer" :class="mode === 'livraison' && 'border-brand-500! ring-2 ring-brand-200'">
                        <input type="radio" name="delivery_method" value="livraison" x-model="mode" class="mr-2"> <strong>Livraison à domicile</strong>
                        <p class="text-sm text-slate-500 mt-1">{{ fcfa($shippingFee) }} · paiement à la livraison</p>
                    </label>
                    <label class="card p-4 cursor-pointer" :class="mode === 'retrait' && 'border-brand-500! ring-2 ring-brand-200'">
                        <input type="radio" name="delivery_method" value="retrait" x-model="mode" class="mr-2"> <strong>Retrait en boutique</strong>
                        <p class="text-sm text-slate-500 mt-1">Gratuit · paiement en boutique</p>
                    </label>
                </div>
            </div>
            <div class="card p-5 grid sm:grid-cols-2 gap-4">
                <h2 class="font-semibold sm:col-span-2">2. Vos coordonnées</h2>
                <div><label class="label">Nom complet *</label><input class="input" name="customer_name" value="{{ old('customer_name', $user->name) }}" required></div>
                <div><label class="label">Téléphone (obligatoire) *</label><input class="input" type="tel" inputmode="tel" autocomplete="tel" name="phone" value="{{ old('phone', $user->phone) }}" required minlength="8" placeholder="07 00 00 00 00"><p class="text-xs text-slate-500 mt-1">Nous vous appelons ou écrivons sur WhatsApp pour confirmer. Autre pays : +indicatif.</p>@error('phone')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror</div>
                <template x-if="mode === 'livraison'">
                    <div class="sm:col-span-2 grid sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2"><label class="label">Adresse de livraison *</label><input class="input" name="address" value="{{ old('address', $lastOrder?->address) }}" placeholder="Quartier, rue, repère"></div>
                        <div><label class="label">Ville / commune *</label><input class="input" name="city" value="{{ old('city', $lastOrder?->city) }}" placeholder="Cocody, Yopougon…"></div>
                    </div>
                </template>
                <div class="sm:col-span-2"><label class="label">Remarque (facultatif)</label><textarea class="input" name="notes" rows="2">{{ old('notes') }}</textarea></div>
            </div>
        </div>
        <div class="card p-5 space-y-3">
            <h2 class="font-semibold">Récapitulatif</h2>
            <ul class="text-sm divide-y divide-slate-100">
                @foreach($lines as $line)<li class="py-2 flex justify-between gap-3"><span>{{ $line->quantity }} × {{ $line->product->title }}</span><span class="whitespace-nowrap">{{ fcfa($line->total) }}</span></li>@endforeach
            </ul>
            <div class="flex justify-between text-sm"><span>Sous-total</span><span>{{ fcfa($subtotal) }}</span></div>
            <div class="flex justify-between text-sm"><span>Livraison</span><span x-text="mode === 'livraison' ? '{{ fcfa($shippingFee) }}' : 'Gratuit'"></span></div>
            <div class="flex justify-between text-lg font-bold border-t border-slate-200 pt-2"><span>Total</span><span x-text="new Intl.NumberFormat('fr-FR').format(subtotal + (mode === 'livraison' ? fee : 0)) + ' FCFA'">{{ fcfa($subtotal + $shippingFee) }}</span></div>
            <p class="text-xs text-slate-500">Paiement à la réception (espèces ou Mobile Money). En validant, vous acceptez nos <a href="{{ route('pages.terms') }}" class="underline" target="_blank">conditions de vente</a>.</p>
            <button class="btn-primary w-full py-3 text-base">Valider la commande</button>
        </div>
    </form>
</div>
@endsection
