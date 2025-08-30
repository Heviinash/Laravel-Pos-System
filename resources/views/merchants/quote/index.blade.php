@extends('layouts.merchant.merchant')
@section('title','Quotation')
@section('content')
    <div class="container">
        <h1 class="my-4">Quotation</h1>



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
                            <th style="padding: 12px 15px; border: 1px solid #ddd;">Quantity</th>
                            <th style="padding: 12px 15px; border: 1px solid #ddd;">Price</th>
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

        <form action="{{ route('merchants.quote.store') }}" method="POST" class="mt-4">
            @csrf

            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Quote Details</h3>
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
                            <label for="barcode-input">Enter Barcode</label>
                            <input type="text" id="barcode-input" class="form-control" placeholder="Scan or Enter Barcode">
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

                                const currentDate = new Date();


                                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                                const formattedDate = currentDate.toLocaleDateString(undefined, options);

                                document.getElementById('sales_date').value = formattedDate;
                            </script>
                        </div>

                        <div class="col-md-4 form-group">
    <label for="quote_cust_name">Customer Name</label>

    <!-- Member Checkbox -->
    <div class="form-check mb-2">
        <input 
            type="checkbox" 
            id="member_checkbox" 
            class="form-check-input">
        <label for="member_checkbox" class="form-check-label">Member</label>
    </div>

    <!-- Text Field (Default) -->
    <input 
        type="text" 
        id="customer_name_textfield" 
        name="quote_cust_name" 
        class="form-control" 
        placeholder="Enter customer name" 
        value="{{ old('quote_cust_name') }}">

    <!-- Dropdown Menu (Hidden by Default) -->
    <select 
        id="customer_name_dropdown" 
        name="quote_cust_name" 
        class="form-control" 
        style="display: none;">
        <option value="" disabled selected>Select a customer</option>
        @foreach ($customers as $customer)
            <option 
                value="{{ $customer->customer_name }}" 
                data-code="{{ $customer->customer_code }}">
                {{ $customer->customer_name }} ({{ $customer->customer_code }})
            </option>
        @endforeach
    </select>

    <!-- Hidden Field for Customer Code -->
    <input 
        type="hidden" 
        id="customer_code_hidden" 
        name="quote_cust_code" 
        value="{{ old('quote_cust_code') }}">
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const checkbox = document.getElementById("member_checkbox");
        const textField = document.getElementById("customer_name_textfield");
        const dropdown = document.getElementById("customer_name_dropdown");
        const hiddenCode = document.getElementById("customer_code_hidden");

        // Toggle between text field and dropdown
        checkbox.addEventListener("change", function () {
            if (this.checked) {
                textField.style.display = "none";
                dropdown.style.display = "block";
            } else {
                textField.style.display = "block";
                dropdown.style.display = "none";
            }
        });

        // Update hidden field with customer code when dropdown changes
        dropdown.addEventListener("change", function () {
            const selectedOption = dropdown.options[dropdown.selectedIndex];
            hiddenCode.value = selectedOption.getAttribute("data-code");
        });
    });
</script>



                    
                    </div>


                    <h3 class="mt-5 mb-3">Quote Details</h3>

                    <div class="row">

                        <div class="col-md-4 form-group">
                            <label for="quote_version">Quote Version</label>
                            <input type="number" name="quote_version" class="form-control" id="quote_version" value="{{ $quote_version ?? 1 }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="quote_cust_address">Customer Address</label>
                            <textarea 
                                name="quote_cust_address" 
                                id="quote_cust_address" 
                                class="form-control" 
                                placeholder="Enter customer address"
                            >{{ old('quote_cust_address') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="quote_total_gst">Total GST</label>
                            <input 
                                type="number" 
                                step="0.01" 
                                name="quote_total_gst" 
                                id="quote_total_gst" 
                                class="form-control" 
                                placeholder="Enter total GST" 
                                value="{{ old('quote_total_gst', 0) }}"
                            >
                        </div>

                        <div class="form-group">
                            <label for="quote_valid_days">Valid Days</label>
                            <input 
                                type="number" 
                                name="quote_valid_days" 
                                id="quote_valid_days" 
                                class="form-control" 
                                placeholder="Enter number of valid days" 
                                value="{{ old('quote_valid_days') }}"
                            >
                        </div>

                        <div class="form-group">
                            <label for="quote_title">Quote Title</label>
                            <input 
                                type="text" 
                                name="quote_title" 
                                id="quote_title" 
                                class="form-control" 
                                placeholder="Enter quote title" 
                                value="{{ old('quote_title') }}"
                            >
                        </div>

                        <div class="form-group">
                            <label for="quote_header_text">Header Text</label>
                            <textarea 
                                name="quote_header_text" 
                                id="quote_header_text" 
                                class="form-control" 
                                placeholder="Enter header text"
                            >{{ old('quote_header_text') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="quote_footer_text">Footer Text</label>
                            <textarea 
                                name="quote_footer_text" 
                                id="quote_footer_text" 
                                class="form-control" 
                                placeholder="Enter footer text"
                            >{{ old('quote_footer_text') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="quote_status">Quote Status</label>
                            <select 
                                name="quote_status" 
                                id="quote_status" 
                                class="form-control"
                            >
                                <option value="A" {{ old('quote_status') === 'A' ? 'selected' : '' }}>Active</option>
                                <option value="C" {{ old('quote_status') === 'C' ? 'selected' : '' }}>Close</option>
                            </select>
                        </div>

                        <!-- Quote Subdetail Display -->
                        <div class="form-check mb-2">
                            <input 
                                type="checkbox" 
                                name="quote_subdetail_disp" 
                                id="quote_subdetail_disp" 
                                class="form-check-input" 
                                value="1" 
                                {{ old('quote_subdetail_disp', 0) == 1 ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="quote_subdetail_disp">Display Stock Subdetail</label>
                        </div>


                        <!-- Quote Tendered -->
                        <div class="form-check mb-2">
                            <input 
                                type="checkbox" 
                                name="quote_tendered" 
                                id="quote_tendered" 
                                class="form-check-input" 
                                value="1" 
                                {{ old('quote_tendered', 0) == 1 ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="quote_tendered">Tendered</label>
                        </div>

                        <div class="form-check mb-2">
                            <input 
                                type="checkbox" 
                                name="quote_total_amount_disp" 
                                id="quote_total_amount_disp" 
                                class="form-check-input" 
                                value="1" 
                                {{ old('quote_total_amount_disp', 0) == 1 ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="quote_total_amount_disp">Display Grand Total In Quote</label>
                        </div>



                    </div>


                    <div class="row">

                        <div class="col-md-4 form-group">
                            <label for="change_amount">Change</label>
                            <input type="number" name="change_amount" class="form-control" placeholder="Change Amount" id="change-amount" readonly>
                        </div>

                        

                        <div class="col-md-4 form-group">
                            <label for="quote_total_amount">Total Amount</label>
                            <input type="number" name="quote_total_amount" class="form-control" placeholder="Total Amount" value="{{ old('quote_total_amount') }}" id="total-amount" readonly>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="quote_grand_total">Grand Total</label>
                            <input type="number" name="quote_grand_total" class="form-control" placeholder="Grand Total" id="grand-total" value="{{ old('quote_grand_total') }}" readonly>
                        </div>


                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <button type="submit" class="btn btn-success">Complete Sale</button>
                        <button type="button" class="btn btn-primary" id="next-transaction-btn">Proceed Transaction</button>
                    </div>


                </div>
            </div>
        </form>

    </div>


    <script>
        

        // Function to calculate the change
        function calculateChange() {
            const grandTotal = parseFloat(document.getElementById('grand-total').value) || 0;  // Use grand_total for the calculation
            const cash = parseFloat(cashInput.value) || 0;
            const card = parseFloat(cardInput.value) || 0;
            const cheque = parseFloat(chequeInput.value) || 0;

            // Calculate change
            const change = (cash + card + cheque) - grandTotal;

            // Display the change (ensure it is not negative)
            changeInput.value = change >= 0 ? change.toFixed(2) : 0;
        }

        // Add event listeners to the payment method inputs
        cashInput.addEventListener('input', calculateChange);
        cardInput.addEventListener('input', calculateChange);
        chequeInput.addEventListener('input', calculateChange);
    </script>



    <script>


        // Add this block to check if the customer is a member
    document.getElementById('member_checkbox').addEventListener('change', function () {
        updateTotalAmount(); // Recalculate total amount when the checkbox is toggled
    });


        function updateTotalAmount() {
            let totalAmount = 0;
            const productRows = document.querySelectorAll('.product-row');
            productRows.forEach(row => {
                const quantity = parseInt(row.querySelector('.quantity').value) || 0;
                const sellingPrice = parseFloat(row.querySelector('.selling-price').value) || 0;
                totalAmount += quantity * sellingPrice;
            });

            document.getElementById('total-amount').value = totalAmount.toFixed(2);

            const isMember = document.getElementById('member_checkbox').checked;
            let grandTotal = totalAmount; // Set grand total initially as the regular total

            if (isMember) {
                grandTotal = grandTotal * 0.80; // Apply 20% discount if the customer is a member
            }

            // Update the grand total field with the calculated value
            document.getElementById('grand-total').value = grandTotal.toFixed(2);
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
                    <td>${data.data.selling_price}</td>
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





@endsection
