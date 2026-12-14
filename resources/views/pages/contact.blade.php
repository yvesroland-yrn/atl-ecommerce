@extends('layouts.shop')
@section('title', 'Contact')
@section('content')
<div class="max-w-3xl mx-auto px-4 mt-8">
    <h1 class="text-3xl font-bold mb-6">Contact</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="card p-5"><p class="text-2xl">📍</p><p class="font-semibold mt-2">Adresse</p><p class="text-slate-600">{{ config('shop.address') }}</p></div>
        <div class="card p-5"><p class="text-2xl">🕗</p><p class="font-semibold mt-2">Horaires</p><p class="text-slate-600">{{ config('shop.hours') }}</p></div>
        <div class="card p-5"><p class="text-2xl">📞</p><p class="font-semibold mt-2">Téléphone</p><a class="text-brand-700" href="tel:{{ preg_replace('/\s+/', '', config('shop.phone')) }}">{{ config('shop.phone') }}</a></div>
        <div class="card p-5"><p class="text-2xl">💬</p><p class="font-semibold mt-2">WhatsApp</p><a class="text-brand-700" href="https://wa.me/{{ config('shop.whatsapp') }}" target="_blank" rel="noopener">Écrire sur WhatsApp</a></div>
        <div class="card p-5 sm:col-span-2"><p class="text-2xl">✉️</p><p class="font-semibold mt-2">E-mail</p><a class="text-brand-700" href="mailto:{{ config('shop.email') }}">{{ config('shop.email') }}</a></div>
    </div>
</div>
@endsection
