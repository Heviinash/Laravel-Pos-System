<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;



use App\Models\ReceiptConfiguration; // Include the ReceiptConfiguration model


class MerchantController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email:rfc,dns|unique:merchants,email', // Ensures valid email format
            'phone_number' => 'required|string|unique:merchants,phone_number|max:15', // Ensures unique phone number
            'password' => [
                'required',
                'string',
                'min:8',            // Minimum length 8
                'regex:/[a-z]/',     // At least one lowercase letter
                'regex:/[A-Z]/',     // At least one uppercase letter
                'regex:/[0-9]/',     // At least one number
                'regex:/[\W_]/',     // At least one special character
                'confirmed',         // Must match password_confirmation field
            ],
        ]);

        Merchant::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'address' => $request->address,
        ]);

        return redirect()->route('merchants.login')->with('success', 'Registration successful. Please log in.');
    }




    public function showReceiptConfigForm()
    {
        // The rest of the code will only execute if the user is logged in
        $merchant_id = Auth::id();

        

        $config = ReceiptConfiguration::where('merchant_id', $merchant_id)->first();

        return view('merchants.receipt-config', compact('config'));
    }


    public function storeReceiptConfig(Request $request)
    {   
        
        // Get the authenticated merchant's ID
        $merchant_id = Auth::id();

        // Validate the request data
        $request->validate([
            'paper_size' => 'required|in:A4,A5,80mm',
            'font_size' => 'required|integer|min:8|max:20',
            'terms_conditions' => 'nullable|string|max:1000',
        ]);

        // Create the receipt configuration for the merchant
        ReceiptConfiguration::create([
            'merchant_id' => $merchant_id,
            'paper_size' => $request->paper_size,
            'font_size' => $request->font_size,
            'terms_conditions' => $request->terms_conditions,
        ]);

        // Redirect with success message
        return redirect()->route('merchants.receipt-config')->with('success', 'Receipt configuration created successfully.');
    }

    public function updateReceiptConfig(Request $request)
    {
        // Get the authenticated merchant's ID
        $merchant_id = Auth::id();

        // Validate the request data
        $request->validate([
            'paper_size' => 'required|in:A4,A5,80mm',
            'font_size' => 'required|integer|min:8|max:20',
            'terms_conditions' => 'nullable|string|max:1000',
        ]);

        // Fetch the existing receipt configuration for the merchant
        $config = ReceiptConfiguration::where('merchant_id', $merchant_id)->first();

        // If a configuration exists, update it
        if ($config) {
            $config->update([
                'paper_size' => $request->paper_size,
                'font_size' => $request->font_size,
                'terms_conditions' => $request->terms_conditions,
            ]);

            $message = 'Receipt configuration updated successfully.';
        } else {
            // If no configuration exists, you could optionally create a new one
            $config = ReceiptConfiguration::create([
                'merchant_id' => $merchant_id,
                'paper_size' => $request->paper_size,
                'font_size' => $request->font_size,
                'terms_conditions' => $request->terms_conditions,
            ]);

            $message = 'Receipt configuration created successfully.';
        }

        // Redirect with success message
        return redirect()->route('merchants.receipt-config')->with('success', $message);
    }


}
