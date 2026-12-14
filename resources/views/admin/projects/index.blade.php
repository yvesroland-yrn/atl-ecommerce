@extends('layouts.admin')
@section('title', 'Réalisations')
@section('actions')<a href="{{ route('admin.projects.create') }}" class="btn-primary">+ Nouveau projet</a>@endsection
@section('content')
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Projet</th><th>Secteur</th><th>Client</th><th>Livré</th><th>Visibilité</th><th></th></tr></thead>
        <tbody>
        @forelse($projects as $p)
            <tr>
                <td><a href="{{ route('admin.projects.show', $p) }}" class="font-medium hover:text-brand-700">{{ $p->title }}</a>@if($p->is_featured) <span class="badge bg-amber-100 text-amber-800">★</span>@endif</td>
                <td>{{ $p->sector ?? '—' }}</td><td>{{ $p->client ?? '—' }}</td><td>{{ $p->completed_on?->format('m/Y') ?? '—' }}</td>
                <td>@if($p->is_published)<span class="badge bg-emerald-100 text-emerald-700">Publié</span>@else<span class="badge bg-slate-200 text-slate-600">Masqué</span>@endif</td>
                <td><x-admin.actions :show="route('admin.projects.show', $p)" :edit="route('admin.projects.edit', $p)" :delete="route('admin.projects.destroy', $p)" :name="$p->title" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-slate-500 py-6">Aucun projet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
