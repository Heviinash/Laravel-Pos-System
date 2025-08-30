@extends('layouts.merchant.merchant')

@section('title','Debit Note Entry')

@section('content')
<div class="container">
    <h2>Create Debit Note</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('merchant.debitnote.store') }}" method="POST">
        @csrf

        <div class="card p-3" >

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="transaction_date">Transaction Date:</label>
                    <input type="date" class="form-control" name="transaction_date" required>
                </div>

                <div class="form-group col-md-3">
                    <!-- Empty Column for Layout -->
                </div>

                <div class="form-group col-md-3">
                    <label for="supplier_name">Supplier Name:</label>
                    <select class="form-control" name="supplier_name" required>
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option> <!-- Use ID as value -->
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">

                <div class="form-group col-md-3">
                    <label for="amount">Amount:</label>
                    <input type="number" class="form-control" name="amount" step="0.01" required>
                </div>

                <div class="form-group col-md-3">
                    <!-- Empty Column for Layout -->
                </div>

                <div class="form-group col-md-3">
                    <label for="remarks">Remarks:</label>
                    <textarea class="form-control" name="remarks" required></textarea>
                </div>
            </div>
            
            <div style="text-align:center;">
                <button type="submit" class="btn btn-primary">Save Debit Note</button>
                <button type="button" class="btn btn-warning" onclick="location.reload();">Cancel</button>
            </div>
        </div>


        
    </form>
</div>
@endsection
