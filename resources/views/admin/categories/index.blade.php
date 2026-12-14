@extends('layouts.admin')
@section('title', 'Catégories')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="card overflow-x-auto lg:col-span-2">
        <table class="tbl">
            <thead><tr><th class="w-16">Ordre</th><th>Nom</th><th class="text-right">Produits</th><th></th></tr></thead>
            <tbody>
            @forelse($categories as $c)
                <tr>
                    <td class="text-slate-500">{{ $c->position }}</td>
                    <td><a href="{{ route('admin.categories.show', $c) }}" class="font-medium hover:text-brand-700">{{ $c->name }}</a><div class="text-xs text-slate-400">/categorie/{{ $c->slug }}</div></td>
                    <td class="text-right">{{ $c->products_count }}</td>
                    <td><x-admin.actions :show="route('admin.categories.show', $c)" :edit="route('admin.categories.edit', $c)" :delete="route('admin.categories.destroy', $c)" :name="'la catégorie « '.$c->name.' »'"
                        :warning="$c->products_count ? 'Elle contient '.$c->products_count.' produit(s) : la suppression sera refusée tant qu\'ils n\'ont pas été déplacés.' : null" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-slate-500 py-6">Aucune catégorie.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="card p-5 space-y-3">
        @csrf
        <h2 class="font-semibold">Nouvelle catégorie</h2>
        <input class="input" name="name" placeholder="Nom (ex. Climatisation)" required>
        <button class="btn-primary w-full">Ajouter</button>
    </form>
</div>
@endsection
