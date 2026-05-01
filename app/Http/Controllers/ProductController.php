<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // READ — List with search + filter
    public function index()
    {
        $request = request();

        $products = Product::with('category')
            ->when($request->search, fn($q, $s) =>
                $q->where('name', 'LIKE', "%$s%")
                  ->orWhere('description', 'LIKE', "%$s%")
            )
            ->when($request->category, fn($q, $c) =>
                $q->where('category_id', $c)
            )
            ->when($request->status, fn($q, $s) =>
                $q->where('status', $s)
            )
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    // CREATE form
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // STORE — save + upload image
    public function store(ProductStoreRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                                     ->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully!');
    }

    // EDIT form
    public function edit($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // UPDATE — replace image if new one uploaded
    public function update(ProductUpdateRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $data    = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image from storage
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')
                                     ->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')
                         ->with('success', 'Product updated successfully!');
    }

    // DELETE — soft delete + remove image
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Product removed successfully!');
    }
}