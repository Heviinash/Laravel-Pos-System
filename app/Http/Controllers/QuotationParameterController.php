<?php

namespace App\Http\Controllers;

use App\Models\QuotationParameter;
use Illuminate\Http\Request;

class QuotationParameterController extends Controller
{
    // Show the Quotation Parameters form
    public function index()
    {
        $merchantId = auth()->id();
        $parameter = QuotationParameter::where('merchant_id', $merchantId)->first();

        return view('merchants.quoteparameters.index', compact('parameter'));
    }

    // Save or Update the Quotation Parameters
    public function save(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'header_text' => 'required|string',
            'footer_text' => 'required|string',
            'validity_days' => 'required|integer|min:1',
        ]);

        $merchantId = auth()->id();

        // Update or create the record
        QuotationParameter::updateOrCreate(
            ['merchant_id' => $merchantId],
            $request->only(['title', 'header_text', 'footer_text', 'validity_days'])
        );

        return redirect()->route('merchants.quoteparameters.index')->with('success', 'Quotation Parameters saved successfully!');
    }
}
