<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StockEntry;
use App\Models\StockActivity;

use Auth;


class StockEntryController extends Controller
{
    // Display the stock entry form
    public function index()
    {
        // Fetch suppliers based on the logged-in merchant
        $suppliers = Supplier::where('merchant_id', auth()->id())->get();
        
        return view('merchants.stock.entry', compact('suppliers'));
    }

    // Handle form submission and store stock entry
    public function store(Request $request)
    {
        // Get the logged-in merchant's ID
        $merchantId = auth()->id();

        // Validate the request
        $validated = $request->validate([
            'delivery_order_number' => 'nullable|string',
            'invoice_number' => 'nullable|string',
            'purchase_order_number' => 'nullable|string',
            'remarks' => 'nullable|string',
            'supplier_id' => 'required|exists:suppliers,id',
            'barcode' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        // Fetch the supplier based on the logged-in merchant_id
        $supplier = Supplier::where('merchant_id', $merchantId)->find($request->supplier_id);
        
        if (!$supplier) {
            return back()->withErrors('Invalid supplier for this merchant.');
        }

        // Fetch product details based on the barcode and ensure it belongs to the logged-in merchant
        $product = Product::where('barcode', $request->barcode)
                        ->where('merchant_id', $merchantId)
                        ->first();

        if (!$product) {
            return back()->withErrors(['barcode' => 'Product not found for the provided barcode.']);
        }

        // Calculate item subtotal
        $itemSubTotal = $request->quantity * $request->unit_cost;



        // Check if the product already exists in the stock entries for this merchant
        $existingEntry = StockEntry::where('merchant_id', auth()->id())
        ->where('barcode', $request->barcode)
        ->first();


        if ($existingEntry) 
        {
            // Update the existing entry
            // Only thing that are affected is 
            $existingEntry->quantity += $request->quantity;
            $existingEntry->unit_cost = $request->unit_cost; // Update the unit cost as well
            $existingEntry->item_sub_total = $existingEntry->quantity * $existingEntry->unit_cost;
            $existingEntry->save();


            StockActivity::create([
                'merchant_id' => auth()->id(),
                'stock_entry_id' => $existingEntry->id,
                'action' => 'Product Updated', 
                'quantity' => $request->quantity,
                'unit_cost' => $request->unit_cost
            ]);


            
    
            return redirect()->route('stock.view')->with('success', 'Stock entry updated successfully!');
        }

        else 
        {
            // Save the stock entry data
            $stockEntry = new StockEntry();
            $stockEntry->merchant_id = $merchantId;  // Save the logged-in merchant's ID
            $stockEntry->delivery_order_number = $request->delivery_order_number;
            $stockEntry->invoice_number = $request->invoice_number;
            $stockEntry->purchase_order_number = $request->purchase_order_number;
            $stockEntry->remarks = $request->remarks;
            $stockEntry->supplier_id = $request->supplier_id;
            $stockEntry->barcode = $request->barcode;
            $stockEntry->description = $product->short_name;
            $stockEntry->quantity = $request->quantity;
            $stockEntry->unit_cost = $request->unit_cost;
            $stockEntry->item_sub_total = $itemSubTotal;
            $stockEntry->save();


            StockActivity::create([
                'merchant_id' => auth()->id(),
                'stock_entry_id' => $stockEntry->id,
                'action' => 'Product Added', // Action type (added because a new product is added)
                'quantity' => $request->quantity,
                'unit_cost' => $request->unit_cost
            ]);


            return redirect()->route('stock.view')->with('success', 'Stock entry added successfully!');
        }
        
    }




    public function fetchProduct($barcode)
    {
        $merchantId = auth()->id(); // Get the logged-in merchant's ID
        $product = Product::where('barcode', $barcode)
                        ->where('merchant_id', $merchantId) // Ensure it belongs to the logged-in merchant
                        ->first();

        if ($product) {
            return response()->json([
                'success' => true,
                'data' => $product
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ]);
    }



    public function viewStock()
    {
        // Get the logged-in merchant's ID
        $merchantId = auth()->id();

        // Fetch all stock entries for the logged-in merchant
        $stockEntries = StockEntry::where('merchant_id', $merchantId)->get();

        // Pass the stock entries to the view
        return view('merchants.stock.view', compact('stockEntries'));
    }

    public function remove($id)
    {
        // Find the stock entry by ID
        $stockEntry = StockEntry::find($id);

        // If the stock entry exists, delete it
        if ($stockEntry) {
            $stockEntry->delete();
            return redirect()->route('stock.view')->with('success', 'Stock entry removed successfully!');
        }

        // If not found, return an error message
        return redirect()->route('stock.view')->with('error', 'Stock entry not found.');
    }


    public function edit($id)
    {
        $stock = StockEntry::findOrFail($id);

        return view('merchants.stock.edit', compact('stock'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        $stock = StockEntry::findOrFail($id);

        // Update stock entry
        $stock->quantity = $request->quantity;
        $stock->unit_cost = $request->unit_cost;
        $stock->description = $request->description;
        $stock->item_sub_total = $request->quantity * $request->unit_cost;
        $stock->remarks = $request->remarks;
        $stock->save();


        StockActivity::create([
            'merchant_id' => auth()->id(),
            'stock_entry_id' => $stock->id,
            'action' => ' Product Edited', // Action type (added because a new product is added)
            'quantity' => $request->quantity,
            'unit_cost' => $request->unit_cost
        ]);



        return redirect()->route('stock.view')->with('success', 'Stock entry updated successfully!');
    }


    public function showStockActivities()
    {
        // Get the logged-in merchant's activities
        $activities = StockActivity::where('merchant_id', auth()->id())
            ->with('stockEntry') // You can load the related stock entry if needed
            ->get();

        return view('stock.activities', compact('activities'));
    }






}
