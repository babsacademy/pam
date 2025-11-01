<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
use App\View\ViewModels\SiteInfoViewModel;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('display_order')
            ->get();

        $dailyHighlights = Product::query()
            ->with('category')
            ->active()
            ->fresh()
            ->orderBy('display_order')
            ->take(6)
            ->get();

        if ($dailyHighlights->isEmpty()) {
            $dailyHighlights = Product::query()
                ->with('category')
                ->active()
                ->orderBy('display_order')
                ->take(6)
                ->get();
        }

        $featuredProducts = Product::query()
            ->with('category')
            ->active()
            ->orderByDesc('is_fresh_today')
            ->orderBy('display_order')
            ->take(8)
            ->get();

        $siteSetting = SiteSetting::query()->first();
        $siteInfo = SiteInfoViewModel::fromSettings($siteSetting);

        return view('home', [
            'categories' => $categories,
            'dailyHighlights' => $dailyHighlights,
            'featuredProducts' => $featuredProducts,
            'heroImageUrl' => $siteInfo->heroImageUrl(),
            'heroImageAlt' => $siteInfo->heroImageAlt(),
        ]);
    }
}
