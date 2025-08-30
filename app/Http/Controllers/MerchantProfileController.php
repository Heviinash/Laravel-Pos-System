<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Merchant;

class MerchantProfileController extends Controller
{
    // Show the edit profile form
    public function edit()
    {
        return view('merchants.edit_profile');
    }

    // Handle profile update
    public function update(Request $request)
    {
        $merchant = Auth::guard('merchant')->user(); // Get the currently logged-in merchant

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:merchants,email,' . $merchant->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed', // Password validation
            'merchant_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Logo validation
        ]);

        // Update the merchant's profile
        $merchant->name = $request->name;
        $merchant->email = $request->email;
        $merchant->phone_number = $request->phone_number;
        $merchant->address = $request->address;

        if ($request->filled('password')) {
            $merchant->password = Hash::make($request->password);
        }

        if ($request->hasFile('merchant_logo')) {
            // Delete the old logo if it exists
            if ($merchant->merchant_logo && \Storage::disk('public')->exists($merchant->merchant_logo)) {
                \Storage::disk('public')->delete($merchant->merchant_logo);
            }
        
            // Store the new logo and save its path
            $path = $request->file('merchant_logo')->store('logos', 'public');
            $merchant->merchant_logo = $path;
        }
        

        $merchant->save(); // Save changes to the database

        return redirect()->route('merchant.dashboard')->with('success', 'Profile updated successfully');
    }
}
