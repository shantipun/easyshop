<?php 
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; // make sure this is at the top
use App\Models\Subcategory;
use App\Models\Brand;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // VIEW PRODUCT (vendor)
    public function index()
    {
        $products = Product::where('vendor_id', Auth::id())
                    ->latest()
                    ->get();

        return view('vendor.view-product', compact('products'));
    }

    // ADD PRODUCT

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('vendor.add-product', compact('categories', 'brands'));
    }

    // =========================
    // STORE PRODUCT
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category' => 'required|exists:categories,id',
            'subcategory' => 'required|exists:subcategories,id',
            'brand' => 'required|exists:brands,id',
            'quantity' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
        }

        Product::create([
            'vendor_id' => Auth::id(), // default guard
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category,
            'subcategory_id' => $request->subcategory,
            'brand_id' => $request->brand,
            'quantity' => $request->quantity,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->back()->with('success','Product added successfully!');
    }

    // =========================
    // GET SUBCATEGORIES (AJAX)
    // =========================
    public function getSubcategories($category_id)
    {
        $subcategories = Subcategory::where('category_id', $category_id)->get();
        return response()->json($subcategories);
    }
    // EDI

public function edit($id)
    {
        $product = Product::where('id', $id)
            ->where('vendor_id', Auth::id())
            ->firstOrFail();

        $categories = Category::all();
        $subcategories = Subcategory::where('category_id', $product->category_id)->get();
        $brands = Brand::where('subcategory_id', $product->subcategory_id)->get();

        return view('vendor.edit-product', compact('product','categories','subcategories','brands'));
    }

    // =========================
    // UPDATE PRODUCT
    // =========================
    public function update(Request $request, $id)
    {
        $product = Product::where('id', $id)
            ->where('vendor_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category' => 'required|exists:categories,id',
            'subcategory' => 'required|exists:subcategories,id',
            'brand' => 'required|exists:brands,id',
            'quantity' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path('uploads/products/'.$product->image))) {
                unlink(public_path('uploads/products/'.$product->image));
            }
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
            $product->image = $imageName;
        }

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category,
            'subcategory_id' => $request->subcategory,
            'brand_id' => $request->brand,
            'quantity' => $request->quantity,
            'description' => $request->description,
        ]);

        return redirect()->route('vendor.product.index')
            ->with('success', 'Product updated successfully!');
    }

    // =========================
    // DELETE PRODUCT
    // =========================
    public function destroy($id)
    {
        $product = Product::where('id', $id)
            ->where('vendor_id', Auth::id())
            ->firstOrFail();

        if ($product->image && file_exists(public_path('uploads/products/'.$product->image))) {
            unlink(public_path('uploads/products/'.$product->image));
        }

        $product->delete();

        return redirect()->back()->with('success','Product deleted successfully!');
    }

    // PRODUCT DETAIL
  // PRODUCT DETAIL
public function show($id)
{
    $product = Product::with(['category','subcategory','brand'])->findOrFail($id);

    // Related products from same category
    $relatedProducts = Product::where('category_id', $product->category_id)
                              ->where('id', '!=', $id)
                              ->take(4)
                              ->get();

    // Product reviews
    $reviews = Review::where('product_id', $id)->latest()->get();

    return view('product-detail', compact('product', 'reviews', 'relatedProducts'));
}


    // STORE REVIEW
    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        Review::create([
            'product_id' => $id,
            'user_id' => Auth::id() ?? null,
            'name' => $request->name,
            'email' => $request->email,
            'comment' => $request->comment,
            'rating' => $request->rating ?? 5,
        ]);

        return redirect()->back()->with('success', 'Review added successfully!');
    }

    // PRODUCTS BY SUBCATEGORY
    // ProductController.php
// In ProductController.php

// Products by Subcategory

       public function subcategoryProducts($categorySlug, $subcategorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $subcategory = Subcategory::where('slug', $subcategorySlug)
                                  ->where('category_id', $category->id)
                                  ->firstOrFail();

        $brands = Brand::where('subcategory_id', $subcategory->id)->get();

        return view('subcategory-products', compact('category', 'subcategory', 'brands'));
    }

    // Products under brand
    public function brandProducts($categorySlug, $subcategorySlug, $brandSlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $subcategory = Subcategory::where('slug', $subcategorySlug)
                                  ->where('category_id', $category->id)
                                  ->firstOrFail();
        $brand = Brand::where('slug', $brandSlug)
                      ->where('subcategory_id', $subcategory->id)
                      ->firstOrFail();

        $products = Product::where('category_id', $category->id)
                           ->where('subcategory_id', $subcategory->id)
                           ->where('brand_id', $brand->id)
                           ->get();

        return view('brand-products', compact('category', 'subcategory', 'brand', 'products'));
    }

    // Product Detail

    // =========================
    // ADMIN PRODUCTS PAGE
    // =========================
    public function adminIndex()
    {
        $products = Product::with(['category','subcategory','vendor'])->latest()->get();
        return view('admin.products', compact('products'));
    }

    // =========================
    // ADD-PRODUCT PAGE (VENDOR)
    // =========================
    
}
