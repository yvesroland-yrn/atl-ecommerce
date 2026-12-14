<div class="card p-5">
    <div class="flex flex-wrap justify-between gap-4 text-sm">
        <div>
            <p class="font-semibold">{{ $order->customer_name }} · {{ $order->phone }}</p>
            <p>{{ $order->deliveryLabel() }}</p>
            @if($order->delivery_method === 'livraison')<p class="text-slate-600">{{ $order->address }}, {{ $order->city }}</p>@endif
            @if($order->notes)<p class="text-slate-500 mt-1">Remarque : {{ $order->notes }}</p>@endif
        </div>
        <div class="text-right">
            <p>Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
            <span class="badge {{ $order->statusClass() }} mt-1">{{ $order->statusLabel() }}</span>
        </div>
    </div>
    <div class="overflow-x-auto -mx-5 px-5 mt-4"><table class="tbl">
        <thead><tr><th>Article</th><th class="text-right">Prix</th><th class="text-right">Qté</th><th class="text-right">Total</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
            <tr><td>{{ $item->title }}</td><td class="text-right">{{ fcfa($item->unit_price) }}</td><td class="text-right">{{ $item->quantity }}</td><td class="text-right">{{ fcfa($item->line_total) }}</td></tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="ml-auto max-w-xs mt-4 text-sm space-y-1">
        <div class="flex justify-between"><span>Sous-total</span><span>{{ fcfa($order->subtotal) }}</span></div>
        <div class="flex justify-between"><span>Livraison</span><span>{{ $order->shipping_fee ? fcfa($order->shipping_fee) : 'Gratuit' }}</span></div>
        <div class="flex justify-between font-bold text-lg border-t border-slate-200 pt-1"><span>Total</span><span>{{ fcfa($order->total) }}</span></div>
        <p class="text-xs text-slate-500">{{ $order->payment_method === 'en_boutique' ? 'Paiement en boutique' : 'Paiement à la livraison' }}</p>
    </div>
</div>
