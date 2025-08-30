<!DOCTYPE html>
<html>
<head>
    <title>Quotation Summary Report</title>
</head>
<body>
    <h1>Quotation Summary Report</h1>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Customer Name</th>
                <th>Quote ID</th>
                <th>Quote Date</th>
                <th>Grand Total</th>
                <th>No. of Items</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $quote)
                <tr>
                    <td>{{ $quote['quote_cust_name'] }}</td>
                    <td>{{ $quote['quote_id'] }}</td>
                    <td>{{ $quote['quote_date'] }}</td>
                    <td>{{ $quote['quote_grand_total'] }}</td>
                    <td>{{ $quote['item_count'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
