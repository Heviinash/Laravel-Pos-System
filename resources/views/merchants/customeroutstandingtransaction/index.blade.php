@extends('layouts.merchant.merchant')

@section('title', 'Customer Outstanding Transaction')

@section('content')
<div class="container">
    <h2>Customer Outstanding Transactions</h2>

    <div class="form-group">
        <label for="customer">Select Customer:</label>
        <select id="customer" class="form-control">
            <option value="">-- Select Customer --</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->customer_code }}">{{ $customer->customer_name }} ({{ $customer->customer_code }})</option>
            @endforeach
        </select>
    </div>

    <div id="transactions">
        <h3>< 30 Days</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Credit Sales ID</th>
                    <th>Transaction Date</th>
                    <th>Due Date Term</th>
                    <th>Outstanding Amount</th>
                </tr>
            </thead>
            <tbody id="category1"></tbody>
        </table>

        <h3>31 - 60 Days</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Credit Sales ID</th>
                    <th>Transaction Date</th>
                    <th>Due Date Term</th>
                    <th>Outstanding Amount</th>
                </tr>
            </thead>
            <tbody id="category2"></tbody>
        </table>

        <h3>> 60 Days</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Credit Sales ID</th>
                    <th>Transaction Date</th>
                    <th>Due Date Term</th>
                    <th>Outstanding Amount</th>
                </tr>
            </thead>
            <tbody id="category3"></tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('customer').addEventListener('change', function() {
        let customerCode = this.value;

        if (customerCode) {
            fetch("{{ route('customer.outstanding.transactions.fetch') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ customer_code: customerCode })
            })
            .then(response => response.json())
            .then(data => {
                // Clear previous data
                document.getElementById('category1').innerHTML = "";
                document.getElementById('category2').innerHTML = "";
                document.getElementById('category3').innerHTML = "";

                // Populate tables
                populateTable('category1', data.category1);
                populateTable('category2', data.category2);
                populateTable('category3', data.category3);
            });
        }
    });

    function populateTable(categoryId, data) {
        let tableBody = document.getElementById(categoryId);
        data.forEach(transaction => {
            let row = `<tr>
                <td>${transaction.customer_name}</td>
                <td>${transaction.credit_sales_id}</td>
                <td>${transaction.credit_transaction_date_time}</td>
                <td>${transaction.due_date_term}</td>
                <td>${transaction.outstanding_amount}</td>
            </tr>`;
            tableBody.innerHTML += row;
        });
    }
</script>

@endsection
