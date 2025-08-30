@extends('layouts.merchant.merchant')

@section('title','Customer Statement Summary')
@section('content')
<h1>Customer Statement Summary</h1>

<select id="customerDropdown">
    <option value="">Select Customer</option>
    @foreach ($customers as $customer)
        <option value="{{ $customer->customer_code }}" data-credit-limit="{{ $customer->credit_limit }}">
            {{ $customer->customer_name }} ({{ $customer->customer_code }})
        </option>
    @endforeach
</select>

<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #f8f9fa; text-align: left;">
            <th style="padding: 8px; font-weight: bold; color: #555;">Customer Code</th>
            <th style="padding: 8px; font-weight: bold; color: #555;">Customer Name</th>
            <th style="padding: 8px; font-weight: bold; color: #555;">Balance</th>
            <th style="padding: 8px; font-weight: bold; color: #555;">Credit Limit</th>
        </tr>
    </thead>
    <tbody>
        <tr style="background-color: #ffffff; text-align: left;">
            <td style="padding: 8px; color: #333; font-size: 16px;">
                <span id="customerCode">-</span>
            </td>
        
            <td style="padding: 8px; color: #333; font-size: 16px;">
                <span id="customerName">-</span>
            </td>
            <td style="padding: 8px; color: #333; font-size: 16px;">
                <span id="balanceDisplay">-</span>
            </td>
            <td style="padding: 8px; color: #333; font-size: 16px;">
                <span id="creditLimitDisplay">-</span>
            </td>
            
        </tr>
    </tbody>
</table>


<script>
document.getElementById('customerDropdown').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const customerName = selectedOption.textContent.split(' (')[0]; // Extract customer name from the option
    const creditLimit = selectedOption.getAttribute('data-credit-limit');
    const customerCode = selectedOption.value;

    // Update table elements
    document.getElementById('customerName').textContent = customerName || '-';
    document.getElementById('creditLimitDisplay').textContent = creditLimit || '-';
    document.getElementById('customerCode').textContent = customerCode || '-';

    if (!customerCode) return;

    fetch(`/merchant/customer-statement-summary/data?customer_code=${customerCode}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('balanceDisplay').textContent = data.balance || '-';
        })
        .catch(error => {
            console.error('Error fetching balance:', error);
            document.getElementById('balanceDisplay').textContent = 'Error';
        });
});

</script>

@endsection
