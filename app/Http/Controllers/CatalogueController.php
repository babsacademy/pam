<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::query()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('display_order')
            ->get();

        $selectedCategories = collect((array) $request->input('category'))
            ->filter()
            ->values();

        $productsQuery = Product::query()
            ->with('category')
            ->active();

        if ($selectedCategories->isNotEmpty()) {
            $productsQuery->whereHas('category', function ($query) use ($selectedCategories) {
                $query->whereIn('slug', $selectedCategories);
            });
        }

        if ($request->boolean('fresh')) {
            $productsQuery->fresh();
        }

        $sort = $request->input('sort');

        if ($sort === 'price_asc') {
            $productsQuery->orderBy('promo_price_per_kg')->orderBy('price_per_kg');
        } elseif ($sort === 'price_desc') {
            $productsQuery->orderByDesc('promo_price_per_kg')->orderByDesc('price_per_kg');
        } else {
            $productsQuery->orderByDesc('is_fresh_today')->orderBy('display_order');
        }

        $products = $productsQuery->paginate(12)->withQueryString();

        return view('catalogue', [
            'categories' => $categories,
            'products' => $products,
            'selectedCategories' => $selectedCategories,
            'selectedFresh' => $request->boolean('fresh'),
            'sort' => $sort,
        ]);
    }
}
