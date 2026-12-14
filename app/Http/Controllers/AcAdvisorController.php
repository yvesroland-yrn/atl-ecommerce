<?php

namespace App\Http\Controllers;

use App\Models\Product;

/**
 * Assistant « Quel climatiseur pour ma pièce ? » : le calcul se fait dans le
 * navigateur (instantané), le serveur fournit les climatiseurs du catalogue
 * avec leur puissance en BTU, lue dans leurs caractéristiques.
 */
class AcAdvisorController extends Controller
{
    public function __invoke()
    {
        $units = Product::published()
            ->where('specs', 'like', '%BTU%')
            ->get()
            ->map(function (Product $p) {
                $btu = self::btu($p);

                return $btu ? [
                    'id' => $p->id,
                    'title' => $p->title,
                    'btu' => $btu,
                    'inverter' => stripos($p->title.' '.$p->description, 'inverter') !== false,
                    'price' => $p->price,
                    'price_label' => fcfa($p->price),
                    'old_label' => $p->old_price ? fcfa($p->old_price) : null,
                    'image' => $p->imageSrc(),
                    'url' => route('product.show', $p),
                    'cart' => route('cart.add', $p),
                    'quote' => route('quotes.create', ['produit' => $p->slug]),
                    'stock' => $p->stock,
                ] : null;
            })
            ->filter()
            ->sortBy('btu')
            ->values();

        return view('tools.ac-advisor', ['units' => $units]);
    }

    public static function btu(Product $p): ?int
    {
        if (preg_match('/(\d{1,2})[\s\x{00A0}\x{202F}.]?(\d{3})\s*BTU/iu', (string) $p->specs.' '.$p->title, $m)) {
            return (int) ($m[1].$m[2]);
        }

        return null;
    }
}
