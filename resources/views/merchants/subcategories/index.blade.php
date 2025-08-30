@extends('layouts.merchant.merchant')
@section('title','Subcategory')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container mt-n3">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Subcategories</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('subcategories.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Create Subcategory
            </a>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Subcategory Code</th>
                        <th>Subcategory Name</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subcategories as $subcategory)
                        <tr>
                            <td>{{ $subcategory->sub_code }}</td>
                            <td>{{ $subcategory->sub_name }}</td>
                            <td>{{ $subcategory->category ? $subcategory->category->category_name : 'No category assigned' }}</td>
                            <td class="d-flex">
                                <a href="{{ route('subcategories.edit', $subcategory->id) }}" class="btn btn-warning btn-sm me-2">Edit</a>
                                <form action="{{ route('subcategories.destroy', $subcategory->id) }}" method="POST" style="display:inline;">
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
