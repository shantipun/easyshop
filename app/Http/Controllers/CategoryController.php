<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\Subcategory;

class CategoryController extends Controller
{
    // Show all categories (admin view)
    public function index()
    {
        $categories = Category::all(); // fetch all categories
        return view('admin.view-category', compact('categories'));
    }

    // Show the add category form
    public function create()
    {
        return view('admin.add-category'); // your blade for add category
    }

    // Store a new category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'commission' => 'required|integer|min:0',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'commission' => $request->commission,
        ]);

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    // Show the edit form
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit-category', compact('category'));
    }

    // Handle form submission
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$id,
            'commission' => 'required|integer|min:0',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'commission' => $request->commission,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Category updated successfully!');
    }

    // Show category with subcategories (frontend)
    public function show($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $subcategories = Subcategory::where('category_id', $category->id)->get();
        return view('category', compact('category', 'subcategories'));
    }
}
