<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    /**
     * Show owner dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        $umkm = $user->umkm;

        if (!$umkm) {
            return redirect()->route('owner.umkm.create')
                ->with('info', 'Silakan lengkapi data UMKM Anda terlebih dahulu.');
        }

        $stats = [
            'total_products' => $umkm->products()->count(),
            'active_products' => $umkm->products()->where('is_active', true)->count(),
            'total_stock' => $umkm->products()->sum('stok'),
        ];

        $recentProducts = $umkm->products()
            ->with(['categories', 'photos'])
            ->latest()
            ->take(5)
            ->get();

        return view('owner.dashboard', compact('umkm', 'stats', 'recentProducts'));
    }
}
