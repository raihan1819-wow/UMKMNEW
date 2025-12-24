<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;

class HomeController extends Controller
{
    /**
     * Show the home page.
     */
    public function index()
    {
        $stats = [
            'total_umkm' => Umkm::where('is_active', true)->count(),
            'total_products' => Product::where('is_active', true)->count(),
            'total_categories' => Category::count(),
        ];

        $featuredProducts = Product::with(['umkm', 'categories', 'photos'])
            ->where('is_active', true)
            ->whereHas('umkm', function ($q) {
                $q->where('is_active', true);
            })
            ->latest()
            ->take(8)
            ->get();

        $featuredUmkms = Umkm::with('user')
            ->where('is_active', true)
            ->withCount('products')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount(['products' => function ($q) {
            $q->where('is_active', true);
        }])->get();

        return view('welcome', compact('stats', 'featuredProducts', 'featuredUmkms', 'categories'));
    }
}
