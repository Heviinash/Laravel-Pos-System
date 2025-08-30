@extends('layouts.merchant.merchant')
@section('title','Credit Sales Screen')
@section('content')


    <!-- Include jQuery and jQuery UI -->
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <div class="container">
        <h1 class="my-4">Credit Sales</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Table to display the added products -->
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Product Field</h3>
            </div>
            <div class="card-body">
            <table class="table" style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                <thead style="background-color: #007bff; color: white; text-align: left; padding: 12px;">
                    <tr>
                        <th style="padding: 12px 15px; border: 1px solid #ddd;">Product Name</th>
                        <th style="padding: 12px 15px; border: 1px solid #ddd;">Qty</th>
                        <th style="padding: 12px 15px; border: 1px solid #ddd;">Price(RM)</th>
                    </tr>
                </thead>
                <tbody id="product-table-body">
                    @if (old('products'))
                            @foreach (old('products') as $index => $product)
                                <tr>
                                    <td>{{ $product['product_name'] }}</td>
                                    <td>
                                        <input type="number" class="form-control quantity" value="{{ $product['quantity'] }}" onchange="updateQuantityInHiddenField(this, {{ $index }})">
                                    </td>
                                    <td>{{ $product['selling_price'] }}</td>
                                </tr>
                            @endforeach
                        @endif
                </tbody>
            </table>
            </div>
        </div>

        <form action="{{ route('merchants.creditsales.store') }}" method="POST" class="mt-4">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Sales Details</h3>
                </div>
                <div class="card-body">

                    <div id="product-section">
                        @if (old('products'))
                                @foreach (old('products') as $index => $product)
                                    <div class="product-row">
                                        <div class="form-group" hidden>
                                            <input type="text" name="products[{{ $index }}][product_code]" class="form-control" value="{{ $product['product_code'] }}" required hidden>
                                        </div>
                                        <div class="form-group" hidden>
                                            <input type="text" name="products[{{ $index }}][barcode]" class="form-control" value="{{ $product['barcode'] }}" readonly>
                                        </div>
                                        <div class="form-group" hidden>
                                            <input type="text" name="products[{{ $index }}][product_name]" class="form-control" value="{{ $product['product_name'] }}" readonly>
                                        </div>
                                        <div class="form-group" hidden>
                                            <input type="number" name="products[{{ $index }}][quantity]" class="form-control quantity" value="{{ $product['quantity'] }}" required>
                                        </div>
                                        <div class="form-group" hidden>
                                            <input type="number" name="products[{{ $index }}][cost_price]" class="form-control" value="{{ $product['cost_price'] }}" required hidden>
                                        </div>
                                        <div class="form-group" hidden>
                                            <input type="number" name="products[{{ $index }}][selling_price]" class="form-control selling-price" value="{{ $product['selling_price'] }}" required>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                    </div>

                    <div class="row">

                            <div class="col-md-6 form-group">
                                <label for="barcode-input" class="col-md-3 col-form-label">Enter Barcode</label>
                                <div class="form-group">
                                    <input type="text" id="barcode-input" class="form-control" placeholder="Scan or Enter Barcode">
                                </div>
                            </div>


                            <div class="col-md-6 form-group">
                                <label for="merchant-name">Current Sales Person</label>
                                <input type="text" id="merchant-name" class="form-control col-md-4" value="{{ $merchantName }}" readonly>
                            </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="sales_date">Sales Date:</label>
                            <input type="text" id="sales_date" class="form-control" readonly>
                            <script>
                                // Get current date
                                const currentDate = new Date();

                                // Format the date as a readable string
                                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                                const formattedDate = currentDate.toLocaleDateString(undefined, options);

                                // Display the date in the textbox
                                document.getElementById('sales_date').value = formattedDate;
                            </script>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="customer_name">Customer Name</label>
                            <select name="customer_name" class="form-control" id="customer_name" required >
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->customer_name }}" data-code="{{ $customer->customer_code }}">
                                    {{ $customer->customer_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <script>
                            $(document).ready(function() {
                                // When customer is selected, update customer_code field
                                $("#customer_name").change(function() {
                                    const selectedCustomerName = $(this).val();
                                    const selectedCustomer = @json($customers).find(c => c.customer_name === selectedCustomerName);
                                    const customerCode = selectedCustomer ? selectedCustomer.customer_code : '';
                                    $("#customer_code").val(customerCode);
                                });
                            });
                        </script>



                            <div class="col-md-4 form-group">
                                <label for="customer_code">Customer Code</label>
                                <input type="text" id="customer_code" name="customer_code" class="form-control" readonly>
                            </div>


                    </div>

                    <h2 class="mt-5 mb-3">Deposit Details</h2>


                    <div class="row">
                    
                        <div class="col-md-4 form-group">
                            <label for="cash_amount">Cash Amount</label>
                            <input type="number" id="cash_amount" name="cash_amount" class="form-control" placeholder="Enter cash amount" value="{{ old('cash_amount') }}" required >
                        </div>

                    
                    </div>


                    <div class="row">
                        
                        <div class="col-md-4 form-group">
                            <label for="card_amount">Card Amount</label>
                            <input type="number" id="card_amount" name="card_amount" class="form-control" placeholder="Enter card amount" value="{{ old('card_amount') }}" required >
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="card_no">Card No</label>
                            <input type="text" placeholder="Card No"class="form-control ">
                            
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="card_type">Card Type</label>
                            <select id="card_type" name="card_type" class="form-control">
                                <option value="">Select Card Type</option>
                                <option value="Visa">Visa</option>
                                <option value="MasterCard">MasterCard</option>
                            </select>
                        </div>

                        

                    </div>

                    <div class="row">

                         <div class="col-md-4 form-group">
                            <label for="cheque_amount">Cheque Amount</label>
                            <input type="number" id="cheque_amount" name="cheque_amount" class="form-control" placeholder="Enter cheque amount" value="{{ old('cheque_amount') }}" required>
                        </div>



                        <div class="col-md-4 form-group">
                            <label for="bank_no">Account No</label>
                            <input type="text" placeholder="Account No"class="form-control ">
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="bank_type">Bank Type</label>
                            <select id="bank_type" name="bank_type" class="form-control">
                                <option value="">Select Bank</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4 form-group">
                            <label for="total_amount">Total Amount</label>
                            <input type="number" id="total-amount" name="total_amount" class="form-control" placeholder="Total Amount" readonly>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="outstanding_amount">Outstanding Amount</label>
                            <input type="number" id="outstanding_amount" name="outstanding_amount" class="form-control" placeholder="Outstanding Amount" readonly >
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="due_date_term">Payment Terms</label>
                            <select name="due_date_term" class="form-control">
                                <option value="Cash On Delivery">Cash On Delivery</option>
                                <option value="15 Days">15 Days</option>
                                <option value="30 Days">30 Days</option>
                                <option value="45 Days">45 Days</option>
                                <option value="60 Days">60 Days</option>
                                <option value="90 Days">90 Days</option>
                            </select>
                    
                        </div>




                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <button type="button" class="btn btn-warning" id="next-transaction-btn">Cancel Sale</button>

                        <button type="submit" class="btn btn-success" id="complete-sale-btn">Complete Sale</button>
                    </div>

                </div>
            </div>
        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
        // Set the initial value of the Outstanding Amount to the Total Amount
        const totalAmountField = document.getElementById('total-amount');
        const outstandingAmountField = document.getElementById('outstanding_amount');

        // Set the initial value
        const totalAmount = parseFloat(totalAmountField.value) || 0;
        outstandingAmountField.value = totalAmount.toFixed(2); // Default to Total Amount

        // Update Outstanding Amount when fields change
        function updateOutstandingAmount() {
            const totalAmount = parseFloat(totalAmountField.value) || 0;
            const cashAmount = parseFloat(document.getElementById('cash_amount').value) || 0;
            const cardAmount = parseFloat(document.getElementById('card_amount').value) || 0;
            const chequeAmount = parseFloat(document.getElementById('cheque_amount').value) || 0;

            // Calculate the outstanding amount
            const outstandingAmount = totalAmount - (cashAmount + cardAmount + chequeAmount);
            outstandingAmountField.value = outstandingAmount.toFixed(2);
        }

        // Add event listeners to update the outstanding amount when values change
        totalAmountField.addEventListener('input', updateOutstandingAmount);
        document.getElementById('cash_amount').addEventListener('input', updateOutstandingAmount);
        document.getElementById('card_amount').addEventListener('input', updateOutstandingAmount);
        document.getElementById('cheque_amount').addEventListener('input', updateOutstandingAmount);
    });

    </script>

    <script>
        
        function updateTotalAmount() {
            let totalAmount = 0;
            const productRows = document.querySelectorAll('.product-row');
            productRows.forEach(row => {
                const quantity = parseInt(row.querySelector('.quantity').value) || 0;
                const sellingPrice = parseFloat(row.querySelector('.selling-price').value) || 0;
                totalAmount += quantity * sellingPrice;
            });
            document.getElementById('total-amount').value = totalAmount.toFixed(2);
        }

        let debounceTimer;

document.getElementById('barcode-input').addEventListener('input', function (event) {
    const barcode = event.target.value.trim();

    // Clear the previous timer
    clearTimeout(debounceTimer);

    if (barcode.length > 0) {
        
        debounceTimer = setTimeout(() => {
            processBarcode(barcode); 
            event.target.value = ''; 
        }, 300); 
    }
});

function processBarcode(barcode) {
    fetch(`/products/details?barcode=${barcode}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const productSection = document.getElementById('product-section');
                const productIndex = productSection.children.length;

                // Create a new product row
                const productRow = document.createElement('div');
                productRow.classList.add('product-row');
                productRow.innerHTML = `
                    <div class="form-group" hidden>
                        <label for="product_code">Product Code</label>
                        <input type="text" name="products[${productIndex}][product_code]" class="form-control" value="${data.data.product_code}" required hidden>
                    </div>

                    <div class="form-group" hidden>
                        <label for="barcode">Barcode</label>
                        <input type="text" name="products[${productIndex}][barcode]" class="form-control" value="${data.data.barcode}" readonly>
                    </div>

                    <div class="form-group" hidden>
                        <label for="product_name">Product Name</label>
                        <input type="text" name="products[${productIndex}][product_name]" class="form-control" value="${data.data.short_name}" readonly>
                    </div>

                    <div class="form-group" hidden>
                        <label for="quantity">Quantity</label>
                        <input type="number" name="products[${productIndex}][quantity]" class="form-control quantity" value="1" required>
                    </div>

                    <div class="form-group" hidden>
                        <label for="cost_price">Cost Price</label>
                        <input type="number" name="products[${productIndex}][cost_price]" class="form-control" value="${data.data.cost_price}" required hidden>
                    </div>

                    <div class="form-group" hidden>
                        <label for="selling_price">Selling Price</label>
                        <input type="number" name="products[${productIndex}][selling_price]" class="form-control selling-price" value="${data.data.selling_price}" required>
                    </div>
                `;

                // Add the row to the product section
                productSection.appendChild(productRow);

                // Update the product table
                const tableBody = document.getElementById('product-table-body');
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${data.data.short_name}</td>
                    <td><input type="number" class="form-control quantity" value="1" onchange="updateQuantityInHiddenField(this, ${productIndex})"></td>
                    <td style="text-align:right;">RM ${data.data.selling_price}</td>
                `;
                tableBody.appendChild(row);

                // Update the total amount
                updateTotalAmount();
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error('Error:', error));
}``

        function updateQuantityInHiddenField(input, productIndex) {
            const quantity = input.value;
            const hiddenQuantityInput = document.querySelector(`input[name="products[${productIndex}][quantity]"]`);
            if (hiddenQuantityInput) {
                hiddenQuantityInput.value = quantity;
            }
            updateTotalAmount();
        }

        document.addEventListener('input', function (event) {
            if (event.target.classList.contains('quantity') || event.target.classList.contains('selling-price')) {
                updateTotalAmount();
            }
        }); 

        document.getElementById('next-transaction-btn').addEventListener('click', function() {

            // Reload the page to reset everything
            location.reload();
        });

    </script>



<script>
    document.getElementById('customer_name').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const customerCode = selectedOption.getAttribute('data-code');
        document.getElementById('customer_code').value = customerCode || '';
    });
</script>


@endsection
