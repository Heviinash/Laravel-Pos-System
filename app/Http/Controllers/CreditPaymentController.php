<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditSalesHeader; 
use App\Models\Customer;          

use App\Models\CreditPayment;

class CreditPaymentController extends Controller
{

    public function index()
    {
        $merchantId = auth()->id();

        // Fetch customers associated with the logged-in merchant
        $customers = CreditSalesHeader::where('merchant_id', $merchantId)
                                ->distinct()
                                ->get(['customer_name', 'customer_code']); // Fetch both fields

        
        $payments = CreditPayment::where('merchant_id', $merchantId)->get();
        
        return view('merchants.creditpayment.index', compact('customers', 'payments'));
    }

    public function fetchDetails(Request $request)
    {
        $merchantId = auth()->id();
        $customerName = $request->input('customer_name');

        // Fetch all credit sales records for the selected customer
        $creditSales = CreditSalesHeader::where('merchant_id', $merchantId)
                                        ->where('customer_name', $customerName)
                                        ->where('outstanding_amount', '>', 0)
                                        ->get();

        // Return the credit sales data to the frontend
        return response()->json($creditSales);
    }
    

    public function pay(Request $request)
    {   


        $request->validate([
            'customer_name' => 'required',
            'credit_sales_id' => 'required|exists:credit_sales_headers,id',
            'payment_amount' => 'required|numeric|min:1',
        ]);


        // Ensure the sum of cash, cheque, and card equals payment_amount
        $totalPaid = ($request->cash_amount ?? 0) + ($request->cheque_amount ?? 0) + ($request->card_amount ?? 0);
        if ($totalPaid != $request->payment_amount) {
            return redirect()->back()->withErrors(['error' => 'The total of cash, cheque, and card amounts must equal the payment amount.']);
        }

        $merchantId = auth()->id();
        $creditSale = CreditSalesHeader::where('merchant_id', $merchantId)
                                    ->where('id', $request->credit_sales_id)
                                    ->first();

        if (!$creditSale || $request->payment_amount > $creditSale->outstanding_amount) {
            return redirect()->back()->withErrors(['Payment amount exceeds outstanding amount or invalid data.']);
        }
        

        // Deduct the payment from the outstanding amount
        $creditSale->outstanding_amount -= $request->payment_amount;
        $creditSale->save();

        // Generate credit_payment_id (CRP-0000001 format)
        $lastPayment = CreditPayment::where('merchant_id', $merchantId)->latest()->first();
        $nextNumber = $lastPayment ? ((int)substr($lastPayment->credit_payment_id, 4)) + 1 : 1;
        $creditPaymentId = 'CRP-' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);


        // Store the payment record
        CreditPayment::create([
            'merchant_id' => $merchantId,
            'credit_payment_id' => $creditPaymentId,
            'credit_sales_id' => $creditSale->id,
            'customer_name' => $request->customer_name,
            'customer_code' => $request->customer_code,
            'payment_amount' => $request->payment_amount,
            'remarks' => $request->remarks,
            'cash_amount' => $request->cash_amount, 
            'cheque_amount' => $request->cheque_amount, 
            'cheque_no' => $request->cheque_no, 
            'cheque_bank_acc' => $request->cheque_bank_acc, 
            'card_amount' => $request->card_amount, 
            'card_no' => $request->card_no,
            'card_type' => $request->card_type,
        ]);

        return redirect()->back()->with('success', 'Payment recorded successfully!');
    }

}
