<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        $lines = $cart->lines();

        return view('shop.cart', [
            'lines' => $lines,
            'subtotal' => (int) $lines->sum('total'),
        ]);
    }

    public function add(Request $request, Cart $cart, Product $product)
    {
        abort_unless($product->is_published, 404);
        if (! $product->inStock()) {
            return back()->with('error', "« {$product->title} » est en rupture de stock.");
        }
        $qty = max(1, (int) $request->input('quantity', 1));
        $cart->add($product, $qty);

        return back()->with('success', "« {$product->title} » a été ajouté au panier.");
    }

    public function update(Request $request, Cart $cart, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:999']]);
        $cart->update($product, $data['quantity']);
        if ($data['quantity'] > $product->stock) {
            return redirect()->route('cart.index')->with('error', "Quantité ajustée au stock disponible ({$product->stock}).");
        }

        return redirect()->route('cart.index');
    }

    public function remove(Cart $cart, Product $product)
    {
        $cart->remove($product->id);

        return redirect()->route('cart.index')->with('success', 'Article retiré du panier.');
    }
}
