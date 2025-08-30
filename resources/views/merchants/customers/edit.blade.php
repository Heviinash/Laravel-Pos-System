@extends('layouts.merchant.merchant')
@section('title','Edit Customer')
@section('content')
    <h1>Edit Customer</h1>
    <br>

    <form action="{{ route('merchant.customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')  <!-- This indicates the request is a PUT (update) request -->


        <h3>Customer Details</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="customer_name">Customer Name</label>
                <input type="text" name="customer_name" value="{{ old('customer_name', $customer->customer_name) }}" >
                @error('customer_name')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">
                <label for="address">Address</label>
                <textarea name="address" required>{{ old('address', $customer->address) }}</textarea>
                @error('customer_name')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror

            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="ic_comp_reg_no">IC/Comp Reg No</label>
                <input type="text" name="ic_comp_reg_no" value="{{ old('ic_comp_reg_no', $customer->ic_comp_reg_no) }}" required>
                @error('customer_name')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="external_customer_code">External Customer Code</label>
                <input type="text" name="external_customer_code" value="{{ old('external_customer_code', $customer->external_customer_code) }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="payment_term">Payment Term</label>
                <select name="payment_term">
                    <option value="Cash On Delivery" {{ old('payment_term', $customer->payment_term) == 'Cash On Delivery' ? 'selected' : '' }}>Cash On Delivery</option>
                    <option value="By Terms" {{ old('payment_term', $customer->payment_term) == 'By Terms' ? 'selected' : '' }}>By Terms</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="birthdate">Birthdate</label>
                <input type="date" name="birthdate" value="{{ old('birthdate', $customer->birthdate) }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="active">Active</label>
                <input type="checkbox" name="active" {{ old('active', $customer->active) ? 'checked' : '' }}>
            </div>

            <div class="col-md-6">
                <label for="corporate">Corporate</label>
                <input type="checkbox" name="corporate" {{ old('corporate', $customer->corporate) ? 'checked' : '' }}>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="cash">Cash</label>
                <input type="checkbox" name="cash" {{ old('cash', $customer->cash) ? 'checked' : '' }}>
            </div>

            <div class="col-md-6">
                <label for="term">Term</label>
                <input type="checkbox" name="term" {{ old('term', $customer->term) ? 'checked' : '' }}>
            </div>
        </div>

        <br>

        <h3>Contact Person 1</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="contact_person1_name">Name</label>
                <input type="text" name="contact_person1_tel_no" value="{{ old('contact_person1_tel_no', $customer->contact_person1_tel_no) }}">
            </div>

            <div class="col-md-6">
                <label for="contact_person1_tel_no">Tel No</label>
                <input type="text" name="contact_person1_fax" value="{{ old('contact_person1_fax', $customer->contact_person1_fax) }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="contact_person1_fax">Fax</label>
                <input type="text" name="contact_person1_fax" value="{{ old('contact_person1_fax', $customer->contact_person1_fax) }}">
            </div>

            <div class="col-md-6">
                <label for="contact_person1_hp">HP No</label>
                <input type="text" name="contact_person1_hp" value="{{ old('contact_person1_hp', $customer->contact_person1_hp) }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="contact_person1_email">Email</label>
                <input type="email" name="contact_person1_email" value="{{ old('contact_person1_email', $customer->contact_person1_email) }}">
            </div>
        </div>

        <br>

        <h3>Contact Person 2</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="contact_person2_name">Name</label>
                <input type="text" name="contact_person2_name" value="{{ old('contact_person2_name', $customer->contact_person2_name) }}">
            </div>

            <div class="col-md-6">
                <label for="contact_person2_tel_no">Tel No</label>
                <input type="text" name="contact_person2_tel_no" value="{{ old('contact_person2_tel_no', $customer->contact_person2_tel_no) }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="contact_person2_fax">Fax</label>
                <input type="text" name="contact_person2_fax" value="{{ old('contact_person2_fax', $customer->contact_person2_fax) }}">
            </div>

            <div class="col-md-6">
                <label for="contact_person2_hp">HP No</label>
                <input type="text" name="contact_person2_hp" value="{{ old('contact_person2_hp', $customer->contact_person2_hp) }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="contact_person2_email">Email</label>
                <input type="email" name="contact_person2_email" value="{{ old('contact_person2_email', $customer->contact_person2_email) }}">
            </div>
        </div>

        <br>

        <h3>Customer Credit Settings</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="credit_limit">Credit Limit</label>
                <input type="number" name="credit_limit" step="0.01" value="{{ old('credit_limit', $customer->credit_limit) }}">
            </div>

            <div class="col-md-6">
                <label for="remarks">Remarks</label>
                <textarea name="remarks">{{ old('remarks', $customer->remarks) }}</textarea>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="customer_group">Customer Group</label>
                <select name="customer_group">
                    <option value="Regular" {{ old('customer_group', $customer->customer_group) == 'Regular' ? 'selected' : '' }}>Regular</option>
                    <option value="VIP" {{ old('customer_group', $customer->customer_group) == 'VIP' ? 'selected' : '' }}>VIP</option>
                    <option value="Wholesale Customer" {{ old('customer_group', $customer->customer_group) == 'Wholesale Customer' ? 'selected' : '' }}>Wholesale Customer</option>
                </select>
            </div>
        </div>

        <br>

        <h3>Points</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="points_earned">Points Earned</label>
                <input type="number" name="points_earned" value="{{ old('points_earned', $customer->points_earned ?? 0) }}">
            </div>

            <div class="col-md-6">
                <label for="points_redeemed">Points Redeemed</label>
                <input type="number" name="points_redeemed" value="{{ old('points_redeemed', $customer->points_redeemed ?? 0) }}">
            </div>

            <div class="col-md-6">
                <label for="points_available">Points Available</label>
                <input type="number" name="points_available" value="{{ old('points_available', $customer->points_available ?? 0) }}">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Update Customer</button>
        </div>
    </form>

@endsection
