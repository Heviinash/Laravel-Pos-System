@extends('layouts.merchant.merchant')

@section('title', 'Stock Entry')

@section('content')
    <div class="container mt-3">

        <h2>
            Stock Entry
        </h2>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Stock Entry Form -->
        <form action="{{ route('stock.store') }}" method="POST">
            @csrf
        <div class="row">
            <!-- Delivery Order Number -->
            <div class="col-md-6">
                <label for="delivery_order_number" class="form-label">Delivery Order Number<small class="text-muted"> *Only fill for first time entry</small></label>
                <input type="text" class="form-control" id="delivery_order_number" name="delivery_order_number">
            </div>

            <!-- Invoice Number -->
            <div class="col-md-6">
                <label for="invoice_number" class="form-label">Invoice Number<small class="text-muted"> *Only fill for first time entry</small></label>
                <input type="text" class="form-control" id="invoice_number" name="invoice_number">
            </div>

            <!-- Purchase Order Number -->
            <div class="col-md-6">
                <label for="purchase_order_number" class="form-label">Purchase Order Number<small class="text-muted"> *Only fill for first time entry</small></label>
                <input type="text" class="form-control" id="purchase_order_number" name="purchase_order_number">
            </div>

            <!-- Remarks -->
            <div class="col-md-6">
                <label for="remarks" class="form-label">Remarks<small class="text-muted"> *Only fill for first time entry</small></label>
                <textarea class="form-control" id="remarks" name="remarks"></textarea>
            </div>

            <h3>
                Product
            </h3>

            <!-- Supplier Selection -->
            <div class="col-md-6">
                <label for="supplier_id" class="form-label">Supplier</label>
                <select class="form-control" id="supplier_id" name="supplier_id" required>
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->supp_name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Barcode -->
            <div class="col-md-6">
                <label for="barcode" class="form-label">Barcode</label>
                <input type="text" class="form-control" id="barcode" name="barcode" required>
            </div>

            <!-- Description (Read-Only) -->
            <div class="col-md-6">
                <label for="description" class="form-label">Description</label>
                <input type="text" class="form-control" id="description" name="description" readonly>
            </div>

            <!-- Quantity -->
            <div class="col-md-6">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" class="form-control" id="quantity" name="quantity" required>
            </div>

            <!-- Unit Cost -->
            <div class="col-md-6">
                <label for="unit_cost" class="form-label">Unit Cost</label>
                <input type="number" class="form-control" id="unit_cost" name="unit_cost" required>
            </div>

            <!-- Item Sub Total (Read-Only) -->
            <div class="col-md-6">
                <label for="item_sub_total" class="form-label">Item Sub Total</label>
                <input type="text" class="form-control" id="item_sub_total" name="item_sub_total" readonly>
            </div>
        </div>

            <br>
            <!-- Submit Button -->
            <div style="text-align:center;">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>


        </form>
    </div>

    <script>
        // Fetch product description based on barcode input
        document.getElementById('barcode').addEventListener('input', function() {
            let barcode = this.value;
            fetch(`/merchant/stock-entry/fetch-product/${barcode}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('description').value = data.data.short_name;
                    } else {
                        document.getElementById('description').value = '';
                    }
                });
        });

        // Calculate item subtotal based on quantity and unit cost
        function calculateItemSubTotal() {
            let quantity = document.getElementById('quantity').value;
            let unitCost = document.getElementById('unit_cost').value;
            let itemSubTotal = quantity * unitCost;
            document.getElementById('item_sub_total').value = itemSubTotal.toFixed(2);
        }

        // Add event listeners for dynamic calculation
        document.getElementById('quantity').addEventListener('input', calculateItemSubTotal);
        document.getElementById('unit_cost').addEventListener('input', calculateItemSubTotal);
    </script>
@endsection
