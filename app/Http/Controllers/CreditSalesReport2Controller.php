<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use Barryvdh\Snappy\Facades\SnappyPdf; // Add this at the top


class CreditSalesReport2Controller extends Controller
{
    public function index()
    {
        // Fetch categories for the dropdown
        $categories = DB::table('categories')->select('id', 'category_name')->get();

        return view('merchants.creditsalesreport2.index', compact('categories'));
    }

    public function filter(Request $request)
    {
        $merchantId = auth()->id(); // Get the merchant ID from session
        $filterType = $request->input('filter_type'); // Either 'product_code_barcode' or 'category_subcategory'
    
        // Default empty collection for results
        $results = collect();
    
        // Fetch categories for the dropdown
        $categories = DB::table('categories')->select('id', 'category_name')->get();
    
        if ($filterType === 'product_code_barcode') {
            $productCode = $request->input('product_code');
            $barcode = $request->input('barcode');
    
            // Validate input
            $request->validate([
                'product_code' => 'nullable|string',
                'barcode' => 'nullable|string',
            ]);
    
            // Fetch based on product_code or barcode
            $query = DB::table('credit_sales_details')
                ->where('merchant_id', $merchantId);
    
            if ($productCode) {
                $query->where('product_code', $productCode);
            }
    
            if ($barcode) {
                $query->where('barcode', $barcode);
            }
    
            $results = $query->get();
        } elseif ($filterType === 'category_subcategory') {
            $categoryId = $request->input('category_id');
            $subcategoryId = $request->input('subcategory_id');
    
            // Update validation to make category_id optional
            $request->validate([
                'category_id' => 'nullable|integer|exists:categories,id',
                'subcategory_id' => 'nullable|integer|exists:subcategories,id',
            ]);
    
            // Fetch based on category and subcategory (optional filters)
            $results = DB::table('credit_sales_details')
                ->join('products', 'credit_sales_details.product_code', '=', 'products.product_code')
                ->where('credit_sales_details.merchant_id', $merchantId)
                ->when($categoryId, function ($query, $categoryId) {
                    return $query->where('products.category_id', $categoryId);
                })
                ->when($subcategoryId, function ($query, $subcategoryId) {
                    return $query->where('products.subcategory_id', $subcategoryId);
                })
                ->select(
                    'credit_sales_details.*',
                    'products.category_id',
                    'products.subcategory_id'
                )
                ->get();
        }
    
        // Pass both results and categories back to the view
        return view('merchants.creditsalesreport2.index', compact('categories', 'results'));
    }
    
    



    public function generatePdf(Request $request)
{
    $merchantId = auth()->id(); // Get merchant ID
    $filterType = $request->input('filter_type'); // Check the filter type
    $results = collect(); // Default empty collection

    // Apply the same filtering logic as in the `filter` method
    if ($filterType === 'product_code_barcode') {
        $productCode = $request->input('product_code');
        $barcode = $request->input('barcode');

        // Fetch based on product code or barcode
        $query = DB::table('credit_sales_details')
            ->where('merchant_id', $merchantId);

        if ($productCode) {
            $query->where('product_code', $productCode);
        }

        if ($barcode) {
            $query->where('barcode', $barcode);
        }

        $results = $query->get();
    } elseif ($filterType === 'category_subcategory') {
        $categoryId = $request->input('category_id');
        $subcategoryId = $request->input('subcategory_id');

        // Fetch based on category and subcategory
        $results = DB::table('credit_sales_details')
            ->join('products', 'credit_sales_details.product_code', '=', 'products.product_code')
            ->where('credit_sales_details.merchant_id', $merchantId)
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('products.category_id', $categoryId);
            })
            ->when($subcategoryId, function ($query, $subcategoryId) {
                return $query->where('products.subcategory_id', $subcategoryId);
            })
            ->select(
                'credit_sales_details.*',
                'products.category_id',
                'products.subcategory_id'
            )
            ->get();
    }

    // Load the PDF view with the filtered results
    $pdf = SnappyPdf::loadView('merchants.creditsalesreport2.pdf', compact('results'));

    // Return the PDF for download
    return $pdf->download('CreditSalesReport.pdf');
}





}
