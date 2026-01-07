<?php

namespace App\Http\Controllers;

use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Brand;
class SubcategoryController extends Controller
{
    // Show subcategories list
    public function index()
    {
        $categories = Category::all();
        $subcategories = Subcategory::with('category')->get();

        return view('admin.subcategory', compact('categories', 'subcategories'));
    }

    // Show edit form
    public function edit($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::all();

        return view('admin.edit-subcategory', compact('subcategory', 'categories'));
    }

    // Store new subcategory
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        Subcategory::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->name), // generate slug automatically
        ]);

        return redirect()->route('admin.subcategories')->with('success', 'Subcategory added successfully!');
    }
    

    // Update subcategory
    public function update(Request $request, $id)
    {
        $subcategory = Subcategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $subcategory->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.subcategories')->with('success', 'Subcategory updated successfully!');
    }

    // Delete subcategory
    public function destroy($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();

        return redirect()->route('admin.subcategories')->with('success', 'Subcategory deleted successfully!');
    }
      

        // Find category
      
    public function show($categorySlug, $subcategorySlug)
    {
        // Get the category
        $category = Category::where('slug', $categorySlug)->firstOrFail();

        // Get the subcategory
        $subcategory = Subcategory::where('slug', $subcategorySlug)
                                  ->where('category_id', $category->id)
                                  ->firstOrFail();

        // Get products for this subcategory
        $products = Product::where('subcategory_id', $subcategory->id)
                           ->get();

        return view('subcategory', compact('category', 'subcategory', 'products'));
    }

}


