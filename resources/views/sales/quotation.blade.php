<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin: 0;
        }

        .header p {
            margin: 0;
            font-size: 14px;
        }

        .quote-header-text {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #555;
        }

        .details {
            margin-bottom: 20px;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
        }

        .details th,
        .details td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .details th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        .quote-footer-text {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #555;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="header">
            <h2>{{ $merchant->name ?? 'Merchant Name' }}</h2>
            <p>{{ $merchant->address ?? 'Merchant Address' }}</p>
            <p>Phone: {{ $merchant->phone_number ?? 'Merchant Phone' }}</p>
            <p>Email: {{ $merchant->email ?? 'Merchant Email' }}</p>
            <br>
            <br>
            <h2>{{ $quoteHeader->quote_title ?? 'Quotation' }}</h2>
        </div>

        <!-- Quote Header Text -->
        @if(!empty($quoteHeader->quote_header_text))
        <div class="quote-header-text">
            <p>{{ $quoteHeader->quote_header_text }}</p>
        </div>
        @endif

        <!-- Quote Header Details -->
        <div class="details">
            <table>
                <tr>
                    <th>Quote ID</th>
                    <td>{{ $quoteHeader->quote_id }}</td>
                </tr>
                <tr>
                    <th>Validity</th>
                    <td>{{ $quoteHeader->quote_valid_days }}</td>
                </tr>
                <tr>
                    <th>Customer Name</th>
                    <td>{{ $quoteHeader->quote_cust_name }}</td>
                </tr>
                <tr>
                    <th>Customer Code</th>
                    <td>{{ $quoteHeader->quote_cust_code }}</td>
                </tr>
                <tr>
                    <th>Customer Address</th>
                    <td>{{ $quoteHeader->quote_cust_address}}</td>
                </tr>
                <tr>
                    <th>Quote Date</th>
                    <td>{{ $quoteHeader->quote_date }}</td>
                </tr>
                <tr>
                    <th>Total Amount</th>
                    <td>{{ number_format($quoteHeader->quote_total_amount, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Quote Details -->
        <div class="details">
            <table>
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($quoteDetails as $detail)
                    <tr>
                        <td>{{ $detail->product_code }}</td>
                        <td>{{ $detail->product_name }}</td>
                        <td>{{ $detail->product_quantity }}</td>
                        <td>{{ number_format($detail->selling_price, 2) }}</td>
                        <td>{{ number_format($detail->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" style="text-align: right;">Grand Total:</th>
                        <th>{{ number_format($quoteHeader->quote_grand_total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Quote Footer Text -->
        @if(!empty($quoteHeader->quote_footer_text))
        <div class="quote-footer-text">
            <p>{{ $quoteHeader->quote_footer_text }}</p>
        </div>
        @endif

        <!-- Footer Section -->
        <div class="footer">
            <p>Thank you for your business!</p>
        </div>
    </div>
</body>
</html>
