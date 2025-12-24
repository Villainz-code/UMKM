<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UmkmController extends Controller
{
    /**
     * Display a listing of owner's UMKM
     */
    public function index()
    {
        $umkm = auth()->user()->umkm()
            ->withCount('products')
            ->latest()
            ->paginate(10);

        return view('owner.umkm.index', compact('umkm'));
    }

    /**
     * Show the form for creating a new UMKM
     */
    public function create()
    {
        return view('owner.umkm.create');
    }

    /**
     * Store a newly created UMKM
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
        $validated['is_active'] = true;

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        Umkm::create($validated);

        return redirect()->route('owner.umkm.index')
            ->with('success', 'UMKM berhasil ditambahkan.');
    }

    /**
     * Display the specified UMKM
     */
    public function show(Umkm $umkm)
    {
        $this->authorizeOwnership($umkm);
        
        $umkm->load(['products.images', 'products.categories']);
        return view('owner.umkm.show', compact('umkm'));
    }

    /**
     * Show the form for editing the specified UMKM
     */
    public function edit(Umkm $umkm)
    {
        $this->authorizeOwnership($umkm);
        return view('owner.umkm.edit', compact('umkm'));
    }

    /**
     * Update the specified UMKM
     */
    public function update(Request $request, Umkm $umkm)
    {
        $this->authorizeOwnership($umkm);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($umkm->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $umkm->update($validated);

        return redirect()->route('owner.umkm.index')
            ->with('success', 'UMKM berhasil diperbarui.');
    }

    /**
     * Remove the specified UMKM
     */
    public function destroy(Umkm $umkm)
    {
        $this->authorizeOwnership($umkm);

        // Delete logo
        if ($umkm->logo) {
            Storage::disk('public')->delete($umkm->logo);
        }

        $umkm->delete();

        return redirect()->route('owner.umkm.index')
            ->with('success', 'UMKM berhasil dihapus.');
    }

    /**
     * Authorize that the user owns this UMKM
     */
    private function authorizeOwnership(Umkm $umkm): void
    {
        if ($umkm->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke UMKM ini.');
        }
    }
}
