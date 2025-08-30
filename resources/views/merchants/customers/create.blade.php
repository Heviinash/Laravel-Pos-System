@extends('layouts.merchant.merchant')
@section('title','Create Customer')
@section('content')
    <h1>Customer Maintenance</h1>
    <br>

    <form action="{{ route('merchant.customers.store') }}" method="POST">
        @csrf

        <h3>Customer Details</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="customer_name">Customer Name</label>
                <input type="text" class="form-control" name="customer_name" required>
                @error('customer_name')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="address">Address</label>
                <textarea class="form-control" name="address" required></textarea>
                @error('address')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="ic_comp_reg_no">IC/Comp Reg No</label>
                <input type="text" class="form-control" name="ic_comp_reg_no" required>
                @error('ic_comp_reg_no')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="external_customer_code">External Customer Code</label>
                <input type="text" class="form-control" name="external_customer_code">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="payment_term">Payment Term</label>
                <select class="form-control" name="payment_term">
                    <option value="Cash On Delivery">Cash On Delivery</option>
                    <option value="By Terms">By Terms</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="birthdate">Birthdate</label>
                <input type="date" class="form-control" name="birthdate">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="active">Active</label>
                <input type="checkbox" name="active" checked>
            </div>

            <div class="col-md-6">
                <label for="corporate">Corporate</label>
                <input type="checkbox" name="corporate">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="cash">Cash</label>
                <input type="checkbox" name="cash">
            </div>

            <div class="col-md-6">
                <label for="term">Term</label>
                <input type="checkbox" name="term">
            </div>
        </div>

        <br>

        <h3>Contact Person 1</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="contact_person1_name">Name</label>
                <input type="text" class="form-control" name="contact_person1_name">
            </div>

            <div class="col-md-6">
                <label for="contact_person1_tel_no">Tel No</label>
                <input type="text" class="form-control" name="contact_person1_tel_no">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="contact_person1_fax">Fax</label>
                <input type="text" class="form-control" name="contact_person1_fax">
            </div>

            <div class="col-md-6">
                <label for="contact_person1_hp">HP No</label>
                <input type="text" class="form-control" name="contact_person1_hp">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="contact_person1_email">Email</label>
                <input type="email" class="form-control" name="contact_person1_email">
            </div>
        </div>

        <br>

        <h3>Contact Person 2</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="contact_person2_name">Name</label>
                <input type="text" class="form-control" name="contact_person2_name">
            </div>

            <div class="col-md-6">
                <label for="contact_person2_tel_no">Tel No</label>
                <input type="text" class="form-control" name="contact_person2_tel_no">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="contact_person2_fax">Fax</label>
                <input type="text" class="form-control" name="contact_person2_fax">
            </div>

            <div class="col-md-6">
                <label for="contact_person2_hp">HP No</label>
                <input type="text" class="form-control" name="contact_person2_hp">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="contact_person2_email">Email</label>
                <input type="email" class="form-control" name="contact_person2_email">
            </div>
        </div>

        <br>

        <h3>Customer Credit Settings</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="credit_limit">Credit Limit</label>
                <input type="number" class="form-control" name="credit_limit" step="0.01">
            </div>

            <div class="col-md-6">
                <label for="remarks">Remarks</label>
                <textarea class="form-control" name="remarks"></textarea>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label for="customer_group">Customer Group</label>
                <select class="form-control" name="customer_group">
                    <option value="Regular">Regular</option>
                    <option value="VIP">VIP</option>
                    <option value="Wholesale Customer">Wholesale Customer</option>
                </select>
            </div>
        </div>

        <br>

        <h3>Points</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label for="points_earned">Points Earned</label>
                <input type="number" class="form-control" name="points_earned" value="0">
            </div>

            <div class="col-md-6">
                <label for="points_redeemed">Points Redeemed</label>
                <input type="number" class="form-control" name="points_redeemed" value="0">
            </div>

            <div class="col-md-6">
                <label for="points_available">Points Available</label>
                <input type="number" class="form-control" name="points_available" value="0">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Create Customer</button>
        </div>
    </form>

@endsection
