<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Merchant;
use Illuminate\Http\Request;

class BankController extends Controller
{

    public function index()
    {
        // Will fetch the for the logged-in merchant
        $banks = Bank::where('merchant_id', auth()->id())->get();
        return view('merchants.banks.index', compact('banks'));
    }

    public function create()
    {
        return view('merchants.banks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string',
            'bank_account_number' => 'required|string',
            'bank_branch' => 'required|string',
        ]);

        Bank::create([
            'merchant_id' => auth()->id(),
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'bank_branch' => $request->bank_branch,
        ]);

        return redirect()->route('merchants.banks.index')->with('success', 'Bank account created successfully.');
    }

    public function edit(Bank $bank)
    {   
        // Need to add validation for this in future
        //$this->authorize('update', $bank); // Ensure the bank belongs to the merchant

        return view('merchants.banks.edit', compact('bank'));
    }

    public function update(Request $request, Bank $bank)
    {   

        // Need to add validation for this in future
       // $this->authorize('update', $bank); // Ensure the bank belongs to the merchant
        
        $request->validate([
            'bank_name' => 'required|string',
            'bank_account_number' => 'required|string',
            'bank_branch' => 'required|string',
        ]);

        $bank->update([
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'bank_branch' => $request->bank_branch,
        ]);

        return redirect()->route('merchants.banks.index')->with('success', 'Bank account updated successfully.');
    }

    public function destroy(Bank $bank)
    {
        //$this->authorize('delete', $bank); // Ensure the bank belongs to the merchant
        $bank->delete();
        return redirect()->route('merchants.banks.index')->with('success', 'Bank account deleted successfully.');
    }
}


