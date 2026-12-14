<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function orders(Request $request)
    {
        $orders = $request->user()->orders()->withCount('items')->latest()->paginate(10);

        return view('account.orders', compact('orders'));
    }

    public function showOrder(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load('items.product');

        return view('account.order', compact('order'));
    }

    public function cancelOrder(Request $request, Order $order, OrderService $orders)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        if (! $order->isCancellable()) {
            return back()->with('error', 'Cette commande ne peut plus être annulée en ligne. Contactez-nous.');
        }
        $orders->changeStatus($order, 'annulee', $request->user());

        return back()->with('success', 'Votre commande a été annulée.');
    }

    public function profile(Request $request)
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:40', new \App\Rules\PhoneNumber],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return back()->with('success', 'Profil mis à jour.');
    }
}
