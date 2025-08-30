@extends('layouts.merchant.merchant')
@section('title','Quotation Report')
@section('content')
<div class="container mt-4">
    <h1>Quotation Reporting</h1>
    <form method="POST" action="{{ route('merchants.quotereport.generate') }}">
    @csrf
    <div class="form-group">
        <label for="start_date">Start Date</label>
        <input type="date" id="start_date" name="start_date" class="form-control" required>
    </div>
    <div class="form-group">
        <label for="end_date">End Date</label>
        <input type="date" id="end_date" name="end_date" class="form-control" required>
    </div>
    <div class="form-group">
        <label for="quote_status">Quote Status</label>
        <select id="quote_status" name="quote_status" class="form-control" required>
            <option value="all">All</option>
            <option value="open">Open</option>
            <option value="close">Close</option>
        </select>
    </div>
    <div class="form-group">
    <label for="quote_cust_name">Customer Name:</label>
    <label for="customer_code">Customer:</label>
    <select name="customer_code">
        <option value="">All Customers</option>
        @foreach($customers as $customer)
            <option value="{{ $customer->customer_code }}">
                {{ $customer->customer_name }} ({{ $customer->customer_code }})
            </option>
        @endforeach
    </select>
    </div>
    <div class="form-group">
        <label for="report_type">Report Type</label>
        <select id="report_type" name="report_type" class="form-control" required>
            <option value="summary">Summary</option>
            <option value="detailed">Detailed</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Generate Report</button>
</form>

</div>
@endsection
