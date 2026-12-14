@extends('layouts.admin')
@section('title', 'Modifier : '.$customer->name)
@section('content')
<form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="card p-6 grid sm:grid-cols-2 gap-4 max-w-3xl" x-data="{ type: '{{ old('account_type', $customer->account_type ?? 'particulier') }}' }">
    @csrf @method('PUT')
    <div><label class="label">Nom *</label><input class="input" name="name" value="{{ old('name', $customer->name) }}" required></div>
    <div><label class="label">E-mail *</label><input class="input" type="email" name="email" value="{{ old('email', $customer->email) }}" required></div>
    <div><label class="label">Téléphone *</label><input class="input" type="tel" name="phone" value="{{ old('phone', $customer->phone) }}" required></div>
    <div><label class="label">Type de compte</label><select class="input" name="account_type" x-model="type"><option value="particulier">Particulier</option><option value="grossiste">Grossiste / revendeur</option></select></div>
    <div x-show="type === 'grossiste'"><label class="label">Société *</label><input class="input" name="company" value="{{ old('company', $customer->company) }}"></div>
    <div x-show="type === 'grossiste'"><label class="label">Statut grossiste</label><select class="input" name="wholesale_status">@foreach(['en_attente' => 'À valider', 'valide' => 'Validé (prix de gros)', 'refuse' => 'Refusé'] as $k => $l)<option value="{{ $k }}" @selected(old('wholesale_status', $customer->wholesale_status) === $k)>{{ $l }}</option>@endforeach</select></div>
    <p class="sm:col-span-2 text-xs text-slate-500">Le mot de passe n'est pas modifiable ici : le client le change lui-même avec « Mot de passe oublié ».</p>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary">Enregistrer</button><a href="{{ route('admin.customers.show', $customer) }}" class="btn-light">Annuler</a></div>
</form>
@endsection
