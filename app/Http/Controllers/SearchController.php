<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Search products.
     */
    public function index(Request $request)
    {
        $query = Product::with(['umkm', 'categories', 'photos'])
            ->where('is_active', true)
            ->whereHas('umkm', function ($q) {
                $q->where('is_active', true);
            });

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('umkm', function ($q) use ($search) {
                      $q->where('nama_usaha', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        if ($request->filled('umkm')) {
            $query->where('umkm_id', $request->umkm);
        }

        if ($request->filled('min_price')) {
            $query->where('harga', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('harga', '<=', $request->max_price);
        }

        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('harga', 'asc');
                break;
            case 'price_high':
                $query->orderBy('harga', 'desc');
                break;
            case 'name':
                $query->orderBy('nama_produk', 'asc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();
        $umkms = Umkm::where('is_active', true)->get();

        return view('search', compact('products', 'categories', 'umkms'));
    }

    /**
     * Show product detail.
     */
    public function show(Product $product)
    {
        if (!$product->is_active || !$product->umkm->is_active) {
            abort(404);
        }

        $product->load(['umkm', 'categories', 'photos']);
        
        $relatedProducts = Product::with(['photos'])
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->where(function ($q) use ($product) {
                $q->where('umkm_id', $product->umkm_id)
                  ->orWhereHas('categories', function ($q) use ($product) {
                      $q->whereIn('categories.id', $product->categories->pluck('id'));
                  });
            })
            ->take(4)
            ->get();

        return view('product-detail', compact('product', 'relatedProducts'));
    }
}
