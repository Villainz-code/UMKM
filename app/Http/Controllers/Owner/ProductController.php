<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Get owner's UMKM IDs
     */
    private function getOwnerUmkmIds()
    {
        return auth()->user()->umkm()->pluck('id');
    }

    /**
     * Display a listing of owner's products
     */
    public function index(Request $request)
    {
        $umkmIds = $this->getOwnerUmkmIds();

        $query = Product::with(['umkm', 'images', 'categories'])
            ->whereIn('umkm_id', $umkmIds);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('umkm_id')) {
            $query->where('umkm_id', $request->umkm_id);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $umkmList = auth()->user()->umkm;

        return view('owner.products.index', compact('products', 'umkmList'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        $umkmList = auth()->user()->umkm;
        
        if ($umkmList->isEmpty()) {
            return redirect()->route('owner.umkm.create')
                ->with('warning', 'Anda harus membuat UMKM terlebih dahulu sebelum menambahkan produk.');
        }

        $categories = Category::all();
        return view('owner.products.create', compact('umkmList', 'categories'));
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'umkm_id' => 'required|exists:umkm,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        // Verify the UMKM belongs to this user
        $umkm = Umkm::findOrFail($validated['umkm_id']);
        if ($umkm->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke UMKM ini.');
        }

        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
        $validated['is_active'] = $request->has('is_active');

        $product = Product::create($validated);

        // Attach categories
        if ($request->has('categories')) {
            $product->categories()->attach($request->categories);
        }

        // Handle image upload
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified product
     */
    public function show(Product $product)
    {
        $this->authorizeOwnership($product);
        $product->load(['umkm', 'images', 'categories']);
        return view('owner.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product)
    {
        $this->authorizeOwnership($product);
        
        $umkmList = auth()->user()->umkm;
        $categories = Category::all();
        $product->load('categories', 'images');
        
        return view('owner.products.edit', compact('product', 'umkmList', 'categories'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product)
    {
        $this->authorizeOwnership($product);

        $validated = $request->validate([
            'umkm_id' => 'required|exists:umkm,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        // Verify the new UMKM belongs to this user
        $umkm = Umkm::findOrFail($validated['umkm_id']);
        if ($umkm->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke UMKM ini.');
        }

        $validated['is_active'] = $request->has('is_active');

        $product->update($validated);

        // Sync categories
        $product->categories()->sync($request->categories ?? []);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $existingCount = $product->images()->count();
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $existingCount === 0 && $index === 0,
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product)
    {
        $this->authorizeOwnership($product);

        // Delete all images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Delete a product image
     */
    public function deleteImage(Product $product, ProductImage $image)
    {
        $this->authorizeOwnership($product);

        Storage::disk('public')->delete($image->image_path);
        
        $wasPrimary = $image->is_primary;
        $image->delete();

        // If deleted image was primary, set first remaining as primary
        if ($wasPrimary) {
            $firstImage = $product->images()->first();
            if ($firstImage) {
                $firstImage->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    /**
     * Set image as primary
     */
    public function setPrimaryImage(Product $product, ProductImage $image)
    {
        $this->authorizeOwnership($product);

        // Remove primary from all other images
        $product->images()->update(['is_primary' => false]);
        
        // Set this image as primary
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Gambar utama berhasil diubah.');
    }

    /**
     * Authorize that the user owns this product's UMKM
     */
    private function authorizeOwnership(Product $product): void
    {
        $umkmIds = $this->getOwnerUmkmIds();
        if (!$umkmIds->contains($product->umkm_id)) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }
    }
}
