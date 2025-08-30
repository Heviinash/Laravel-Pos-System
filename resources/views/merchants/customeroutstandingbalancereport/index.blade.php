@extends('layouts.merchant.merchant')
@section('title', 'Customer Outstading Balance Report')

@section('content')
    <div class="container">
        <h2>Customer Outstanding Balance Report</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Customer Code</th>
                    <th>Customer Name</th>
                    <th>1 Month (0-30 days)</th>
                    <th>2 Months (31-60 days)</th>
                    <th>3 Months (61-90 days)</th>
                    <th>Over 90 Days</th>
                    <th>Total Outstanding</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportData as $data)
                    <tr>
                        <td>{{ $data['customer_code'] }}</td>
                        <td>{{ $data['customer_name'] }}</td>
                        <td>{{ number_format($data['one_month'], 2) }}</td>
                        <td>{{ number_format($data['two_months'], 2) }}</td>
                        <td>{{ number_format($data['three_months'], 2) }}</td>
                        <td>{{ number_format($data['over_90_days'], 2) }}</td>
                        <td><strong>{{ number_format($data['total_outstanding'], 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
