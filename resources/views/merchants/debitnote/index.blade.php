@extends('layouts.merchant.merchant')

@section('title','Debit Note')

@section('content')
<div class="container">
    <h2>Debit Notes</h2>

    <form action="{{ route('merchant.debitnote.index') }}" method="GET" class="mb-3">
        <div class="form-group">
            <label for="supp_name">Select Supplier:</label>
            <select name="supp_name" class="form-control" onchange="this.form.submit()">
                <option value="">All Suppliers</option>
                @foreach($suppliers as $id => $name)
                    <option value="{{ $name }}" 
                            @if(request()->get('supp_name') == $name) selected @endif>
                            {{ $name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    <!-- Add Debit Note Button -->
    <a href="{{ url('merchant/debitnote/create') }}" class="btn btn-primary mb-3">
        + Add Debit Note
    </a>

    <!-- Debit Notes Table -->
    <table class="table">
        <thead>
            <tr>
                <th>Transaction ID</th>
                <th>Date</th>
                <th>Supplier Name</th>
                <th>Amount</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($debitNotes as $note)
                <tr>
                    <td>{{ $note->transaction_id }}</td>
                    <td>{{ \Carbon\Carbon::parse($note->transaction_date)->format('d-m-y') }}</td>
                    <td>{{ $note->supplier_name }}</td> <!-- Use the supplier relationship -->
                    <td>RM{{ number_format($note->amount, 2) }}</td>
                    <td>{{ $note->remarks }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
