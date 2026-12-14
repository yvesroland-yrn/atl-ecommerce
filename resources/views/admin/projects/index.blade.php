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
                <td class="font-medium">{{ $p->title }}@if($p->is_featured) <span class="badge bg-amber-100 text-amber-800">★</span>@endif</td>
                <td>{{ $p->sector ?? '—' }}</td><td>{{ $p->client ?? '—' }}</td><td>{{ $p->completed_on?->format('m/Y') ?? '—' }}</td>
                <td>@if($p->is_published)<span class="badge bg-emerald-100 text-emerald-700">Publié</span>@else<span class="badge bg-slate-200 text-slate-600">Masqué</span>@endif</td>
                <td class="text-right whitespace-nowrap"><a href="{{ route('projects.show', $p) }}" target="_blank" class="text-slate-500 hover:underline">Voir</a> <a href="{{ route('admin.projects.edit', $p) }}" class="text-brand-700 hover:underline ml-2">Modifier</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-slate-500 py-6">Aucun projet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
