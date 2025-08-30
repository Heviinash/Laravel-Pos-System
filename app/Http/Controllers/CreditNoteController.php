<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreditNote;
use App\Models\Customer;

use App\Models\Merchant;

use Barryvdh\Snappy\Facades\SnappyPdf;

class CreditNoteController extends Controller
{   



    public function index(Request $request)
    {
        $merchantId = auth()->id();
        $merchant = Merchant::findOrFail($merchantId);


        // Get all customers for the dropdown
        $customers = CreditNote::where('merchant_id', $merchantId)
            ->select('customer_name')
            ->distinct()
            ->get();

        // Filter by customer name if selected
        $query = CreditNote::where('merchant_id', $merchantId);

        if ($request->has('customer_name') && $request->customer_name != '') {
            $query->where('customer_name', $request->customer_name);
        }

        $creditNotes = $query->latest()->get();

        return view('merchants.creditnote.index', compact('creditNotes', 'customers'));
    }




    public function create()
    {
        // Get the logged-in merchant ID
        $merchantId = auth()->id();

        // Fetch customers based on the logged-in merchant ID
        $customers = Customer::where('merchant_id', $merchantId)
                         ->get(['id', 'customer_name', 'customer_code']);

        return view('merchants.creditnote.create', compact('customers'));
    }

    public function store(Request $request)
    {   

        $merchantId = auth()->id();

        $merchant = Merchant::findOrFail($merchantId);

        $request->validate([
            'transaction_date' => 'required|date',
            'customer_name' => 'required',
            'amount' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        // Generate transaction ID (CRN-0000001 format)
        $lastTransaction = CreditNote::where('merchant_id', $merchantId)->latest()->first();
        $nextNumber = $lastTransaction ? ((int)substr($lastTransaction->transaction_id, 4)) + 1 : 1;
        $transactionId = 'CRN-' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);

        // Save to database
        CreditNote::create([
            'transaction_id' => $transactionId,
            'transaction_date' => $request->transaction_date,
            'customer_name' => $request->customer_name,
            'customer_code' => $request->customer_code,
            'amount' => $request->amount,
            'remarks' => $request->remarks,
            'merchant_id' => $merchantId
        ]);

        $creditNote = CreditNote::where('transaction_id', $transactionId)->firstOrFail();

        // Generate PDF
        $pdf = SnappyPdf::loadView('merchants.creditnote.receipt', ['creditNote' => $creditNote, 'merchant' => $merchant]);


        //$pdf = SnappyPdf::loadView('merchants.creditnote.receipt', compact('creditNote'));

        return $pdf->download("CreditNote_{$creditNote->transaction_id}.pdf");

        //return redirect()->route('merchant.creditnote.create')->with('success', 'Credit Note Added Successfully');
    }
}

