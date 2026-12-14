@extends('layouts.shop')
@section('title', 'Conditions de vente')
@section('content')
<div class="max-w-3xl mx-auto px-4 mt-8 space-y-4 text-slate-700 leading-relaxed">
    <h1 class="text-3xl font-bold text-slate-900">Conditions générales de vente</h1>
    <p><strong>Commande.</strong> Toute commande passée sur le site est confirmée par téléphone par nos équipes. Les prix sont indiqués en francs CFA, toutes taxes comprises.</p>
    <p><strong>Disponibilité.</strong> Les articles sont réservés à la validation de la commande, dans la limite des stocks disponibles.</p>
    <p><strong>Livraison.</strong> La livraison à domicile est facturée {{ fcfa(config('shop.shipping_fee')) }}. Le retrait en boutique est gratuit ; la commande est conservée 7 jours.</p>
    <p><strong>Paiement.</strong> Le paiement s'effectue à la réception : espèces ou Mobile Money à la livraison, ou en boutique lors du retrait.</p>
    <p><strong>Annulation.</strong> Le client peut annuler sa commande en ligne tant qu'elle est « En attente ». Ensuite, contactez-nous.</p>
    <p><strong>Devis et projets.</strong> Les prestations d'étude, d'installation et les projets sur mesure font l'objet d'un devis écrit, valable 30 jours, qui précise les délais et les conditions de paiement.</p>
    <p><strong>Garantie.</strong> Le matériel bénéficie de la garantie indiquée sur sa fiche produit.</p>
    <p><strong>Retours.</strong> Un article défectueux est échangé sur présentation de la facture dans les 7 jours suivant la réception.</p>
</div>
@endsection
