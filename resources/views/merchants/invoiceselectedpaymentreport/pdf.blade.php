<!DOCTYPE html>
<html>
<head>
    <title>Invoice Selected Payment Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 5px;
            text-align: center;
        }

        .company-details {
            margin-bottom: 30px;
            text-align: center;
        }

        .company-details img {
            max-width: 110px; /* Fixed size for the logo */
            height: 100px;
            margin-bottom: 10px;
        }

        .company-details h1 {
            font-size: 22px;
            color: #2c3e50;
            margin: 5px 0;
            font-weight: bold;
        }

        .company-details p {
            font-size: 14px;
            color: #34495e;
            margin: 3px 0;
        }
    </style>
</head>
<body>

    <div class="company-details">
        <img src="{{ asset('storage/' . $merchant->merchant_logo) }}" alt="Merchant Logo">
        <h1>{{ $merchant->name }}</h1>
        <p><strong>{{ $merchant->phone_number }}</strong></p>
        <p><strong>{{ $merchant->address }}</strong></p>
    </div>

    <h1 style="text-align: center;">Invoice Selected Payment Report</h1>

    <table>
        <thead>
            <tr>
                <th>Invoice Date</th>
                <th>Invoice No</th>
                <th>Invoice Amount</th>
                <th>Payment Amount</th>
                <th>Date Payment</th>
                <th>Term</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
                <tr>
                    <td>{{ $invoice['invoice_date'] }}</td>
                    <td>{{ $invoice['invoice_no'] }}</td>
                    <td>{{ number_format($invoice['invoice_amount'], 2) }}</td>
                    <td>{{ number_format($invoice['payment_amount'], 2) }}</td>
                    <td>{{ $invoice['date_payment'] }}</td>
                    <td>{{ $invoice['term'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
