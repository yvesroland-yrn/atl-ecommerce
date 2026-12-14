@extends('layouts.shop')
@section('title', 'À propos')
@section('content')
<div class="max-w-3xl mx-auto px-4 mt-8 prose">
    <h1 class="text-3xl font-bold mb-4">À propos de la Librairie ATL</h1>
    <p class="mb-4 text-slate-700 leading-relaxed">La Librairie ATL accompagne les lecteurs, les élèves et les familles avec un large choix de livres : manuels scolaires, littérature africaine et internationale, livres jeunesse, ouvrages religieux et développement personnel, ainsi que toutes les fournitures de papeterie.</p>
    <p class="mb-4 text-slate-700 leading-relaxed">Avec notre boutique en ligne, consultez la disponibilité des articles, commandez en quelques clics et choisissez la livraison à domicile ou le retrait en boutique. Le paiement se fait à la réception.</p>
    <a href="{{ route('catalog') }}" class="btn-primary">Découvrir le catalogue</a>
</div>
@endsection
