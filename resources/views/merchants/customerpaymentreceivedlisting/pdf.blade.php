<!DOCTYPE html>
<html>
<head>
    <title>Customer Credit Payment Listing</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }


        .company-details {
            text-align: center; /* Center-aligns the content */
            margin: 0 auto; /* Centers the div horizontally */
            padding: 5px; /* Reduces the space around the content */
            width: 40%; /* Adjusted to make it smaller */
        }

        .company-details img {
            max-width: 60px; /* Smaller logo size */
            margin-bottom: 5px; /* Less space below the logo */
        }

        .company-details h1 {
            font-size: 14px; /* Smaller font for the title */
            margin: 3px 0; /* Minimal margin */
        }

        .company-details p {
            font-size: 12px; /* Smaller font for details */
            margin: 1px 0; /* Minimal margin */
        }





    </style>
</head>
<body>


    <div class="company-details">
        @if ($merchant->merchant_logo)
            <img src="{{ asset('storage/' . $merchant->merchant_logo) }}" alt="Merchant Logo">
        @endif
        <h1>{{ $merchant->name }}</h1>
        <p><strong>{{ $merchant->phone_number }}</strong></p>
        <p><strong>{{ $merchant->address }}</strong></p>
    </div>


    <h2 style="text-align: center;">Customer Credit Payment Listing</h2>

    @if ($selectedCustomer)
        <p><strong>Customer:</strong> {{ $customers->firstWhere('customer_code', $selectedCustomer)->customer_name }} ({{ $selectedCustomer }})</p>
    @else
        <p><strong>Customer:</strong> All Customers</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Payment Date</th>
                <th>Credit Payment ID</th>
                <th>Cash</th>
                <th>Card</th>
                <th>Cheque</th>
                <th>Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date }}</td>
                    <td>{{ $payment->credit_payment_id }}</td>
                    <td>{{ number_format($payment->cash_amount, 2) }}</td>
                    <td>{{ number_format($payment->card_amount, 2) }}</td>
                    <td>{{ number_format($payment->cheque_amount, 2) }}</td>
                    <td>{{ number_format($payment->payment_amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No payments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
