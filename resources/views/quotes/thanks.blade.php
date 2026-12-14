@extends('layouts.shop')
@section('title', 'Demande envoyée')
@section('content')
<div class="max-w-xl mx-auto px-4 mt-16 text-center">
    <div class="text-5xl">✅</div>
    <h1 class="text-3xl font-bold mt-4">Merci, votre demande est bien reçue</h1>
    <p class="text-slate-600 mt-3">Numéro de demande : <strong class="font-mono">{{ $number }}</strong>. Un conseiller vous rappelle sous 48 h.</p>
    <a href="{{ route('catalog') }}" class="btn-primary mt-8">Continuer sur le site</a>
</div>
@endsection
