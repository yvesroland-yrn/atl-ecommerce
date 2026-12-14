@extends('layouts.shop')
@section('title', $category?->name ?? (request('q') ? 'Recherche' : 'Catalogue'))
@section('content')
<div class="max-w-7xl mx-auto px-4 mt-6">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold">{{ $category?->name ?? 'Catalogue' }}</h1>
            <p class="text-slate-500 text-sm">
                {{ $products->total() }} article(s)@if(request('q')) pour « {{ request('q') }} »@endif
            </p>
        </div>
        <form class="flex flex-wrap gap-2 items-center">
            @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="dispo" value="1" @checked(request('dispo')) onchange="this.form.submit()"> Disponibles uniquement</label>
            <select name="sort" class="input w-auto!" onchange="this.form.submit()">
                <option value="">Plus récents</option>
                <option value="prix_asc" @selected(request('sort') === 'prix_asc')>Prix croissant</option>
                <option value="prix_desc" @selected(request('sort') === 'prix_desc')>Prix décroissant</option>
                <option value="titre" @selected(request('sort') === 'titre')>Titre A → Z</option>
            </select>
        </form>
    </div>
    <div class="flex gap-2 flex-wrap mb-6">
        <a href="{{ route('catalog', request()->only('q')) }}" class="badge px-3! py-1! {{ $category ? 'bg-white border border-slate-300' : 'bg-slate-900 text-white' }}">Tout</a>
        @foreach($categories as $c)
            <a href="{{ route('catalog.category', [$c] + request()->only('q')) }}" class="badge px-3! py-1! {{ $category?->id === $c->id ? 'bg-slate-900 text-white' : 'bg-white border border-slate-300' }}">{{ $c->name }}</a>
        @endforeach
    </div>
    @if($products->isEmpty())
        <div class="card p-10 text-center text-slate-500">Aucun article ne correspond à votre recherche.</div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $p)<x-product-card :product="$p" />@endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
</div>
@endsection
