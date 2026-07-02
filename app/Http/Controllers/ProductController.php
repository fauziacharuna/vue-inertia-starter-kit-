<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */ public function index(Request $request)
    {
        $products = Product::query()
            ->when(
                $request->search,
                fn($q) => $q->where(
                    'name',
                    'like',
                    "%{$request->search}%"
                )
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('products/Index', [
            'products' => $products,
            'filters' => [
                'search' => $request->search,
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('products/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'price' => ['required'],
            'description' => ['nullable'],
            'image' => ['nullable', 'image'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] =
                $request
                ->file('image')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('products.index');
    }

    public function edit(Product $product)
    {
        return Inertia::render('products/Edit', [
            'product' => $product,
        ]);
    }

    public function update(
        Request $request,
        Product $product
    ) {

        $validated = $request->validate([
            'name' => ['required'],
            'price' => ['required'],
            'description' => ['nullable'],
            'image' => ['nullable', 'image'],
            'is_active' => ['boolean'],
        ]);

        if ($request->hasFile('image')) {

            if ($product->image) {
                Storage::disk('public')
                    ->delete($product->image);
            }

            $validated['image'] = $request
                ->file('image')
                ->store('products', 'public');
        } else {

            unset($validated['image']);
        }
        $product->update($validated);

        return redirect()
            ->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()
            ->with('success', 'Product deleted');
    }
}
