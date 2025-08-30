@extends('layouts.merchant.merchant')
@section('title','Customer Payment Received Listing')
@section('content')


<div class="container">
    <h2 class="mb-4">Customer Payment Received Listing</h2>

        <!-- Button to Generate PDF -->
    <form method="GET" action="{{ route('merchant.customer.payment.listing.pdf') }}" target="_blank" class="mb-4">
        <input type="hidden" name="customer_code" value="{{ $selectedCustomer }}">
        <button type="submit" class="btn btn-primary">Generate PDF</button>
    </form>

    <!-- Dropdown to select customer -->
    <form method="GET" action="{{ route('merchant.customer.payment.listing') }}" class="mb-4">
        <label for="customer_code" class="form-label">Select Customer:</label>
        <select name="customer_code" id="customer_code" class="form-control" onchange="this.form.submit()">
            <option value="">-- All Customers --</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->customer_code }}" {{ $selectedCustomer == $customer->customer_code ? 'selected' : '' }}>
                    {{ $customer->customer_name }} ({{ $customer->customer_code }})
                </option>
            @endforeach
        </select>
    </form>


    <!-- Display the table -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Payment Date</th>
                <th>Credit Payment ID</th>
                <th>Cash</th>
                <th>Card</th>
                <th>Cheque</th>
                <th>Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date }}</td>
                    <td>{{ $payment->credit_payment_id }}</td>
                    <td>{{ number_format($payment->cash_amount, 2) }}</td>
                    <td>{{ number_format($payment->card_amount, 2) }}</td>
                    <td>{{ number_format($payment->cheque_amount, 2) }}</td>
                    <td>{{ number_format($payment->payment_amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No payments found for the selected customer.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
