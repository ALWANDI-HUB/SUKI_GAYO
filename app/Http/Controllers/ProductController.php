<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::published()
            ->with(['images' => fn($q) => $q->where('is_primary', true)])
            ->ordered()
            ->paginate(12);

        return view('public.products.index', compact('products'));
    }

    public function show(string $slug)
    {
        $product = Product::published()
            ->with('images')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::published()
            ->with(['images' => fn($q) => $q->where('is_primary', true)])
            ->where('id', '!=', $product->id)
            ->ordered()
            ->limit(3)
            ->get();

        return view('public.products.show', compact('product', 'relatedProducts'));
    }
}
