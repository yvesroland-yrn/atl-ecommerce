<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $active = Order::where('status', '!=', 'annulee');
        $stats = [
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'pending' => Order::where('status', 'en_attente')->count(),
            'month_revenue' => (clone $active)->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total'),
            'customers' => User::where('is_admin', false)->count(),
            'wholesale_pending' => User::where('account_type', 'grossiste')->where('wholesale_status', 'en_attente')->count(),
            'out_of_stock' => Product::published()->where('stock', 0)->count(),
            'new_quotes' => QuoteRequest::where('status', 'nouveau')->count(),
        ];
        $latestOrders = Order::with('user')->latest()->limit(8)->get();
        $lowStock = Product::where('stock', '<=', Product::LOW_STOCK)->orderBy('stock')->limit(8)->get();

        $latestQuotes = QuoteRequest::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'latestOrders', 'lowStock', 'latestQuotes'));
    }
}
