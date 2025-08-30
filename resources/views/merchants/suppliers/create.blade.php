@extends('layouts.merchant.merchant')
@section('title','Create Suppliers')
@section('content')
<div class="container">
    <h1 class="my-4">New Supplier</h1>
    
    <form method="POST" action="{{ route('suppliers.store') }}">
        @csrf

        <!-- Supplier Details Section -->
        <h2 class="mt-5 mb-3">Supplier Details</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_code">Ext Supplier Code:</label>
                    <input type="text" name="supp_code" class="form-control" required>
                    @error('supp_code')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_name">Supplier Name:</label>
                    <input type="text" name="supp_name" class="form-control" required>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="supp_address">Supplier Address:</label>
            <input type="text" name="supp_address" class="form-control" required>
        </div>

        <!-- Contact Person Section -->
        <h2 class="mt-5 mb-3">Contact Person</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_contactperson1">Contact Person 1:</label>
                    <input type="text" name="supp_contactperson1" class="form-control" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_tel1">Telephone 1:</label>
                    <input type="text" name="supp_tel1" class="form-control" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_fax1">Fax 1:</label>
                    <input type="text" name="supp_fax1" class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_hp1">Mobile Phone 1:</label>
                    <input type="text" name="supp_hp1" class="form-control">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_email1">Email 1:</label>
                    <input type="email" name="supp_email1" class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_contactperson2">Contact Person 2:</label>
                    <input type="text" name="supp_contactperson2" class="form-control">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_tel2">Telephone 2:</label>
                    <input type="text" name="supp_tel2" class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_fax2">Fax 2:</label>
                    <input type="text" name="supp_fax2" class="form-control">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_hp2">Mobile Phone 2:</label>
                    <input type="text" name="supp_hp2" class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="supp_email2">Email 2:</label>
                    <input type="email" name="supp_email2" class="form-control">
                </div>
            </div>
        </div>

        <!-- Remarks Section -->
        <div class="form-group">
            <label for="supp_remarks">Remarks:</label>
            <textarea name="supp_remarks" class="form-control"></textarea>
        </div>

        <!-- Submit Button -->
        <div class="form-group text-center">
            <button type="submit" class="btn btn-success btn-lg">Save Supplier</button>
        </div>
    </form>
</div>
@endsection
