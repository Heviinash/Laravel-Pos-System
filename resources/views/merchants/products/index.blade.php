@extends('layouts.merchant.merchant')
@section('title', 'Product Page') <!-- This sets the page title to "View Stock" -->
@section('content')
    <section class="content">
        <div class="container-fluid">

            <!-- Filter Form -->
            <form id="filter-form" action="{{ route('merchants.products.index') }}" method="GET">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select name="category" class="form-control">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="subcategory" class="form-control">
                            <option value="">Select Subcategory</option>
                            @foreach($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}" {{ request('subcategory') == $subcategory->id ? 'selected' : '' }}>
                                    {{ $subcategory->sub_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="brand" class="form-control">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->brand_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <button type="button" id="reset-button" class="btn btn-secondary" style="background-color: red; color: white;">Reset</button> <!-- Fixed ID here -->
                    </div>
                </div>
            </form>

            <!-- Create Product Button -->
            <div class="row mb-3">
                <div class="col-12">
                    <a href="{{ route('merchants.products.create') }}" class="btn btn-success">
                        <i class="fas fa-plus-circle"></i> Create New Product
                    </a>
                </div>
            </div>

            <!-- Toggle View Button -->
            <div class="row mb-3">
                <div class="col-12 text-center">
                    <button id="toggle-view" class="btn btn-info">
                        <i class="fas fa-toggle-on"></i> Toggle to Table View
                    </button>
                </div>
            </div>

            <!-- Card View -->
            <div id="card-view" class="row mb-3">
                @foreach($products as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->short_name }}</h5>
                                <p class="card-text">
                                    <strong>Barcode:</strong> {{ $product->barcode }} <br>
                                    <strong>Product Code:</strong> {{ $product->product_code }} <br>
                                    <strong>Price:</strong> RM {{ number_format($product->selling_price, 2) }}
                                </p>
                                <a href="{{ route('merchants.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Table View -->
            <div id="table-view" class="table-responsive d-none">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Product Code</th>
                            <th>Product Name</th>
                            <th>Barcode</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>{{ $product->product_code }}</td>
                                <td>{{ $product->short_name }}</td>
                                <td>{{ $product->barcode }}</td>
                                <td>RM {{ number_format($product->selling_price, 2) }}</td>
                                <td>
                                    <a href="{{ route('merchants.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </section>

    <script>
        document.getElementById('toggle-view').addEventListener('click', function() {
            // Toggle visibility of the card and table views
            var cardView = document.getElementById('card-view');
            var tableView = document.getElementById('table-view');
            
            cardView.classList.toggle('d-none');
            tableView.classList.toggle('d-none');

            // Change button text based on the current view
            if (cardView.classList.contains('d-none')) {
                this.innerHTML = '<i class="fas fa-toggle-on"></i> Toggle to Card View';
            } else {
                this.innerHTML = '<i class="fas fa-toggle-off"></i> Toggle to Table View';
            }
        });

        // Reset button functionality
        document.getElementById('reset-button').addEventListener('click', function() {
            var form = document.getElementById('filter-form');
            
            // Reset all form elements to their default values
            form.reset();

            // If you want to reset the selected options in the dropdowns, you can manually reset them
            var selects = form.querySelectorAll('select');
            selects.forEach(function(select) {
                select.selectedIndex = 0; // Set to the first option (Select Category, Select Subcategory, Select Brand)
            });

            // Clear the URL parameters by submitting the form without query parameters
            window.location.href = "{{ route('merchants.products.index') }}"; // Reload the page without the query params
        });
    </script>
@endsection
