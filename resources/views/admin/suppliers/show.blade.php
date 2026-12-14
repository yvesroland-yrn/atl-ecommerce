@extends('layouts.admin')
@section('title', $supplier->name)
@section('actions')
    <x-admin.actions :edit="route('admin.suppliers.edit', $supplier)" :delete="route('admin.suppliers.destroy', $supplier)" :name="$supplier->name" />
@endsection
@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="card p-5 space-y-1 text-sm">
        <p class="font-bold text-base">{{ $supplier->name }}</p>
        @if($supplier->contact_name)<p>{{ $supplier->contact_name }}</p>@endif
        @if($supplier->phone)<p>📞 {{ $supplier->phone }}</p>@endif
        @if($supplier->email)<p>✉️ {{ $supplier->email }}</p>@endif
        @if($supplier->country || $supplier->address)<p class="text-slate-500">{{ collect([$supplier->address, $supplier->country])->filter()->join(', ') }}</p>@endif
    </div>
    <div class="card lg:col-span-2 overflow-x-auto">
        <div class="px-5 py-4 font-bold">Produits fournis ({{ $supplier->products_count }})</div>
        <table class="tbl"><tbody>
        @forelse($products as $p)
            <tr><td><a class="hover:text-brand-700" href="{{ route('admin.products.edit', $p) }}">{{ $p->title }}</a></td><td class="text-right">{{ fcfa($p->purchase_price) }} achat</td><td class="text-right font-semibold {{ $p->isLowStock() ? 'text-amber-600' : '' }}">stock {{ $p->stock }}</td></tr>
        @empty
            <tr><td class="text-slate-500">Aucun produit rattaché.</td></tr>
        @endforelse
        </tbody></table>
    </div>
</div>
<div class="card mt-6 overflow-x-auto"><div class="px-5 py-4 font-bold">Livraisons et mouvements</div>@include('admin.stock._table')</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
