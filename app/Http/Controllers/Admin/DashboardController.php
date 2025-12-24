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
     * Display admin dashboard
     */
    public function index()
    {
        $stats = [
            'umkm_count' => Umkm::count(),
            'product_count' => Product::count(),
            'category_count' => Category::count(),
            'user_count' => User::count(),
            'active_umkm' => Umkm::where('is_active', true)->count(),
            'active_products' => Product::where('is_active', true)->count(),
        ];

        $recentUmkm = Umkm::with('user')->latest()->take(5)->get();
        $recentProducts = Product::with(['umkm', 'images'])->latest()->take(5)->get();

        // Monthly statistics for charts
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $date->format('M Y'),
                'umkm' => Umkm::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'products' => Product::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        }

        return view('admin.dashboard', compact('stats', 'recentUmkm', 'recentProducts', 'monthlyStats'));
    }
}
