<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Project;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featured = Product::published()->where('is_featured', true)->latest()->limit(8)->get();
        $latest = Product::published()->latest()->limit(8)->get();
        $bestIds = OrderItem::query()->whereNotNull('product_id')->groupBy('product_id')
            ->selectRaw('product_id, SUM(quantity) as qty')->orderByDesc('qty')->limit(4)->pluck('product_id');
        $bestSellers = Product::published()->whereIn('id', $bestIds)->get()
            ->sortBy(fn ($p) => $bestIds->search($p->id))->values();
        if ($bestSellers->isEmpty()) {
            $bestSellers = $featured->take(4);
        }
        $categories = Category::withCount(['products' => fn ($q) => $q->published()])->orderBy('position')->get();

        $projects = Project::published()->orderByDesc('is_featured')->orderByDesc('completed_on')->limit(3)->get();

        return view('shop.home', compact('featured', 'latest', 'bestSellers', 'categories', 'projects'));
    }
}
