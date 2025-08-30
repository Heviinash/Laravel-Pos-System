<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        // Get the logged-in merchant's ID
        $merchantId = auth()->id();

        // Fetch categories, subcategories, and brands for the logged-in merchant
        $categories = Category::where('merchant_id', $merchantId)->get();
        $subcategories = Subcategory::where('merchant_id', $merchantId)->get();
        $brands = Brand::where('merchant_id', $merchantId)->get();



        // Start query for fetching products
        $query = Product::where('merchant_id', $merchantId);

        // Apply filtering if parameters are provided
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('subcategory')) {
            $query->where('subcategory_id', $request->subcategory);
        }

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        // Fetch filtered products
        $products = $query->get();

        // Return the view with filtered products and filter options
        return view('merchants.products.index', compact('products', 'categories', 'subcategories', 'brands'));
    }



    public function create()
    {
        // Get the categories, subcategories, and brands for the form
        $categories = Category::where('merchant_id', auth()->id())->get();
        $subcategories = Subcategory::where('merchant_id', auth()->id())->get();
        $brands = Brand::where('merchant_id', auth()->id())->get();

        return view('merchants.products.create', compact('categories', 'subcategories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'brand_id' => 'required|exists:brands,id',
            'short_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
            'markup' => 'nullable|numeric',
            'cost_code' => 'nullable|string',
            'cost_price' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'barcode' => 'nullable|string',
        ]);

        // Check if the product code already exists for the merchant
        $existingProduct = Product::where('merchant_id', auth()->id())
        ->where('product_code', $request->product_code)
        ->first();

        if ($existingProduct) {
        return redirect()->back()->withErrors(['product_code' => 'Product code already exists for this merchant.']);
        }

        // Create the product
        Product::create([
            'merchant_id' => auth()->id(),
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'brand_id' => $request->brand_id,
            'product_code' => $this->generateProductCode($request->category_id, $request->subcategory_id, $request->brand_id),
            'short_name' => $request->short_name,
            'description' => $request->description,
            'status' => $request->status,
            'markup' => $request->markup,
            'cost_code' => $request->cost_code,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'uom' => $request->uom,
            'barcode' => $request->barcode,
            'expiration_date' => $request->expiration_date,
            'GST' => $request->GST, // New field
            'Max_Level_Qty' => $request->Max_Level_Qty,
            'Min_Level_Qty' => $request->Min_Level_Qty,
            'Reorder_Level_Qty' => $request->Reorder_Level_Qty,

            'Old_Product_Code' => $request->Old_Product_Code,
            'Min_Selling_Price' => $request->Min_Selling_Price,
            'Min_Selling_Price_Code' => $request->Min_Selling_Price_Code,

            'Normal_Selling_Price' => $request->Normal_Selling_Price,
            'Normal_Selling_Price_Code' => $request->Normal_Selling_Price_Code,
            'Discount_Code' => $request->Discount_Code,

            'Warranty' => $request->Warranty,
            'Accessories' => $request->Accessories,
            'Dormant' => $request->Dormant,

            'MarketPrice' => $request->MarketPrice,
            'Bal_Qty_Check' => $request->Bal_Qty_Check,
            'Batch_Managed' => $request->Batch_Managed,

            'Serialized' => $request->Serialized,
            'Menu_Item' => $request->Menu_Item,
            'Nett_Item' => $request->Nett_Item,

            'Non_Stock_Item' => $request->Non_Stock_Item,
            'Project_Price' => $request->Project_Price,
            'Project_Commision' => $request->Project_Commision,

            'Distributor_Price' => $request->Distributor_Price,
            'Distributor_Commision' => $request->Distributor_Commision,



        ]);

        return redirect()->route('merchants.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('merchant_id', auth()->id())->get();
        $subcategories = Subcategory::where('merchant_id', auth()->id())->get();
        $brands = Brand::where('merchant_id', auth()->id())->get();

        return view('merchants.products.edit', compact('product', 'categories', 'subcategories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'brand_id' => 'required|exists:brands,id',
            'short_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
            'markup' => 'nullable|numeric',
            'cost_code' => 'nullable|string',
            'cost_price' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'uom' => 'required|string',
            'barcode' => 'nullable|string',
            'expiration_date' => 'nullable|string',
            'GST' => 'nullable|string',

            'Max_Level_Qty' => 'nullable|numeric',
            'Min_Level_Qty' => 'nullable|numeric',
            'Reorder_Level_Qty' => 'nullable|numeric',

            'Old_Product_Code' => 'nullable|string',
            'Min_Selling_Price' => 'nullable|string',
            'Min_Selling_Price_Code' => 'nullable|string',

            'Normal_Selling_Price' => 'nullable|string',
            'Normal_Selling_Price_Code' => 'nullable|string',
            'Discount_Code' => 'nullable|string',

            'Warranty' => 'nullable|string',
            'Accessories' => 'nullable|string',
            'Dormant' => 'nullable|string',

            'MarketPrice' => 'nullable|string',
            'Bal_Qty_Check' => 'nullable|string',
            'Batch_Managed' => 'nullable|string',

            'Serialized' => 'nullable|string',
            'Menu_Item' => 'nullable|string',
            'Nett_Item' => 'nullable|string',

            'Non_Stock_Item' => 'nullable|string',
            'Project_Price' => 'nullable|string',
            'Project_Commision' => 'nullable|string',

            'Distributor_Price' => 'nullable|string',
            'Distributor_Commision' => 'nullable|string',


        ]);

        // Update the product
        $product->update([
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'brand_id' => $request->brand_id,
            'product_code' => $this->generateProductCode($request->category_id, $request->subcategory_id, $request->brand_id),
            'short_name' => $request->short_name,
            'description' => $request->description,
            'status' => $request->status,
            'markup' => $request->markup,
            'cost_code' => $request->cost_code,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'uom' => $request->uom,
            'barcode' => $request->barcode,
            'expiration_date' => $request->expiration_date,
            'GST'  => $request->GST,

            'Max_Level_Qty' => $request->Max_Level_Qty,
            'Min_Level_Qty' => $request->Min_Level_Qty,
            'Reorder_Level_Qty' => $request->Reorder_Level_Qty,

            'Old_Product_Code' => $request->Old_Product_Code,
            'Min_Selling_Price' => $request->Min_Selling_Price,
            'Min_Selling_Price_Code' => $request->Min_Selling_Price_Code,

            'Normal_Selling_Price' => $request->Normal_Selling_Price,
            'Normal_Selling_Price_Code' => $request->Normal_Selling_Price_Code,
            'Discount_Code' => $request->Discount_Code,

            'Warranty' => $request->Warranty,
            'Accessories' => $request->Accessories,
            'Dormant' => $request->Dormant,

            'MarketPrice' => $request->MarketPrice,
            'Bal_Qty_Check' => $request->Bal_Qty_Check,
            'Batch_Managed' => $request->Batch_Managed,

            'Serialized' => $request->Serialized,
            'Menu_Item' => $request->Menu_Item,
            'Nett_Item' => $request->Nett_Item,

            'Non_Stock_Item' => $request->Non_Stock_Item,
            'Project_Price' => $request->Project_Price,
            'Project_Commision' => $request->Project_Commision,

            'Distributor_Price' => $request->Distributor_Price,
            'Distributor_Commision' => $request->Distributor_Commision,
            
        ]);

        return redirect()->route('merchants.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('merchants.products.index')->with('success', 'Product deleted successfully.');
    }

    private function generateProductCode($categoryId, $subcategoryId, $brandId)
    {
        $category = Category::find($categoryId);
        $subcategory = Subcategory::find($subcategoryId);
        $brand = Brand::find($brandId);

        return $category->category_code . $subcategory->sub_code . $brand->brand_code;
    }
}
