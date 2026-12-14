<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    /** Vue d'ensemble : valeur du stock, alertes de réapprovisionnement, derniers mouvements. */
    public function index()
    {
        $products = Product::all(['id', 'stock', 'price', 'purchase_price', 'alert_threshold']);

        return view('admin.stock.index', [
            'units' => $products->sum('stock'),
            'valueCost' => $products->sum(fn ($p) => $p->stock * $p->purchase_price),
            'valueRetail' => $products->sum(fn ($p) => $p->stock * $p->price),
            'outCount' => $products->where('stock', 0)->count(),
            'alerts' => Product::with('supplier', 'category')->lowStock()->orderBy('stock')->orderBy('title')->get(),
            'movements' => StockMovement::with('product', 'user')->latest()->limit(10)->get(),
            'todayIn' => StockMovement::whereDate('created_at', today())->where('quantity', '>', 0)->sum('quantity'),
            'todayOut' => -StockMovement::whereDate('created_at', today())->where('quantity', '<', 0)->sum('quantity'),
        ]);
    }

    public function movements(Request $request)
    {
        $movements = StockMovement::with('product', 'user', 'supplier', 'order', 'sale')
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->product, fn ($q, $id) => $q->where('product_id', $id))
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest('id')->paginate(25)->withQueryString();

        return view('admin.stock.movements', [
            'movements' => $movements,
            'product' => $request->product ? Product::find($request->product) : null,
        ]);
    }

    public function entry(Request $request)
    {
        return view('admin.stock.entry', [
            'products' => Product::orderBy('title')->get(['id', 'title', 'sku', 'stock', 'purchase_price', 'supplier_id']),
            'suppliers' => Supplier::orderBy('name')->get(),
            'selected' => $request->integer('product'),
        ]);
    }

    public function storeEntry(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'unit_price' => ['nullable', 'integer', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $stock->entry($product, $data['quantity'], $request->user(), [
            'supplier_id' => $data['supplier_id'] ?? null,
            'unit_price' => $data['unit_price'] ?? null,
            'reason' => ($data['reason'] ?? null) ?: 'Livraison fournisseur',
        ]);

        return redirect()->route('admin.stock.movements')
            ->with('success', "Entrée enregistrée : +{$data['quantity']} « {$product->title} » (stock : {$product->stock}).");
    }

    public function exit(Request $request)
    {
        return view('admin.stock.exit', [
            'products' => Product::where('stock', '>', 0)->orderBy('title')->get(['id', 'title', 'sku', 'stock']),
            'reasons' => StockMovement::EXIT_REASONS,
            'selected' => $request->integer('product'),
        ]);
    }

    public function storeExit(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', Rule::in(StockMovement::EXIT_REASONS)],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $stock->exit($product, $data['quantity'], $request->user(), $data['reason'].(! empty($data['note']) ? ' – '.$data['note'] : ''));

        return redirect()->route('admin.stock.movements')
            ->with('success', "Sortie enregistrée : −{$data['quantity']} « {$product->title} » (stock : {$product->stock}).");
    }

    public function inventory(Request $request)
    {
        return view('admin.stock.inventory', [
            'products' => Product::with('category')
                ->when($request->category, fn ($q, $id) => $q->where('category_id', $id))
                ->search($request->q)->orderBy('title')->paginate(50)->withQueryString(),
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function storeInventory(Request $request, StockService $stock)
    {
        $data = $request->validate([
            'counts' => ['required', 'array'],
            'counts.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $adjusted = 0;
        foreach ($data['counts'] as $id => $counted) {
            if ($counted === null || $counted === '') {
                continue;
            }
            $product = Product::find($id);
            if ($product && $stock->adjust($product, (int) $counted, $request->user(), 'Inventaire du '.now()->format('d/m/Y'))) {
                $adjusted++;
            }
        }

        return back()->with('success', $adjusted ? "{$adjusted} produit(s) ajusté(s) après inventaire." : 'Aucun écart constaté.');
    }
}
