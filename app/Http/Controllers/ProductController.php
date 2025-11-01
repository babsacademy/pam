<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        $product->load('category');

        $relatedProducts = Product::query()
            ->with('category')
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->orderByDesc('is_fresh_today')
            ->orderBy('display_order')
            ->take(4)
            ->get();

        return view('produit', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
