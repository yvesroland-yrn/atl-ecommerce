@extends('layouts.admin')
@section('title', $customer->name)
@section('actions')
    <x-admin.actions :edit="route('admin.customers.edit', $customer)" :delete="route('admin.customers.destroy', $customer)" :name="'le compte de '.$customer->name"
        :warning="$orders->count() ? 'Ce client a des commandes : la suppression sera refusée pour garder l\'historique.' : null" />
@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="space-y-4">
        <div class="card p-5 text-sm">
            <div class="flex items-center gap-3">
                <span class="w-12 h-12 rounded-full bg-brand-700 text-white grid place-items-center text-lg font-bold">{{ mb_substr($customer->name, 0, 1) }}</span>
                <div class="min-w-0"><p class="font-bold text-base truncate">{{ $customer->name }}</p><p class="text-slate-500 truncate">{{ $customer->company ?? 'Particulier' }}</p></div>
            </div>
            <dl class="mt-4 space-y-2">
                <div class="flex justify-between gap-3"><dt class="text-slate-500">E-mail</dt><dd class="truncate">{{ $customer->email }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Téléphone</dt><dd>{{ $customer->phone ?? '—' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Inscrit le</dt><dd>{{ $customer->created_at->format('d/m/Y') }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Compte</dt><dd>
                    @if($customer->account_type === 'grossiste')
                        @php($w = ['en_attente' => ['Grossiste à valider', 'bg-amber-100 text-amber-800'], 'valide' => ['Grossiste validé', 'bg-indigo-100 text-indigo-700'], 'refuse' => ['Grossiste refusé', 'bg-red-100 text-red-700']][$customer->wholesale_status] ?? ['Grossiste', 'bg-slate-100'])
                        <span class="badge {{ $w[1] }}">{{ $w[0] }}</span>
                    @else Particulier @endif
                </dd></div>
            </dl>
            @if($customer->phone)
                <div class="grid grid-cols-2 gap-2 mt-4">
                    <a class="btn-light text-sm!" href="tel:{{ $customer->phoneTel() }}">Appeler</a>
                    <a class="btn-light text-sm!" target="_blank" rel="noopener" href="{{ $customer->phoneWhatsapp() }}">WhatsApp</a>
                </div>
            @endif
            @if($customer->account_type === 'grossiste' && $customer->wholesale_status !== 'valide')
                <form method="POST" action="{{ route('admin.customers.wholesale', $customer) }}" class="mt-2">@csrf @method('PATCH')<input type="hidden" name="status" value="valide"><button class="btn-primary w-full text-sm!">Valider le compte grossiste</button></form>
            @endif
        </div>
        <div class="card p-5 grid grid-cols-2 gap-4 text-sm">
            <div><p class="text-slate-500">Commandes</p><p class="text-2xl font-bold">{{ $orders->count() }}</p></div>
            <div><p class="text-slate-500">Total dépensé</p><p class="text-xl font-bold">{{ fcfa($spent) }}</p></div>
        </div>
    </div>
    <div class="lg:col-span-2 space-y-6">
        <div class="card overflow-x-auto">
            <div class="px-5 py-4 font-bold">Commandes</div>
            <table class="tbl">
                <thead><tr><th>N°</th><th>Date</th><th>Articles</th><th class="text-right">Total</th><th>Statut</th><th></th></tr></thead>
                <tbody>
                @forelse($orders as $o)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $o) }}" class="font-mono text-brand-700 hover:underline whitespace-nowrap">{{ $o->number }}</a></td>
                        <td class="text-slate-500">{{ $o->created_at->format('d/m/Y') }}</td>
                        <td>{{ $o->items_count }}</td>
                        <td class="text-right font-semibold">{{ fcfa($o->total) }}</td>
                        <td><span class="badge {{ $o->statusClass() }}">{{ $o->statusLabel() }}</span></td>
                        <td><x-admin.actions :show="route('admin.orders.show', $o)" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-slate-500 py-6">Aucune commande.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card overflow-x-auto">
            <div class="px-5 py-4 font-bold">Demandes de devis</div>
            <table class="tbl"><tbody>
            @forelse($quotes as $q)
                <tr><td><a href="{{ route('admin.quotes.show', $q) }}" class="font-mono text-brand-700 hover:underline whitespace-nowrap">{{ $q->number }}</a></td><td>{{ $q->subject }}</td><td><span class="badge {{ $q->statusClass() }}">{{ $q->statusLabel() }}</span></td></tr>
            @empty
                <tr><td class="text-center text-slate-500 py-6">Aucune demande.</td></tr>
            @endforelse
            </tbody></table>
        </div>
    </div>
</div>
@endsection
