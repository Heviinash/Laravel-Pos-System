@extends('layouts.merchant.merchant')
@section('title','Brands')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container mt-n3">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Brands</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('brands.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Add New Brand
            </a>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Brand Code</th>
                        <th>Brand Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($brands as $brand)
                        <tr>
                            <td>{{ $brand->brand_code }}</td>
                            <td>{{ $brand->brand_name }}</td>
                            <td class="d-flex">
                                <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-warning btn-sm me-2">Edit</a>
                                <form action="{{ route('brands.destroy', $brand->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
