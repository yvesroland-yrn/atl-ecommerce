@extends('layouts.admin')
@section('title', 'Demandes de devis')
@section('content')
<form class="card p-4 mb-4 flex gap-3 max-w-md">
    <select class="input" name="status"><option value="">Tous les statuts</option>
        @foreach(\App\Models\QuoteRequest::STATUSES as $k => [$label])<option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>@endforeach
    </select><button class="btn-dark">Filtrer</button>
</form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>N°</th><th>Date</th><th>Demandeur</th><th>Objet</th><th>Statut</th></tr></thead>
        <tbody>
        @forelse($quotes as $q)
            <tr class="hover:bg-slate-50">
                <td><a href="{{ route('admin.quotes.show', $q) }}" class="font-mono text-amber-700 hover:underline">{{ $q->number }}</a></td>
                <td class="whitespace-nowrap">{{ $q->created_at->format('d/m H:i') }}</td>
                <td>{{ $q->name }}@if($q->company)<div class="text-xs text-slate-500">{{ $q->company }}</div>@endif</td>
                <td>{{ $q->subject }}</td>
                <td><span class="badge {{ $q->statusClass() }}">{{ $q->statusLabel() }}</span></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-slate-500 py-6">Aucune demande.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $quotes->links() }}</div>
@endsection
