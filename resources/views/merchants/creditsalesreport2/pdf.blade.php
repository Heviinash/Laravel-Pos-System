<!DOCTYPE html>
<html>
<head>
    <title>Credit Sales Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Credit Sales Report</h1>
    <table>
        <thead>
            <tr>
                <th>Credit Sales ID</th>
                <th>Product Code</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($results as $result)
                <tr>
                    <td>{{ $result->credit_sales_id }}</td>
                    <td>{{ $result->product_code }}</td>
                    <td>{{ $result->product_name }}</td>
                    <td>{{ $result->product_quantity }}</td>
                    <td>{{ number_format($result->total_price, 2) }}</td>
                    <td>{{ $result->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
