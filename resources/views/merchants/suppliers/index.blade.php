@extends('layouts.merchant.merchant')
@section('title','Suppliers')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Suppliers</h1>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus-circle"></i>New Supplier</a>
    
    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Supplier ID</th>
                    <th>Ext Supp Code</th>
                    <th>Name</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->supp_id }}</td>
                        <td>{{ $supplier->supp_code }}</td>
                        <td>{{ $supplier->supp_name }}</td>
                        <td>{{ $supplier->supp_contactperson1 }}</td>
                        <td>{{ $supplier->supp_tel1 }}</td>
                        <td>
                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-pencil-alt"></i>Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
