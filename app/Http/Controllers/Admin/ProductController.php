<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')->search($request->q)
            ->when($request->category, fn ($q, $id) => $q->where('category_id', $id))
            ->orderBy('title')->paginate(20)->withQueryString();

        return view('admin.products.index', ['products' => $products, 'categories' => Category::orderBy('position')->get()]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(['is_published' => true, 'alert_threshold' => 3]), 'categories' => Category::orderBy('position')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->withImage($request, $this->validated($request));
        Product::create($data + ['slug' => $this->uniqueSlug($data['title'])]);

        return redirect()->route('admin.products.index')->with('success', 'Produit créé.');
    }

    public function show(Product $product)
    {
        $product->load('category');

        return view('admin.products.show', [
            'product' => $product,
            'soldOnline' => \App\Models\OrderItem::where('product_id', $product->id)->whereHas('order', fn ($q) => $q->where('status', '!=', 'annulee'))->sum('quantity'),
            'orders' => \App\Models\Order::whereHas('items', fn ($q) => $q->where('product_id', $product->id))->latest()->limit(10)->get(),
        ]);
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('position')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->withImage($request, $this->validated($request));
        if ($data['title'] !== $product->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $product->id);
        }
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produit modifié.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produit supprimé.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:5000'],
            'specs' => ['nullable', 'string', 'max:5000'],
            'warranty' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'old_price' => ['nullable', 'integer', 'min:0'],
            'wholesale_price' => ['nullable', 'integer', 'min:0', 'lt:price'],
            'wholesale_min_qty' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'stock' => ['required', 'integer', 'min:0'],
            'alert_threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $data['alert_threshold'] = (int) ($data['alert_threshold'] ?? 3);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'produit';
        $slug = $base;
        $i = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** Photo téléversée (prioritaire sur l'URL) ou suppression demandée. */
    private function withImage(Request $request, array $data): array
    {
        unset($data['image']);
        if ($request->hasFile('image')) {
            [$data['image_data'], $data['image_mime']] = ImageUpload::encode($request->file('image'));
        } elseif ($request->boolean('remove_image')) {
            $data['image_data'] = null;
            $data['image_mime'] = null;
        }

        return $data;
    }
}
