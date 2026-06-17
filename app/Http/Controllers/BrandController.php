<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
public function index(Request $request)
{
    $query = Brand::query();

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $brands = $query->latest()->paginate(3);

    // AJAX request → only table return
    if ($request->ajax()) {
        return response()->json([
            'html' => view('brands.index', compact('brands'))->render()
        ]);
    }

    return view('brands.index', compact('brands'));
}
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            // 'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $image = null;

        if ($request->hasFile('image')) {

            $image = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('uploads/brands'),
                $image
            );
        }

        Brand::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'image'  => $image,
            'status' => $request->status ?? 1
        ]);

        return redirect()
            ->route('brands.index')
            ->with('success', 'Brand Added Successfully');
    }

   public function update(Request $request, Brand $brand)
{
    $request->validate([
        'name' => 'required|max:255',
        // 'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $image = $brand->image;

    if ($request->hasFile('image')) {

      
        if ($brand->image &&
            file_exists(public_path('uploads/brands/' . $brand->image)))
        {
            unlink(public_path('uploads/brands/' . $brand->image));
        }

        $image = time() . '.' . $request->image->extension();

        $request->image->move(
            public_path('uploads/brands'),
            $image
        );
    }

    $brand->update([
        'name'   => $request->name,
        'slug'   => Str::slug($request->name),
        'image'  => $image,
        'status' => $request->status ?? 1
    ]);

    return redirect()
        ->route('brands.index')
        ->with('success', 'Brand Updated Successfully');
}

    public function destroy(Brand $brand)
    {
        if ($brand->image && file_exists(public_path('uploads/brands/' . $brand->image))) {

            unlink(public_path('uploads/brands/' . $brand->image));
        }

        $brand->delete();

        return redirect()
            ->route('brands.index')
            ->with('success', 'Brand Deleted Successfully');
    }
}