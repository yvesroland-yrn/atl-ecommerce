@extends('layouts.shop')
@section('title', 'À propos')
@section('content')
<div class="max-w-3xl mx-auto px-4 mt-8">
    <h1 class="text-3xl font-bold mb-4">À propos de {{ config('shop.name') }}</h1>
    <p class="mb-4 text-slate-700 leading-relaxed">{{ config('shop.name') }} fournit du matériel professionnel et réalise des projets clés en main pour les entreprises, les administrations et les particuliers : étude du besoin, fourniture du matériel, installation par nos techniciens, puis maintenance.</p>
    <p class="mb-6 text-slate-700 leading-relaxed">Sur ce site, vous pouvez commander directement le matériel en stock, consulter nos réalisations et nous demander un devis pour un projet sur mesure.</p>
    <div class="flex flex-wrap gap-3"><a href="{{ route('projects.index') }}" class="btn-primary">Voir nos réalisations</a><a href="{{ route('quotes.create') }}" class="btn-light">Demander un devis</a></div>
</div>
@endsection
