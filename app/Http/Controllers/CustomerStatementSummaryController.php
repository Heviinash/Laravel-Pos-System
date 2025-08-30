<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditSalesHeader;
use App\Models\CreditPayment;
use App\Models\CreditNote;
use App\Models\Customer;


class CustomerStatementSummaryController extends Controller
{   



    public function index()
    {
        $merchantId = auth()->id();
        $customers = Customer::where('merchant_id', $merchantId)
            ->select('customer_name', 'customer_code', 'credit_limit') // Select the required columns
            ->get();

        return view('merchants.customerstatementsummary.index', compact('customers'));
    }


    public function fetchSummaryData(Request $request)
    {
        $request->validate([
            'customer_code' => 'required'
        ]);
    
        $customerCode = $request->customer_code;
        $merchantId = auth()->id(); 
    
        // Fetch Credit Sales Summary
        $creditSales = CreditSalesHeader::where('customer_code', $customerCode)
            ->where('merchant_id', $merchantId)
            ->select(\DB::raw('SUM(total_amount) as total_sales'), \DB::raw('SUM(cash_amount + cheque_amount + card_amount) as total_deposit'))
            ->first();
    
        // Fetch Credit Payments Summary
        $creditPayments = CreditPayment::where('customer_code', $customerCode)
            ->where('merchant_id', $merchantId)
            ->select(\DB::raw('SUM(payment_amount) as total_payment'))
            ->first();
    
        // Fetch Credit Notes Summary
        $creditNotes = CreditNote::where('customer_code', $customerCode)
            ->where('merchant_id', $merchantId)
            ->select(\DB::raw('SUM(amount) as total_credit_note'))
            ->first();
    
        // Ensure values are not null
        $totalSales = $creditSales ? $creditSales->total_sales : 0;
        $totalDeposit = $creditSales ? $creditSales->total_deposit : 0;
        $totalPayment = $creditPayments ? $creditPayments->total_payment : 0;
        $totalCreditNote = $creditNotes ? $creditNotes->total_credit_note : 0;
    
        // ✅ Correct Balance Calculation
        $balance = ($totalSales - $totalPayment - $totalCreditNote - $totalDeposit);
    
        return response()->json(['balance' => $balance]);
    }
    



    
}

