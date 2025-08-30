<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\Brand;

use App\Models\Merchant;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;


class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::where('merchant_id', Auth::id())->get();
        return view('merchants.brand.index', compact('brands'));
    }


    public function create()
    {
        $merchants = Merchant::all(); // Get all merchants
        return view('merchants.brand.create', compact('merchants')); // Pass merchants to the create view
    }

    public function store(Request $request)
    {
        // Validate the input data
        $request->validate([
            'brand_code' => 'required|max:20|unique:brands,brand_code,NULL,id,merchant_id,' . Auth::id(), // Ensure brand_code is unique for the current merchant
            'brand_name' => 'required|max:100',
        ]);

        // Create a new Brand and assign the logged-in merchant's ID
        $brand = new Brand();
        $brand->brand_code = $request->brand_code;
        $brand->brand_name = $request->brand_name;
        $brand->merchant_id = Auth::id();  // Automatically get the logged-in merchant's ID
        $brand->save();

        return redirect()->route('brands.index')->with('success', 'Brand created successfully!');
    }



    public function edit($id)
    {
        $brand = Brand::findOrFail($id); // Find brand by id
        $merchants = Merchant::all(); // Get all merchants
        return view('merchants.brand.edit', compact('brand', 'merchants')); // Pass brand and merchants to the view
    }

    public function update(Request $request, $id)
    {
        // Validate the input data
        $request->validate([
            'brand_code' => 'required|max:10|unique:brands,brand_code,' . $id . ',id,merchant_id,' . Auth::id(), // Ensure uniqueness, excluding the current brand
            'brand_name' => 'required|max:100',
        ]);

        // Find the brand and update it
        $brand = Brand::findOrFail($id);
        $brand->brand_code = $request->brand_code;
        $brand->brand_name = $request->brand_name;
        $brand->merchant_id = Auth::id();  // Ensure the merchant ID is always correct
        $brand->save();

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully!');
    }


    public function destroy($id)
    {
        $brand = Brand::findOrFail($id); // Find brand by id
        $brand->delete(); // Delete the brand
        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully!');
    }
}

