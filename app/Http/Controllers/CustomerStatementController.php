<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CreditSalesHeader;
use App\Models\CreditPayment;
use App\Models\CreditNote;

class CustomerStatementController extends Controller
{
    public function index()
    {
        $merchantId = auth()->id();
        $customers = Customer::where('merchant_id', $merchantId)->get(['customer_name', 'customer_code']);

        return view('merchants.customerstatementaccounts.index', compact('customers'));
    }




    public function fetchData(Request $request)
    {
        $request->validate([
            'customer_code' => 'required'
        ]);
    
        $customerCode = $request->customer_code;

        $merchantId = auth()->id(); 
    
        // Fetch Credit Sales with Deposit Pairing
        $creditSales = CreditSalesHeader::where('customer_code', $customerCode)
        ->where('merchant_id', $merchantId)  // Add the merchant_id filter
        ->select(
            'credit_sales_id as reference', 
            'total_amount as amount', 
            'created_at',
            'cash_amount', 
            'cheque_amount', 
            'card_amount'
        )
        ->get()
        ->flatMap(function ($item) {
            $createdAtFormatted = \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A');
    
            // Normal Credit Sales Entry (Credit)
            $creditSaleEntry = [
                'reference' => $item->reference,
                'amount' => $item->amount, // Credit Sales amount (positive)
                'created_at' => $createdAtFormatted,
                'description' => 'Credit Sales',
                'type' => 'credit' // Add type for distinguishing (Credit)
            ];
    
            // Calculate Deposit Amount (Credit)
            $depositAmount = $item->cash_amount + $item->cheque_amount + $item->card_amount;
    
            // Only include deposit entry if amount > 0
            $entries = [$creditSaleEntry];
            if ($depositAmount > 0) {
                $entries[] = [
                    'reference' => $item->reference,
                    'amount' => $depositAmount, // Deposit is also credit (positive)
                    'created_at' => $createdAtFormatted,
                    'description' => "Deposit for {$item->reference}",
                    'type' => 'debit' // Add type as credit
                ];
            }
    
            return $entries;
        });
    
        // Fetch Credit Payments (Debit)
        $creditPayments = CreditPayment::where('customer_code', $customerCode)
            ->where('merchant_id', $merchantId)  // Add the merchant_id filter
            ->select('credit_payment_id as reference', 'payment_amount as amount', 'created_at', 'remarks as description')
            ->get()
            ->map(function ($payment) {
                $createdAtFormatted = \Carbon\Carbon::parse($payment->created_at)->format('d M Y, h:i A');
                return [
                    'reference' => $payment->reference,
                    'amount' => -$payment->amount, // Debit (negative amount)
                    'created_at' => $createdAtFormatted,
                    'description' => $payment->description,
                    'type' => 'debit' // Add type as debit
                ];
            });
    
        // Fetch Credit Notes (Debit)
        $creditNotes = CreditNote::where('customer_code', $customerCode)
            ->where('merchant_id', $merchantId)  // Add the merchant_id filter
            ->select('transaction_id as reference', 'amount', 'created_at', 'remarks as description')
            ->get()
            ->map(function ($note) {
                $createdAtFormatted = \Carbon\Carbon::parse($note->created_at)->format('d M Y, h:i A');
                return [
                    'reference' => $note->reference,
                    'amount' => -$note->amount, // Debit (negative amount)
                    'created_at' => $createdAtFormatted,
                    'description' => $note->description,
                    'type' => 'debit' // Add type as debit
                ];
            });
    
        // Merge and sort by created_at
        $statements = collect($creditSales)
            ->merge($creditPayments)
            ->merge($creditNotes)
            ->sortBy('created_at')
            ->values(); // Ensure re-indexing
    
        return response()->json(['statements' => $statements]);
    }
    




}

