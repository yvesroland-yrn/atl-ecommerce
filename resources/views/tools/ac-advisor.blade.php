@extends('layouts.shop')
@section('title', 'Quel climatiseur pour ma pièce ?')
@section('content')
@php
    $rooms = [
        ['chambre', 'Chambre', 450, '<path d="M3 18v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6M3 18h18M3 21v-3M21 21v-3M6 10V7a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/>'],
        ['salon', 'Salon / séjour', 500, '<path d="M4 11V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3"/><path d="M2 13a2 2 0 0 1 4 0v2h12v-2a2 2 0 0 1 4 0v5H2z"/><path d="M5 18v2M19 18v2"/>'],
        ['bureau', 'Bureau', 550, '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>'],
        ['reunion', 'Salle de réunion', 600, '<circle cx="12" cy="7" r="3"/><path d="M5 21v-1a7 7 0 0 1 14 0v1"/><circle cx="4" cy="10" r="2"/><circle cx="20" cy="10" r="2"/>'],
        ['commerce', 'Boutique / commerce', 650, '<path d="M4 9h16l-1-5H5zM5 9v11h14V9"/><path d="M10 20v-6h4v6"/>'],
    ];
@endphp
<div class="max-w-7xl mx-auto px-4 mt-6"
     x-data="acAdvisor(@js($units), @js(collect($rooms)->mapWithKeys(fn ($r) => [$r[0] => ['label' => $r[1], 'rate' => $r[2]]])))">

    {{-- En-tête --}}
    <section class="relative overflow-hidden rounded-3xl bg-linear-to-br from-brand-950 via-brand-800 to-brand-600 text-white px-6 py-8 sm:px-10 sm:py-10">
        <div class="absolute -right-10 -top-10 w-64 h-64 rounded-full bg-white/5"></div>
        <div class="absolute right-24 -bottom-16 w-48 h-48 rounded-full bg-amber-400/10"></div>
        <div class="relative max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-400 text-brand-950 text-xs font-bold px-3 py-1 uppercase tracking-wide">Nouveau · Gratuit</span>
            <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold leading-tight">Quel climatiseur <span class="text-amber-300">pour ma pièce ?</span></h1>
            <p class="mt-2 text-white/80">Répondez à 4 questions : notre assistant calcule la puissance qu'il vous faut et vous propose le climatiseur ATL adapté. Ni trop faible (il tournerait sans refroidir), ni trop puissant (vous payeriez pour rien).</p>
        </div>
    </section>

    <div class="grid lg:grid-cols-5 gap-6 mt-6">
        {{-- Questions --}}
        <div class="lg:col-span-3 space-y-5">
            <div class="panel p-5 sm:p-6">
                <p class="text-xs font-bold text-brand-700 uppercase tracking-wide">Étape 1</p>
                <h2 class="text-lg font-bold mt-0.5">Quel type de pièce ?</h2>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mt-4">
                    @foreach($rooms as [$key, $label, $rate, $icon])
                        <button type="button" @click="room='{{ $key }}'"
                                :class="room==='{{ $key }}' ? 'border-brand-700 bg-brand-50 text-brand-800 ring-2 ring-brand-700/20' : 'border-slate-200 hover:border-brand-300 text-slate-700'"
                                class="flex flex-col items-center gap-2 rounded-2xl border bg-white px-2 py-4 text-sm font-semibold transition">
                            <svg viewBox="0 0 24 24" class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                            <span class="text-center leading-tight">{{ $label }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="panel p-5 sm:p-6">
                <p class="text-xs font-bold text-brand-700 uppercase tracking-wide">Étape 2</p>
                <div class="flex items-end justify-between gap-4">
                    <h2 class="text-lg font-bold mt-0.5">Quelle surface ?</h2>
                    <p class="text-3xl font-extrabold text-brand-700"><span x-text="area"></span> <span class="text-base font-semibold text-slate-500">m²</span></p>
                </div>
                <input type="range" min="6" max="150" step="1" x-model.number="area" class="w-full mt-4 accent-brand-700" aria-label="Surface en m²">
                <div class="flex justify-between text-xs text-slate-400"><span>6 m²</span><span>150 m²</span></div>
                <details class="mt-3 text-sm">
                    <summary class="cursor-pointer text-brand-700 font-semibold">Je ne connais pas la surface : longueur × largeur</summary>
                    <div class="flex items-center gap-2 mt-3">
                        <input type="number" min="1" step="0.1" x-model.number="len" class="input w-28" placeholder="Longueur" aria-label="Longueur en mètres">
                        <span class="text-slate-400">×</span>
                        <input type="number" min="1" step="0.1" x-model.number="wid" class="input w-28" placeholder="Largeur" aria-label="Largeur en mètres">
                        <span class="text-slate-500">m</span>
                        <button type="button" class="btn-light" @click="if(len&&wid){area=Math.min(150,Math.max(6,Math.round(len*wid)))}">Calculer</button>
                    </div>
                </details>
            </div>

            <div class="panel p-5 sm:p-6">
                <p class="text-xs font-bold text-brand-700 uppercase tracking-wide">Étape 3</p>
                <h2 class="text-lg font-bold mt-0.5">La pièce reçoit-elle beaucoup de soleil ?</h2>
                <div class="grid sm:grid-cols-3 gap-3 mt-4">
                    <template x-for="s in suns" :key="s.key">
                        <button type="button" @click="sun=s.key"
                                :class="sun===s.key ? 'border-brand-700 bg-brand-50 ring-2 ring-brand-700/20' : 'border-slate-200 hover:border-brand-300'"
                                class="text-left rounded-2xl border bg-white px-4 py-3 transition">
                            <span class="text-2xl" x-text="s.emoji"></span>
                            <span class="block font-semibold mt-1" x-text="s.label"></span>
                            <span class="block text-xs text-slate-500" x-text="s.hint"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="panel p-5 sm:p-6 grid sm:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-bold text-brand-700 uppercase tracking-wide">Étape 4</p>
                    <h2 class="text-lg font-bold mt-0.5">Combien de personnes ?</h2>
                    <div class="flex items-center gap-3 mt-4">
                        <button type="button" class="icon-btn" @click="people=Math.max(1,people-1)" aria-label="Moins">−</button>
                        <span class="text-3xl font-extrabold w-12 text-center" x-text="people"></span>
                        <button type="button" class="icon-btn" @click="people=Math.min(40,people+1)" aria-label="Plus">+</button>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">En même temps, en général.</p>
                </div>
                <div>
                    <h2 class="text-lg font-bold mt-4 sm:mt-5">Utilisation par jour</h2>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <template x-for="u in usages" :key="u.key">
                            <button type="button" @click="usage=u.key"
                                    :class="usage===u.key ? 'bg-brand-700 text-white border-brand-700' : 'bg-white border-slate-200 hover:border-brand-300'"
                                    class="rounded-full border px-4 py-2 text-sm font-semibold transition" x-text="u.label"></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Résultat --}}
        <aside class="lg:col-span-2">
            <div class="panel p-5 sm:p-6 lg:sticky lg:top-24">
                <p class="text-xs font-bold text-brand-700 uppercase tracking-wide">Notre recommandation</p>
                <div class="mt-3 rounded-2xl bg-brand-50 p-4 flex items-center gap-4">
                    <div class="relative w-24 h-24 shrink-0">
                        <svg viewBox="0 0 36 36" class="w-24 h-24 -rotate-90">
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#e0e2ff" stroke-width="3.2"/>
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#1800a6" stroke-width="3.2" stroke-linecap="round"
                                    :stroke-dasharray="gauge + ' 100'" style="transition: stroke-dasharray .4s"/>
                        </svg>
                        <div class="absolute inset-0 grid place-items-center text-center leading-none">
                            <span><span class="block text-xl font-extrabold text-brand-800" x-text="cvLabel(target)"></span><span class="text-[10px] text-slate-500 font-semibold">CV</span></span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Puissance conseillée</p>
                        <p class="text-2xl font-extrabold text-slate-900"><span x-text="fmt(target)"></span> BTU</p>
                        <p class="text-xs text-slate-500 mt-1">Besoin calculé : <span x-text="fmt(need)"></span> BTU</p>
                    </div>
                </div>

                <ul class="mt-4 space-y-1.5 text-sm text-slate-600">
                    <li class="flex justify-between"><span x-text="rooms[room].label + ' de ' + area + ' m²'"></span><span class="font-semibold" x-text="fmt(base) + ' BTU'"></span></li>
                    <li class="flex justify-between" x-show="sunDelta !== 0"><span x-text="'Ensoleillement : ' + suns.find(s=>s.key===sun).label.toLowerCase()"></span><span class="font-semibold" x-text="(sunDelta>0?'+':'−') + fmt(Math.abs(sunDelta))"></span></li>
                    <li class="flex justify-between" x-show="peopleDelta > 0"><span x-text="people + ' personnes'"></span><span class="font-semibold" x-text="'+' + fmt(peopleDelta)"></span></li>
                </ul>

                <template x-if="pick">
                    <div class="mt-5 border-t border-slate-100 pt-5">
                        <p class="text-sm font-semibold text-slate-700" x-text="qty > 1 ? 'Grande surface : ' + qty + ' appareils conseillés' : 'Le climatiseur ATL qu\'il vous faut'"></p>
                        <a :href="pick.url" class="mt-3 flex gap-4 items-center rounded-2xl border border-slate-200 p-3 hover:border-brand-300 transition">
                            <img :src="pick.image" :alt="pick.title" class="w-24 h-24 rounded-xl object-cover bg-brand-50" x-show="pick.image">
                            <div class="min-w-0">
                                <span x-show="pick.inverter" class="inline-block rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold px-2 py-0.5">Inverter · économe</span>
                                <p class="font-bold text-slate-900 leading-snug mt-1"><span x-show="qty>1" x-text="qty + ' × '"></span><span x-text="pick.title"></span></p>
                                <p class="text-lg font-extrabold text-brand-700" x-text="pick.price_label"></p>
                                <p class="text-xs text-slate-400 line-through" x-show="pick.old_label" x-text="pick.old_label"></p>
                            </div>
                        </a>
                        <p x-show="tip" class="mt-3 text-sm rounded-xl bg-amber-50 text-amber-900 px-3 py-2" x-text="tip"></p>
                        <div class="mt-4 grid gap-2">
                            <form method="POST" :action="pick.cart" x-show="pick.stock > 0">@csrf
                                <input type="hidden" name="quantity" :value="qty">
                                <button class="btn-primary w-full py-3!" x-text="qty > 1 ? 'Ajouter les ' + qty + ' au panier' : 'Ajouter au panier'"></button>
                            </form>
                            <a :href="quoteUrl" class="btn-accent w-full text-center py-3!">Devis avec installation</a>
                            @if(config('shop.whatsapp'))
                                <a :href="waUrl" target="_blank" rel="noopener" class="btn-light w-full text-center">Demander conseil sur WhatsApp</a>
                            @endif
                        </div>
                        <template x-if="alts.length">
                            <div class="mt-5">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Autres choix possibles</p>
                                <template x-for="a in alts" :key="a.id">
                                    <a :href="a.url" class="mt-2 flex justify-between gap-3 text-sm hover:text-brand-700">
                                        <span class="truncate" x-text="a.title"></span><span class="font-semibold shrink-0" x-text="a.price_label"></span>
                                    </a>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="!pick">
                    <div class="mt-5 border-t border-slate-100 pt-5 text-sm text-slate-600">
                        Aucun climatiseur n'est en ligne pour le moment.
                        <a :href="quoteUrl" class="btn-accent w-full text-center mt-3">Demander un devis</a>
                    </div>
                </template>
                <p class="mt-4 text-[11px] text-slate-400 leading-snug">Estimation pour une hauteur sous plafond d'environ 2,70 m. Pour un projet complet (immeuble, hôtel…), nos techniciens réalisent un bilan thermique gratuit sur place.</p>
            </div>
        </aside>
    </div>
</div>

<script>
function acAdvisor(units, rooms) {
    const SIZES = [[9000, '1'], [12000, '1,5'], [18000, '2'], [24000, '3'], [36000, '4'], [48000, '5']];
    return {
        units, rooms,
        room: 'chambre', area: 16, sun: 'normal', people: 2, usage: 'moyen', len: null, wid: null,
        suns: [
            { key: 'ombre', emoji: '🌥️', label: 'Ombragée', hint: 'Peu de soleil, au nord ou au rez-de-chaussée', f: -0.1 },
            { key: 'normal', emoji: '⛅', label: 'Normale', hint: 'Soleil une partie de la journée', f: 0 },
            { key: 'fort', emoji: '☀️', label: 'Très ensoleillée', hint: 'Plein soleil, grandes vitres ou dernier étage', f: 0.2 },
        ],
        usages: [
            { key: 'court', label: 'Moins de 6 h' },
            { key: 'moyen', label: '6 à 10 h' },
            { key: 'long', label: 'Plus de 10 h' },
        ],
        get base() { return this.area * this.rooms[this.room].rate },
        get sunDelta() { return Math.round(this.base * this.suns.find(s => s.key === this.sun).f) },
        get peopleDelta() { return Math.max(0, this.people - 2) * 500 },
        get need() { return Math.round((this.base + this.sunDelta + this.peopleDelta) / 100) * 100 },
        get maxBtu() { return this.units.length ? Math.max(...this.units.map(u => u.btu)) : 24000 },
        get qty() { return Math.max(1, Math.ceil(this.need / this.maxBtu)) },
        get perUnit() { return this.need / this.qty },
        get target() {
            const sizes = this.units.length ? [...new Set(this.units.map(u => u.btu))].sort((a, b) => a - b) : SIZES.map(s => s[0]);
            const t = sizes.find(b => b >= this.perUnit) ?? sizes[sizes.length - 1];
            return t * this.qty;
        },
        get gauge() { return Math.min(100, Math.round(this.need / Math.max(this.need, this.target) * 100)) },
        get candidates() { return this.units.filter(u => u.btu === this.target / this.qty) },
        get pick() {
            const list = [...this.candidates].sort((a, b) => {
                const wantInv = this.usage !== 'court';
                if (wantInv && a.inverter !== b.inverter) return a.inverter ? -1 : 1;
                return a.price - b.price;
            });
            return list.find(u => u.stock >= this.qty) ?? list[0] ?? null;
        },
        get alts() {
            if (!this.pick) return [];
            const others = this.units.filter(u => u.id !== this.pick.id && (u.btu === this.pick.btu || u.btu > this.pick.btu));
            return others.slice(0, 2);
        },
        get tip() {
            if (!this.pick) return '';
            if (this.usage !== 'court' && this.pick.inverter) return 'Vous l\'utiliserez longtemps chaque jour : un modèle Inverter consomme nettement moins et rembourse vite sa différence de prix.';
            if (this.usage !== 'court' && !this.pick.inverter) return 'Pour un usage long, un modèle Inverter est plus économe : demandez-nous conseil.';
            if (this.qty > 1) return 'Plusieurs appareils répartissent mieux le froid dans une grande pièce. Nos techniciens peuvent passer vérifier.';
            return '';
        },
        cvLabel(btu) {
            const per = btu / this.qty, m = SIZES.find(s => s[0] === per);
            const one = m ? m[1] : (per / 9000).toFixed(1).replace('.', ',');
            return this.qty > 1 ? this.qty + '×' + one : one;
        },
        fmt(n) { return new Intl.NumberFormat('fr-FR').format(n).replace(/ | /g, ' ') },
        get summary() {
            return `${this.rooms[this.room].label} de ${this.area} m², ensoleillement ${this.suns.find(s => s.key === this.sun).label.toLowerCase()}, ${this.people} personne(s), utilisation ${this.usages.find(u => u.key === this.usage).label.toLowerCase()} par jour. Puissance conseillée : ${this.fmt(this.target)} BTU` + (this.pick ? ` (${this.qty > 1 ? this.qty + ' × ' : ''}${this.pick.title}).` : '.');
        },
        get quoteUrl() {
            const p = new URLSearchParams({ sujet: 'Climatisation : ' + this.rooms[this.room].label.toLowerCase() + ' de ' + this.area + ' m²', besoin: this.summary + '\n\nJe souhaite un devis avec installation.' });
            return @js(route('quotes.create')) + '?' + p.toString();
        },
        get waUrl() {
            return 'https://wa.me/' + @js((string) config('shop.whatsapp')) + '?text=' + encodeURIComponent('Bonjour ATL Electronics, j\'ai utilisé votre assistant climatisation. ' + this.summary);
        },
    };
}
</script>
@endsection
