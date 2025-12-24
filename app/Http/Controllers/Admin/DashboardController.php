<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_umkm' => Umkm::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_users' => User::where('role', 'umkm_owner')->count(),
            'active_umkm' => Umkm::where('is_active', true)->count(),
            'active_products' => Product::where('is_active', true)->count(),
        ];

        $recentUmkms = Umkm::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentProducts = Product::with(['umkm', 'categories'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUmkms', 'recentProducts'));
    }
}
