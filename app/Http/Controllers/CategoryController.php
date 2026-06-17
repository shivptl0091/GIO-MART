<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display listing
     */
 public function index(Request $request)
{
    $search = $request->search;

    $categories = Category::with('parent')
        ->when($search, fn($q) => $q->where('name','like',"%$search%"))
        ->latest()
        ->paginate(10);

    if ($request->ajax()) {
        return view('categories.table', compact('categories'))->render();
    }

    return view('categories.index', compact('categories'));
}
    /**
     * Store new category
     */
  public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:categories,name',
        'parent_id' => 'nullable|exists:categories,id',
        // 'image' => 'nullable|image'
    ]);

    $image = null;

    if ($request->hasFile('image')) {

        $image = time().'.'.$request->image->extension();

        $request->image->move(
            public_path('uploads/categories'),
            $image
        );
    }

  Category::create([
    'name' => $request->name,
    'slug' => Str::slug($request->name),
    'parent_id' => $request->parent_id,
    'image' => $image
]);

    return redirect()->route('categories.index')
        ->with('success','Category Created Successfully');
}
    /**
     * Update category
     */
 public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|unique:categories,name,' . $id,
        'parent_id' => 'nullable|exists:categories,id',
        // 'image' => 'nullable|image'
    ]);

    $category = Category::findOrFail($id);

    $image = $category->image;

    if ($request->hasFile('image')) {

        if (
            $category->image &&
            file_exists(public_path('uploads/categories/'.$category->image))
        ) {
            unlink(public_path('uploads/categories/'.$category->image));
        }

        $image = time().'.'.$request->image->extension();

        $request->image->move(
            public_path('uploads/categories'),
            $image
        );
    }

   $category->update([
    'name' => $request->name,
    'slug' => Str::slug($request->name),
    'parent_id' => $request->parent_id,
    'image' => $image
]);
    return redirect()->route('categories.index')
        ->with('success','Category Updated Successfully');
}
    /**
     * Delete category
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return back()->with('success', 'Category Deleted Successfully');
    }

  public function getSubcategories($id)
    {
        return response()->json(
            Category::where('parent_id', $id)->get()
        );
    }
    // _____________________________________________________
public function products($slug)
{
    $category = Category::with(['products' => function ($q) {
        $q->inStock()
          ->with('images');
    }])
    ->where('slug', $slug)
    ->firstOrFail();

    $categories = Category::all();

    return view('categories.products', compact('category', 'categories'));
}
    // _____________________________________________________
    
} 