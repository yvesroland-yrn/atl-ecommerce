@extends('layouts.admin')
@section('title', 'Modifier la catégorie')
@section('content')
<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="card p-6 grid sm:grid-cols-3 gap-4 max-w-2xl">
    @csrf @method('PUT')
    <div class="sm:col-span-2"><label class="label">Nom *</label><input class="input" name="name" value="{{ old('name', $category->name) }}" required></div>
    <div><label class="label">Ordre d'affichage</label><input class="input" type="number" min="0" name="position" value="{{ old('position', $category->position) }}"></div>
    <p class="sm:col-span-3 text-xs text-slate-500">L'adresse de la page (/categorie/…) suit le nom.</p>
    <div class="sm:col-span-3 flex gap-2"><button class="btn-primary">Enregistrer</button><a href="{{ route('admin.categories.index') }}" class="btn-light">Annuler</a></div>
</form>
@endsection
