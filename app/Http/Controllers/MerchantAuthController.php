<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerchantAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.merchant-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Check if the email exists in the merchant database
        $merchant = \App\Models\Merchant::where('email', $request->email)->first();

        if (!$merchant) {
            return back()->withErrors([
                'email' => 'No account found with this email address.',
            ])->onlyInput('email');
        }

        // Verify the password
        if (!Auth::guard('merchant')->attempt($request->only('email', 'password'), $request->remember)) {
            return back()->withErrors([
                'password' => 'The password is incorrect.',
            ])->onlyInput('email');
        }

        // Successful login
        return redirect()->route('merchant.dashboard');
    }


    public function logout(Request $request)
    {
        Auth::guard('merchant')->logout();  // Logs out the merchant
        $request->session()->invalidate();  // Invalidates the session
        $request->session()->regenerateToken();  // Regenerates the CSRF token

        // Redirect to the merchant login page
        return redirect()->route('merchants.login');
    }
}

