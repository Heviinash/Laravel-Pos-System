<!DOCTYPE html>
<html>
<head>
    <title>Detailed Report</title>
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

    <h3>Detailed Sales Report from: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</h3>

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
                $currentSalesId = null;
                $currentGrandTotal = 0; // Store grand total for current sales_id
                $currentSalesSum = 0; // Store sum of total_price for current sales_id
                $lastDate = null;
                $isSalesIdDisplayed = false;
            @endphp

            @foreach ($reportData as $data)
                @if ($currentSalesId !== $data->sales_id)
                    @if (!is_null($currentSalesId))
                        

                        <!-- Display the price before discount -->
                        
                        <tr class="total-row" style="border-bottom: none;">
                            <td colspan="5" style="text-align: right; padding-right: 20px;">
                                Sum Total Sales ID {{ $currentSalesId }}:
                            </td>
                            <td>RM{{ number_format($currentSalesSum, 2) }}</td> 
                        </tr>
                        

                        <tr class="total-row"  style="border-top: none;">
                            <td colspan="5" style="text-align: right; padding-right: 20px;">
                                Net Total Sales ID {{ $currentSalesId }}:
                            </td>
                            <td>RM{{ number_format($currentGrandTotal, 2) }}</td> <!-- grand_total -->
                        </tr>

                        
                    @endif

                    @php
                        $currentSalesId = $data->sales_id;
                        $currentGrandTotal = $data->grand_total; // Store the correct grand_total
                        $currentSalesSum = 0; // Reset sum for new sales_id
                        $isSalesIdDisplayed = false;
                    @endphp
                @endif

                <tr>
                    @if ($lastDate !== \Carbon\Carbon::parse($data->transaction_date_time)->format('d F Y'))
                        <td style="font-weight: bold;">{{ \Carbon\Carbon::parse($data->transaction_date_time)->format('d F Y') }}</td>
                        @php
                            $lastDate = \Carbon\Carbon::parse($data->transaction_date_time)->format('d F Y');
                        @endphp
                    @else
                        <td></td> <!-- Empty cell for repeating date -->
                    @endif

                    @if (!$isSalesIdDisplayed)
                        <td>{{ $data->sales_id }}</td>
                        @php
                            $isSalesIdDisplayed = true;
                        @endphp
                    @else
                        <td></td>
                    @endif

                    <td>{{ $data->barcode }}</td>
                    <td>{{ $data->product_name }}</td>
                    <td style="text-align:center;">{{ $data->product_quantity }}</td>
                    <td>RM{{ number_format($data->total_price, 2) }}</td>
                </tr>

                @php
                    $currentSalesSum += $data->total_price; // Add up the sum of total_price for the group
                @endphp
            @endforeach

            <tr class="total-row" style="border-bottom: none;">
                <td colspan="5" style="text-align: right; padding-right: 20px;">
                    Sum Total Sales ID {{ $currentSalesId }}:
                </td>
                <td>RM{{ number_format($currentSalesSum, 2) }}</td> 
            </tr>

            <!-- Display the last sales_id totals -->
            <tr class="total-row" style="border-top: none;">
                <td colspan="5" style="text-align: right; padding-right: 20px;">
                    Net Total Sales ID {{ $currentSalesId }}:
                </td>
                <td>RM{{ number_format($currentGrandTotal, 2) }}</td> 
            </tr>
                    

            

            

        </tbody>


    </table>
</body>
</html>
