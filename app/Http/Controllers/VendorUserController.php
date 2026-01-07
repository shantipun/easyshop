<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VendorUserController extends Controller
{
    // Display all users
    public function index()
    {
        $users = User::all(); // Fetch all users
        return view('vendor.users', compact('users')); // Use your existing blade
    }
       // Add this method to show users
 public function vendorIndex()
{
    // Fetch only users with role = 'user'
    $users = User::where('role', 'user')->get();
    return view('vendor.users', compact('users'));
}
  public function viewUser($id)
    {
        $user = User::findOrFail($id);
        return view('vendor.user-detail', compact('user'));
    }

    // Delete user
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('vendor.users')->with('success', 'User deleted successfully!');
    }
}
