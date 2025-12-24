<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    /**
     * Display owner dashboard
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get user's UMKM
        $umkm = $user->umkm()->with(['products' => function ($q) {
            $q->latest()->take(5);
        }, 'products.images'])->get();

        $umkmIds = $umkm->pluck('id');

        $stats = [
            'umkm_count' => $umkm->count(),
            'product_count' => Product::whereIn('umkm_id', $umkmIds)->count(),
            'active_products' => Product::whereIn('umkm_id', $umkmIds)->where('is_active', true)->count(),
        ];

        $recentProducts = Product::with(['umkm', 'images'])
            ->whereIn('umkm_id', $umkmIds)
            ->latest()
            ->take(5)
            ->get();

        return view('owner.dashboard', compact('stats', 'umkm', 'recentProducts'));
    }
}
