@extends('layouts.merchant.merchant')

@section('title','Create Bank')

@section('content')
<div class="container mt-4">
    <h1>Create Bank Account</h1>

    <!-- Bank Account Creation Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Bank Account Information</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('merchants.banks.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="bank_name">Bank Name</label>
                    <input type="text" name="bank_name" id="bank_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="bank_account_number">Account Number</label>
                    <input type="text" name="bank_account_number" id="bank_account_number" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="bank_branch">Branch</label>
                    <input type="text" name="bank_branch" id="bank_branch" class="form-control" required>
                </div>
                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-primary">Create Bank Account</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
