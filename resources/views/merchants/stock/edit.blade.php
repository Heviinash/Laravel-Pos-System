@extends('layouts.merchant.merchant')
@section('title', 'Stock Adjustment') <!-- This sets the page title to "View Stock" -->
@section('content')
<div class="container">
    <form action="{{ route('stock.update', $stock->id) }}" method="POST">
    <div class="row">
        @csrf
        @method('PUT')
        <div class="col-md-6">
            <label for="delivery_order_number">Delivery Order Number</label>
            <input type="text" name="delivery_order_number" id="delivery_order_number" class="form-control" value="{{ $stock->delivery_order_number }}" readonly>
        </div>

        <div class="col-md-6">
            <label for="invoice_number">Invoice Number</label>
            <input type="text" name="invoice_number" id="invoice_number" class="form-control" value="{{ $stock->invoice_number }}" readonly>
        </div>

        <div class="col-md-6">
            <label for="purchase_order_number" class="form-label">Purchase Order Number</label>
            <input type="text" class="form-control" id="purchase_order_number" name="purchase_order_number" value="{{ $stock->purchase_order_number }}" readonly>
        </div>

        <div class="col-md-6">
            <label for="delivery_order_number">Delivery Order Number</label>
            <input type="text" name="delivery_order_number" id="delivery_order_number" class="form-control" value="{{ $stock->delivery_order_number }}" readonly>
        </div>

        <div class="col-md-6">
            <label for="barcode">Barcode</label>
            <input type="text" name="barcode" id="barcode" class="form-control" value="{{ $stock->barcode }}" readonly>
        </div>
        <div class="col-md-6">
            <label for="description">Description</label>
            <input type="text" name="description" id="description" class="form-control" value="{{ $stock->description }}" required>
        </div>
        <div class="col-md-6">
            <label for="quantity">Quantity</label>
            <input type="number" name="quantity" id="quantity" class="form-control" value="{{ $stock->quantity }}" required>
        </div>
        <div class="col-md-6">
            <label for="unit_cost">Unit Cost</label>
            <input type="number" step="0.01" name="unit_cost" id="unit_cost" class="form-control" value="{{ $stock->unit_cost }}" required>
        </div>

        <div class="col-md-6">
            <label for="remarks" class="form-label">Remarks</label>
            <input class="form-control" id="remarks" name="remarks" value="{{ $stock->remarks }}"></input>
        </div>

        
    </div>
        <br>
        <button type="submit" class="btn btn-primary">Update Stock</button>
        <a href="{{ route('stock.view') }}" class="btn btn-secondary">Cancel</a>
        <br>
    </form>
</div>
@endsection
