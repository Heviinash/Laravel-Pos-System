@extends('layouts.merchant.merchant')
@section('title','Credit Payment')
@section('content')

<h2>Payment Received Entry</h2>
<br>
<div class="container">
    
    <div style="display: flex; align-items: center;">
        <h4 style="margin: 0;">Customer Details</h4>
        <hr style="flex-grow: 1; margin: 0 10px; border: 1px solid #000;">
        
    </div>

    @if ($errors->has('error'))
        <div class="alert alert-danger">
            {{ $errors->first('error') }}
        </div>
    @endif

    <br>
    <form action="{{ route('merchants.creditpayment.pay') }}" method="POST">
        @csrf

        <div class="row">

        <div class="form-group col-md-4">
            <label for="customer_name">Select Customer:</label>
            <select id="customer_name" name="customer_name" class="form-control" required>
                <option value="">-- Select --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->customer_name }}" data-code="{{ $customer->customer_code }}">
                        {{ $customer->customer_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label for="customer_code">Customer Code:</label>
            <input type="text" id="customer_code" name="customer_code" class="form-control" readonly>
        </div>
        <script>
            document.getElementById('customer_name').addEventListener('change', function () {
                let selectedOption = this.options[this.selectedIndex];
                let customerCode = selectedOption.getAttribute('data-code');
                document.getElementById('customer_code').value = customerCode || '';
            });
        </script>


            <div class="form-group col-md-4">

            </div>

            <div class="form-group col-md-4">
                <div id="credit_sales_list" style="display: none;">
                    <label for="credit_sales_id">Select Credit Sale:</label>
                    <select id="credit_sales_id" name="credit_sales_id" class="form-control" required>
                        <option value="">-- Select --</option>
                    </select>
                </div>
            </div>
        
        </div>
        
        <div class="row">

            <div id="credit_sale_details" style="display: none; margin-top: 20px;">
                <div style="display: flex; align-items: center;" >
                    <h4 style="margin: 0;">Credit Sales Details</h4>
                    <hr style="flex-grow: 1; margin: 0 10px; border: 1px solid #000;">
                </div>
                <br>
            <div class="row">
                <div class="form-group col-md-4">
                    <label for="credit_sales_id_display">Credit Sales ID:</label>
                    <input type="text" id="credit_sales_id_display" class="form-control" readonly>
                </div>
                <div class="form-group col-md-4">
                    <label for="balance_amount_display">Balance Amount(RM)</label>
                    <input type="text" id="balance_amount_display" class="form-control" readonly>
                </div>
                <div class="form-group col-md-4">
                    <label for="total_purchase_display">Total Purchase(RM)</label>
                    <input type="text" id="total_purchase_display" class="form-control" readonly>
                </div>
            </div>
            </div>
        
        </div>

        <div id="payments_table" style="display: none;" class="mt-4">
        <div style="display: flex; align-items: center;">
            <h4 style="margin: 0;">Payment History</h4>
            <hr style="flex-grow: 1; margin: 0 10px; border: 1px solid #000;">
        </div>
        <br>
        <table class="table table-bordered" style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; color: #333;">
            <thead>
                <tr style="background-color: #f4f4f4; text-align: center;">
                    <th style="padding: 12px; border: 1px solid #ddd; font-size: 14px; font-weight: bold;">Payment Amount</th>
                    <th style="padding: 12px; border: 1px solid #ddd; font-size: 14px; font-weight: bold;">Payment Date</th>
                    <th style="padding: 12px; border: 1px solid #ddd; font-size: 14px; font-weight: bold;">Remarks</th>
                </tr>
            </thead>
            <tbody id="payments_table_body" style="text-align: center; font-size: 13px;">
                <!-- Payment details will be dynamically inserted here -->
            </tbody>
        </table>

        </div>

        <div style="display: flex; justify-content: center; align-items: center; text-align: center;">
            <button type="button" id="fetch_table" class="btn btn-info mt-3" style="display: none;">View Payment History</button>
        </div>

        <br>


        <div style="display: flex; align-items: center;">
    <h4 style="margin: 0;">Payment Details</h4>
    <hr style="flex-grow: 1; margin: 0 10px; border: 1px solid #000;">
</div>
<br>
<div class="row">
    <!-- Payment Amount -->

    <div id="error-message"></div>

    <div class="form-group col-md-4">
        <label for="payment_amount">Payment Amount:</label>
        <input type="number" id="payment_amount" name="payment_amount" class="form-control" step="0.01" required>
    </div>

    <!-- Remarks -->
    <div class="form-group col-md-4">
        <label for="remarks">Remarks:</label>
        <textarea id="remarks" name="remarks" class="form-control" rows="3" required></textarea>
    </div>
</div>

<br>

    <!-- Additional Payment Details -->
    <div class="row">
        <!-- Cash Amount -->
        <div class="form-group col-md-4">
            <label for="cash_amount">Cash Amount:</label>
            <input type="number" id="cash_amount" name="cash_amount" class="form-control" step="0.01" value="0">
        </div>

        <!-- Cheque Amount -->
        <div class="form-group col-md-4">
            <label for="cheque_amount">Cheque Amount:</label>
            <input type="number" id="cheque_amount" name="cheque_amount" class="form-control" step="0.01" value="0">
        </div>

        <!-- Cheque Number -->
        <div class="form-group col-md-4">
            <label for="cheque_no">Cheque Number:</label>
            <input type="text" id="cheque_no" name="cheque_no" class="form-control">
        </div>
    </div>

    <div class="row">
        <!-- Cheque Bank Account -->
        <div class="form-group col-md-4">
            <label for="cheque_bank_acc">Cheque Bank Account:</label>
            <input type="text" id="cheque_bank_acc" name="cheque_bank_acc" class="form-control">
        </div>

        <!-- Card Amount -->
        <div class="form-group col-md-4">
            <label for="card_amount">Card Amount:</label>
            <input type="number" id="card_amount" name="card_amount" class="form-control" step="0.01" value="0">
        </div>

        <!-- Card Number -->
        <div class="form-group col-md-4">
            <label for="card_no">Card Number:</label>
            <input type="text" id="card_no" name="card_no" class="form-control">
        </div>
    </div>

    <div class="row">
        <!-- Card Type -->
        <div class="form-group col-md-4">
            <label for="card_type">Card Type:</label>
            <select id="card_type" name="card_type" class="form-control">
                <option value="" disabled selected>Select Card Type</option>
                <option value="Visa">Visa</option>
                <option value="MasterCard">MasterCard</option>
                <option value="Amex">American Express</option>
                <option value="Discover">Discover</option>
            </select>
        </div>
    </div>


        <button type="submit" class="btn btn-primary">Submit Payment</button>

        
    </form>

    
</div>

<script>
document.getElementById('payment_amount').addEventListener('input', function () {
    const paymentAmount = parseFloat(this.value) || 0;
    const balanceAmount = parseFloat(document.getElementById('balance_amount_display').value) || 0;

    const errorMessageDiv = document.getElementById('error-message');

    if (paymentAmount > balanceAmount) {
        errorMessageDiv.innerHTML = `
            <div class="alert alert-danger" style="margin-top: 10px; padding: 10px; border-radius: 5px; color: #fff; background-color: #dc3545; text-align: center;">
                Payment amount cannot exceed the balance amount. Please adjust your input.
            </div>
        `;
        document.getElementById('submit_button').disabled = true;
    } else {
        errorMessageDiv.innerHTML = ''; // Clear the error message
        document.getElementById('submit_button').disabled = false;
    }
});

</script>



<script>
    document.getElementById('payment_amount').addEventListener('input', validatePayment);
    document.getElementById('cash_amount').addEventListener('input', validatePayment);
    document.getElementById('cheque_amount').addEventListener('input', validatePayment);
    document.getElementById('card_amount').addEventListener('input', validatePayment);

    function validatePayment() {
        const paymentAmount = parseFloat(document.getElementById('payment_amount').value) || 0;
        const cashAmount = parseFloat(document.getElementById('cash_amount').value) || 0;
        const chequeAmount = parseFloat(document.getElementById('cheque_amount').value) || 0;
        const cardAmount = parseFloat(document.getElementById('card_amount').value) || 0;

        const total = cashAmount + chequeAmount + cardAmount;

        if (total !== paymentAmount) {
            document.getElementById('payment_amount').setCustomValidity(
                'The total of cash, cheque, and card amounts must equal the payment amount.'
            );
        } else {
            document.getElementById('payment_amount').setCustomValidity('');
        }
    }
</script>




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
                    option.textContent = `Credit Sale ${record.credit_sales_id}`;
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
                // Set the values in the input fields
                document.getElementById('credit_sales_id_display').value = selectedSale.credit_sales_id;
                document.getElementById('balance_amount_display').value = selectedSale.outstanding_amount;
                document.getElementById('total_purchase_display').value = selectedSale.total_amount;

                // Show the details section
                document.getElementById('credit_sale_details').style.display = 'block';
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
