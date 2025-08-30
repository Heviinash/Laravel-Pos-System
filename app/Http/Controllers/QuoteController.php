<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

use App\Models\QuoteHeader;

use App\Models\QuoteDetail;

use App\Models\Product;

use App\Models\Merchant;

use App\Models\Customer;

use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

use App\Models\ReceiptConfiguration;

use App\Models\StockEntry;


use App\Models\StockActivity;


class QuoteController extends Controller
{

    // Display the sales form
    public function index()
    {   
        $quote = QuoteHeader::where('merchant_id', auth()->guard('merchant')->id())->get();

        $merchantId = auth()->guard('merchant')->id();
        $merchantName = Merchant::where('id', $merchantId)->value('name');

        $customers = Customer::where('merchant_id', $merchantId)->get();

        return view('merchants.quote.index', compact('quote', 'merchantName','customers'));  
        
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
                'quote_cust_name' => 'nullable|string',
                'quote_total_amount' => 'nullable|numeric|min:0',
                'quote_grand_total' => 'nullable|numeric|min:0',
            ]);
    
            $merchantId = auth()->guard('merchant')->id();  // This ensures the merchant guard is used
            $merchant = Merchant::findOrFail($merchantId);  // Fetch merchant based on ID
    
    
            // Save Sales Header
            $quoteHeader = QuoteHeader::create([
                'merchant_id' => $merchantId,
                'quote_id' => 'QUO-' . rand(1000, 9999),  // Random sales ID for testing purpose
                'quote_date' => now(),
                'quote_version' => $request->quote_version,
                'quote_cust_name' => $request->quote_cust_name,
                'quote_cust_code' => $request->quote_cust_code,
                'quote_cust_address' => $request->quote_cust_address,
                'quote_grand_total' => $request->quote_grand_total,  // Placeholder
                'quote_total_amount' => $request->quote_total_amount, // Placeholder
                'quote_total_gst' => 0, // Placeholder
                'quote_total_amount_disp' => $request->quote_total_amount_disp,
                'quote_valid_days' => $request->quote_valid_days,
                'quote_title' => $request->quote_title,
                'quote_header_text' => $request->quote_header_text,
                'quote_footer_text' => $request->quote_footer_text,
                'quote_status' => $request->quote_status,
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
    
                // Create Sales Detail
                QuoteDetail::create([
                    'merchant_id' => $merchantId,
                    'quote_id' => $quoteHeader->quote_id,
                    'product_code' => $product['product_code'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'product_quantity' => $product['quantity'],
                    'uom' => $product['uom'] ?? 'pcs',
                    'cost_price' => $product['cost_price'],
                    'selling_price' => $product['selling_price'],
                    'discount' => 0,
                    'voucher' => 0,
                    'total_price' => $product['quantity'] * $product['selling_price'],  // Total price
                    'item_tax' => 10,
                    'quote_subdetail_disp' => $request->input('quote_subdetail_disp', null), // Defaults to null
                    'quote_tendered' => $request->input('quote_tendered', 0.00),  
                ]);

            }
    
            // Commit the transaction if everything is fine
            DB::commit();
    
            session()->flash('success', 'Quotation Completed Succesfully!');
            
    
            // Fetch the sales details for the receipt
            $quoteDetails = QuoteDetail::where('quote_id', $quoteHeader->quote_id)->get();

            // Always use A4 paper size with predefined defaults
            $pdf = PDF::loadView('sales.quotation', compact('quoteHeader', 'quoteDetails', 'merchant'))
                    ->setPaper('A4') // Always set to A4
                    ->setOption('enable-local-file-access', true) // Allow local file access
                    ->setOption('no-stop-slow-scripts', true);  // Allow slow scripts to load (important for complex pages)

            // Download the receipt
            return $pdf->download("quotation_{$quoteHeader->quote_id}.pdf");

    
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
