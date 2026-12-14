<table class="tbl">
    <thead><tr><th>N°</th><th>Date</th><th>Client</th><th>Réception</th><th class="text-right">Total</th><th>Statut</th>@unless($compact ?? false)<th></th>@endunless</tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr class="hover:bg-slate-50">
            <td><a href="{{ route('admin.orders.show', $o) }}" class="font-mono text-brand-700 hover:underline whitespace-nowrap">{{ $o->number }}</a>@if($o->is_wholesale) <span class="badge bg-indigo-100 text-indigo-700">Grossiste</span>@endif</td>
            <td class="whitespace-nowrap">{{ $o->created_at->format('d/m H:i') }}</td>
            <td>{{ $o->customer_name }}
                @if($o->phone)
                <div class="flex items-center gap-1.5 mt-0.5 whitespace-nowrap">
                    <a href="tel:{{ $o->phoneTel() }}" class="text-xs font-semibold text-slate-800 hover:text-brand-700" title="Appeler">📞 {{ $o->phone }}</a>
                    <a href="{{ $o->phoneWhatsapp('Bonjour, c\'est '.config('shop.name').' au sujet de votre commande '.$o->number.'.') }}" target="_blank" rel="noopener" class="text-xs rounded-full bg-emerald-100 text-emerald-700 px-1.5 hover:bg-emerald-200" title="WhatsApp">WhatsApp</a>
                </div>
                @endif
            </td>
            <td>{{ $o->delivery_method === 'livraison' ? '🚚 '.$o->city : '🏪 Retrait' }}</td>
            <td class="text-right font-semibold">{{ fcfa($o->total) }}</td>
            <td><span class="badge {{ $o->statusClass() }}">{{ $o->statusLabel() }}</span></td>
            @unless($compact ?? false)
            <td><x-admin.actions :show="route('admin.orders.show', $o)" :edit="route('admin.orders.edit', $o)" :delete="route('admin.orders.destroy', $o)" :name="'la commande '.$o->number"
                :warning="in_array($o->status, ['annulee', 'livree']) ? null : 'Cette commande n\'est pas terminée : ses articles seront remis en stock avant la suppression.'" /></td>
            @endunless
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-slate-500 py-6">Aucune commande.</td></tr>
    @endforelse
    </tbody>
</table>
