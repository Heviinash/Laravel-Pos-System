<!DOCTYPE html>
<html>
<head>
    <title>Credit Summary Report</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            font-weight: bold;
            border-bottom: 2px solid #000;
        }
        tr.total-row {
            border-top: 2px solid #dcdcdc;
            border-bottom: 2px solid #dcdcdc;
        }
        tr.grand-total {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }
        .company-details {
            text-align: center;
            margin-bottom: 20px;
        }
        .company-details h3, .company-details p {
            margin: 0;
        }



        td.amount {
        text-align: right; /* Align to the right */
        position: relative;
        right: 140px; /* Slight nudge to the right */
        }

        td.items {
            text-align: center; /* Center text */
            position: relative;
            right: 90px; /* Slight nudge to the left */
        }

        .company-details .logo {
            max-width: 120px; /* Fixed size for the logo */
            height: auto;
            margin-right: 15px; /* Spacing between logo and text */
        }

    </style>
</head>
<body>

<!-- Company Details Section (Center Aligned) -->
<div class="company-details">
    <div class="left">
        @if(!empty($merchant->merchant_logo) && file_exists(public_path('storage/' . $merchant->merchant_logo)))
        <img src="{{ asset('storage/' . $merchant->merchant_logo) }}" alt="Merchant Logo" style="width: 100px; height: 100px; object-fit: contain;">
        @endif
    </div>
    <h3>{{ $merchant->name }}</h3>
    <p>{{ $merchant->address }}</p>
    <p>Tel: {{ $merchant->phone_number }}</p>
</div>

<!-- Report Title with Date Range -->
<h3>Credit Sales Summary Report from: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</h3>
<h4> Customer Name: {{ $customerName }}</h4>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Sales ID</th>
            <th>Sales Amount</th>
            <th>No of Items</th>
        </tr>
    </thead>
    <tbody>
        @php
            $currentDate = null;
            $dailyTotal = 0; // Initialize daily total variable
            $grandTotal = 0; // Initialize grand total variable
        @endphp

        @foreach ($reportData as $data)
            @if ($currentDate !== \Carbon\Carbon::parse($data->credit_transaction_date_time)->toDateString())
                <!-- Display the date if it's a new day -->
                @if ($currentDate !== null)
                    <!-- Display the daily total after the last transaction of the previous day -->
                    <tr class="total-row">
                        <td colspan="2"><strong>Total for {{ \Carbon\Carbon::parse($currentDate)->format('d F Y') }}</strong></td>
                        <td><strong>RM{{ number_format($dailyTotal, 2) }}</strong></td>
                        <td></td>
                    </tr>
                @endif

                @php
                    // Reset the daily total for the new day
                    $currentDate = \Carbon\Carbon::parse($data->credit_transaction_date_time)->toDateString();
                    $dailyTotal = 0; // Reset daily total for the new day
                @endphp

                <tr>
                    <td colspan="4"><strong>{{ \Carbon\Carbon::parse($currentDate)->format('d F Y') }}</strong></td>
                </tr>
            @endif

            <!-- Display the transaction -->
            <tr>
                <td></td>
                <td>{{ $data->credit_sales_id }}</td>
                <td class="amount">RM{{ number_format($data->total_amount, 2) }}</td>
                <td class="items">{{ $data->items_bought }}</td>
            </tr>

            @php
                // Add current transaction's total amount to the daily total
                $dailyTotal += $data->total_amount;
                $grandTotal += $data->total_amount; // Add to grand total
            @endphp
        @endforeach

        <!-- Display the last day's total (if any remaining) -->
        @if ($currentDate !== null)
            <tr class="total-row">
                <td colspan="2"><strong>Total for {{ \Carbon\Carbon::parse($currentDate)->format('d F Y') }}</strong></td>
                <td><strong>RM{{ number_format($dailyTotal, 2) }}</strong></td>
                <td></td>
            </tr>
        @endif

        <!-- Display the grand total -->
        <tr class="grand-total">
            <td colspan="3" style="text-align: right; font-weight: bold;">Grand Total:</td>
            <td><strong>RM{{ number_format($grandTotal, 2) }}</strong></td>
        </tr>
    </tbody>
</table>
</body>
</html>
