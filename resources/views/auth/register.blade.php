@extends('auth.card')
@section('title', 'Créer un compte')
@section('heading', 'Créer un compte')
@section('form')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div x-data="{ type: @js(old('account_type', request('type') === 'grossiste' ? 'grossiste' : 'particulier')) }" class="space-y-4">
        <div class="grid grid-cols-2 gap-2">
            <label class="cursor-pointer rounded-xl border p-3 text-sm" :class="type === 'particulier' ? 'border-brand-600 bg-brand-50' : 'border-slate-200'">
                <input type="radio" name="account_type" value="particulier" x-model="type" class="sr-only"><span class="font-semibold block">Particulier</span><span class="text-xs text-slate-500">Achat pour moi</span>
            </label>
            <label class="cursor-pointer rounded-xl border p-3 text-sm" :class="type === 'grossiste' ? 'border-brand-600 bg-brand-50' : 'border-slate-200'">
                <input type="radio" name="account_type" value="grossiste" x-model="type" class="sr-only"><span class="font-semibold block">Grossiste / revendeur</span><span class="text-xs text-slate-500">Prix de gros après validation</span>
            </label>
        </div>
        <div x-show="type === 'grossiste'" x-cloak><label class="label">Nom de la société *</label><input class="input" name="company" value="{{ old('company') }}" :required="type === 'grossiste'"></div>
    </div>
    <div><label class="label">Nom complet</label><input class="input" name="name" value="{{ old('name') }}" required autofocus></div>
    <div><label class="label">E-mail</label><input class="input" type="email" name="email" value="{{ old('email') }}" required></div>
    <div><label class="label">Téléphone</label><input class="input" name="phone" value="{{ old('phone') }}" required placeholder="07 00 00 00 00"></div>
    <div><label class="label">Mot de passe (8 caractères minimum)</label><input class="input" type="password" name="password" required></div>
    <div><label class="label">Confirmer le mot de passe</label><input class="input" type="password" name="password_confirmation" required></div>
    <button class="btn-primary w-full">Créer mon compte</button>
</form>
<p class="text-sm text-center mt-4">Déjà client ? <a href="{{ route('login') }}" class="text-brand-700 font-medium hover:underline">Se connecter</a></p>
@endsection
