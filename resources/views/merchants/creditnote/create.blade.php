@extends('layouts.merchant.merchant')

@section('title','Credit Note Entry')

@section('content')
<div class="container">
    <h2>Create Credit Note</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('merchant.creditnote.store') }}" method="POST">
        @csrf

        <div class="card p-3">
    <div class="form-row">
        <div class="form-group col-md-3">
            <label for="transaction_date">Transaction Date:</label>
            <input type="date" class="form-control" name="transaction_date" required>
        </div>

        <div class="form-group col-md-3">
            <!-- Empty Column for Layout -->
        </div>

        <div class="form-group col-md-3">
    <label for="customer_name">Customer Name:</label>
    <select class="form-control" name="customer_name" id="customer_name" required>
        <option value="">Select Customer</option>
        @foreach($customers as $customer)
            <option value="{{ $customer->customer_name }}" data-code="{{ $customer->customer_code }}">
                {{ $customer->customer_name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group col-md-3">
    <label for="customer_code">Customer Code:</label>
    <input type="text" class="form-control" name="customer_code" id="customer_code" readonly>
</div>

<script>
    document.getElementById('customer_name').addEventListener('change', function () {
        var selectedOption = this.options[this.selectedIndex];
        var customerCode = selectedOption.getAttribute('data-code');
        document.getElementById('customer_code').value = customerCode || ''; // Set the customer code in the readonly field
    });
</script>

    </div>

    <div class="form-row">
        <div class="form-group col-md-3">
            <label for="amount">Amount:</label>
            <input type="number" class="form-control" name="amount" step="0.01" required>
        </div>

        <div class="form-group col-md-3">
            <!-- Empty Column for Layout -->
        </div>

        <div class="form-group col-md-3">
            <label for="remarks">Remarks:</label>
            <textarea class="form-control" name="remarks" required></textarea>
        </div>
    </div>

    <div style="text-align:center;">
        <button type="submit" class="btn btn-primary">Save Credit Note</button>
        <button type="button" class="btn btn-warning" onclick="location.reload();">Cancel</button>
    </div>

</div>



        
    </form>
</div>
@endsection
