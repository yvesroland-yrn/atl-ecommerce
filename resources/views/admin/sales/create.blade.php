@extends('layouts.admin')
@section('title', 'Nouvelle vente au comptoir')
@section('content')
@if($errors->any())<div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">{{ $errors->first() }}</div>@endif
<div x-data="pos(@js($products))" class="grid lg:grid-cols-5 gap-6">
    <div class="lg:col-span-3 card p-4">
        <input x-model="search" x-ref="search" @keydown.enter.prevent="addFirst()" class="input text-base" placeholder="Rechercher un produit (nom, marque, référence) puis Entrée" autofocus>
        <div class="mt-3 max-h-[65vh] overflow-y-auto divide-y divide-slate-100">
            <template x-for="p in filtered" :key="p.id">
                <button type="button" @click="add(p)" class="w-full flex items-center justify-between gap-3 py-2.5 px-2 text-left hover:bg-brand-50 rounded-lg">
                    <span class="min-w-0"><span class="block font-medium truncate" x-text="p.title"></span><span class="text-xs text-slate-500" x-text="[p.brand, p.sku].filter(Boolean).join(' · ')"></span></span>
                    <span class="text-right shrink-0"><span class="block font-semibold text-brand-700" x-text="money(p.price)"></span><span class="text-xs text-slate-500" x-text="'stock ' + p.stock"></span></span>
                </button>
            </template>
            <p x-show="filtered.length === 0" class="text-sm text-slate-500 p-4">Aucun produit disponible.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.sales.store') }}" class="lg:col-span-2 card p-4 flex flex-col gap-4 self-start" @submit="submitting = true">
        @csrf
        <h2 class="font-bold">Ticket</h2>
        <div class="divide-y divide-slate-100" x-show="cart.length">
            <template x-for="(line, i) in cart" :key="line.id">
                <div class="py-2 flex items-center gap-2">
                    <input type="hidden" :name="`items[${i}][product_id]`" :value="line.id">
                    <div class="flex-1 min-w-0"><p class="text-sm font-medium truncate" x-text="line.title"></p><p class="text-xs text-slate-500" x-text="money(line.price)"></p></div>
                    <input type="number" min="1" :max="line.stock" class="input w-16! px-2! text-center" :name="`items[${i}][quantity]`" x-model.number="line.qty">
                    <span class="w-28 text-right text-sm font-semibold" x-text="money(line.price * line.qty)"></span>
                    <button type="button" class="text-red-500 px-1" @click="cart.splice(i, 1)" aria-label="Retirer">✕</button>
                </div>
            </template>
        </div>
        <p x-show="!cart.length" class="text-sm text-slate-500">Cliquez sur un produit pour l'ajouter.</p>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="label">Remise (FCFA)</label><input class="input" type="number" min="0" name="discount" x-model.number="discount"></div>
            <div><label class="label">Client (facultatif)</label><input class="input" name="customer_name"></div>
            <div><label class="label">Paiement</label><select class="input" name="payment_method" x-model="method">@foreach($paymentMethods as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach</select></div>
            <div x-show="method === 'especes'"><label class="label">Montant reçu</label><input class="input" type="number" min="0" name="amount_paid" x-model.number="paid"></div>
        </div>
        <div class="bg-brand-50 rounded-xl p-4 space-y-1 text-sm">
            <div class="flex justify-between"><span>Sous-total</span><span x-text="money(subtotal)"></span></div>
            <div class="flex justify-between"><span>Remise</span><span x-text="'− ' + money(Math.min(discount || 0, subtotal))"></span></div>
            <div class="flex justify-between text-lg font-extrabold pt-1 border-t border-brand-100"><span>Total</span><span x-text="money(total)"></span></div>
            <div class="flex justify-between text-emerald-700 font-semibold" x-show="method === 'especes' && paid >= total && cart.length"><span>Monnaie à rendre</span><span x-text="money(paid - total)"></span></div>
        </div>
        <button class="btn-primary text-base py-3!" :disabled="!cart.length || submitting || (method === 'especes' && paid < total)">Valider la vente</button>
    </form>
</div>
<script>
function pos(products) {
    return {
        products, search: '', cart: [], discount: 0, method: 'especes', paid: 0, submitting: false,
        get filtered() {
            const q = this.search.toLowerCase().trim();
            return (q ? this.products.filter(p => [p.title, p.brand, p.sku].some(v => (v || '').toLowerCase().includes(q))) : this.products).slice(0, 60);
        },
        add(p) {
            const line = this.cart.find(l => l.id === p.id);
            if (line) { if (line.qty < p.stock) line.qty++; } else { this.cart.push({ ...p, qty: 1 }); }
            this.search = ''; this.$refs.search.focus(); this.paid = this.total;
        },
        addFirst() { if (this.filtered.length) this.add(this.filtered[0]); },
        get subtotal() { return this.cart.reduce((s, l) => s + l.price * (l.qty || 0), 0); },
        get total() { return Math.max(0, this.subtotal - Math.min(this.discount || 0, this.subtotal)); },
        money(v) { return new Intl.NumberFormat('fr-FR').format(v || 0).replace(/ | /g, ' ') + ' FCFA'; },
    };
}
</script>
@endsection
