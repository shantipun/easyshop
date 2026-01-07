<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;

class VendorProfileController extends Controller
{
    // Show the vendor profile page
    public function profile()
    {
        $vendor = Auth::guard('vendor')->user(); // Use vendor guard
        if (!$vendor) {
            return redirect()->route('vendor.login.form')->with('error', 'Please login as vendor.');
        }

        return view('vendor.profile', compact('vendor'));
    }

    // Update vendor profile
    public function updateProfile(Request $request)
    {
        $vendor = Auth::guard('vendor')->user();
        if (!$vendor) {
            return redirect()->route('vendor.login.form')->with('error', 'Please login as vendor.');
        }

        // Validate request
        $request->validate([
            'business_name'     => 'required|string|max:255',
            'username'          => 'required|string|max:255',
            'email'             => 'required|email|max:255|unique:vendors,email,' . $vendor->id,
            'phone'             => 'required|string|max:20',
            'business_type'     => 'required|string|max:255',
            'gst_no'            => 'nullable|string|max:255',
            'business_category' => 'required|string|max:255',
            'bank_account'      => 'required|string|max:255',
            'payment_method'    => 'required|string|max:255',
            'profile_image'     => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        // Update fields
        $vendor->business_name     = $request->business_name;
        $vendor->username          = $request->username;
        $vendor->email             = $request->email;
        $vendor->phone             = $request->phone;
        $vendor->business_type     = $request->business_type;
        $vendor->gst_no            = $request->gst_no;
        $vendor->business_category = $request->business_category;
        $vendor->bank_account      = $request->bank_account;
        $vendor->payment_method    = $request->payment_method;

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/vendor_images', $filename);
            $vendor->profile_image = $filename;
        }

        $vendor->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
