@extends('account.layout')
@section('title', 'Mon profil')
@section('account')
<h1 class="text-2xl font-bold mb-4">Mon profil</h1>
<form method="POST" action="{{ route('account.profile.update') }}" class="card p-5 grid sm:grid-cols-2 gap-4">
    @csrf @method('PUT')
    <div><label class="label">Nom</label><input class="input" name="name" value="{{ old('name', $user->name) }}" required></div>
    <div><label class="label">Téléphone</label><input class="input" name="phone" value="{{ old('phone', $user->phone) }}"></div>
    <div class="sm:col-span-2"><label class="label">E-mail</label><input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
    <div><label class="label">Nouveau mot de passe</label><input class="input" type="password" name="password" autocomplete="new-password"></div>
    <div><label class="label">Confirmation</label><input class="input" type="password" name="password_confirmation" autocomplete="new-password"></div>
    <div class="sm:col-span-2"><button class="btn-primary">Enregistrer</button></div>
</form>
@endsection
