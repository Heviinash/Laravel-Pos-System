@extends('layouts.merchant.merchant')
@section('title','Edit Bank')

@section('content')
<div class="container mt-4">
    <h1>Edit Bank Account</h1>

    <!-- Bank Account Edit Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Bank Account Information</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('merchants.banks.update', $bank) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="bank_name">Bank Name</label>
                    <input type="text" name="bank_name" id="bank_name" class="form-control" value="{{ $bank->bank_name }}" required>
                </div>

                <div class="form-group">
                    <label for="bank_account_number">Account Number</label>
                    <input type="text" name="bank_account_number" id="bank_account_number" class="form-control" value="{{ $bank->bank_account_number }}" required>
                </div>

                <div class="form-group">
                    <label for="bank_branch">Branch</label>
                    <input type="text" name="bank_branch" id="bank_branch" class="form-control" value="{{ $bank->bank_branch }}" required>
                </div>

                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-warning">Update Bank Account</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
