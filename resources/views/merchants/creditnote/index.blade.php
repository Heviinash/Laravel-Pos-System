@extends('layouts.merchant.merchant')

@section('title','Credit Note')

@section('content')
<div class="container">
    <h2>Credit Notes</h2>

    <!-- Filter Form -->
    <form method="GET" action="{{ url('merchant/creditnote') }}" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <select name="customer_name" class="form-control">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->customer_name }}" 
                            {{ request('customer_name') == $customer->customer_name ? 'selected' : '' }}>
                            {{ $customer->customer_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ url('merchant/creditnote') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <!-- Add Credit Note Button -->
    <a href="{{ url('merchant/creditnote/create') }}" class="btn btn-primary mb-3">
        + Add Credit Note
    </a>

    <!-- Credit Notes Table -->
    <table class="table">
        <thead>
            <tr>
                <th>Transaction ID</th>
                <th>Date</th>
                <th>Customer Name</th>
                <th>Amount</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($creditNotes as $note)
                <tr>
                    <td>{{ $note->transaction_id }}</td>
                    <td>{{ \Carbon\Carbon::parse($note->transaction_date)->format('d-m-y') }}</td>
                    <td>{{ $note->customer_name }}</td>
                    <td>RM{{ number_format($note->amount, 2) }}</td>
                    <td>{{ $note->remarks }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
