<!DOCTYPE html>
<html>
<head>
    <title>Quotation Detailed Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h1>Quotation Detailed Report</h1>
    <table>
        <thead>
            <tr>
                <th>Customer Name</th>
                <th>Quote ID</th>
                <th>Quote Date</th>
                <th>Grand Total</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Product Code</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($quotes as $quote)
                @foreach ($quote['products'] as $product)
                    <tr>
                        <td>{{ $quote['quote_cust_name'] }}</td>
                        <td>{{ $quote['quote_id'] }}</td>
                        <td>{{ $quote['quote_date'] }}</td>
                        <td>{{ number_format($quote['quote_grand_total'], 2) }}</td>
                        <td>{{ $product['product_name'] }}</td>
                        <td>{{ $product['product_quantity'] }}</td>
                        <td>{{ $product['product_code'] }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>
</html>
