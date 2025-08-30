<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubcategoryController extends Controller
{
    // Show all subcategories for the logged-in merchant
    public function index()
    {
        // Retrieve subcategories for the authenticated merchant and eager load the 'category' relationship
        $subcategories = Subcategory::with('category')
            ->where('merchant_id', auth()->id())
            ->get();

        return view('merchants.subcategories.index', compact('subcategories'));
    }

    // Show the form to create a new subcategory
    public function create()
    {
        $categories = Category::where('merchant_id', Auth::id())->get(); // Get categories for the logged-in merchant
        return view('merchants.subcategories.create', compact('categories'));
    }

    // Store a newly created subcategory
    public function store(Request $request)
    {
        // Validate the input data
        $request->validate([
            'category_id' => 'required|exists:categories,id',  // Ensure category exists
            'sub_code' => 'required|max:20|unique:subcategories,sub_code,NULL,id,merchant_id,' . Auth::id(),
            'sub_name' => 'required',
        ]);

        // Create the subcategory
        $subcategory = new Subcategory();
        $subcategory->category_id = $request->category_id;  // Save the category_id, not category_name
        $subcategory->sub_code = $request->sub_code;
        $subcategory->sub_name = $request->sub_name;
        $subcategory->merchant_id = auth()->user()->id; // Ensure it gets the merchant_id
        $subcategory->save();

        // Redirect or return a response
        return redirect()->route('subcategories.index')->with('success', 'Subcategory created successfully!');
    }

    // Show the form to edit an existing subcategory
    public function edit($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::where('merchant_id', Auth::id())->get(); // Get categories for the logged-in merchant
        return view('merchants.subcategories.edit', compact('subcategory', 'categories'));
    }

    // Update the subcategory
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'sub_code' => 'required|max:20|unique:subcategories,sub_code,' . $id . ',id,merchant_id,' . Auth::id(),
            'sub_name' => 'required|max:50',
            'category_id' => 'required|exists:categories,id',
        ]);

        $subcategory = Subcategory::findOrFail($id);
        $subcategory->update($validated);

        return redirect()->route('subcategories.index')->with('success', 'Subcategory updated successfully.');
    }

    // Delete a subcategory
    public function destroy($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();

        return redirect()->route('subcategories.index')->with('success', 'Subcategory deleted successfully.');
    }
}
