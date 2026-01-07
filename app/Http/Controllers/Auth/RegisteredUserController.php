<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
   public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users'],
        'role' => ['required', 'in:user,vendor'],
        'password' => ['required', 'confirmed', Password::defaults()],
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
       
        'password' => Hash::make($request->password),
    ]);

    // ❌ auto login हटायो
    // Auth::login($user);

    // ✅ register पछि login page
    return redirect()->route('login')
    ->with('success', 'Register successful. Please login.');

}

}
