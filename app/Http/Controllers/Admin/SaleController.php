<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Ventes au comptoir (en boutique) : même stock que le site. */
class SaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::with('user')->withCount('items')
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('number', 'like', "%{$t}%")->orWhere('customer_name', 'like', "%{$t}%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.sales.index', [
            'sales' => $sales,
            'todayTotal' => Sale::where('status', 'validee')->whereDate('created_at', today())->sum('total'),
            'todayCount' => Sale::where('status', 'validee')->whereDate('created_at', today())->count(),
        ]);
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->orderBy('title')->get(['id', 'title', 'brand', 'sku', 'price', 'stock']);

        return view('admin.sales.create', ['products' => $products, 'paymentMethods' => Sale::PAYMENT_METHODS]);
    }

    public function store(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::in(array_keys(Sale::PAYMENT_METHODS))],
            'discount' => ['nullable', 'integer', 'min:0'],
            'amount_paid' => ['nullable', 'integer', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:150'],
        ], ['items.required' => 'Le panier est vide.']);

        $sale = $stock->sell($data['items'], $request->user(), $data);

        return redirect()->route('admin.sales.show', $sale)->with('success', "Vente {$sale->number} enregistrée.");
    }

    public function show(Sale $sale)
    {
        return view('admin.sales.show', ['sale' => $sale->load('items.product', 'user')]);
    }

    public function receipt(Sale $sale)
    {
        return view('admin.sales.receipt', ['sale' => $sale->load('items.product', 'user')]);
    }

    public function cancel(Request $request, Sale $sale, StockService $stock)
    {
        $stock->cancelSale($sale, $request->user());

        return redirect()->route('admin.sales.show', $sale)->with('success', 'Vente annulée : les articles sont remis en stock.');
    }
}
