<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request, ?Category $category = null)
    {
        $products = Product::published()->with('category')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->search($request->q)
            ->when($request->boolean('dispo'), fn ($q) => $q->where('stock', '>', 0))
            ->when($request->sort, function ($q, $sort) {
                return match ($sort) {
                    'prix_asc' => $q->orderBy('price'),
                    'prix_desc' => $q->orderByDesc('price'),
                    'titre' => $q->orderBy('title'),
                    default => $q->latest(),
                };
            }, fn ($q) => $q->latest())
            ->paginate(12)->withQueryString();

        return view('shop.catalog', [
            'products' => $products,
            'category' => $category,
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_published, 404);
        $related = Product::published()->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)->inRandomOrder()->limit(4)->get();

        return view('shop.product', compact('product', 'related'));
    }
}
