<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\SalesHeader;
use App\Models\CreditSalesHeader;

use Barryvdh\Snappy\Facades\SnappyPdf;

class CustomerReportController extends Controller
{
    public function index()
    {
        $merchantId = auth()->id(); // Get logged-in merchant ID
        $customers = Customer::where('merchant_id', $merchantId)->get(); // Fetch customers
        
        return view('merchants.customersreport.index', compact('customers'));
    }

    public function fetchData(Request $request)
    {
        $customerName = $request->customer_name;

        // Fetch customer details
        $customer = Customer::where('customer_name', $customerName)->first();

        // Fetch sales records
        $sales = SalesHeader::where('customer_name', $customerName)->get();

        // Fetch credit sales records
        $creditSales = CreditSalesHeader::where('customer_name', $customerName)->get();

        return response()->json([
            'customer' => $customer,
            'sales' => $sales,
            'creditSales' => $creditSales
        ]);
    }


}
