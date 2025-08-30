<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\SalesHeader;
use App\Models\SalesDetail;
use App\Models\Product;

use App\Models\Merchant;

use App\Models\Customer;

use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

use App\Models\ReceiptConfiguration;

use App\Models\StockEntry;


use App\Models\StockActivity;


class SalesController extends Controller
{
    // Display the sales form
    public function index()
    {   
        $sales = SalesHeader::where('merchant_id', auth()->guard('merchant')->id())->get();

        
        $merchantId = auth()->guard('merchant')->id();
        $merchantName = Merchant::where('id', $merchantId)->value('name');

        $customers = Customer::where('merchant_id', $merchantId)->get();

        return view('merchants.sales.index', compact('sales', 'merchantName','customers'));  // Adjust view location as needed
        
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
            'cash_amount' => 'nullable|numeric|min:0',
            'card_amount' => 'nullable|numeric|min:0',
            'cheque_amount' => 'nullable|numeric|min:0',
        ]);

        $merchantId = auth()->guard('merchant')->id();  // This ensures the merchant guard is used
        $merchant = Merchant::findOrFail($merchantId);  // Fetch merchant based on ID


        // Save Sales Header
        $salesHeader = SalesHeader::create([
            'merchant_id' => $merchantId,
            'sales_id' => 'S' . rand(1000, 9999),  // Random sales ID for testing purpose
            'transaction_date_time' => now(),
            'customer_name' => $request->customer_name,
            'cash_amount' => $request->cash_amount,
            'card_amount' => $request->card_amount,
            'cheque_amount' => $request->cheque_amount,
            'grand_total' => $request->grand_total,  // Placeholder
            'total_amount' => $request->total_amount, // Placeholder
            'gst' => 0, // Placeholder
        ]);

        if (($request->cash_amount + $request->card_amount + $request->cheque_amount) < $request->grand_total) {
            // Rollback the transaction if the amounts don't match
            DB::rollBack();
        
            return back()->withInput()->withErrors(['error' => "Payment Amount is insufficent"]);
        }
        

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
            SalesDetail::create([
                'merchant_id' => $merchantId,
                'sales_id' => $salesHeader->sales_id,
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
                'transaction_date_time' => now(),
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

        session()->flash('success', 'Sale completed successfully!');
        

        // Fetch the sales details for the receipt
        $salesDetails = SalesDetail::where('sales_id', $salesHeader->sales_id)->get();

        // Generate the receipt as a PDF
        $receiptConfig = ReceiptConfiguration::where('merchant_id', $merchantId)->first();
        $fontSize = $receiptConfig ? $receiptConfig->font_size : '16'; // Default to '16' if not found
        $paperSize = $receiptConfig ? $receiptConfig->paper_size : 'A4';  // Default to 'A4' if not found
        $termsConditions = $receiptConfig ? $receiptConfig->terms_conditions : 'No terms and conditions available.'; // Default message if not found

        if ($paperSize == '80mm') {
            $template = 'sales.receipt-80mm';
            $pdf = PDF::loadView($template, compact('salesHeader', 'salesDetails', 'merchant', 'receiptConfig'))
              ->setOption('page-width', '80mm')
              ->setOption('page-height', '297mm')
              ->setOption('enable-local-file-access', true) // Allow local file access
              ->setOption('no-stop-slow-scripts', true); 
        } else {
            $pdf = PDF::loadView('sales.receipt', compact('salesHeader', 'salesDetails', 'merchant', 'receiptConfig'))
                      ->setPaper($paperSize)
                      ->setOption('enable-local-file-access', true) // Allow local file access
                       ->setOption('no-stop-slow-scripts', true);  // Allow slow scripts to load (important for complex pages)
        }

        return $pdf->download("receipt_{$salesHeader->sales_id}.pdf");

    } catch (\Exception $e) {
        // Rollback the transaction on any exception
        DB::rollBack();

        dd('Error:', $e->getMessage(), $request->all());

        // Log the exception or notify as needed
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


    // Any Edit for the receipt dont touch Generate receipt.....Change the above Store Method !!!!!!

    public function generateReceipt($salesId)
{
    // Fetch the sales data
    $salesHeader = SalesHeader::findOrFail($salesId);
    $salesDetail = SalesDetail::where('sales_id', $salesId)->get();

    // Fetch the merchant details
    $merchantId = auth()->guard('merchant')->id();
    $merchant = Merchant::findOrFail($merchantId);

    // Fetch the receipt configuration (font_size, paper_size, and terms_conditions) for the merchant
    $receiptConfig = ReceiptConfiguration::where('merchant_id', $merchantId)->first();
    $fontSize = $receiptConfig ? $receiptConfig->font_size : '16'; // Default to '16' if not found
    $paperSize = $receiptConfig ? $receiptConfig->paper_size : 'A4';  // Default to 'A4' if not found
    $termsConditions = $receiptConfig ? $receiptConfig->terms_conditions : 'No terms and conditions available.'; // Default message if not found

    // Pass the receiptConfig variable to the view
    $pdf = PDF::loadView('sales.receipt', compact('salesHeader', 'salesDetails', 'merchant', 'receiptConfig'));


    // Set paper size
    $pdf->setPaper($paperSize);

    // Download the PDF as a response
    return $pdf->download("receipt_{$salesId}.pdf");
}


}
