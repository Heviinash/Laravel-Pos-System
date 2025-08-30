@extends('layouts.merchant.merchant')

@section('title','Customer Statement Accounts')

@section('content')
<div class="container">
    <h2>Customer Statement Accounts</h2>

    <div class="mb-3">
        <label for="customer" class="form-label">Select Customer:</label>
        <select id="customer" class="form-control">
            <option value="">-- Select Customer --</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->customer_code }}">{{ $customer->customer_name }} ({{ $customer->customer_code }})</option>
            @endforeach
        </select>
    </div>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>Description</th>
                <th>Credit</th>
                <th>Debit</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody id="statement-body">
            <tr>
                <td colspan="5" class="text-center">Select a customer to view statement</td>
            </tr>
        </tbody>
    </table>
</div>

<script>

function formatDate(dateStr) {
    let date = new Date(dateStr);
    let day = ("0" + date.getDate()).slice(-2); // Ensure 2-digit day
    let month = ("0" + (date.getMonth() + 1)).slice(-2); // Ensure 2-digit month
    let year = date.getFullYear().toString().slice(-2); // Get last 2 digits of the year
    let hours = date.getHours();
    let minutes = ("0" + date.getMinutes()).slice(-2); // Ensure 2-digit minutes
    let seconds = ("0" + date.getSeconds()).slice(-2); // Ensure 2-digit seconds
    let ampm = hours >= 12 ? 'PM' : 'AM'; // Determine AM or PM
    hours = hours % 12; // Convert to 12-hour format
    hours = hours ? ("0" + hours).slice(-2) : 12; // Hour '0' is '12' in 12-hour format

    return `${day}/${month}/${year} ${hours}:${minutes}:${seconds} ${ampm}`; // Include seconds
}

document.getElementById('customer').addEventListener('change', function() {
    let customerCode = this.value;
    let statementBody = document.getElementById('statement-body');

    if (customerCode) {
        fetch("{{ route('merchant.customer.statement.fetch') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ customer_code: customerCode })
        })
        .then(response => response.json())
        .then(data => {
            statementBody.innerHTML = "";

            // Convert the object into an array
            let statements = Object.values(data.statements); // This converts object to an array

            // Sort statements by 'created_at' (Date field)
            statements.sort((a, b) => {
                return new Date(a.created_at) - new Date(b.created_at); // Ascending order (earliest first)
            });

            let balance = 0; // Initialize balance

            if (statements.length > 0) {
                statements.forEach(row => {
                    let creditAmount = row.type === 'credit' && row.amount > 0 ? row.amount : '';
                    let debitAmount = row.type === 'debit' && row.amount < 0 ? Math.abs(row.amount) : ''; // Ensure debit is positive

                    // Update balance based on credit and debit amounts
                    if (row.type === 'credit') {
                        balance += row.amount; // Add credit to balance
                    } else if (row.type === 'debit') {
                        balance -= Math.abs(row.amount); // Subtract debit from balance
                    }

                    // For deposit (which is 'debit' type in the backend), display in the Debit column
                    if (row.description.startsWith('Deposit for')) {
                        debitAmount = Math.abs(row.amount); // Ensure deposit shows in debit column as positive
                    }

                    let tr = `<tr>
                        <td>${formatDate(row.created_at)}</td>
                        <td>${row.reference}</td>
                        <td>${row.description}</td>
                        <td>${creditAmount > 0 ? creditAmount : ''}</td>
                        <td>${debitAmount > 0 ? debitAmount : ''}</td> <!-- Ensure debit value shows correctly -->
                        <td>${balance}</td> <!-- Show running balance -->
                    </tr>`;
                    statementBody.innerHTML += tr;
                });
            } else {
                statementBody.innerHTML = `<tr><td colspan="6" class="text-center">No records found</td></tr>`;
            }
        })
        .catch(error => console.error('Error fetching data:', error));
    }
});



</script>

@endsection
