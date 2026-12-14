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
