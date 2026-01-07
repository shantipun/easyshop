<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Top Deals
        $topDeals = Product::where('quantity', '>', 0)
            ->whereNotNull('image')
            ->latest()
            ->take(8)
            ->get();

        // 2. Best of Electronics (category_id based)
        $electronicsCategory = Category::where('name', 'Electronics')->first();

        $electronics = $electronicsCategory
            ? Product::where('category_id', $electronicsCategory->id)
                ->where('quantity', '>', 0)
                ->whereNotNull('image')
                ->get()
            : collect();

        // 3. Popular Categories (NO mapWithKeys ❌)
        $categories = Category::with(['products' => function ($q) {
                $q->where('quantity', '>', 0)
                  ->whereNotNull('image')
                  ->take(4);
            }])
            ->get();

        // 4. Recently Viewed
        $recentlyViewedIds = session('recently_viewed', []);

        $recentlyViewed = Product::whereIn('id', $recentlyViewedIds)
            ->where('quantity', '>', 0)
            ->whereNotNull('image')
            ->get();

        return view('home', compact(
            'topDeals',
            'electronics',
            'categories',
            'recentlyViewed'
        ));
    }
    
}
