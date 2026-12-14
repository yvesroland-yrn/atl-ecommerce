<table class="tbl">
    <thead><tr><th>N°</th><th>Date</th><th>Client</th><th>Réception</th><th class="text-right">Total</th><th>Statut</th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr class="hover:bg-slate-50">
            <td><a href="{{ route('admin.orders.show', $o) }}" class="font-mono text-amber-700 hover:underline">{{ $o->number }}</a>@if($o->is_wholesale) <span class="badge bg-indigo-100 text-indigo-700">Grossiste</span>@endif</td>
            <td class="whitespace-nowrap">{{ $o->created_at->format('d/m H:i') }}</td>
            <td>{{ $o->customer_name }}<div class="text-xs text-slate-500">{{ $o->phone }}</div></td>
            <td>{{ $o->delivery_method === 'livraison' ? '🚚 '.$o->city : '🏪 Retrait' }}</td>
            <td class="text-right font-semibold">{{ fcfa($o->total) }}</td>
            <td><span class="badge {{ $o->statusClass() }}">{{ $o->statusLabel() }}</span></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-slate-500 py-6">Aucune commande.</td></tr>
    @endforelse
    </tbody>
</table>
