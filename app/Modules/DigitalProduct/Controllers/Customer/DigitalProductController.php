<?php

namespace App\Modules\DigitalProduct\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DigitalProductController extends Controller
{
    public function index()
    {
        $products = auth()->user()->digitalProducts()->latest()->paginate(10);
        return view('DigitalProduct::customer.index', compact('products'));
    }

    public function create()
    {
        return view('DigitalProduct::customer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'preview_image' => 'nullable|image|max:2048',
            'product_file' => 'nullable|file|max:51200',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('preview_image')) {
            $data['preview_image'] = $request->file('preview_image')->store('products', 'public');
        }

        if ($request->hasFile('product_file')) {
            $data['file_path'] = $request->file('product_file')->store('product_files', 'local');
        }

        DigitalProduct::create($data);

        return redirect()->route('user.digital-products.index')->with('success', __('Product created successfully.'));
    }

    public function edit(DigitalProduct $product)
    {
        if ($product->user_id != auth()->id()) abort(403);
        return view('DigitalProduct::customer.edit', compact('product'));
    }

    public function update(Request $request, DigitalProduct $product)
    {
        if ($product->user_id != auth()->id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'preview_image' => 'nullable|image|max:2048',
            'product_file' => 'nullable|file|max:51200',
        ]);

        $data = $request->all();

        if ($request->hasFile('preview_image')) {
            if ($product->preview_image) Storage::disk('public')->delete($product->preview_image);
            $data['preview_image'] = $request->file('preview_image')->store('products', 'public');
        }

        if ($request->hasFile('product_file')) {
            if ($product->file_path) Storage::disk('local')->delete($product->file_path);
            $data['file_path'] = $request->file('product_file')->store('product_files', 'local');
        }

        $product->update($data);

        return redirect()->route('user.digital-products.index')->with('success', __('Product updated successfully.'));
    }

    public function destroy(DigitalProduct $product)
    {
        if ($product->user_id != auth()->id()) abort(403);
        
        if ($product->preview_image) Storage::disk('public')->delete($product->preview_image);
        if ($product->file_path) Storage::disk('local')->delete($product->file_path);

        $product->delete();
        return redirect()->route('user.digital-products.index')->with('success', __('Product deleted successfully.'));
    }
}
