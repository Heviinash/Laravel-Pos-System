@extends('layouts.merchant.merchant')

@section('title','Customer Report')


<style>
.sales-records {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Optional: adds a subtle shadow */
}

.sales-records th, .sales-records td {
    padding: 12px 15px;
    text-align: left;
    border: 1px solid #ddd;
    font-size: 14px;
}

.sales-records th {
    background-color: #4CAF50; /* Green background for header */
    color: white;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.sales-records tr:nth-child(even) {
    background-color: #f9f9f9; /* Light gray for even rows */
}

.sales-records tr:nth-child(odd) {
    background-color: #ffffff; /* White for odd rows */
}

.sales-records tr:hover {
    background-color: #e1f7e1; /* Light green on hover */
}

.sales-records td {
    color: #333;
}

.sales-records caption {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 15px;
    color: #333;
}

.sales-records .total {
    font-weight: bold;
    color: #4CAF50;
    font-size: 16px;
}

.sales-records .grand-total {
    font-size: 16px;
    background-color: #dff0d8; /* Soft green background for grand total rows */
    font-weight: bold;
}

.sales-records th, .sales-records td {
    border: 1px solid #ddd;
}

.sales-records th {
    background-color: #4CAF50; /* Green background for header */
    color: white;
}



.credit-sales-records th, .credit-sales-records td {
    padding: 12px 15px;
    text-align: left;
    border: 1px solid #ddd;
    font-size: 14px;
}

/* Adjust Date column width */
.credit-sales-records th:nth-child(2), 
.credit-sales-records td:nth-child(2) {
    min-width: 120px; /* Set a minimum width for the Date column */
}

/* Other styles remain the same */
.credit-sales-records th {
    background-color: #007bff; /* Blue background for header */
    color: white;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.credit-sales-records tr:nth-child(even) {
    background-color: #f9f9f9; /* Light gray for even rows */
}

.credit-sales-records tr:nth-child(odd) {
    background-color: #ffffff; /* White for odd rows */
}

.credit-sales-records tr:hover {
    background-color: #e1f7ff; /* Light blue on hover */
}

.credit-sales-records td {
    color: #333;
}

.credit-sales-records caption {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 15px;
    color: #333;
}

.credit-sales-records .grand-total {
    font-size: 16px;
    background-color: #d1ecf1; /* Soft blue background for grand total rows */
    font-weight: bold;
}




</style>




@section('content')
<div class="container">
    <h2>Customer Report</h2>

    <label for="customer">Select Customer:</label>
    <select id="customer" class="form-control">
        <option value="">-- Select Customer --</option>
        @foreach($customers as $customer)
            <option value="{{ $customer->customer_name }}">{{ $customer->customer_name }}</option>
        @endforeach
    </select>

    <div id="customer-details" class="mt-4"></div>
</div>

<script>
    document.getElementById('customer').addEventListener('change', function() {
        let customerName = this.value;

        if (customerName) {
            fetch("{{ route('merchant.customersreport.fetchData') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ customer_name: customerName })
            })
            .then(response => response.json())
            .then(data => {
                let details = `<h4>Customer Details</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="customer_code"><strong>Customer Code:</strong></label>
                                <input type="text" id="customer_code" class="form-control" value="${data.customer.customer_code}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="customer_name"><strong>Customer Name:</strong></label>
                                <input type="text" id="customer_name" class="form-control" value="${data.customer.customer_name}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="active"><strong>Active:</strong></label>
                                <input type="text" id="active" class="form-control" value="${data.customer.active ? 'Yes' : 'No'}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="corporate"><strong>Corporate:</strong></label>
                                <input type="text" id="corporate" class="form-control" value="${data.customer.corporate ? 'Yes' : 'No'}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="cash"><strong>Cash:</strong></label>
                                <input type="text" id="cash" class="form-control" value="${data.customer.cash ? 'Yes' : 'No'}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="term"><strong>Term:</strong></label>
                                <input type="text" id="term" class="form-control" value="${data.customer.term ? 'Yes' : 'No'}" readonly>
                            </div>
                        </div>`;


                details += `<br><h4>Sales Records</h4>
                            <table class="sales-records">
                            
                                <thead>
                                    <tr>
                                        <th>Sales ID</th>
                                        <th>Date</th>
                                        <th>Grand Total</th>
                                        <th>Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>`;
                data.sales.forEach(sale => {

                    let date = new Date(sale.transaction_date_time);
                    let formattedDate = `${("0" + date.getDate()).slice(-2)}-${("0" + (date.getMonth() + 1)).slice(-2)}-${date.getFullYear().toString().slice(-2)}`;


                    details += `<tr>
                                    <td>${sale.sales_id}</td>
                                    <td>${formattedDate}</td>
                                    <td>RM ${sale.grand_total}</td>
                                    <td>RM ${sale.total_amount}</td>
                                </tr>`;
                });
                details += `</tbody></table>`;


                details += `<br><h4>Credit Sales Records</h4>
                            <table class="credit-sales-records">
                                <thead>
                                    <tr>
                                        <th>Credit Sales ID</th>
                                        <th>Date</th>
                                        <th>Total Amount</th>
                                        <th>Outstanding Amount</th>
                                        <th>Due Date Term</th>
                                        <th>Last Payment Date</th>
                                    </tr>
                                </thead>
                                <tbody>`;
                data.creditSales.forEach(credit => {
                    let date = new Date(credit.credit_transaction_date_time);
                    let formattedDate = `${("0" + date.getDate()).slice(-2)}-${("0" + (date.getMonth() + 1)).slice(-2)}-${date.getFullYear().toString().slice(-2)}`;

                    let updatedAt = new Date(credit.updated_at);
                    let formattedUpdatedAt = `${("0" + updatedAt.getDate()).slice(-2)}/${("0" + (updatedAt.getMonth() + 1)).slice(-2)}/${updatedAt.getFullYear().toString().slice(-2)} ${("0" + updatedAt.getHours()).slice(-2)}:${("0" + updatedAt.getMinutes()).slice(-2)}:${("0" + updatedAt.getSeconds()).slice(-2)}`;


                    details += `<tr>
                                    <td>${credit.credit_sales_id}</td>
                                    <td>${formattedDate}</td>
                                    <td>RM ${credit.total_amount}</td>
                                    <td>${parseFloat(credit.outstanding_amount) === 0 ? 'Paid' : 'RM ' + credit.outstanding_amount}</td>
                                    <td>${credit.due_date_term}</td>
                                    <td>${formattedUpdatedAt}</td>
                                </tr>`;
                });
                details += `</tbody></table>`;


                document.getElementById('customer-details').innerHTML = details;
            });
        } else {
            document.getElementById('customer-details').innerHTML = "";
        }
    });
</script>


@endsection
