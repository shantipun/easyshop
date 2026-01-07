<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{


public function addcategory()
{
    return view('admin.add-category'); // Laravel convention: dots
}
public function viewcategory()
{
    return view('admin.view-category'); // Laravel convention: dots
}
public function editcategory()
{
    return view('admin.edit-category'); // Laravel convention: dots
}
public function subcategory()
{
    return view('admin.subcategory'); // Laravel convention: dots
}
public function editsubcategory()
{
    return view('admin.edit-subcategory'); // Laravel convention: dots
}
public function addbrand()
{
    return view('admin.add-brand'); // Laravel convention: dots
}
public function brands()
{
    return view('admin.brands'); // Laravel convention: dots
}
public function editbrand()
{
    return view('admin.edit-brand'); // Laravel convention: dots
}
public function users()
{
    $users = User::latest()->get();   // 👈 creates $users
    return view('admin.users', compact('users')); // 👈 sends $users
}
public function vendors()
{
    return view('admin.vendors');
}
public function orders()
{
    return view('admin.orders'); // Laravel convention: dots
}
public function orderdetail()
{
    return view('admin.order-detail');
}
public function products()
{
    return view('admin.products'); // Laravel convention: dots
}

public function profile()
{
    return view('admin.profile');
}
public function index()
{
    $totalOrders = Order::count();
    $totalSale = Order::sum('total_amount'); // using total_amount column
    $pendingOrders = Order::where('status', 'processing')->count();
    $recentOrders = Order::latest()->take(5)->get();

    return view('admin.index', compact('totalOrders', 'totalSale', 'pendingOrders', 'recentOrders'));
}


}
