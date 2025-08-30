@extends('layouts.merchant.merchant')

@section('title', 'Invoice Selected Payment Report')

@section('content')

<div class="mb-3">
    <a href="{{ route('merchant.invoiceselectedpaymentreport.pdf') }}" class="btn btn-primary">
        Generate PDF
    </a>
</div>

<div class="container">
    <h1>Invoice Selected Payment Report</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Invoice Date</th>
                <th>Invoice No</th>
                <th>Invoice Amount</th>
                <th>Payment Amount</th>
                <th>Latest Payment Date</th>
                <th>Terms</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
                <tr>
                    <td>{{ $invoice['invoice_date'] }}</td>
                    <td>{{ $invoice['invoice_no'] }}</td>
                    <td>{{ number_format($invoice['invoice_amount'], 2) }}</td>
                    <td>{{ number_format($invoice['payment_amount'], 2) }}</td>
                    <td>{{ $invoice['date_payment'] }}</td>
                    <td>{{ $invoice['term'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No invoices found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
