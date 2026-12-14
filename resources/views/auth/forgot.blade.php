@extends('auth.card')
@section('title', 'Mot de passe oublié')
@section('heading', 'Mot de passe oublié')
@section('form')
<p class="text-sm text-slate-600 mb-4">Indiquez votre e-mail : nous vous enverrons un lien pour choisir un nouveau mot de passe.</p>
<form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf
    <div><label class="label">E-mail</label><input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <button class="btn-primary w-full">Envoyer le lien</button>
</form>
@endsection
