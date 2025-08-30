<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditSalesHeader;
use Carbon\Carbon;

class CustomerOutstandingBalanceReportController extends Controller
{
    public function index()
    {
        $merchantId = auth()->id();
        $currentDate = Carbon::now();

        // Fetch and group by customer
        $customers = CreditSalesHeader::where('merchant_id', $merchantId)
            ->select('customer_code', 'customer_name')
            ->groupBy('customer_code', 'customer_name')
            ->get();

        $reportData = [];

        foreach ($customers as $customer) {
            // Fetch all outstanding transactions for this customer
            $transactions = CreditSalesHeader::where('merchant_id', $merchantId)
                ->where('customer_code', $customer->customer_code)
                ->select('credit_transaction_date_time', 'outstanding_amount')
                ->get();

        // Initialize aging categories
        $oneMonth = 0;
        $twoMonths = 0;
        $threeMonths = 0;
        $over90Days = 0;
        $totalOutstanding = 0;

        foreach ($transactions as $transaction) {
            $transactionDate = Carbon::parse($transaction->credit_transaction_date_time);
            $daysOld = $transactionDate->diffInDays($currentDate, false); // Get negative values for future dates
        
            // Debugging Output (remove after testing)
 
        
            if ($daysOld < 0) {
                // If transaction is in the future, ignore it
                continue;
            } elseif ($daysOld <= 30) {
                $oneMonth += $transaction->outstanding_amount;
            } elseif ($daysOld >= 31 && $daysOld <= 60) {
                $twoMonths += $transaction->outstanding_amount;
            } elseif ($daysOld >= 61 && $daysOld <= 90) {
                $threeMonths += $transaction->outstanding_amount;
            } else {
                $over90Days += $transaction->outstanding_amount;
            }
        
            $totalOutstanding += $transaction->outstanding_amount;
        }
        


            $reportData[] = [
                'customer_code' => $customer->customer_code,
                'customer_name' => $customer->customer_name,
                'one_month' => $oneMonth,
                'two_months' => $twoMonths,
                'three_months' => $threeMonths,
                'over_90_days' => $over90Days,
                'total_outstanding' => $totalOutstanding,
            ];
        }

        return view('merchants.customeroutstandingbalancereport.index', compact('reportData'));
    }
}
