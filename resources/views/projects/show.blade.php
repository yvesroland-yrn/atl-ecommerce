@extends('layouts.shop')
@section('title', $project->title)
@section('description', $project->summary)
@section('content')
<div class="max-w-5xl mx-auto px-4 mt-6">
    <nav class="text-sm text-slate-500 mb-4"><a href="{{ route('projects.index') }}" class="hover:underline">Réalisations</a> › {{ $project->title }}</nav>
    @if($project->sector)<p class="text-sm font-semibold text-brand-700">{{ $project->sector }}</p>@endif
    <h1 class="text-3xl md:text-4xl font-bold leading-tight mt-1">{{ $project->title }}</h1>
    @if($project->summary)<p class="text-lg text-slate-600 mt-3">{{ $project->summary }}</p>@endif
    <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 card p-5 mt-6 text-sm">
        @if($project->client)<div><dt class="text-slate-500">Client</dt><dd class="font-medium">{{ $project->client }}</dd></div>@endif
        @if($project->location)<div><dt class="text-slate-500">Lieu</dt><dd class="font-medium">{{ $project->location }}</dd></div>@endif
        @if($project->completed_on)<div><dt class="text-slate-500">Livré en</dt><dd class="font-medium">{{ $project->completed_on->translatedFormat('F Y') }}</dd></div>@endif
    </dl>
    @if($project->imageSrc())<img src="{{ $project->imageSrc() }}" alt="{{ $project->title }}" class="w-full rounded-xl mt-6">@endif
    @if($project->description)<div class="mt-8 text-slate-700 leading-relaxed whitespace-pre-line">{{ $project->description }}</div>@endif
    <div class="mt-10 rounded-xl bg-slate-900 text-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="font-semibold">Un projet similaire ? Parlons-en.</p>
        <a href="{{ route('quotes.create', ['projet' => $project->slug]) }}" class="btn-primary">Demander un devis</a>
    </div>
    @if($others->isNotEmpty())
        <h2 class="text-2xl font-bold mt-14 mb-5">Autres réalisations</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">@foreach($others as $o)<x-project-card :project="$o" />@endforeach</div>
    @endif
</div>
@endsection
