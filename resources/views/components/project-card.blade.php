@props(['project'])
@php($palettes = [['#e6f6f8', '#0f7f8c'], ['#fef6e7', '#b45309'], ['#eef2ff', '#4338ca'], ['#ecfdf3', '#15803d']])
@php([$bg, $fg] = $palettes[$project->id % count($palettes)])
<a href="{{ route('projects.show', $project) }}" class="group card overflow-hidden flex flex-col hover:border-slate-300 transition-colors">
    <div class="relative aspect-[16/10] overflow-hidden" style="background: {{ $bg }}; color: {{ $fg }}">
        @if($project->imageSrc())
            <img src="{{ $project->imageSrc() }}" alt="{{ $project->title }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
        @else
            <svg viewBox="0 0 200 120" class="absolute inset-0 w-full h-full opacity-40" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M0 100h200M20 100V60h40v40M70 100V40h50v60M130 100V70h50v30M80 40l20-20 20 20"/><path d="M90 55h10v10H90zM140 80h10v10h-10z"/></svg>
            <span class="absolute bottom-3 left-4 text-[10px] font-bold uppercase tracking-widest bg-white/80 rounded-full px-2 py-0.5">{{ $project->sector }}</span>
        @endif
    </div>
    <div class="p-5 flex-1">
        @if($project->sector)<p class="eyebrow text-brand-700">{{ $project->sector }}</p>@endif
        <h3 class="font-semibold text-lg tracking-tight leading-snug mt-1.5 group-hover:text-brand-700">{{ $project->title }}</h3>
        <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $project->summary }}</p>
        <p class="text-xs text-slate-500 mt-3">{{ collect([$project->location, $project->completed_on?->translatedFormat('F Y')])->filter()->join(' · ') }}</p>
    </div>
</a>
