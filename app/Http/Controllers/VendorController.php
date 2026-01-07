<?php

namespace App\Http\Controllers;
use App\Models\Vendor;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class VendorController extends Controller
{


public function addproduct()
{
    return view('vendor.add-product'); // Laravel convention: dots
}
public function viewproduct()
{
    return view('vendor.view-product'); // Laravel convention: dots
}
public function orders()
{
    return view('vendor.orders'); // Laravel convention: dots
}
public function orderdetail()
{
    return view('vendor.order-detail');
}
public function users()
{
    return view('vendor.users');
}
public function profile()
{
    return view('vendor.profile');

}
    public function signup()
    {
        return view('vendor.auth.register');
    }

    public function forget()
    {
        return view('vendor.auth.forget');
    }
    public function showRegister()
    {
        return view('vendor.auth.register'); // your blade
    }

    // Handle register form submission
    public function register(Request $request)
    {
        // Validate all required fields
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            
            'business_name' => 'required|string',
            'business_type' => 'required|string',
            'business_category' => 'required|string',
            
            'password' => 'required|string|confirmed|min:6',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        // Store profile image if uploaded
        $imagePath = $request->file('image') ? $request->file('image')->store('vendors', 'public') : null;

        // Create vendor
    $vendor = Vendor::create([
    'fullname' => $request->fullname,
    'email' => $request->email,
    'phone' => $request->phone,
    'address' => $request->address,
    'business_name' => $request->business_name,
    'business_type' => $request->business_type,
    'business_category' => $request->business_category,
    'image' => $request->image ? $request->file('image')->store('vendors', 'public') : null,
    'gst_number' => $request->gst_number ?? '', // default to empty string
    'password' => Hash::make($request->password),
    'status' => 'unverified',
]);


        // Auto-login
        Auth::guard('vendor')->login($vendor);

        // Redirect to vendor dashboard
        return redirect()->route('vendor.index');
    }
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::guard('vendor')->attempt($credentials)) {
        // Login success
        return redirect()->route('vendor.index');
    }

    return back()->withErrors([
        'email' => 'These credentials do not match our records.',
    ]);
}
public function showLogin()
{
    return view('vendor.auth.login'); // make sure this Blade exists
}
public function logout()
{
    Auth::guard('vendor')->logout();
    return redirect()->route('vendor.login.form');
}
public function index()
{
    $vendorId = auth()->id(); // or however you identify the vendor

    $totalOrders = Order::where('vendor_id', $vendorId)->count();
    $totalSale = Order::where('vendor_id', $vendorId)->sum('total_amount');
    $pendingOrders = Order::where('vendor_id', $vendorId)->where('status', 'processing')->count();
    $recentOrders = Order::where('vendor_id', $vendorId)->latest()->take(5)->get();

    return view('vendor.index', compact('totalOrders', 'totalSale', 'pendingOrders', 'recentOrders'));
}


    public function detail($id)
    {
        $order = Order::findOrFail($id);
        return view('vendor.order-detail', compact('order'));
    }

    
}