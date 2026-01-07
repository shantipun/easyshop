<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductdetailController extends Controller
{
    public function detail($slug)
{
    return view('product-detail');

}

public function index()
    {
        // Fetch all users except the vendor (optional)
        $users = User::where('role', 'customer')->get();

      
        return view('vendor.users', compact('users'));
    }
    
}
