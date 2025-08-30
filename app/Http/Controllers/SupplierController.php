<?php

namespace App\Http\Controllers;

use App\Models\Supplier;

use Illuminate\Http\Request;

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::where('merchant_id', auth()->id())->get();
        return view('merchants.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('merchants.suppliers.create');
    }

    public function store(Request $request)
    {   


        $lastSuppId = Supplier::where('merchant_id', auth()->id())
        ->latest('created_at')
        ->pluck('supp_id')
        ->first();

        // Calculate the next supplier ID
        $nextSuppId = $lastSuppId ? 'SUP-' . str_pad((intval(substr($lastSuppId, 4)) + 1), 4, '0', STR_PAD_LEFT) : 'SUP-0001';



        $request->validate([
            'supp_code' => 'required|unique:suppliers,supp_code',
            'supp_name' => 'required',
            // Additional validation rules...
        ],[
            'supp_code.unique' => 'This external supplier code has already been taken by another supplier. Please choose a different one.',
            // Add other custom messages for fields...
        ] 
    
        );

        Supplier::create([
            'merchant_id' => auth()->id(),
            'supp_id' => $nextSuppId, // Set generated supp_id
            'supp_code' => $request->supp_code,
            'supp_name' => $request->supp_name,
            'supp_address' => $request->supp_address,
            'supp_contactperson1' => $request->supp_contactperson1,
            'supp_tel1' => $request->supp_tel1,
            'supp_fax1' => $request->supp_fax1,
            'supp_hp1' => $request->supp_hp1,
            'supp_email1' => $request->supp_email1,
            'supp_contactperson2' => $request->supp_contactperson2,
            'supp_tel2' => $request->supp_tel2,
            'supp_fax2' => $request->supp_fax2,
            'supp_hp2' => $request->supp_hp2,
            'supp_email2' => $request->supp_email2,
            'supp_remarks' => $request->supp_remarks,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        if ($supplier->merchant_id !== auth()->id()) {
            abort(403);
        }

        return view('merchants.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        if ($supplier->merchant_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'supp_code' => 'required|unique:suppliers,supp_code,' . $supplier->id,
            'supp_name' => 'required',
            // Additional validation rules...
        ],[
            'supp_code.unique' => 'This external supplier code has already been taken by another supplier. Please choose a different one.',
            // Add other custom messages for fields...
        ] 
    
    
    );

        $supplier->update($request->all());
        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }
}

