@extends('layouts.shop')
@section('title', 'Nos réalisations')
@section('content')
<div class="max-w-7xl mx-auto px-4 mt-6">
    <h1 class="text-3xl font-bold">Nos réalisations</h1>
    <p class="text-slate-600 mt-1 mb-6">Quelques projets menés de l'étude à la mise en service.</p>
    @if($sectors->isNotEmpty())
    <div class="flex gap-2 flex-wrap mb-6">
        <a href="{{ route('projects.index') }}" class="badge px-3! py-1! {{ request('secteur') ? 'bg-white border border-slate-300' : 'bg-slate-900 text-white' }}">Tous</a>
        @foreach($sectors as $s)<a href="{{ route('projects.index', ['secteur' => $s]) }}" class="badge px-3! py-1! {{ request('secteur') === $s ? 'bg-slate-900 text-white' : 'bg-white border border-slate-300' }}">{{ $s }}</a>@endforeach
    </div>
    @endif
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($projects as $project)<x-project-card :project="$project" />@empty<p class="text-slate-500">Aucune réalisation publiée pour le moment.</p>@endforelse
    </div>
    <div class="mt-8">{{ $projects->links() }}</div>
</div>
@endsection
