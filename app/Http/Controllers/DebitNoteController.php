<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DebitNote;
use App\Models\Supplier;

use App\Models\Merchant;

use Barryvdh\Snappy\Facades\SnappyPdf;

class DebitNoteController extends Controller
{
    public function index(Request $request)
    {
        $merchantId = auth()->id();

        // Fetch suppliers for the dropdown
        $suppliers = Supplier::where('merchant_id', $merchantId)
                            ->pluck('supp_name', 'id'); // Supplier name and ID for dropdown

        // Start query for Debit Notes
        $query = DebitNote::where('merchant_id', $merchantId);

        // Filter by supplier if a supplier is selected
        if ($request->has('supp_name') && $request->supp_name != '') {
            $query->where('supplier_name', $request->supp_name); // Filter by supplier_id
        }

        // Fetch debit notes
        $debitNotes = $query->latest()->get();

        return view('merchants.debitnote.index', compact('debitNotes', 'suppliers'));
    }




    public function create()
    {
        // Get the logged-in merchant ID
        $merchantId = auth()->id();

        // Fetch customers based on the logged-in merchant ID
        $suppliers = Supplier::where('merchant_id', $merchantId)->pluck('supp_name', 'id');

        return view('merchants.debitnote.create', compact('suppliers'));
    }


    public function store(Request $request)
    {
        $merchantId = auth()->id();

        $merchant = Merchant::findOrFail($merchantId);

        $request->validate([
            'transaction_date' => 'required|date',
            'supplier_name' => 'required',  // 'supplier_name' is the ID of the selected supplier
            'amount' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        // Fetch the supplier's name using the supplier ID
        $supplier = Supplier::find($request->supplier_name);
        $supplierName = $supplier ? $supplier->supp_name : null;

        // If no supplier found (shouldn't happen if validation is correct), handle it
        if (!$supplierName) {
            return back()->with('error', 'Invalid Supplier');
        }

        // Generate transaction ID (DBN-0000001 format)
        $lastTransaction = DebitNote::where('merchant_id', $merchantId)->latest()->first();
        $nextNumber = $lastTransaction ? ((int)substr($lastTransaction->transaction_id, 4)) + 1 : 1;
        $transactionId = 'DBN-' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);

        // Save the Debit Note with the supplier's name
        DebitNote::create([
            'transaction_id' => $transactionId,
            'transaction_date' => $request->transaction_date,
            'supplier_name' => $supplierName,  // Store the supplier name
            'amount' => $request->amount,
            'remarks' => $request->remarks,
            'merchant_id' => $merchantId
        ]);



        $debitNote = DebitNote::where('transaction_id', $transactionId)->firstOrFail();

        $pdf = SnappyPdf::loadView('merchants.debitnote.receipt', ['debitNote' => $debitNote, 'merchant' => $merchant]);

        return $pdf->download("DebitNote_{$debitNote->transaction_id}.pdf");

        //return redirect()->route('merchant.debitnote.create')->with('success', 'Debit Note Added Successfully');
    }




}
