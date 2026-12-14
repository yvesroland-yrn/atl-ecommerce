@extends('auth.card')
@section('title', 'Nouveau mot de passe')
@section('heading', 'Nouveau mot de passe')
@section('form')
<form method="POST" action="{{ route('password.update') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div><label class="label">E-mail</label><input class="input" type="email" name="email" value="{{ old('email', $email) }}" required></div>
    <div><label class="label">Nouveau mot de passe</label><input class="input" type="password" name="password" required></div>
    <div><label class="label">Confirmation</label><input class="input" type="password" name="password_confirmation" required></div>
    <button class="btn-primary w-full">Enregistrer</button>
</form>
@endsection
