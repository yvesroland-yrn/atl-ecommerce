<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Cart;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function show(Request $request, Cart $cart)
    {
        $lines = $cart->lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        return view('shop.checkout', [
            'lines' => $lines,
            'subtotal' => (int) $lines->sum('total'),
            'shippingFee' => config('shop.shipping_fee'),
            'user' => $request->user(),
            'lastOrder' => $request->user()->orders()->latest()->first(),
        ]);
    }

    public function store(Request $request, Cart $cart, OrderService $orders)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:40', new \App\Rules\PhoneNumber],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY))],
            'address' => ['required_if:delivery_method,livraison', 'nullable', 'string', 'max:255'],
            'city' => ['required_if:delivery_method,livraison', 'nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'address.required_if' => 'L\'adresse est obligatoire pour une livraison.',
            'city.required_if' => 'La ville / commune est obligatoire pour une livraison.',
        ]);

        $order = $orders->place($request->user(), $cart->raw(), $data);
        if (! $request->user()->phone) {
            $request->user()->update(['phone' => $data['phone']]);   // retenu pour les prochaines commandes
        }
        $cart->clear();

        return redirect()->route('account.orders.show', $order)
            ->with('success', "Merci ! Votre commande {$order->number} a bien été enregistrée. Nous vous appelons pour la confirmer.");
    }
}
