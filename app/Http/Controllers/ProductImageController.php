<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    /**
     * Display all images for a product
     */
    public function index(Product $product)
    {
        $images = $product->images()->get();
        return response()->json($images);
    }

    /**
     * Store a new image for a product
     */
   public function store(Request $request, Product $product)
{
    $request->validate([
        'images' => 'required|array',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $uploadedImages = [];

    if ($request->hasFile('images')) {

        $isFirst = $product->images()->count() === 0;

        foreach ($request->file('images') as $image) {

            $filename = time() . '_' . uniqid() . '.' . $image->extension();
            $image->move(public_path('uploads/products'), $filename);

            $productImage = ProductImage::create([
                'product_id' => $product->id,
                'image' => $filename,
                'sort_order' => 0,
                'is_primary' => $isFirst ? 1 : 0
            ]);

            $uploadedImages[] = $productImage;

            $isFirst = false;
        }
    }

    return response()->json([
        'message' => 'Images uploaded successfully',
        'images' => $uploadedImages
    ], 201);
}


    /**
     * Delete a specific image
     */
    public function destroy(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Delete file from storage
        if (file_exists(public_path('uploads/products/' . $image->image))) {
            unlink(public_path('uploads/products/' . $image->image));
        }

        // If this was the primary image, set another as primary
        if ($image->is_primary) {
            $nextImage = $product->images()
                ->where('id', '!=', $image->id)
                ->first();
            if ($nextImage) {
                $nextImage->update(['is_primary' => 1]);
            }
        }

        $image->delete();

        return response()->json(['message' => 'Image deleted successfully']);
    }

    /**
     * Set an image as primary
     */
    public function setPrimary(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Remove primary from all images
        $product->images()->update(['is_primary' => 0]);

        // Set this image as primary
        $image->update(['is_primary' => 1]);

        return response()->json(['message' => 'Primary image set successfully']);
    }

    /**
     * Update image sort order
     */
    public function updateSortOrder(Request $request, Product $product)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*.id' => 'required|integer',
            'images.*.sort_order' => 'required|integer'
        ]);

        foreach ($request->images as $item) {
            ProductImage::where('id', $item['id'])
                ->where('product_id', $product->id)
                ->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Sort order updated successfully']);
    }

    /**
     * Get all images for a product (for blade view)
     */
   
}
