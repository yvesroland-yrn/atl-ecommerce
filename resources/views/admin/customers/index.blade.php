@extends('layouts.admin')
@section('title', 'Clients')
@section('content')
<form class="card p-4 mb-4 flex flex-wrap gap-3 items-center">
    <input class="input max-w-sm" name="q" value="{{ request('q') }}" placeholder="Nom, société, e-mail ou téléphone">
    <select name="type" class="input w-auto">
        <option value="">Tous les clients</option>
        <option value="grossiste" @selected(request('type') === 'grossiste')>Grossistes</option>
        <option value="a_valider" @selected(request('type') === 'a_valider')>Grossistes à valider</option>
    </select>
    <button class="btn-dark">OK</button>
</form>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Nom</th><th>Type</th><th>E-mail</th><th>Téléphone</th><th>Inscrit le</th><th class="text-right">Commandes</th><th class="text-right">Total dépensé</th><th></th></tr></thead>
        <tbody>
        @forelse($customers as $c)
            <tr>
                <td><a href="{{ route('admin.customers.show', $c) }}" class="font-medium hover:text-brand-700">{{ $c->name }}</a>@if($c->company)<span class="block text-xs text-slate-500">{{ $c->company }}</span>@endif</td>
                <td>
                    @if($c->account_type === 'grossiste')
                        @php($w = ['en_attente' => ['À valider', 'bg-amber-100 text-amber-800'], 'valide' => ['Grossiste', 'bg-indigo-100 text-indigo-700'], 'refuse' => ['Refusé', 'bg-red-100 text-red-700']][$c->wholesale_status] ?? ['Grossiste', 'bg-slate-100'])
                        <span class="badge {{ $w[1] }}">{{ $w[0] }}</span>
                    @else
                        <span class="text-slate-500 text-xs">Particulier</span>
                    @endif
                </td>
                <td>{{ $c->email }}</td><td class="whitespace-nowrap">@if($c->phone)<a href="tel:{{ $c->phoneTel() }}" class="hover:text-brand-700">{{ $c->phone }}</a>@else — @endif</td><td>{{ $c->created_at->format('d/m/Y') }}</td>
                <td class="text-right"><a class="hover:underline" href="{{ route('admin.orders.index', ['q' => $c->name]) }}">{{ $c->orders_count }}</a></td><td class="text-right">{{ fcfa($c->spent ?? 0) }}</td>
                <td class="text-right whitespace-nowrap">
                    <x-admin.actions class="mb-1" :show="route('admin.customers.show', $c)" :edit="route('admin.customers.edit', $c)" :delete="route('admin.customers.destroy', $c)" :name="'le compte de '.$c->name"
                        :warning="$c->orders_count ? 'Ce client a des commandes : la suppression sera refusée pour garder l\'historique.' : null" />
                    @if($c->account_type === 'grossiste')
                        @if($c->wholesale_status !== 'valide')
                            <form method="POST" action="{{ route('admin.customers.wholesale', $c) }}" class="inline">@csrf @method('PATCH')<input type="hidden" name="status" value="valide"><button class="btn-primary h-8! px-3! text-xs!">Valider</button></form>
                        @endif
                        @if($c->wholesale_status !== 'refuse')
                            <form method="POST" action="{{ route('admin.customers.wholesale', $c) }}" class="inline">@csrf @method('PATCH')<input type="hidden" name="status" value="refuse"><button class="btn-light h-8! px-3! text-xs!">{{ $c->wholesale_status === 'valide' ? 'Retirer' : 'Refuser' }}</button></form>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-slate-500 text-center py-6">Aucun client.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $customers->links() }}</div>
@endsection
