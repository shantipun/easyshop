<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // User registration page
    public function registers($slug)
    {
        return view('registers');
    }

    // User dashboard / index (normal user view)
   

    // User order history
    public function history()
{
    $orders = Order::with('orderItems')
        ->where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('user.order-historys', compact('orders'));
}
public function orderDetail($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->with(['orderItems.product'])
            ->firstOrFail();

        return view('user.order-detail', compact('order'));
    }

    // User settings
   public function settings()
{
    return view('user.settings');
}
 public function show()
    {
        $user = Auth::user(); // Logged-in user
        return view('user.settings', compact('user'));
    }

    // Update account settings
    public function updateProfile(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'address' => 'nullable|string|max:255',
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->address = $request->address;

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return back()->with('success', 'Profile updated successfully!');
}
    // ============================
    // Admin Users Functions
    // ============================

    // Admin: List all users
   // Admin: List only users with role = 'user'
public function adminIndex()
{
    $users = User::where('role', 'user')->get(); // role = user मात्र fetch
    return view('admin.users', compact('users'));
}

    // Admin: Block user
   public function blockUser($id)
{
    User::where('id', $id)->update(['status' => 0]);
    return back()->with('success', 'User blocked successfully.');
}

public function unblockUser($id)
{
    User::where('id', $id)->update(['status' => 1]);
    return back()->with('success', 'User unblocked successfully.');
}
   public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) { // <-- default web guard
    return redirect()->route('user.index');
}

    return back()->withErrors([
        'email' => 'These credentials do not match our records.',
    ]);
}
public function showLogin()
{
    return view('auth.login'); // make sure this Blade exists
}
public function logout(Request $request)
{
    Auth::logout(); // ✅ default web guard

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login.form'); // login page
}
    public function signup()
    {
        return view('auth.register');
    }

    public function forget()
    {
        return view('auth.forget');
    }
    public function showRegister()
    {
        return view('auth.register'); // your blade
    }

    // Handle register form submission
    public function register(Request $request)
    {
        // Validate all required fields
   $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'address' => 'nullable|string|max:255',
        'password' => 'required|string|min:6|confirmed',
    ]);

    // Create user
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'address' => $request->address,
        'password' => bcrypt($request->password),
    ]);


        // Redirect to vendor dashboard
         return redirect()->route('login.form')->with('success', 'Registration successful! Please login.');
}


     public function index()
{
    $user = Auth::user();

    // recent 5 orders of this user
    $orders = Order::where('user_id', $user->id)
                    ->latest()
                    ->take(5)
                    ->get();

    return view('user.index', compact('user', 'orders'));
}

    }

