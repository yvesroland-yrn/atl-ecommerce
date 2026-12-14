<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><title>Ticket {{ $sale->number }}</title>
<style>body{font:13px/1.4 ui-monospace,Menlo,monospace;width:76mm;margin:0 auto;padding:8px;color:#000}h1{font-size:16px;text-align:center;margin:0}p{margin:2px 0}.c{text-align:center}.r{text-align:right}table{width:100%;border-collapse:collapse}td{padding:2px 0;vertical-align:top}hr{border:0;border-top:1px dashed #000}.t{font-weight:bold;font-size:15px}@media print{button{display:none}}</style>
</head><body onload="window.print()">
<h1>{{ config('shop.name') }}</h1>
<p class="c">{{ config('shop.address') }}<br>{{ config('shop.phone') }}</p><hr>
<p>Ticket {{ $sale->number }}<br>{{ $sale->created_at->format('d/m/Y H:i') }} · {{ $sale->user?->name }}</p>
@if($sale->customer_name)<p>Client : {{ $sale->customer_name }}</p>@endif<hr>
<table>@foreach($sale->items as $i)<tr><td colspan="2">{{ $i->product?->title }}</td></tr><tr><td>{{ $i->quantity }} × {{ fcfa($i->unit_price) }}</td><td class="r">{{ fcfa($i->line_total) }}</td></tr>@endforeach</table><hr>
@if($sale->discount)<p>Remise <span style="float:right">− {{ fcfa($sale->discount) }}</span></p>@endif
<p class="t">TOTAL <span style="float:right">{{ fcfa($sale->total) }}</span></p>
<p>{{ $sale->paymentLabel() }}@if($sale->payment_method === 'especes') : reçu {{ fcfa($sale->amount_paid) }}, rendu {{ fcfa($sale->change_due) }}@endif</p>
@if($sale->isCancelled())<p class="c t">*** VENTE ANNULÉE ***</p>@endif
<hr><p class="c">Merci de votre visite !</p>
<button onclick="window.print()">Imprimer</button>
</body></html>
