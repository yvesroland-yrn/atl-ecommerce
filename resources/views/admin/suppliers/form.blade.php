@extends('layouts.admin')
@section('title', $supplier->exists ? 'Modifier le fournisseur' : 'Nouveau fournisseur')
@section('content')
<form method="POST" action="{{ $supplier->exists ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}" class="card p-6 grid sm:grid-cols-2 gap-4 max-w-3xl">
    @csrf @if($supplier->exists) @method('PUT') @endif
    <div class="sm:col-span-2"><label class="label">Nom *</label><input class="input" name="name" value="{{ old('name', $supplier->name) }}" required></div>
    <div><label class="label">Personne à contacter</label><input class="input" name="contact_name" value="{{ old('contact_name', $supplier->contact_name) }}"></div>
    <div><label class="label">Téléphone</label><input class="input" name="phone" value="{{ old('phone', $supplier->phone) }}"></div>
    <div><label class="label">E-mail</label><input class="input" type="email" name="email" value="{{ old('email', $supplier->email) }}"></div>
    <div><label class="label">Pays</label><input class="input" name="country" value="{{ old('country', $supplier->country) }}" placeholder="ex. Chine, Côte d'Ivoire"></div>
    <div class="sm:col-span-2"><label class="label">Adresse</label><input class="input" name="address" value="{{ old('address', $supplier->address) }}"></div>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary">Enregistrer</button><a href="{{ route('admin.suppliers.index') }}" class="btn-light">Annuler</a></div>
</form>
@if($supplier->exists)
<form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" class="mt-4" onsubmit="return confirm('Supprimer ce fournisseur ?')">@csrf @method('DELETE')<button class="text-sm text-red-600 hover:underline">Supprimer ce fournisseur</button></form>
@endif
@endsection
