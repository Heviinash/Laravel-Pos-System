<!DOCTYPE html>
<html>
<head>
    <title>Quotation Detailed Report</title>
</head>
<body>
    <h1>Quotation Detailed Report</h1>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Customer Name</th>
                <th>Quote ID</th>
                <th>Quote Date</th>
                <th>Grand Total</th>
                <th>Product Name</th>
                <th>Product Quantity</th>
                <th>Product Code</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $quote)
                <tr>
                    <td>{{ $quote['quote_cust_name'] }}</td>
                    <td>{{ $quote['quote_id'] }}</td>
                    <td>{{ $quote['quote_date'] }}</td>
                    <td>{{ $quote['quote_grand_total'] }}</td>
                    <!-- Loop through products for detailed info -->
                    @foreach ($quote['products'] as $product)
                        <tr>
                            <td></td> <!-- Empty cell to align rows -->
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>{{ $product['product_name'] }}</td>
                            <td>{{ $product['product_quantity'] }}</td>
                            <td>{{ $product['product_code'] }}</td>
                        </tr>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
