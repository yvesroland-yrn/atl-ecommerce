@extends('layouts.admin')
@section('title', 'Devis '.$quote->number)
@section('actions')
    <x-admin.actions :edit="route('admin.quotes.edit', $quote)" :delete="route('admin.quotes.destroy', $quote)" :name="'la demande '.$quote->number" />
@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="card p-6 lg:col-span-2">
        <p class="text-sm text-slate-500">Reçue le {{ $quote->created_at->format('d/m/Y à H:i') }}</p>
        <h2 class="text-xl font-bold mt-1">{{ $quote->subject }}</h2>
        @if($quote->product)<p class="text-sm mt-2">Produit : <a class="text-brand-700 hover:underline" href="{{ route('product.show', $quote->product) }}" target="_blank">{{ $quote->product->title }}</a></p>@endif
        @if($quote->project)<p class="text-sm mt-2">Projet de référence : <a class="text-brand-700 hover:underline" href="{{ route('projects.show', $quote->project) }}" target="_blank">{{ $quote->project->title }}</a></p>@endif
        <div class="mt-4 whitespace-pre-line text-slate-700">{{ $quote->message }}</div>
    </div>
    <div class="space-y-4">
        <form method="POST" action="{{ route('admin.quotes.status', $quote) }}" class="card p-5 space-y-3">
            @csrf @method('PATCH')
            <h2 class="font-semibold">Statut</h2>
            <select name="status" class="input">@foreach(\App\Models\QuoteRequest::STATUSES as $k => [$label])<option value="{{ $k }}" @selected($quote->status === $k)>{{ $label }}</option>@endforeach</select>
            <button class="btn-primary w-full">Mettre à jour</button>
        </form>
        <div class="card p-5 text-sm space-y-1">
            <h2 class="font-semibold mb-2">Demandeur</h2>
            <p>{{ $quote->name }}@if($quote->company) · {{ $quote->company }}@endif</p>
            @if($quote->city)<p class="text-slate-500">{{ $quote->city }}</p>@endif
            @if($quote->email)<p><a class="text-brand-700" href="mailto:{{ $quote->email }}">{{ $quote->email }}</a></p>@endif
            <a class="btn-light w-full mt-2" href="tel:{{ $quote->phoneTel() }}">📞 {{ $quote->phone }}</a>
            <a class="btn-light w-full" target="_blank" rel="noopener" href="{{ $quote->phoneWhatsapp() }}">💬 WhatsApp</a>
        </div>
    </div>
</div>
@endsection
