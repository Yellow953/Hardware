<?php

namespace App\Http\Controllers\Admin;

use App\Data\StoreData;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($search = $request->input('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($cat = $request->input('cat')) {
            $query->where('cat', $cat);
        }

        $products = $query->orderBy('cat')->orderBy('name')->paginate(20)->withQueryString();
        $categories = StoreData::categories();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = StoreData::categories();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'was' => 'nullable|integer|min:0',
            'tag' => 'nullable|string|max:50',
            'desc' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'active' => 'boolean',
            'cat' => 'required|string',
        ]);

        $product->update(array_merge($validated, [
            'active' => $request->boolean('active'),
        ]));

        return redirect()->route('admin.products.index')
            ->with('success', '"'.$product->name.'" updated successfully.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', '"'.$name.'" has been deleted.');
    }

    public function toggleActive(string $id)
    {
        $product = Product::findOrFail($id);
        $product->active = ! $product->active;
        $product->save();

        $action = $product->active ? 'activated' : 'deactivated';

        return back()->with('success', '"'.$product->name.'" '.$action.'.');
    }
}
