<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->orderBy('position')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:categories,name']]);
        Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'position' => (int) Category::max('position') + 1,
        ]);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function show(Category $category)
    {
        return view('admin.categories.show', [
            'category' => $category->loadCount('products'),
            'products' => $category->products()->orderBy('title')->get(),
        ]);
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'position' => ['required', 'integer', 'min:0'],
        ]);
        $category->update($data + ['slug' => Str::slug($data['name'])]);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie modifiée.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', "« {$category->name} » contient encore des produits : déplacez-les vers une autre catégorie avant de la supprimer.");
        }
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée.');
    }
}
