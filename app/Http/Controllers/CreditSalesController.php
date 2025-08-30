<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\CreditSalesHeader;
use App\Models\CreditSalesDetail;

use App\Models\Product;

use App\Models\Merchant;


use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

use App\Models\ReceiptConfiguration;

use App\Models\StockEntry;


use App\Models\StockActivity;

use App\Models\Customer;

use App\Models\Bank;

class CreditSalesController extends Controller
{
    // Display the sales form
    public function index()
    {   
        $sales = CreditSalesHeader::where('merchant_id', auth()->guard('merchant')->id())->get();

        // Get the logged-in merchant's ID
        $merchantId = auth()->guard('merchant')->id();

        // Fetch customers where the term is 1
        $customers = Customer::where('merchant_id', $merchantId)
                            ->where('term', 1)  // Only fetch customers with term = 1
                            ->get();

        $banks = Bank::where('merchant_id', $merchantId)->get();

        $merchantName = Merchant::where('id', $merchantId)->value('name');

        return view('merchants.creditsales.index', compact('sales', 'customers','banks', 'merchantName')); 

    }



public function store(Request $request)
{
    // Start a database transaction
    DB::beginTransaction();

    try {
        if ($request->has('generate_receipt')) {
            // Logic for generating receipt
            return $this->generateReceipt($request);
        }

        // Validate the request data
        $validated = $request->validate([
            'products' => 'required|array|min:1', // Ensuring products is an array
            'products.*.product_code' => 'required|string', // Each product code is required
            'products.*.barcode' => 'required|string',
            'products.*.quantity' => 'required|integer|min:0', // Quantity for each product is required
            'customer_name' => 'nullable|string',
            'cash_amount' => 'nullable|numeric',
            'card_amount' => 'nullable|numeric|min:0',
            'cheque_amount' => 'nullable|numeric|min:0',
        ]);

        $merchantId = auth()->guard('merchant')->id();  // This ensures the merchant guard is used
        $merchant = Merchant::findOrFail($merchantId);  // Fetch merchant based on ID

        // Save Sales Header
        $creditsalesHeader = CreditSalesHeader::create([
            'merchant_id' => $merchantId,
            'credit_sales_id' => 'CR' . rand(1000, 9999),  // Random sales ID for testing purpose
            'credit_transaction_date_time' => now(),
            'customer_name' => $request->customer_name,
            'customer_code' => $request->customer_code,
            'cash_amount' => $request->cash_amount,
            'card_amount' => $request->card_amount,
            'cheque_amount' => $request->cheque_amount,
            'grand_total' => 0,  // Placeholder
            'outstanding_amount' => $request->outstanding_amount,
            'due_date_term' => $request->due_date_term,
            'total_amount' => $request->total_amount,
            'gst' => 0, 
        ]);

        // Loop through each product in the array and save the sales details
        foreach ($request->products as $product) {

            // Fetch product stock
            $productStock = StockEntry::where('merchant_id', $merchantId)
                ->where('barcode', $product['barcode'])
                ->first();

            if (!$productStock) {
                // Fetch product details from Product table based on barcode
                $productDetails = Product::where('merchant_id', $merchantId)
                    ->where('barcode', $product['barcode'])
                    ->first();

                // If product details are found, use the product name, otherwise default to a generic message
                $shortName = $productDetails ? $productDetails->short_name : 'Unknown Product';

                // Rollback the transaction if stock is not found
                DB::rollBack();

                return back()->withInput()->withErrors([
                    'error' => "Product {$shortName} with barcode {$product['barcode']} not found in stock entries."
                ]);
            }

            // Check stock availability
            if ($productStock->quantity < $product['quantity']) {
                // Rollback the transaction if stock is insufficient
                DB::rollBack();

                return back()->withInput()->withErrors(['error' => "Insufficient stock for product {$productStock->description}."]);
            }

            // Deduct stock quantity
            $productStock->quantity -= $product['quantity'];
            $productStock->save();

            // Create Sales Detail
            CreditSalesDetail::create([
                'merchant_id' => $merchantId,
                'credit_sales_id' => $creditsalesHeader->credit_sales_id,
                'product_code' => $product['product_code'],
                'barcode' => $product['barcode'],
                'product_name' => $product['product_name'],
                'product_quantity' => $product['quantity'],
                'product_uom' => 'pcs',
                'cost_price' => $product['cost_price'],
                'selling_price' => $product['selling_price'],
                'discount' => 0,
                'voucher' => 0,
                'total_price' => $product['quantity'] * $product['selling_price'],  // Total price
                'item_tax' => 10,
                'credit_transaction_date_time' => now(),
            ]);

            // Log Stock Activity
            StockActivity::create([
                'merchant_id' => $merchantId,
                'stock_entry_id' => $productStock->id,
                'action' => 'Product Sold',
                'quantity' => $product['quantity'], // Track the quantity sold
                'unit_cost' => $productStock->unit_cost ?? 0.00, // Track the unit cost of the sold product
            ]);
        }

        // Commit the transaction if everything is fine
        DB::commit();

        //return redirect()->route('merchants.creditsales.index')->with('success', 'Sale completed successfully!');


        session()->flash('success', 'Sale completed successfully!');

        $creditsalesDetails = CreditSalesDetail::where('credit_sales_id', $creditsalesHeader->credit_sales_id)->get();
        $receiptConfig = ReceiptConfiguration::where('merchant_id', $merchantId)->first();
        $fontSize = $receiptConfig ? $receiptConfig->font_size : '16'; // Default to '16' if not found
        $paperSize = $receiptConfig ? ($receiptConfig->paper_size == '80mm' ? 'A4' : $receiptConfig->paper_size) : 'A4';
        $termsConditions = $receiptConfig ? $receiptConfig->terms_conditions : 'No terms and conditions available.'; // Default message if not found
        $pdf = PDF::loadView('sales.creditsalesreceipt', compact('creditsalesHeader', 'creditsalesDetails', 'merchant', 'receiptConfig'))
                      ->setPaper($paperSize)
                      ->setOption('enable-local-file-access', true) // Allow local file access
                      ->setOption('no-stop-slow-scripts', true);

        return $pdf->download("receipt_{$creditsalesHeader->credit_sales_id}.pdf");

    } catch (\Exception $e) {
        
        DB::rollBack();

        // To check the error uncomment this line

       //dd('Error:', $e->getMessage(), $request->all());

        
        \Log::error('Error during sale transaction: ' . $e->getMessage());

        return back()->withErrors(['error' => 'An error occurred while processing the sale. Please try again later.']);
    }
}

    // Helps to fetch the Product Code

    public function getProductDetails(Request $request)
    {
        $merchantId = auth()->guard('merchant')->id();
        $product = Product::where('merchant_id', $merchantId)
                        ->where('barcode', $request->barcode)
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



}
