<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index()
    {
        $featuredProducts = Product::with(['umkm', 'images', 'categories'])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount('products')->take(6)->get();
        
        $umkmCount = Umkm::where('is_active', true)->count();
        $productCount = Product::where('is_active', true)->count();
        $categoryCount = Category::count();

        return view('home', compact(
            'featuredProducts',
            'categories',
            'umkmCount',
            'productCount',
            'categoryCount'
        ));
    }

    /**
     * Display all products
     */
    public function products(Request $request)
    {
        $query = Product::with(['umkm', 'images', 'categories'])
            ->where('is_active', true);

        if ($request->has('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $products = $query->latest()->paginate(12);
        $categories = Category::withCount('products')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Display product detail
     */
    public function productDetail(Product $product)
    {
        $product->load(['umkm', 'images', 'categories']);

        $relatedProducts = Product::with(['images', 'umkm'])
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->whereHas('categories', function ($q) use ($product) {
                $q->whereIn('categories.id', $product->categories->pluck('id'));
            })
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Display all UMKM
     */
    public function umkmList()
    {
        $umkm = Umkm::with(['products' => function ($q) {
            $q->where('is_active', true)->take(4);
        }, 'products.images'])
            ->where('is_active', true)
            ->withCount('products')
            ->paginate(12);

        return view('umkm.index', compact('umkm'));
    }

    /**
     * Display UMKM detail
     */
    public function umkmDetail(Umkm $umkm)
    {
        $umkm->load(['user']);

        $products = $umkm->products()
            ->with(['images', 'categories'])
            ->where('is_active', true)
            ->paginate(12);

        return view('umkm.show', compact('umkm', 'products'));
    }
}
