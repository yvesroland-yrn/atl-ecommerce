@extends('layouts.admin')
@section('title', 'Catégorie : '.$category->name)
@section('actions')
    <x-admin.actions :edit="route('admin.categories.edit', $category)" :delete="route('admin.categories.destroy', $category)" :name="'la catégorie « '.$category->name.' »'"
        :warning="$category->products_count ? 'Elle contient '.$category->products_count.' produit(s) : la suppression sera refusée.' : null">
        <a href="{{ route('catalog.category', $category) }}" target="_blank" class="act-btn text-slate-600 hover:bg-slate-100">↗ <span>Sur le site</span></a>
    </x-admin.actions>
@endsection
@section('content')
<div class="card overflow-x-auto">
    <div class="px-5 py-4 flex items-center justify-between"><h2 class="font-bold">{{ $category->products_count }} produit(s)</h2><a href="{{ route('admin.products.create') }}" class="btn-primary text-sm!">+ Nouveau produit</a></div>
    <table class="tbl">
        <thead><tr><th></th><th>Produit</th><th class="text-right">Prix</th><th class="text-right">Stock</th><th></th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td class="w-12"><x-cover :product="$p" size="sm" class="w-10! rounded-lg!" /></td>
                <td><a href="{{ route('admin.products.show', $p) }}" class="font-medium hover:text-brand-700">{{ $p->title }}</a><div class="text-xs text-slate-500">{{ $p->brand }} {{ $p->sku }}</div></td>
                <td class="text-right">{{ fcfa($p->price) }}</td>
                <td class="text-right font-semibold {{ $p->isLowStock() ? 'text-amber-600' : '' }}">{{ $p->stock }}</td>
                <td><x-admin.actions :show="route('admin.products.show', $p)" :edit="route('admin.products.edit', $p)" /></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-slate-500 py-6">Aucun produit dans cette catégorie.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
