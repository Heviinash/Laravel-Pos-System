<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('merchant_id', Auth::id())->get();

        return view('merchants.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('merchants.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_code' => 'required|max:20|unique:categories,category_code,NULL,NULL,merchant_id,' . Auth::id(),  // Add merchant_id condition',
            'category_name' => 'required|max:50',
        ]);

        $data = $validated;
        $data['merchant_id'] = Auth::id(); // Get logged-in merchant's ID

        Category::create($data);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('merchants.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'category_code' => 'required|max:20|unique:categories,category_code,' . $category->id . ',id,merchant_id,' . Auth::id(),
            'category_name' => 'required|max:50',
        ]);

        $category->update([
            'category_code' => $request->category_code,
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}

