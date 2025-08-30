@extends('layouts.merchant.merchant')
@section('title','Credit Payment')
@section('content')
<h2>Payment Received Entry</h2>
<div class="container">
    
    <div style="display: flex; align-items: center;">
        <h4 style="margin: 0;">Customer Details</h4>
        <hr style="flex-grow: 1; margin: 0 10px; border: 1px solid #000;">
    </div>

    
    <form action="{{ route('merchants.creditpayment.pay') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="customer_name">Select Customer:</label>
            <select id="customer_name" name="customer_name" class="form-control" required>
                <option value="">-- Select --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer }}" >{{ $customer }}</option>
                @endforeach
            </select>
        </div>

        <div id="credit_sales_list" style="display: none;">
            <label for="credit_sales_id">Select Credit Sale:</label>
            <select id="credit_sales_id" name="credit_sales_id" class="form-control" required>
                <option value="">-- Select --</option>
            </select>
        </div>

        <div id="credit_sale_details" style="display: none; margin-top: 20px;">
            <h4>Selected Credit Sale Details</h4>
            <p id="credit_sale_text"></p>
        </div>



        <div id="payments_table" style="display: none;" class="mt-4">
        <div style="display: flex; align-items: center;">
            <h4 style="margin: 0;">Payment History</h4>
            <hr style="flex-grow: 1; margin: 0 10px; border: 1px solid #000;">
        </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Payment Amount</th>
                        <th>Payment Date</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody id="payments_table_body">
                    <!-- Payment details will be dynamically inserted here -->
                </tbody>
            </table>
        </div>

        <button type="button" id="fetch_table" class="btn btn-info mt-3" style="display: none;">View Payment History</button>



        <div style="display: flex; align-items: center;">
            <h4 style="margin: 0;">Payment Details</h4>
            <hr style="flex-grow: 1; margin: 0 10px; border: 1px solid #000;">
        </div>
        <div class="form-group">
            <label for="payment_amount">Payment Amount:</label>
            <input type="number" id="payment_amount" name="payment_amount" class="form-control" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="remarks">Remarks (Optional):</label>
            <textarea id="remarks" name="remarks" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit Payment</button>

        
    </form>

    
</div>


<script>
    document.getElementById('customer_name').addEventListener('change', function () {
    const customerName = this.value;

    if (customerName) {
        fetch('{{ route('merchants.creditpayment.fetchDetails') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ customer_name: customerName }),
        })
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                const creditSalesDropdown = document.getElementById('credit_sales_id');
                creditSalesDropdown.innerHTML = '<option value="">-- Select --</option>'; // Clear existing options

                // Loop through each credit sale and add options to the dropdown
                data.forEach(record => {
                    const option = document.createElement('option');
                    option.value = record.id;
                    option.textContent = `Credit Sale ${record.credit_sales_id} | Outstanding: ${record.outstanding_amount} | Total: ${record.total_amount}`;
                    creditSalesDropdown.appendChild(option);
                });

                document.getElementById('credit_sales_list').style.display = 'block';
                document.getElementById('credit_sale_details').style.display = 'none'; // Hide the details initially
            }
        })
        .catch(error => console.error('Error fetching credit sales records:', error));
    } else {
        document.getElementById('credit_sales_list').style.display = 'none';
        document.getElementById('credit_sale_details').style.display = 'none';
    }
});

// Display details of the selected credit sale
document.getElementById('credit_sales_id').addEventListener('change', function () {
    const selectedCreditSaleId = this.value;
    const customerName = document.getElementById('customer_name').value;

    if (selectedCreditSaleId && customerName) {
        fetch('{{ route('merchants.creditpayment.fetchDetails') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ customer_name: customerName }),
        })
        .then(response => response.json())
        .then(data => {
            const selectedSale = data.find(record => record.id == selectedCreditSaleId);
            
            if (selectedSale) {
                // Display the details of the selected credit sale
                const creditSaleDetails = document.getElementById('credit_sale_details');
                const creditSaleText = document.getElementById('credit_sale_text');
                
                creditSaleText.textContent = ` Credit Sales ID ${selectedSale.credit_sales_id} | Balance Amount: ${selectedSale.outstanding_amount} | Total Purchase: ${selectedSale.total_amount}`;
                creditSaleDetails.style.display = 'block';
            }
        })
        .catch(error => console.error('Error fetching selected credit sale details:', error));
    } else {
        document.getElementById('credit_sale_details').style.display = 'none'; // Hide details if no credit sale is selected
    }
});


    document.getElementById('credit_sales_id').addEventListener('change', function () {
        const selectedCreditSale = this.value;

        if (selectedCreditSale) {
            document.getElementById('fetch_table').style.display = 'block';
        } else {
            document.getElementById('fetch_table').style.display = 'none';
        }
    });

    document.getElementById('fetch_table').addEventListener('click', function () {
        const customerName = document.getElementById('customer_name').value;
        const creditSalesId = document.getElementById('credit_sales_id').value;

        if (customerName && creditSalesId) {
            const payments = @json($payments);

            const filteredPayments = payments.filter(payment => 
                payment.customer_name === customerName && payment.credit_sales_id == creditSalesId
            );

            const tableBody = document.getElementById('payments_table_body');
            tableBody.innerHTML = ''; // Clear existing rows

            filteredPayments.forEach(payment => {
                const row = `<tr>
                    <td>RM ${payment.payment_amount}</td>
                    <td>${payment.payment_date}</td>
                    <td>${payment.remarks}</td>
                </tr>`;
                tableBody.innerHTML += row;
            });

            document.getElementById('payments_table').style.display = 'block';
        }
    });



// Update payment details when a credit sale is selected
document.getElementById('credit_sales_id').addEventListener('change', function () {
    const selectedCreditSale = this.value;
    
    if (selectedCreditSale) {
        fetch('{{ route('merchants.creditpayment.fetchDetails') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ credit_sales_id: selectedCreditSale }),
        })
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                const creditSale = data[0]; // Assuming only one record will match
                // Update the content of the 'details' section
                document.getElementById('credit_sales_id_text').textContent = creditSale.id;
                document.getElementById('total_amount').textContent = creditSale.total_amount;
                document.getElementById('outstanding_amount').textContent = creditSale.outstanding_amount;

                // Display the details section
                document.getElementById('details').style.display = 'block'; // Show details
            }
        })
        .catch(error => console.error('Error fetching credit sale details:', error));
    } else {
        // Hide details section if no credit sale is selected
        document.getElementById('details').style.display = 'none';
    }
});


</script>
@endsection
