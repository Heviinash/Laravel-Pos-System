<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditPayment;

use App\Models\Customer;

use App\Models\Merchant;


use Barryvdh\Snappy\Facades\SnappyPdf;

class CustomerPaymentController extends Controller
{   




    public function index(Request $request)
    {   

        // Get the merchant_id from the session
        $merchantId = auth()->id();

        // Fetch customers (for dropdown)
        $customers = CreditPayment::select('customer_name', 'customer_code')
            ->where('merchant_id', $merchantId)
            ->groupBy('customer_name', 'customer_code')
            ->get();

        // If a customer is selected, filter data
        $customerCode = $request->get('customer_code');
        $payments = CreditPayment::where('merchant_id', $merchantId)
            ->when($customerCode, function ($query) use ($customerCode) {
                $query->where('customer_code', $customerCode);
            })
            ->get();

        // Pass data to the view
        return view('merchants.customerpaymentreceivedlisting.customerpaymentreceivedlisting', [
            'customers' => $customers,
            'payments' => $payments,
            'selectedCustomer' => $customerCode
        ]);
    }



    public function generatePdf(Request $request)
    {
        $merchantId = auth()->id();

        $merchant = Merchant::find($merchantId); // Adjust the model name if it's different

        $customerCode = $request->get('customer_code');

        // Fetch data
        $customers = Customer::where('merchant_id', $merchantId)->get();
        $payments = CreditPayment::where('merchant_id', $merchantId)
                    ->when($customerCode, function ($query, $customerCode) {
                        $query->where('customer_code', $customerCode);
                    })
                    ->get();

        // Load view for PDF
        $pdf = SnappyPdf::loadView('merchants.customerpaymentreceivedlisting.pdf', [
            'merchant' => $merchant,
            'customers' => $customers,
            'payments' => $payments,
            'selectedCustomer' => $customerCode
        ]);

        // Download PDF
        return $pdf->download('Customer_Payment_Listing.pdf');
    }



}
