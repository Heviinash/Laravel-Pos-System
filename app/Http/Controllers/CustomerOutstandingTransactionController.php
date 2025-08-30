<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditSalesHeader;

use Carbon\Carbon;

class CustomerOutstandingTransactionController extends Controller
{
    public function index()
    {
        $merchantId = auth()->id();

        // Fetch unique customers for the dropdown (filtered by merchant_id)
        $customers = CreditSalesHeader::where('merchant_id', $merchantId)
            ->select('customer_code', 'customer_name')
            ->distinct()
            ->get();

        return view('merchants.customeroutstandingtransaction.index', compact('customers'));
    }



public function fetchData(Request $request)
{
    $merchantId = auth()->id();
    $customerCode = $request->input('customer_code');
    $currentDate = Carbon::now(); // Ensure current date is a Carbon instance

    // Fetch data based on customer selection
    $transactions = CreditSalesHeader::where('merchant_id', $merchantId)
        ->where('customer_code', $customerCode)
        ->where('outstanding_amount', '>', 0) // Exclude zero outstanding amounts
        ->get();

    // Categorize transactions based on the credit_transaction_date_time
    $category1 = []; // < 30 Days
    $category2 = []; // 31-60 Days
    $category3 = []; // > 60 Days

    foreach ($transactions as $transaction) {
        // Ensure credit_transaction_date_time is a Carbon instance
        $transactionDate = Carbon::parse($transaction->credit_transaction_date_time);
        $daysDifference = $transactionDate->diffInDays($currentDate, false); // false to consider past/future

        if ($daysDifference < 30) {
            $category1[] = $transaction;
        } elseif ($daysDifference >= 30 && $daysDifference <= 60) { // Fix condition to properly include 30 days
            $category2[] = $transaction;
        } else {
            $category3[] = $transaction;
        }
    }

    return response()->json([
        'category1' => $category1,
        'category2' => $category2,
        'category3' => $category3
    ]);
}

}

