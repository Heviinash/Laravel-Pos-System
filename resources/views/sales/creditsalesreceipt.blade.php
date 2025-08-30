<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Receipt</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            font-size: {{ $receiptConfig->font_size }}px; /* Dynamically set font size */
        }

        .receipt-container {
            width: 90%;
            margin: 0;
            padding: 30px;
            background-color: #fff;
            border: 1px solid #e0e0e0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            font-size: {{ $receiptConfig->font_size }}px; /* Apply font size in container */
        }

        .company-details {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .company-details .left {
            text-align: left;
        }

        .company-details h1 {
            font-size: 36px;
            color: #2c3e50;
            margin: 0;
            font-weight: bold;
            text-align: right;
            flex: 1;
        }

        .company-details p {
            font-size: 16px;
            color: #34495e;
            margin: 5px 0;
        }

        .heading {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 40px;
        }

        .heading h2 {
            font-size: 30px;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .heading p {
            font-size: 16px;
            color: #7f8c8d;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .details-table th, .details-table td {
            padding: 15px;
            border: 1px solid #e0e0e0;
            text-align: left;
            font-size: {{ $receiptConfig->font_size }}px; /* Apply font size in container */
        }

        .details-table th {
            background-color: #ecf0f1;
            font-weight: bold;
            color: #2c3e50;
        }

        .details-table td {
            color: #34495e;
        }

        .details-table td:nth-child(2) {
            text-align: center; /* Center align the Qty column */
        }

        .details-table td:nth-child(3),
        .details-table td:nth-child(4) {
            text-align: right; /* Right align the Price and Total Price columns */
        }

        .total-price {
            text-align: right;
            margin-top: 20px;
            font-size: 20px;
        }

        .total-price p {
            font-weight: bold;
            color: #2c3e50;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #7f8c8d;
        }

        .footer p {
            margin: 0;
        }

        .terms-conditions {
            text-align: center;
            margin-top: 40px;
            color: #7f8c8d;
            font-size: {{ $receiptConfig->font_size }}px; /* Ensure font size is consistent */
        }

        .company-details .logo {
            max-width: 120px; /* Fixed size for the logo */
            height: auto;
            margin-right: 15px; /* Spacing between logo and text */
        }

    </style>
</head>
<body>
    <div class="receipt-container">

        <!-- Company Details -->
        <div class="company-details">
            <div class="left">
                @if(!empty($merchant->merchant_logo) && file_exists(public_path('storage/' . $merchant->merchant_logo)))
                    <img src="{{ asset('storage/' . $merchant->merchant_logo) }}" alt="Merchant Logo" style="width: 100px; height: 100px; object-fit: contain;">
                @endif
            </div>
            <div class="left">
                <p><strong>{{ $merchant->name }}</strong></p>
                <p><strong>{{ $merchant->phone_number }}</strong> </p>
                <p><strong>{{ $merchant->address }}</strong></p>
            </div>
            <h2>{{ $merchant->name }} Sales</h2>
        </div>

        <!-- Heading -->
        <div class="heading">
            <h2>INVOICE</h2>
            <p><strong>Invoice ID:</strong> {{ $creditsalesHeader->credit_sales_id }}</p>
            <p><strong>Date:</strong> <?php echo date('l, F j, Y'); ?></p>
        </div>

        <!-- Customer Details -->
        <div class="customer-details" style="margin-bottom: 30px;">
            <p><strong>Customer Name:</strong> {{ $creditsalesHeader->customer_name }}</p>
            <p><strong>Total Amount:</strong> RM{{ number_format($creditsalesHeader->total_amount, 2) }}</p>
            <p><strong>Payment Term:</strong> {{$creditsalesHeader->due_date_term}}</p>
        </div>

        <!-- Products Table -->
        <h3 style="text-align: left; color: #2c3e50; margin-bottom: 15px; font-size: 22px;">Products Purchased:</h3>
        <table class="details-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Price</th>
                    <th style="text-align:right;">Total Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($creditsalesDetails as $detail)
                <tr>
                    <td>{{ $detail->product_name }}</td>
                    <td>{{ $detail->product_quantity }}</td>
                    <td>RM{{ number_format($detail->selling_price, 2) }}</td>
                    <td>RM{{ number_format($detail->product_quantity * $detail->selling_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total Amount -->
        <div class="total-price">
            <p style="font-weight: bold; font-size: 18px; color: black;">
                <strong>Grand Total:</strong> RM{{ number_format($creditsalesHeader->total_amount, 2) }}
            </p>

            @if($creditsalesHeader->cash_amount > 0)
                <p style="color: #333; font-size: 15px;">
                    Deposit Cash Amount: RM{{ number_format($creditsalesHeader->cash_amount, 2) }}
                </p>
            @endif

            @if($creditsalesHeader->cheque_amount > 0)
                <p style="color: #333; font-size: 15px;">
                    Cheque Amount: RM{{ number_format($creditsalesHeader->cheque_amount, 2) }}
                </p>
            @endif

            @if($creditsalesHeader->card_amount > 0)
                <p style="color: #333; font-size: 15px;">
                    Card Amount: RM{{ number_format($creditsalesHeader->card_amount, 2) }}
                </p>
            @endif

            <p style="font-weight: bold; font-size: 16px; color: grey;">
                <strong>Outstanding Balance:</strong> RM{{ number_format($creditsalesHeader->outstanding_amount, 2) }}
            </p>
        </div>


        <!-- Terms and Conditions -->
        @if($receiptConfig && $receiptConfig->terms_conditions)
            <div class="terms-conditions">
                <p>Thank you for your purchase!</p>
                <p>For any inquiries, feel free to contact us at {{ $merchant->phone_number }}.</p>
                <p><strong>Terms & Conditions:</strong></p>
                <p>{{ $receiptConfig->terms_conditions }}</p>
            </div>
        @endif
    </div>
</body>
</html>
