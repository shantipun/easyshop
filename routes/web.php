<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VendorAuthController;
use App\Http\Controllers\{
    HomeController,
    ProfileController,
    CategoryController,
    SubcategoryController,
    BrandController,
    ProductController,
    CartController,
    CheckoutController,
    UserController,
    VendorController,
     VendorUserController,
    VendorProfileController,
    OrderController,
    AdminController
};

/*
|--------------------------------------------------------------------------
| Public / Website Routes
|--------------------------------------------------------------------------
*/

// Welcome / Auth
Route::get('welcome', fn () => view('welcome'))->name('welcome');

// Home
Route::get('home', [HomeController::class, 'index'])->name('home');
Route::get('/', [HomeController::class, 'index'])->name('home');


// =====================
// CATEGORY FLOW
// =====================

// Category page
Route::get('category/{categorySlug}', [CategoryController::class, 'show'])
    ->name('category.show');

// Subcategory page
Route::get('category/{categorySlug}/{subcategorySlug}', [SubcategoryController::class, 'show'])
    ->name('subcategory.show');

// Subcategory → list products (subcategoryProducts)
// Subcategory → show all products under it


Route::post('/cart/add-ajax', [CartController::class, 'addAjax'])->name('cart.add.ajax');


// Brand page → list products
Route::get('category/{categorySlug}/{subcategorySlug}/{brandSlug}', [BrandController::class, 'show'])
    ->name('brand.products');

// Product Detail
Route::get('product/{id}', [ProductController::class, 'show'])->name('product.detail');
Route::get('category/{categorySlug}/{subcategorySlug}', [SubcategoryController::class, 'show'])->name('subcategory.products');
Route::get('category/{categorySlug}/{subcategorySlug}/{brandSlug}', [BrandController::class, 'show'])->name('brand.products');


// =====================
// CART & CHECKOUT
// =====================
Route::get('cart', [CartController::class, 'index'])->name('cart.index');
Route::post('cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');

// =====================
// PRODUCT REVIEW
// =====================
Route::post('product/{id}/review', [ProductController::class, 'storeReview'])
    ->name('product.review');

// =====================
// USER ROUTES
// =====================
Route::prefix('user')->group(function () {
        Route::get('login', [UserController::class, 'showLogin'])->name('login.form');
    Route::post('login', [UserController::class, 'login'])->name('login');
    
    Route::get('register', [UserController::class, 'showRegister'])->name('register.form');
    Route::post('register', [UserController::class, 'register'])->name('register');
    Route::get('user/index', [UserController::class, 'index'])->name('user.index');
    Route::get('order-history', [UserController::class, 'history'])->name('user.history');
  // Account settings page
Route::get('user/settings', [UserController::class, 'show'])->name('user.settings');

// Update account info
Route::put('user/settings', [UserController::class, 'updateProfile'])->name('user.profile.update');
// User logout
Route::post('user/logout', [UserController::class, 'logout'])->name('user.logout');


// User orders page
Route::get('user/orders', [UserController::class, 'index'])->name('user.orders');
});

// =====================
// VENDOR ROUTES

Route::prefix('vendor')->group(function () {

    // PUBLIC routes
    Route::get('login', [VendorController::class, 'showLogin'])->name('vendor.login.form');
    Route::post('login', [VendorController::class, 'login'])->name('vendor.login');

    Route::get('register', [VendorController::class, 'showRegister'])->name('vendor.register.form');
    Route::post('register', [VendorController::class, 'register'])->name('vendor.register');

    Route::get('forget', [VendorController::class, 'forget'])->name('vendor.forget');

    // PROTECTED routes
    Route::middleware('auth:vendor')->group(function () {
        Route::get('index', [VendorController::class, 'index'])->name('vendor.index');

        // Products
      
    Route::get('/add-product', [ProductController::class, 'index'])->name('product.index');
     Route::get('/view-product', [ProductController::class, 'index'])->name('product.index');
        Route::get('product/create', [ProductController::class, 'create'])->name('vendor.product.create');
        Route::post('product/store', [ProductController::class, 'store'])->name('vendor.product.store');
          Route::get('product/edit/{id}', [ProductController::class, 'edit'])->name('vendor.product.edit');
    Route::put('product/update/{id}', [ProductController::class, 'update'])->name('vendor.product.update');
    Route::delete('product/delete/{id}', [ProductController::class, 'destroy'])->name('vendor.product.destroy');

    // Orders
     Route::get('orders', [OrderController::class, 'index'])->name('vendor.orders');

        // Logout
     Route::post('logout', [VendorController::class, 'logout'])->name('vendor.logout');

    // Orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders');
    Route::get('order/{id}', [OrderController::class, 'show'])->name('order.detail');
    Route::get('order/{id}/ship', [OrderController::class, 'ship'])->name('order.ship');
    Route::get('order/{id}/complete', [OrderController::class, 'complete'])->name('order.complete');
    Route::get('order/{id}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');
    Route::get('order-detail/{user}', [OrderController::class, 'vendorUserOrders'])->name('order.user');

    // AJAX: get subcategories for selected category
    Route::get('get-subcategories/{id}', function($id){
        return Subcategory::where('category_id', $id)->get();
    })->name('get.subcategories');

    // Vendor users
    Route::get('users', [VendorUserController::class, 'vendorIndex'])->name('users');
    
// Delete user
Route::delete('vendor/user/delete/{id}', [VendorUserController::class, 'deleteUser'])->name('vendor.user.delete');
    
    Route::get('profile', [VendorProfileController::class, 'profile'])->name('profile');
    Route::put('profile', [VendorProfileController::class, 'updateProfile'])->name('vendor.profile.update');
});

});
Route::prefix('vendor')->name('vendor.')->group(function () {

    Route::get('index', [VendorController::class, 'index'])->name('index');

    Route::get('orders', [VendorController::class, 'index'])->name('orders');

    // 🔴 THIS IS REQUIRED
    Route::get('order/{id}', [OrderController::class, 'detail'])
        ->name('order.detail');
});
// =====================
// ADMIN ROUTES
// =====================
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('index', [AdminController::class, 'index'])->name('index');

    // Categories
 Route::get('categories', [CategoryController::class, 'index'])->name('categories'); // View all categories
    Route::get('category/create', [CategoryController::class, 'create'])->name('add-category'); // Add category form
    Route::post('category/store', [CategoryController::class, 'store'])->name('category.store'); // Save category
    Route::get('category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit'); // Edit category
    Route::put('category/update/{id}', [CategoryController::class, 'update'])->name('category.update'); // Update category
    // Subcategories
    
    // Brands
    
    // Products
    Route::get('products', [ProductController::class, 'adminIndex'])->name('products');

    // Orders
    Route::get('orders', [OrderController::class, 'adminIndex'])->name('orders');
    Route::get('orders/{id}', [OrderController::class, 'detail'])->name('orders.detail');

    // Users
    Route::get('users', [UserController::class, 'adminIndex'])->name('users');
    Route::get('users/block/{id}', [UserController::class, 'blockUser'])->name('users.block');
    Route::get('users/unblock/{id}', [UserController::class, 'unblockUser'])->name('users.unblock');
});
Route::prefix('vendor')->middleware('auth')->name('vendor.')->group(function () {
    Route::get('users', [VendorUserController::class, 'vendorIndex'])->name('users');

    // Optional actions
    Route::get('user/view/{id}', [VendorUserController::class, 'viewUser'])->name('user.view');
    Route::get('user/edit/{id}', [VendorUserController::class, 'editUser'])->name('user.edit');
    Route::delete('user/delete/{id}', [VendorUserController::class, 'deleteUser'])->name('user.delete');
});


Route::prefix('admin')->name('admin.')->group(function () {
     Route::get('subcategory', [SubcategoryController::class, 'index'])->name('subcategories'); 
    // List
 Route::post('subcategory/store', [SubcategoryController::class, 'store'])->name('subcategory.store');
  // Add 
Route::get('subcategory/edit/{id}', [SubcategoryController::class, 'edit'])->name('subcategory.edit'); 
// Edit form 
Route::put('subcategory/update/{id}', [SubcategoryController::class, 'update'])->name('subcategory.update'); 
// Update 
Route::delete('subcategory/destroy/{id}', [SubcategoryController::class, 'destroy'])->name('subcategory.destroy'); 
});
// Admin brand routes
 Route::prefix('admin')->name('admin.')->group(function () {
 Route::get('brands', [BrandController::class, 'index'])->name('brands');
 Route::get('brand/create', [BrandController::class, 'create'])->name('brand.create');
  Route::post('brand/store', [BrandController::class, 'store'])->name('brand.store'); 
  Route::get('brand/{id}/edit', [BrandController::class, 'edit'])->name('brand.edit');
 Route::put('brand/{id}', [BrandController::class, 'update'])->name('brand.update'); 
 Route::delete('brand/{id}', [BrandController::class, 'destroy'])->name('brand.destroy'); 
});
Route::get('admin/users', [UserController::class, 'adminIndex'])->name('admin.users.index');
 Route::get('admin/users/block/{id}', [UserController::class, 'blockUser'])->name('admin.users.block');
 Route::get('admin/users/unblock/{id}', [UserController::class, 'unblockUser'])->name('admin.users.unblock');

 Route::get('admin/vendors', [UserController::class, 'adminVendors'])->name('admin.vendors.index');

 Route::get('admin/orders', [OrderController::class, 'adminIndex'])->name('admin.orders.index'); 
 Route::get('admin/orders/{id}', [OrderController::class, 'detail'])->name('admin.orders.detail');

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Orders list
    Route::get('orders', [OrderController::class, 'adminIndex'])->name('orders.index');

    // Admin Order detail
    Route::get('orders/{id}', [OrderController::class, 'detail'])->name('orders.detail');
});

Route::middleware('auth')->group(function () {
    // Add Product
    Route::get('vendor/add-product', [ProductController::class, 'create'])->name('vendor.product.create');
    Route::post('vendor/add-product', [ProductController::class, 'store'])->name('vendor.product.store');

    // AJAX: Get subcategories for selected category
    Route::get('/get-subcategories/{category_id}', [ProductController::class, 'getSubcategories']);
});
Route::middleware('auth')->group(function () {

    Route::get('user/order-history',
        [UserController::class, 'history']
    )->name('user.history');

    Route::get('user/order/{id}',
        [UserController::class, 'orderDetail']
    )->name('user.order.detail');

});

  Route::middleware('auth')->group(function () {
    Route::get('/user/settings', [UserController::class, 'settings'])->name('user.settings');
    Route::put('/user/settings', [UserController::class, 'updateSettings'])->name('user.settings.update');
    
});
Route::middleware('auth')->group(function () {

    Route::get('order-history', [UserController::class, 'history'])
        ->name('user.history');

    Route::get('order/{id}', [UserController::class, 'orderDetail'])
        ->name('user.order.detail');

});
Route::prefix('vendor')->group(function () {
    Route::get('login', [VendorController::class, 'login'])->name('vendor.login');
    Route::get('signup', [VendorController::class, 'signup'])->name('vendor.signup');
    Route::get('forget', [VendorController::class, 'forget'])->name('vendor.forget');
});
Route::prefix('admin')->name('admin.')->group(function () {

    // Admin dashboard
    Route::get('index', [AdminController::class, 'index'])->name('index');

    // List all orders
    Route::get('orders', [OrderController::class, 'adminIndex'])->name('orders.index');

    // View single order detail
    Route::get('orders/{id}', [OrderController::class, 'detail'])->name('orders.detail');

});

Route::prefix('admin')->name('admin.')->group(function () {
    // List all products
    Route::get('products', [ProductController::class, 'index'])->name('products.index');


    // Edit product
    Route::get('products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');


});
// =====================
// PROFILE
// =====================
Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
