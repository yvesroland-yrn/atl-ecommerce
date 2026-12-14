@props(['title', 'count' => null, 'link' => null, 'linkLabel' => 'Voir plus', 'scroller' => null])
<div class="flex items-center justify-between gap-3 mb-4">
    <div class="flex items-baseline gap-3 min-w-0">
        <h2 class="section-title truncate">{{ $title }}</h2>
        @if($count)<span class="count-badge whitespace-nowrap">{{ $count }}</span>@endif
    </div>
    <div class="flex items-center gap-2 shrink-0">
        @if($link)<a href="{{ $link }}" class="text-sm font-semibold text-brand-700 hover:text-brand-900 inline-flex items-center gap-1 mr-1">{{ $linkLabel }} <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>@endif
        @if($scroller)
            <button type="button" class="icon-btn w-9! h-9!" aria-label="Précédent" @click="$refs.{{ $scroller }}.scrollBy({ left: -$refs.{{ $scroller }}.clientWidth * .8, behavior: 'smooth' })"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
            <button type="button" class="icon-btn w-9! h-9!" aria-label="Suivant" @click="$refs.{{ $scroller }}.scrollBy({ left: $refs.{{ $scroller }}.clientWidth * .8, behavior: 'smooth' })"><svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
        @endif
    </div>
</div>
