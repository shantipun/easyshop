<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Models\Product;

class BrandController extends Controller
{
    // =========================
    // List all brands (admin)
    // =========================
    public function index()
    {
        // Fetch brands with subcategory & category
        $brands = Brand::with('subcategory.category')->latest()->get();

        return view('admin.brands', compact('brands'));
    }

    // =========================
    // Show Add Brand Form
    // =========================
    public function create()
    {
        // Fetch all subcategories with their parent category
        $subcategories = Subcategory::with('category')->get();

        return view('admin.add-brand', compact('subcategories'));
    }

    // =========================
    // Store new brand
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subcategory_id' => 'required|exists:subcategories,id',
           
        ]);

        Brand::create([
            'name' => $request->name,
            'subcategory_id' => $request->subcategory_id,
          
        ]);

        return redirect()->route('admin.brands')->with('success', 'Brand added successfully!');
    }

    // =========================
    // Show Edit Brand Form
    // =========================
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        $subcategories = Subcategory::with('category')->get();

        return view('admin.edit-brand', compact('brand', 'subcategories'));
    }

    // =========================
    // Update brand
    // =========================
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'subcategory_id' => 'required|exists:subcategories,id',
          
        ]);

      

        return redirect()->route('admin.brands')->with('success', 'Brand updated successfully!');
    }

    // =========================
    // Delete brand
    // =========================
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        return redirect()->route('admin.brands')->with('success', 'Brand deleted successfully!');
    }
   
    public function show($categorySlug, $subcategorySlug, $brandSlug)
    { 
        $category = Category::where('slug', $categorySlug)->firstOrFail();

        // 2️⃣ Get the subcategory under this category
        $subcategory = Subcategory::where('slug', $subcategorySlug)
            ->where('category_id', $category->id)
            ->firstOrFail();

        // 3️⃣ Get the brand under this subcategory
        $brand = Brand::where('slug', $brandSlug)
            ->where('subcategory_id', $subcategory->id)
            ->firstOrFail();

        // 4️⃣ Get products of this brand
        $products = $brand->products()->get(); // ✅ uses the relationship defined in Brand model

        // 5️⃣ Pass everything to the Blade
        return view('brand-products', compact('category', 'subcategory', 'brand', 'products'));
    }

    }


