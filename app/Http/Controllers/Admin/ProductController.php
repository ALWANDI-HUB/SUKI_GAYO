<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['images' => fn($q) => $q->where('is_primary', true)])
            ->latest()
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:products,slug',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'variety'           => 'nullable|string|max:255',
            'origin'            => 'nullable|string|max:255',
            'farm'              => 'nullable|string|max:255',
            'farmer'            => 'nullable|string|max:255',
            'elevation'         => 'nullable|string|max:255',
            'processing'        => 'nullable|string|max:255',
            'harvest'           => 'nullable|string|max:255',
            'flavor_notes'      => 'nullable|string',
            'sca_score'         => 'nullable|numeric|min:0|max:100',
            'lot_number'        => 'nullable|string|max:255',
            'status'            => 'required|in:draft,published,archived',
            'sort_order'        => 'nullable|integer|min:0',
            'images'            => 'nullable|array',
            'images.*'          => 'image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $product = Product::create($data);

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'alt'        => $product->name,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil ditambahkan.");
    }

    public function show(Product $product)
    {
        $product->load('images');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load('images');
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'variety'           => 'nullable|string|max:255',
            'origin'            => 'nullable|string|max:255',
            'farm'              => 'nullable|string|max:255',
            'farmer'            => 'nullable|string|max:255',
            'elevation'         => 'nullable|string|max:255',
            'processing'        => 'nullable|string|max:255',
            'harvest'           => 'nullable|string|max:255',
            'flavor_notes'      => 'nullable|string',
            'sca_score'         => 'nullable|numeric|min:0|max:100',
            'lot_number'        => 'nullable|string|max:255',
            'status'            => 'required|in:draft,published,archived',
            'sort_order'        => 'nullable|integer|min:0',
            'images'            => 'nullable|array',
            'images.*'          => 'image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $product->update($data);

        // Handle new images
        if ($request->hasFile('images')) {
            $maxOrder = $product->images()->max('sort_order') ?? -1;
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'alt'        => $product->name,
                    'is_primary' => $product->images()->count() === 0 && $index === 0,
                    'sort_order' => $maxOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroy(Product $product)
    {
        // Delete all associated images from storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk berhasil dihapus.");
    }

    // -------------------------------------------------
    // Image management
    // -------------------------------------------------

    public function setPrimaryImage(Request $request, Product $product)
    {
        $imageId = $request->validate(['image_id' => 'required|exists:product_images,id'])['image_id'];

        $product->images()->update(['is_primary' => false]);
        $product->images()->where('id', $imageId)->update(['is_primary' => true]);

        return back()->with('success', 'Foto utama berhasil diubah.');
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(403);
        }

        Storage::disk('public')->delete($image->path);
        $wasPrimary = $image->is_primary;
        $image->delete();

        // If deleted image was primary, set first remaining as primary
        if ($wasPrimary) {
            $first = $product->images()->orderBy('sort_order')->first();
            if ($first) {
                $first->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
