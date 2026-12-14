<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('is_admin', false)
            ->withCount('orders')->withSum(['orders as spent' => fn ($q) => $q->where('status', '!=', 'annulee')], 'total')
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%{$t}%")->orWhere('email', 'like', "%{$t}%")->orWhere('phone', 'like', "%{$t}%")->orWhere('company', 'like', "%{$t}%")))
            ->when($request->type === 'grossiste', fn ($q) => $q->where('account_type', 'grossiste'))
            ->when($request->type === 'a_valider', fn ($q) => $q->where('account_type', 'grossiste')->where('wholesale_status', 'en_attente'))
            ->orderByRaw("CASE WHEN wholesale_status = 'en_attente' THEN 0 ELSE 1 END")
            ->latest()->paginate(20)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $user)
    {
        abort_if($user->is_admin, 404);

        return view('admin.customers.show', [
            'customer' => $user,
            'orders' => $user->orders()->withCount('items')->latest()->get(),
            'quotes' => \App\Models\QuoteRequest::where('user_id', $user->id)->latest()->get(),
            'spent' => $user->orders()->where('status', '!=', 'annulee')->sum('total'),
        ]);
    }

    public function edit(User $user)
    {
        abort_if($user->is_admin, 404);

        return view('admin.customers.edit', ['customer' => $user]);
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->is_admin, 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:40', new \App\Rules\PhoneNumber],
            'account_type' => ['required', 'in:particulier,grossiste'],
            'company' => ['nullable', 'required_if:account_type,grossiste', 'string', 'max:150'],
            'wholesale_status' => ['nullable', 'in:en_attente,valide,refuse'],
        ], ['company.required_if' => 'Le nom de la société est obligatoire pour un grossiste.']);
        if ($data['account_type'] === 'particulier') {
            $data['wholesale_status'] = null;
        } else {
            $data['wholesale_status'] ??= 'en_attente';
        }
        $user->update($data);

        return redirect()->route('admin.customers.show', $user)->with('success', 'Fiche client modifiée.');
    }

    public function destroy(User $user)
    {
        abort_if($user->is_admin, 404);
        if ($user->orders()->exists()) {
            return back()->with('error', "{$user->name} a des commandes : son compte ne peut pas être supprimé (historique de ventes).");
        }
        $user->delete();

        return redirect()->route('admin.customers.index')->with('success', 'Compte client supprimé.');
    }

    /** Valide ou refuse un compte grossiste. */
    public function wholesale(Request $request, User $user)
    {
        abort_if($user->is_admin, 404);
        $data = $request->validate(['status' => ['required', 'in:valide,refuse,en_attente']]);
        $user->update(['account_type' => 'grossiste', 'wholesale_status' => $data['status']]);

        $label = ['valide' => 'validé', 'refuse' => 'refusé', 'en_attente' => 'remis en attente'][$data['status']];

        return back()->with('success', "Compte grossiste de {$user->name} {$label}.");
    }
}
