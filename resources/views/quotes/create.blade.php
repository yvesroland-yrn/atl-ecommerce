@extends('layouts.shop')
@section('title', 'Demander un devis')
@section('content')
<div class="max-w-3xl mx-auto px-4 mt-6">
    <h1 class="text-3xl font-bold">Demander un devis</h1>
    <p class="text-slate-600 mt-1 mb-6">Matériel en quantité, installation ou projet complet : décrivez votre besoin, nous vous répondons sous 48 h.</p>
    @if($product || $project)
        <div class="card p-4 mb-4 text-sm">Concerne : <strong>{{ $product?->title ?? $project->title }}</strong></div>
    @endif
    <form method="POST" action="{{ route('quotes.store') }}" class="card p-6 grid sm:grid-cols-2 gap-4">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product?->id }}">
        <input type="hidden" name="project_id" value="{{ $project?->id }}">
        <div class="hidden" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
        <div><label class="label">Nom complet *</label><input class="input" name="name" value="{{ old('name', $user?->name) }}" required></div>
        <div><label class="label">Entreprise</label><input class="input" name="company" value="{{ old('company') }}"></div>
        <div><label class="label">Téléphone (obligatoire) *</label><input class="input" type="tel" inputmode="tel" autocomplete="tel" name="phone" value="{{ old('phone', $user?->phone) }}" required minlength="8" placeholder="07 00 00 00 00"><p class="text-xs text-slate-500 mt-1">Nous vous appelons ou écrivons sur WhatsApp pour confirmer. Autre pays : +indicatif.</p>@error('phone')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror</div>
        <div><label class="label">E-mail</label><input class="input" type="email" name="email" value="{{ old('email', $user?->email) }}"></div>
        <div><label class="label">Ville / commune</label><input class="input" name="city" value="{{ old('city') }}"></div>
        <div><label class="label">Objet *</label><input class="input" name="subject" value="{{ old('subject', $subject) }}" required placeholder="ex. Équipement de 3 bureaux"></div>
        <div class="sm:col-span-2"><label class="label">Votre besoin *</label><textarea class="input" name="message" rows="6" required placeholder="Quantités, lieu, délais, contraintes…">{{ old('message', $prefill ?? '') }}</textarea></div>
        <div class="sm:col-span-2"><button class="btn-primary text-base px-6 py-3">Envoyer ma demande</button></div>
    </form>
</div>
@endsection
