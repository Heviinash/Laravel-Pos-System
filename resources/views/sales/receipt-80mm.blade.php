<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Receipt - 80mm</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            font-size: 8px; /* Fixed font size */
            line-height: 1.4;
        }

        .receipt-container {
            width: 100%;
            max-width: 80mm;
            margin: 0 auto;
            padding: 0;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .details {
            margin: 10px 0;
        }

        .details p {
            margin: 2px 0;
        }

        .products {
            margin: 10px 0;
        }

        .product-row {
            margin-bottom: 10px;
        }

        .qty-price-total p {
            font-size: 12px;
            margin: 0;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
        }

        /* Align numeric fields to the right */
        .right-align {
            text-align: right;
        }

        .left-align {
            text-align: left;
        }

        /* Table Styles */
        .table {
            width: 100%;
            margin: 10px 0;
            border: none;
        }

        .table td, .table th {
            padding: 3px; /* Reduced padding */
            text-align: left;
            font-size: 12px; /* Ensure font size is consistent */
        }

        .table th {
            font-weight: bold;
            text-align: left;
        }

        .table td {
            text-align: left;
        }

        .table .right-align {
            text-align: right;
        }

        /* Limit width of columns */
        .table td, .table th {
            word-wrap: break-word;
            max-width: 25%; /* Adjust this as needed */
        }

        .table .right-align {
            width: 20%; /* Limit the width of the right-align column */
        }
    </style>
</head>
<body>
    <div class="receipt-container" >
        <!-- Company Details -->
        <div class="center">
            <!-- Add logo with fixed size suitable for 80mm receipt -->
            @if(!empty($merchant->merchant_logo) && file_exists(public_path('storage/' . $merchant->merchant_logo)))
                <img src="{{ asset('storage/' . $merchant->merchant_logo) }}" 
                    alt="Merchant Logo" 
                    style="max-width: 60px; height: 45px; object-fit: contain; filter: grayscale(100%);">
            @endif
        </div>

        <div class="center">
            <p class="bold" style="font-size:8px;">{{ $merchant->name }}</p>
            <p style="font-size:8px;">{{ $merchant->address }}</p>
            <p style="font-size:8px;">{{ $merchant->phone_number }}</p>
            <p style="font-size:8px;">{{ $merchant->email }}</p>
        </div>


        <!-- Invoice Details -->
        <div class="center">
            <p class="bold">Receipt No: {{ $salesHeader->sales_id }} <span class="right-align">Date: {{ now()->format('Y-m-d H:i') }}</span></p>
        </div>

        <div class="line"></div>

        <!-- Products -->
        <table class="table">
            <thead>
                <tr>
                    <th>Barcode</th>
                    <th>Product</th>
                    <th class="right-align">Qty</th>
                    <th class="right-align">Unit Price</th>
                    <th class="right-align">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($salesDetails as $detail)
                    <tr>
                        <td>{{ $detail->barcode }}</td>
                        <td>{{ $detail->product_name }}</td>
                        <td class="right-align">{{ $detail->product_quantity }}</td>
                        <td class="right-align">{{ number_format($detail->selling_price, 2) }}</td>
                        <td class="right-align">{{ number_format($detail->product_quantity * $detail->selling_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="line"></div>

        <!-- Subtotal, Discount, Tax, and Total -->
        <table class="table">
            <tr>
                <td class="bold right-align">Total:</td>
                <td class="bold right-align">RM{{ number_format($salesHeader->total_amount, 2) }}</td>
                
            </tr>

            <tr>
                <td class="bold right-align">Grand Total:</td>
                <td class="bold right-align">RM{{ number_format($salesHeader->grand_total, 2) }}</td>
                
            </tr>


            <tr>
                <td class="bold right-align">Cash:</td>
                <td class="bold right-align">RM{{ number_format($salesHeader->cash_amount, 2) }}</td>
            </tr>

            <tr>
                <td class="bold right-align">Card:</td>
                <td class="bold right-align">RM{{ number_format($salesHeader->card_amount, 2) }}</td>
            </tr>

            <tr>
                <td class="bold right-align">Cheque:</td>
                <td class="bold right-align">RM{{ number_format($salesHeader->cheque_amount, 2) }}</td>
            </tr>

            <tr>
                <td class="bold right-align">Change:</td>
                <td class="bold right-align">RM{{ number_format(($salesHeader->cash_amount + $salesHeader->card_amount + $salesHeader->cheque_amount) - $salesHeader->grand_total, 2) }}</td>
            </tr>


            <tr>
                <p style="text-align:left; font-size: 10px;">Total Items: {{ count($salesDetails) }}</p>
                <p style="text-align:left; font-size: 10px;">Total Quantity: {{ $salesDetails->sum('product_quantity') }}</p>
            </tr>
        </table>

        <div class="line"></div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your purchase!</p>
            <p>For returns, please refer to our policy.</p>
            <p>Company Contact: {{ $merchant->email }} / {{ $merchant->phone_number }}</p>
            @if ($receiptConfig && $receiptConfig->terms_conditions)
                <p class="bold">Terms & Conditions:</p>
                <p>{{ $receiptConfig->terms_conditions }}</p>
            @endif
        </div>
    </div>
</body>
</html>
