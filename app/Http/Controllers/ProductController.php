<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\ProductReview;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'stock']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(5);

        $categories = Category::all();
        $brands = Brand::all();

        if ($request->ajax()) {
            return view('products.index', compact('products', 'categories', 'brands'))->render();
        }

        return view('products.index', compact('products', 'categories', 'brands'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'subcategory_id' => 'nullable|integer',
            'brand_id' => 'required',
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'images' => 'nullable',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $storedFiles = [];

        if ($request->hasFile('images')) {
            $files = $request->file('images');

            foreach ($files as $index => $file) {
                $filename = time() . '_' . $index . '_' . uniqid() . '.' . $file->extension();
                $file->move(public_path('uploads/products'), $filename);
                $storedFiles[] = $filename;
            }
        }

   $primary = $storedFiles[0] ?? null;

   $product = Product::create([
    'category_id' => $request->category_id,
    'subcategory_id' => $request->subcategory_id ?: null,
    'brand_id' => $request->brand_id,
    'name' => $request->name,
    'slug' => Str::slug($request->name) . '-' . time(),
    'description' => $request->description,
    'price' => $request->price,
    'sale_price' => $request->sale_price,
    'image' => $primary,
    'status' => $request->status ?? 1
]);

Stock::create([
    'product_id' => $product->id,
    'quantity' => $request->stock
]);

        // Store product images
        foreach ($storedFiles as $i => $fileName) {
            ProductImage::create([
                'product_id' => $product->id,
                'image' => $fileName,
                'is_primary' => $i === 0 ? 1 : 0
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Product Added Successfully');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required',
             'subcategory_id' => 'nullable|integer',
            'brand_id' => 'required',
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'images' => 'nullable',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $image = $product->image;

        $newFiles = [];

        if ($request->hasFile('images')) {
            $files = $request->file('images');

            foreach ($files as $index => $file) {
                $filename = time() . '_' . $index . '_' . uniqid() . '.' . $file->extension();
                $file->move(public_path('uploads/products'), $filename);
                $newFiles[] = $filename;
            }

            if (count($newFiles) > 0) {
                // delete old primary product image file if exists
                if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
                    unlink(public_path('uploads/products/' . $product->image));
                }

                $image = $newFiles[0];
            }
        }

       $product->update([
    'category_id' => $request->category_id,
    'subcategory_id'=> $request->subcategory_id ?: null,
    'brand_id' => $request->brand_id,
    'name' => $request->name,
    'slug' => Str::slug($request->name),
    'description' => $request->description,
    'price' => $request->price,
    'sale_price' => $request->sale_price,
    'image' => $image,
    'status' => $request->status ?? 1
]);

Stock::updateOrCreate(
    ['product_id' => $product->id],
    ['quantity' => $request->stock]
);
        // Store new ProductImage records for any newly uploaded files
        if (count($newFiles) > 0) {
            // If new primary set, unset existing primary flags
            if ($image) {
                $product->images()->where('is_primary', 1)->update(['is_primary' => 0]);
            }

            foreach ($newFiles as $i => $fileName) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $fileName,
                    'is_primary' => $i === 0 ? 1 : 0
                ]);
            }
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Updated Successfully');
    }

    public function destroy(Product $product)
    {
        // Delete primary image
        if (
            $product->image &&
            file_exists(
                public_path(
                    'uploads/products/' . $product->image
                )
            )
        ) {
            unlink(
                public_path(
                    'uploads/products/' . $product->image
                )
            );
        }

        // Delete all product images
        foreach ($product->images as $productImage) {
            if (file_exists(public_path('uploads/products/' . $productImage->image))) {
                unlink(public_path('uploads/products/' . $productImage->image));
            }
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Deleted Successfully');
    }
    
    // _____
 public function welcome()
{
    $categories = Category::with(['products' => function ($q) {
        $q->inStock();
    }])
    ->has('products')
    ->get();

    $smartBuys = Category::with(['products' => function ($q) {
        $q->inStock();
    }])
    ->where('name', 'Smart Buys')
    ->first();

    return view('welcome', compact('categories', 'smartBuys'));
}
    // _____
public function show($slug)
{
    $product = Product::with([
        'images',
        'category',
        'brand',
        'reviews',
        'stock'
    ])->where('slug', $slug)->firstOrFail();

    // ── HIDE OUT-OF-STOCK PRODUCTS FROM CUSTOMERS ───────────────────────────
    if ($product->isOutOfStock()) {
        return redirect('/')
            ->with('info', 'This product is currently out of stock.');
    }

    $relatedProducts = Product::with('images')
        ->inStock()
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->limit(8)
        ->get();

    $categories = Category::with('products')->get();

    // Review Data
    $reviews = $product->reviews;

    $count = $reviews->count();
    $avg = $reviews->avg('rating') ?? 0;

    $barCounts = [
        1 => $reviews->where('rating', 1)->count(),
        2 => $reviews->where('rating', 2)->count(),
        3 => $reviews->where('rating', 3)->count(),
        4 => $reviews->where('rating', 4)->count(),
        5 => $reviews->where('rating', 5)->count(),
    ];

    return view('products.show', compact(
        'product',
        'relatedProducts',
        'categories',
        'reviews',
        'count',
        'avg',
        'barCounts'
    ));
}

public function ajaxSearch(Request $request)
{
    $q = $request->q;

    $products = Product::with('images')
        ->inStock()
        ->where('name','like',"%$q%")
        ->limit(6)
        ->get()
        ->map(function($p){
            return [
                'name' => $p->name,
                'price' => $p->price,
                'slug' => $p->slug,
                'image' => optional($p->images->first())->image
            ];
        });
    $categories = Category::where('name','like',"%$q%")
        ->limit(4)
        ->get(['id','name']);

    return response()->json([
        'products' => $products,
        'categories' => $categories
    ]);
}
public function searchPage(Request $request)
{
    $q = $request->q;

    $products = Product::inStock()
        ->where('name','like',"%$q%")
        ->get();

    return view('search.search', compact('products','q'));
}


public function storeReview(Request $request, $productId)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'review' => 'nullable|string|max:1000'
    ]);

    $product = Product::findOrFail($productId);

    ProductReview::create([
        'product_id' => $productId,
          'user_id'    => auth()->id(),
        'rating'     => $request->rating,
        'review'     => $request->review ?? ''
    ]);

    $avg   = $product->reviews()->avg('rating');
    $count = $product->reviews()->count();

    $product->update([
        'rating_avg'   => round($avg, 1),
        'rating_count' => $count
    ]);

    return response()->json([
        'success' => true,
        'avg'     => number_format($avg, 1),
        'count'   => $count
    ]);
}


}