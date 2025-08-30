@extends('layouts.merchant.merchant')
@section('title','Create Subcategory')
@section('content')
<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Create Subcategory</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('subcategories.store') }}" method="POST">
                        @csrf

                        <!-- Category Selection -->
                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Subcategory Code Input -->
                        <div class="form-group">
                            <label for="sub_code">Subcategory Code</label>
                            <input type="text" name="sub_code" id="sub_code" class="form-control @error('sub_code') is-invalid @enderror" value="{{ old('sub_code') }}" required>
                            @error('sub_code')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Subcategory Name Input -->
                        <div class="form-group">
                            <label for="sub_name">Subcategory Name</label>
                            <input type="text" name="sub_name" id="sub_name" class="form-control @error('sub_name') is-invalid @enderror" value="{{ old('sub_name') }}" required>
                            @error('sub_name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">Save</button>
                            <a href="{{ route('subcategories.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
