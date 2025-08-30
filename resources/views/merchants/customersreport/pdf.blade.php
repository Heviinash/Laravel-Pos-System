<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 12px; border: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        caption { font-weight: bold; font-size: 18px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>Customer Report</h2>

    <h4>Customer Details</h4>
    <table>
        <tr><th>Customer Code</th><td>{{ $customer->customer_code }}</td></tr>
        <tr><th>Customer Name</th><td>{{ $customer->customer_name }}</td></tr>
        <tr><th>Active</th><td>{{ $customer->active ? 'Yes' : 'No' }}</td></tr>
        <tr><th>Corporate</th><td>{{ $customer->corporate ? 'Yes' : 'No' }}</td></tr>
        <tr><th>Cash</th><td>{{ $customer->cash ? 'Yes' : 'No' }}</td></tr>
        <tr><th>Term</th><td>{{ $customer->term ? 'Yes' : 'No' }}</td></tr>
    </table>

    <h4>Sales Records</h4>
    <table>
        <thead>
            <tr>
                <th>Sales ID</th>
                <th>Date</th>
                <th>Grand Total</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
                <tr>
                    <td>{{ $sale->sales_id }}</td>
                    <td>{{ \Carbon\Carbon::parse($sale->transaction_date_time)->format('d/m/y') }}</td>
                    <td>RM {{ number_format($sale->grand_total, 2) }}</td>
                    <td>RM {{ number_format($sale->total_amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Credit Sales Records</h4>
    <table>
        <thead>
            <tr>
                <th>Credit Sales ID</th>
                <th>Date</th>
                <th>Total Amount</th>
                <th>Outstanding Amount</th>
                <th>Due Date Term</th>
                <th>Last Payment Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($creditSales as $credit)
                <tr>
                    <td>{{ $credit->credit_sales_id }}</td>
                    <td>{{ \Carbon\Carbon::parse($credit->credit_transaction_date_time)->format('d/m/y') }}</td>
                    <td>RM {{ number_format($credit->total_amount, 2) }}</td>
                    <td>{{ $credit->outstanding_amount == 0 ? 'Paid' : 'RM ' . number_format($credit->outstanding_amount, 2) }}</td>
                    <td>{{ $credit->due_date_term }}</td>
                    <td>{{ \Carbon\Carbon::parse($credit->updated_at)->format('d/m/y H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
