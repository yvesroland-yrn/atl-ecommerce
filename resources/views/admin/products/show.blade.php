@extends('layouts.admin')
@section('title', $product->title)
@section('actions')
    <x-admin.actions :edit="route('admin.products.edit', $product)" :delete="route('admin.products.destroy', $product)" :name="$product->title">
        <a href="{{ route('product.show', $product) }}" target="_blank" class="act-btn text-slate-600 hover:bg-slate-100">↗ <span>Sur le site</span></a>
    </x-admin.actions>
@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="card p-5 lg:col-span-2">
        <div class="grid grid-cols-1 sm:grid-cols-[200px_1fr] gap-6">
            <x-cover :product="$product" class="rounded-xl! aspect-square" />
            <div class="min-w-0">
                <div class="flex flex-wrap gap-2">
                    @if($product->is_published)<span class="badge bg-emerald-100 text-emerald-700">Publié</span>@else<span class="badge bg-slate-200 text-slate-600">Masqué</span>@endif
                    @if($product->is_featured)<span class="badge bg-amber-100 text-amber-800">Mis en avant</span>@endif
                    @php([$avail, $availClass] = $product->availability())<span class="badge {{ $availClass }}">{{ $avail }}</span>
                </div>
                <dl class="mt-4 grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div><dt class="text-slate-500">Catégorie</dt><dd class="font-medium">{{ $product->category?->name ?? '—' }}</dd></div>
                    <div><dt class="text-slate-500">Marque · réf.</dt><dd class="font-medium">{{ $product->brand ?? '—' }} {{ $product->sku }}</dd></div>
                    <div><dt class="text-slate-500">Prix public</dt><dd class="font-bold text-brand-700 text-base">{{ fcfa($product->price) }}@if($product->old_price) <span class="text-xs text-slate-400 line-through font-normal">{{ fcfa($product->old_price) }}</span>@endif</dd></div>
                    <div><dt class="text-slate-500">Prix de gros</dt><dd class="font-medium">{{ $product->wholesale_price ? fcfa($product->wholesale_price).' dès '.$product->wholesale_min_qty : '—' }}</dd></div>
                    <div><dt class="text-slate-500">Garantie</dt><dd class="font-medium">{{ $product->warranty ?? '—' }}</dd></div>
                </dl>
            </div>
        </div>
        @if($product->description)<p class="mt-6 text-sm text-slate-700 leading-relaxed">{{ $product->description }}</p>@endif
        @if($product->specList())
            <dl class="mt-4 divide-y divide-slate-100 text-sm border-t border-slate-100">
                @foreach($product->specList() as [$k, $v])<div class="flex justify-between gap-4 py-2"><dt class="text-slate-500">{{ $k }}</dt><dd class="font-medium text-right">{{ $v }}</dd></div>@endforeach
            </dl>
        @endif
    </div>
    <div class="space-y-4">
        <div class="card p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Stock</p>
            <p class="text-4xl font-extrabold mt-1 {{ $product->stock === 0 ? 'text-red-600' : ($product->isLowStock() ? 'text-amber-600' : 'text-slate-900') }}">{{ $product->stock }}</p>
            <p class="text-xs text-slate-500">Seuil d'alerte : {{ $product->alert_threshold }}</p>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn-light w-full mt-4 text-sm!">Modifier le stock</a>
        </div>
        <div class="card p-5 text-sm">
            <p class="text-slate-500">Vendu en ligne</p><p class="text-2xl font-bold">{{ $soldOnline }}</p>
        </div>
    </div>
</div>
<div class="card mt-6 overflow-x-auto">
    <div class="px-5 py-4"><h2 class="font-bold">Dernières commandes contenant ce produit</h2></div>
    @include('admin.orders.table', ['orders' => $orders, 'compact' => true])
</div>
@endsection
