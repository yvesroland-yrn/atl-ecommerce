@extends('layouts.admin')
@section('title', $project->exists ? 'Modifier le projet' : 'Nouveau projet')
@section('content')
<form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="card p-6 grid md:grid-cols-3 gap-4 max-w-5xl">
    @csrf @if($project->exists) @method('PUT') @endif
    <div class="md:col-span-2"><label class="label">Titre *</label><input class="input" name="title" value="{{ old('title', $project->title) }}" required></div>
    <div><label class="label">Secteur</label><input class="input" name="sector" value="{{ old('sector', $project->sector) }}"></div>
    <div><label class="label">Client</label><input class="input" name="client" value="{{ old('client', $project->client) }}"></div>
    <div><label class="label">Lieu</label><input class="input" name="location" value="{{ old('location', $project->location) }}"></div>
    <div><label class="label">Date de livraison</label><input class="input" type="date" name="completed_on" value="{{ old('completed_on', $project->completed_on?->toDateString()) }}"></div>
    <div class="md:col-span-3"><label class="label">Résumé (une ou deux phrases)</label><input class="input" name="summary" maxlength="300" value="{{ old('summary', $project->summary) }}"></div>
    <div class="md:col-span-3"><label class="label">Description détaillée</label><textarea class="input" rows="7" name="description">{{ old('description', $project->description) }}</textarea></div>
    <div class="md:col-span-3"><label class="label">URL de la photo</label><input class="input" type="url" name="image_url" value="{{ old('image_url', $project->image_url) }}"></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))> Publié</label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))> Mis en avant</label>
    <div class="md:col-span-3 flex gap-2"><button class="btn-primary">Enregistrer</button><a href="{{ route('admin.projects.index') }}" class="btn-light">Annuler</a></div>
</form>
@if($project->exists)
<form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="mt-4" onsubmit="return confirm('Supprimer ce projet ?')">@csrf @method('DELETE')<button class="text-sm text-red-600 hover:underline">Supprimer ce projet</button></form>
@endif
@endsection
