<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of owner's products.
     */
    public function index(Request $request)
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('owner.umkm.create')
                ->with('info', 'Silakan lengkapi data UMKM Anda terlebih dahulu.');
        }

        $query = $umkm->products()->with(['categories', 'photos']);

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', "%{$request->search}%");
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        $products = $query->latest()->paginate(10);
        $categories = Category::all();
        
        return view('owner.products.index', compact('products', 'categories', 'umkm'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('owner.umkm.create')
                ->with('info', 'Silakan lengkapi data UMKM Anda terlebih dahulu.');
        }

        $categories = Category::all();
        return view('owner.products.create', compact('categories', 'umkm'));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('owner.umkm.create');
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
            'photos' => 'array|max:5',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::create([
            'umkm_id' => $umkm->id,
            'nama_produk' => $validated['nama_produk'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
        ]);

        if (!empty($validated['categories'])) {
            $product->categories()->attach($validated['categories']);
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('products', 'public');
                ProductPhoto::create([
                    'product_id' => $product->id,
                    'photo_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $umkm = auth()->user()->umkm;

        if ($product->umkm_id !== $umkm->id) {
            abort(403);
        }

        $product->load(['categories', 'photos']);
        $categories = Category::all();
        return view('owner.products.edit', compact('product', 'categories', 'umkm'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product)
    {
        $umkm = auth()->user()->umkm;

        if ($product->umkm_id !== $umkm->id) {
            abort(403);
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
            'photos' => 'array|max:5',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product->update([
            'nama_produk' => $validated['nama_produk'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $product->categories()->sync($validated['categories'] ?? []);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('products', 'public');
                ProductPhoto::create([
                    'product_id' => $product->id,
                    'photo_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product)
    {
        $umkm = auth()->user()->umkm;

        if ($product->umkm_id !== $umkm->id) {
            abort(403);
        }

        foreach ($product->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_path);
        }
        
        $product->delete();

        return redirect()->route('owner.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Delete a specific photo.
     */
    public function deletePhoto(ProductPhoto $photo)
    {
        $umkm = auth()->user()->umkm;

        if ($photo->product->umkm_id !== $umkm->id) {
            abort(403);
        }

        Storage::disk('public')->delete($photo->photo_path);
        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    /**
     * Set a photo as primary.
     */
    public function setPrimaryPhoto(ProductPhoto $photo)
    {
        $umkm = auth()->user()->umkm;

        if ($photo->product->umkm_id !== $umkm->id) {
            abort(403);
        }

        ProductPhoto::where('product_id', $photo->product_id)
            ->update(['is_primary' => false]);
        
        $photo->update(['is_primary' => true]);

        return back()->with('success', 'Foto utama berhasil diubah.');
    }
}
