<table class="tbl">
    <thead><tr><th>Date</th><th>Produit</th><th>Type</th><th class="text-right">Qté</th><th class="text-right">Stock après</th><th>Motif / origine</th><th>Par</th></tr></thead>
    <tbody>
    @forelse($movements as $m)
        <tr>
            <td class="whitespace-nowrap text-slate-500">{{ $m->created_at->format('d/m H:i') }}</td>
            <td>@if($m->product)<a class="font-medium hover:text-brand-700" href="{{ route('admin.stock.movements', ['product' => $m->product_id]) }}">{{ $m->product->title }}</a>@else — @endif</td>
            <td class="whitespace-nowrap"><span class="badge {{ $m->typeClasses() }}">{{ $m->typeLabel() }}</span></td>
            <td class="text-right font-bold {{ $m->quantity > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
            <td class="text-right">{{ $m->stock_after }}</td>
            <td class="text-slate-600">
                @if($m->order_id && $m->order)<a class="text-brand-700 hover:underline" href="{{ route('admin.orders.show', $m->order) }}">{{ $m->reason }}</a>
                @elseif($m->sale_id && $m->sale)<a class="text-brand-700 hover:underline" href="{{ route('admin.sales.show', $m->sale) }}">{{ $m->reason }}</a>
                @else{{ $m->reason }}@endif
                @if($m->supplier) <span class="text-xs text-slate-400">· {{ $m->supplier->name }}</span>@endif
            </td>
            <td class="text-slate-500 text-xs">{{ $m->user?->name ?? 'Client en ligne' }}</td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-slate-500 py-8">Aucun mouvement.</td></tr>
    @endforelse
    </tbody>
</table>
