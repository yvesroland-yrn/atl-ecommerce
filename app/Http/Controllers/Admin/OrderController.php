<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')->withCount('items')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('number', 'like', "%{$t}%")->orWhere('customer_name', 'like', "%{$t}%")->orWhere('phone', 'like', "%{$t}%")
                ->when(\App\Support\Phone::digits($t), fn ($x, $d) => $x->orWhere('phone', \App\Support\Phone::format($t)))))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:40', new \App\Rules\PhoneNumber],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY))],
            'address' => ['required_if:delivery_method,livraison', 'nullable', 'string', 'max:255'],
            'city' => ['required_if:delivery_method,livraison', 'nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
        $order->update($data);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Commande modifiée.');
    }

    /** Supprime une commande ; si elle n'était pas annulée, ses articles sont d'abord remis en stock. */
    public function destroy(Request $request, Order $order, OrderService $orders)
    {
        if ($order->status !== 'annulee' && $order->status !== 'livree') {
            $orders->changeStatus($order, 'annulee', $request->user());
        }
        $number = $order->number;
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', "Commande {$number} supprimée.");
    }

    public function updateStatus(Request $request, Order $order, OrderService $orders)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);
        $orders->changeStatus($order, $data['status'], $request->user());

        return back()->with('success', 'Statut mis à jour : '.Order::STATUSES[$data['status']][0].'.');
    }
}
