@extends('layouts.admin')
@section('title', 'Fournisseurs')
@section('actions')<a href="{{ route('admin.suppliers.create') }}" class="btn-primary">+ Nouveau fournisseur</a>@endsection
@section('content')
<form class="card p-4 mb-4 flex gap-3"><input class="input flex-1" name="q" value="{{ request('q') }}" placeholder="Rechercher un fournisseur"><button class="btn-dark">Filtrer</button></form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Fournisseur</th><th>Contact</th><th>Pays</th><th class="text-right">Produits</th><th></th></tr></thead>
        <tbody>
        @forelse($suppliers as $s)
            <tr>
                <td><a href="{{ route('admin.suppliers.show', $s) }}" class="font-medium hover:text-brand-700">{{ $s->name }}</a></td>
                <td>{{ $s->contact_name ?? '—' }}<div class="text-xs text-slate-500">{{ collect([$s->phone, $s->email])->filter()->join(' · ') }}</div></td>
                <td>{{ $s->country ?? '—' }}</td>
                <td class="text-right">{{ $s->products_count }}</td>
                <td><x-admin.actions :show="route('admin.suppliers.show', $s)" :edit="route('admin.suppliers.edit', $s)" :delete="route('admin.suppliers.destroy', $s)" :name="$s->name"
                    :warning="$s->products_count ? $s->products_count.' produit(s) ne seront plus rattachés à ce fournisseur (ils restent en stock).' : null" /></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-slate-500 py-8">Aucun fournisseur.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $suppliers->links() }}</div>
@endsection
