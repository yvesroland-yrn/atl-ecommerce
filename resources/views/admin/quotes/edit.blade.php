@extends('layouts.admin')
@section('title', 'Modifier la demande '.$quote->number)
@section('content')
<form method="POST" action="{{ route('admin.quotes.update', $quote) }}" class="card p-6 grid sm:grid-cols-2 gap-4 max-w-3xl">
    @csrf @method('PUT')
    <div><label class="label">Nom *</label><input class="input" name="name" value="{{ old('name', $quote->name) }}" required></div>
    <div><label class="label">Société</label><input class="input" name="company" value="{{ old('company', $quote->company) }}"></div>
    <div><label class="label">Téléphone *</label><input class="input" type="tel" name="phone" value="{{ old('phone', $quote->phone) }}" required></div>
    <div><label class="label">E-mail</label><input class="input" type="email" name="email" value="{{ old('email', $quote->email) }}"></div>
    <div><label class="label">Ville</label><input class="input" name="city" value="{{ old('city', $quote->city) }}"></div>
    <div><label class="label">Statut</label><select class="input" name="status">@foreach(\App\Models\QuoteRequest::STATUSES as $k => [$label])<option value="{{ $k }}" @selected(old('status', $quote->status) === $k)>{{ $label }}</option>@endforeach</select></div>
    <div class="sm:col-span-2"><label class="label">Objet *</label><input class="input" name="subject" value="{{ old('subject', $quote->subject) }}" required></div>
    <div class="sm:col-span-2"><label class="label">Besoin *</label><textarea class="input" rows="6" name="message" required>{{ old('message', $quote->message) }}</textarea></div>
    <div class="sm:col-span-2 flex gap-2"><button class="btn-primary">Enregistrer</button><a href="{{ route('admin.quotes.show', $quote) }}" class="btn-light">Annuler</a></div>
</form>
@endsection
