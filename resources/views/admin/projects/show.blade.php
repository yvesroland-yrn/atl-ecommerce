@extends('layouts.admin')
@section('title', $project->title)
@section('actions')
    <x-admin.actions :edit="route('admin.projects.edit', $project)" :delete="route('admin.projects.destroy', $project)" :name="$project->title">
        <a href="{{ route('projects.show', $project) }}" target="_blank" class="act-btn text-slate-600 hover:bg-slate-100">↗ <span>Sur le site</span></a>
    </x-admin.actions>
@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="card overflow-hidden lg:col-span-2">
        @if($project->imageSrc())<img src="{{ $project->imageSrc() }}" alt="{{ $project->title }}" class="w-full aspect-[16/7] object-cover bg-brand-50">@endif
        <div class="p-6">
            <div class="flex flex-wrap gap-2">
                @if($project->is_published)<span class="badge bg-emerald-100 text-emerald-700">Publié</span>@else<span class="badge bg-slate-200 text-slate-600">Masqué</span>@endif
                @if($project->is_featured)<span class="badge bg-amber-100 text-amber-800">Mis en avant</span>@endif
            </div>
            @if($project->summary)<p class="mt-3 text-lg text-slate-800">{{ $project->summary }}</p>@endif
            @if($project->description)<div class="mt-4 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $project->description }}</div>@endif
        </div>
    </div>
    <div class="space-y-4">
        <dl class="card p-5 text-sm space-y-3">
            <div><dt class="text-slate-500">Secteur</dt><dd class="font-medium">{{ $project->sector ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Client</dt><dd class="font-medium">{{ $project->client ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Lieu</dt><dd class="font-medium">{{ $project->location ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Livré le</dt><dd class="font-medium">{{ $project->completed_on?->format('d/m/Y') ?? '—' }}</dd></div>
        </dl>
        <div class="card p-5 text-sm">
            <h2 class="font-semibold mb-2">Devis demandés à partir de ce projet</h2>
            @forelse($quotes as $q)
                <a href="{{ route('admin.quotes.show', $q) }}" class="flex justify-between gap-2 py-1.5 hover:text-brand-700"><span class="truncate">{{ $q->name }}</span><span class="badge {{ $q->statusClass() }}">{{ $q->statusLabel() }}</span></a>
            @empty
                <p class="text-slate-500">Aucun pour l'instant.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
