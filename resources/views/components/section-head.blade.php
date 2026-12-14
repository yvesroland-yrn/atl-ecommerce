@props(['title', 'count' => null, 'link' => null, 'linkLabel' => 'Voir plus', 'scroller' => null])
<div class="flex items-center justify-between gap-3 mb-4">
    <div class="flex items-center gap-3 min-w-0">
        <h2 class="section-title truncate">{{ $title }}</h2>
        @if($count)<span class="count-badge whitespace-nowrap">{{ $count }}</span>@endif
    </div>
    <div class="flex items-center gap-1 rounded-full bg-white border border-slate-200 px-1 py-1 shrink-0">
        @if($link)<a href="{{ $link }}" class="px-3 py-1 text-sm font-semibold text-brand-700 hover:underline">{{ $linkLabel }}</a>@endif
        @if($scroller)
            <button type="button" class="w-8 h-8 grid place-items-center rounded-full hover:bg-slate-100" aria-label="Précédent" @click="$refs.{{ $scroller }}.scrollBy({ left: -$refs.{{ $scroller }}.clientWidth * .8, behavior: 'smooth' })">‹</button>
            <button type="button" class="w-8 h-8 grid place-items-center rounded-full hover:bg-slate-100" aria-label="Suivant" @click="$refs.{{ $scroller }}.scrollBy({ left: $refs.{{ $scroller }}.clientWidth * .8, behavior: 'smooth' })">›</button>
        @endif
    </div>
</div>
