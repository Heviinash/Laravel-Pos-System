@extends('layouts.merchant.merchant')
@section('title', 'View Stock') <!-- This sets the page title to "View Stock" -->
@section('content')

    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/css/bootstrap.min.css">
    <div class="container">

        <h1>
            View Stock
        </h1>
        <!-- Check if there are stock entries -->
        @if($stockEntries->isEmpty())
            <p>No stock entries found.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Delivery Order Number</th>
                        <th>Invoice Number</th>
                        <th>Purchase Order Number</th>
                        <th>Supplier</th>
                        <th>Barcode</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Unit Cost</th>
                        <th>Item Subtotal</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockEntries as $entry)
                        <tr>
                            <td>{{ $entry->delivery_order_number }}</td>
                            <td>{{ $entry->invoice_number }}</td>
                            <td>{{ $entry->purchase_order_number }}</td>
                            <td>{{ $entry->supplier->supp_name }}</td>
                            <td>{{ $entry->barcode }}</td>
                            <td>{{ $entry->description }}</td>
                            <td>{{ $entry->quantity }}</td>
                            <td>{{ $entry->unit_cost }}</td>
                            <td>{{ $entry->item_sub_total }}</td>
                            <td>{{ $entry->remarks }}</td>
                            <td><form action="{{ route('stock.remove', $entry->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-secondary">Remove</button>
                                </form>
                                <a href="{{ route('stock.edit', $entry->id) }}" class="btn btn-sm btn-info">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
