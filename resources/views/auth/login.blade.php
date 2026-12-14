@extends('auth.card')
@section('title', 'Connexion')
@section('heading', 'Connexion')
@section('form')
<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div><label class="label">E-mail</label><input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <div><label class="label">Mot de passe</label><input class="input" type="password" name="password" required></div>
    <div class="flex justify-between items-center text-sm">
        <label class="flex items-center gap-2"><input type="checkbox" name="remember"> Rester connecté</label>
        <a href="{{ route('password.request') }}" class="text-amber-700 hover:underline">Mot de passe oublié ?</a>
    </div>
    <button class="btn-primary w-full">Se connecter</button>
</form>
<p class="text-sm text-center mt-4">Pas encore de compte ? <a href="{{ route('register') }}" class="text-amber-700 font-medium hover:underline">Créer un compte</a></p>
@endsection
@section('below')
@if(config('app.demo'))
<div class="mt-4 text-xs text-slate-600 bg-white border border-dashed border-slate-300 rounded-lg p-4">
    <p class="font-semibold mb-1">Démo (mot de passe : <code>password</code>)</p>
    <p>Client : client@atl.test · Administrateur : admin@atl.test</p>
</div>
@endif
@endsection
