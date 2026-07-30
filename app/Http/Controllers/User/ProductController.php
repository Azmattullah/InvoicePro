<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('user.products.index', [
            'products' => auth()->user()->products()->latest()->get()
        ]);
    }

    public function create()
    {
        return view('user.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'stock_alert' => 'nullable|integer|min:0'
        ]);

        auth()->user()->products()->create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'stock_alert' => $request->stock_alert ?? 0
        ]);

        return redirect()->route('user.products.index')->with('success', 'Item created successfully');
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);
        return view('user.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'stock_alert' => 'nullable|integer|min:0'
        ]);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'stock_alert' => $request->stock_alert ?? 0
        ];

        if ($product->stock != $request->stock) {
            $data['new_stock'] = $request->stock;
        }

        $product->update($data);

        return redirect()->route('user.products.index')->with('success', 'Item updated successfully');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        $product->delete();
        return redirect()->route('user.products.index')->with('success', 'Item deleted successfully');
    }
}
