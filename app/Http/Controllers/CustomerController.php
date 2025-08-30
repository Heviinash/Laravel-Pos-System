<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $merchantId = auth()->id();
        $customers = Customer::where('merchant_id', $merchantId)->get();
        return view('merchants.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('merchants.customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string',
            'ic_comp_reg_no' => 'required|string|max:50',
            // other validation rules...
        ], [
            'customer_name.required' => 'Customer name is required.',
            'address.required' => 'Address is required.',
            'ic_comp_reg_no.required' => 'IC/Comp Reg No is required.',
            // Add other custom messages for additional fields
        ]);

        $customer = Customer::create([
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'ic_comp_reg_no' => $request->ic_comp_reg_no,
            'external_customer_code' => $request->external_customer_code,
            'payment_term' => $request->payment_term,
            'birthdate' => $request->birthdate,
            'contact_person1_name' => $request->contact_person1_name,
            'contact_person1_tel_no' => $request->contact_person1_tel_no,
            'contact_person1_fax' => $request->contact_person1_fax,
            'contact_person1_hp' => $request->contact_person1_hp,
            'contact_person1_email' => $request->contact_person1_email,
            'contact_person2_name' => $request->contact_person2_name,
            'contact_person2_tel_no' => $request->contact_person2_tel_no,
            'contact_person2_fax' => $request->contact_person2_fax,
            'contact_person2_hp' => $request->contact_person2_hp,
            'contact_person2_email' => $request->contact_person2_email,
            'active' => $request->has('active'),
            'corporate' => $request->has('corporate'),
            'cash' => $request->has('cash'),
            'term' => $request->has('term'),
            'credit_limit' => $request->credit_limit,
            'remarks' => $request->remarks,
            'customer_group' => $request->customer_group,
            'points_earned' => $request->points_earned,
            'points_redeemed' => $request->points_redeemed,
            'points_available' => $request->points_available,

            'merchant_id' => auth()->id(),  // Assuming merchant is logged in

            'customer_code' => 'CUS-' . str_pad(Customer::count() + 1, 6, '0', STR_PAD_LEFT),
        ]);


        return redirect()->route('merchant.customers.index')->with('success', 'Customer created successfully!');
    }

    public function edit(Customer $customer)
    {
        // Check if the logged-in merchant owns the customer
        if ($customer->merchant_id !== auth()->id()) {
            return redirect()->route('merchant.customers.index')->with('error', 'Unauthorized action');
        }

        return view('merchants.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        // Check if the logged-in merchant owns the customer
        if ($customer->merchant_id !== auth()->id()) {
            return redirect()->route('merchant.customers.index')->with('error', 'Unauthorized action');
        }

        // Validate the input data
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string',
            'ic_comp_reg_no' => 'required|string|max:50',
            // Add validation rules for other fields
        ], [
            'customer_name.required' => 'Customer name is required.',
            'address.required' => 'Address is required.',
            'ic_comp_reg_no.required' => 'IC/Comp Reg No is required.',
            // Add other custom messages for additional fields
        ]);

        // Update the customer
        $customer->update([
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'ic_comp_reg_no' => $request->ic_comp_reg_no,
            'external_customer_code' => $request->external_customer_code,
            'payment_term' => $request->payment_term,
            'birthdate' => $request->birthdate,
            'contact_person1_name' => $request->contact_person1_name,
            'contact_person1_tel_no' => $request->contact_person1_tel_no,
            'contact_person1_fax' => $request->contact_person1_fax,
            'contact_person1_hp' => $request->contact_person1_hp,
            'contact_person1_email' => $request->contact_person1_email,
            'contact_person2_name' => $request->contact_person2_name,
            'contact_person2_tel_no' => $request->contact_person2_tel_no,
            'contact_person2_fax' => $request->contact_person2_fax,
            'contact_person2_hp' => $request->contact_person2_hp,
            'contact_person2_email' => $request->contact_person2_email,
            'active' => $request->has('active'),
            'corporate' => $request->has('corporate'),
            'cash' => $request->has('cash'),
            'term' => $request->has('term'),
            'credit_limit' => $request->credit_limit,
            'remarks' => $request->remarks,
            'customer_group' => $request->customer_group,
            'points_earned' => $request->points_earned,
            'points_redeemed' => $request->points_redeemed,
            'points_available' => $request->points_available,
        ]);

            

        return redirect()->route('merchant.customers.index')->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer)
    {
        // Check if the logged-in merchant owns the customer
        if ($customer->merchant_id !== auth()->id()) {
            return redirect()->route('merchant.customers.index')->with('error', 'Unauthorized action');
        }

        // Delete the customer
        $customer->delete();

        return redirect()->route('merchant.customers.index')->with('success', 'Customer deleted successfully');
    }




    // Edit and Update methods...
}
