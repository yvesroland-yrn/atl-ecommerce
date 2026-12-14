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
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%{$t}%")->orWhere('email', 'like', "%{$t}%")->orWhere('phone', 'like', "%{$t}%")))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }
}
