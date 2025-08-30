<!DOCTYPE html>
<html>
<head>
    <title>Credit Sales Detailed Report</title>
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
        .total-row {
            font-weight: bold;
            border-top: 2px solid #d3d3d3; /* Grey line above */
            border-bottom: 2px solid #d3d3d3; /* Grey line below */
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .company-details {
            text-align: center;
            margin-bottom: 20px;
        }

        .company-details h3, .company-details p {
            margin: 0;
        }

        @media print {
            tr {
                page-break-inside: avoid; /* Prevents rows from splitting across pages */
            }

            td, th {
                line-height: 1.5; /* Ensures that there is enough vertical space between lines */
                padding: 5px; /* Increase padding to avoid clipping of text */
            }

        }

        .company-details .logo {
            max-width: 120px; /* Fixed size for the logo */
            height: auto;
            margin-right: 15px; /* Spacing between logo and text */
        }


    </style>
</head>
<body>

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
    
    <h3>Credit Sales Detailed Report from: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</h3>
    <h4> Customer Name: {{ $customerName }}</h4>


    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Sales ID</th>
                <th>Barcode</th>
                <th>Product Name</th>
                <th>Product Quantity</th>
                <th>Price</th>
                
            </tr>
        </thead>
        <tbody>
            @php
                $currentSalesId = null; // Initialize to null
                $salesTotal = 0;
                $lastDate = null; // To store the last displayed date
                $isSalesIdDisplayed = false; // Flag to track if sales_id has been displayed
            @endphp

            @foreach ($reportData as $data)
                @if ($currentSalesId !== $data->credit_sales_id)
                    @if (!is_null($currentSalesId))
                        <!-- Display total amount for the previous sales_id -->
                        <tr class="total-row">
                            <td colspan="5" style="text-align: right; padding-right: 20px;">Total for Sales ID {{ $currentSalesId }}:</td>
                            <td>RM{{ number_format($salesTotal, 2) }}</td>
                        </tr>
                    @endif

                    @php
                        $currentSalesId = $data->credit_sales_id; // Set the new sales_id group
                        $salesTotal = 0; // Reset sales total for the new group
                        $isSalesIdDisplayed = false; // Reset sales_id display flag
                    @endphp
                @endif

                <!-- Display the transaction -->
                <tr>
                    @if ($lastDate !== \Carbon\Carbon::parse($data->credit_transaction_date_time)->format('d F Y'))
                        <td style="font-weight: bold;">{{ \Carbon\Carbon::parse($data->credit_transaction_date_time)->format('d F Y') }}</td>
                        @php
                            $lastDate = \Carbon\Carbon::parse($data->credit_transaction_date_time)->format('d F Y');
                        @endphp
                    @else
                        <td></td> <!-- Empty cell for repeating date -->
                    @endif

                    <!-- Display sales_id only once for each group -->
                    @if (!$isSalesIdDisplayed)
                        <td>{{ $data->credit_sales_id }}</td> <!-- Display sales_id for the first row in the group -->
                        @php
                            $isSalesIdDisplayed = true; // Mark as displayed
                        @endphp
                    @else
                        <td></td> <!-- Empty cell for subsequent rows in the same group -->
                    @endif

                    <td>{{ $data->barcode }}</td>
                    <td>{{ $data->product_name }}</td>
                    <td style="text-align:center;">{{ $data->product_quantity }}</td>
                    <td>RM{{ number_format($data->total_price, 2) }}</td>
                    
                     
                </tr>

                @php
                    $salesTotal += $data->total_price; // Add up the total price for the group
                @endphp
            @endforeach

            <!-- Display total amount for the last sales_id -->
            <tr class="total-row">
                <td colspan="5" style="text-align: right; padding-right: 20px;">Total for Sales ID {{ $currentSalesId }}:</td>
                <td>RM{{ number_format($salesTotal, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
