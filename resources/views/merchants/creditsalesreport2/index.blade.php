@extends('layouts.merchant.merchant')

@section('title','Credit Sales Report II')

@section('content')
<div class="container">
    <h1 class="mb-4">Credit Sales Report II</h1>

    <form method="GET" action="{{ route('creditsalesreport2.pdf') }}">
        @csrf
        <!-- Add hidden inputs for filter data -->
        <input type="hidden" name="filter_type" value="{{ request('filter_type') }}">
        <input type="hidden" name="product_code" value="{{ request('product_code') }}">
        <input type="hidden" name="barcode" value="{{ request('barcode') }}">
        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
        <input type="hidden" name="subcategory_id" value="{{ request('subcategory_id') }}">

        <button type="submit">Generate PDF</button>

    </form>

    <br>
    <a href="http://winxbs-webapp.test/merchant/creditsalesreport2" class="btn btn-primary">Reset</a>
    <br>


    <!-- Filter Form -->
    <form method="POST" action="{{ route('creditsalesreport2.filter') }}">
        @csrf
        
        <!-- Filter Type Selector -->
        <div class="mb-4">
            <label for="filter_switch" class="form-label">Choose Filter:</label>
            <select id="filter_switch" class="form-select" onchange="toggleFilter()">
                <option value="">Select Filter</option>
                <option value="filter1">Filter by Product Code / Barcode</option>
                <option value="filter2">Filter by Category / Subcategory</option>
            </select>
        </div>

        <!-- Filter Choice 1: By Product Code or Barcode -->
        <div id="filter1" class="mb-4" style="display: none;">
            <h3 class="h5">Filter Choice 1: By Product Code or Barcode</h3>
            <div class="mb-3">
                <label for="product_code" class="form-label">Product Code:</label>
                <input type="text" name="product_code" id="product_code" class="form-control" placeholder="Enter Product Code">
            </div>
            <div class="mb-3">
                <label for="barcode" class="form-label">Barcode:</label>
                <input type="text" name="barcode" id="barcode" class="form-control" placeholder="Enter Barcode">
            </div>
            <button type="submit" class="btn btn-primary" onclick="setFilterType('product_code_barcode')">Filter by Product Code / Barcode</button>
        </div>

        <!-- Filter Choice 2: By Category and Subcategory -->
        <div id="filter2" class="mb-4" style="display: none;">
            <h3 class="h5">Filter Choice 2: By Category and Subcategory</h3>
            <div class="mb-3">
                <label for="category_id" class="form-label">Category:</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="subcategory_id" class="form-label">Subcategory:</label>
                <select name="subcategory_id" id="subcategory_id" class="form-select">
                    <option value="">Select Subcategory</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" onclick="setFilterType('category_subcategory')">Filter by Category / Subcategory</button>
        </div>

        <!-- Hidden Input for Filter Type -->
        <input type="hidden" name="filter_type" id="filter_type" value="">
    </form>

    <!-- Results Table -->
    @if (isset($results) && $results->isNotEmpty())
        <table class="table table-striped mt-4">
            <thead class="table-dark">
                <tr>
                    <th>Credit Sales ID</th>
                    <th>Product Code</th>
                    <th>Barcode</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($results as $result)
                    <tr>
                        <td>{{ $result->credit_sales_id }}</td>
                        <td>{{ $result->product_code }}</td>
                        <td>{{ $result->barcode }}</td>
                        <td>{{ $result->product_name }}</td>
                        <td>{{ $result->product_quantity }}</td>
                        <td>{{ $result->total_price }}</td>
                        <td>{{ $result->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif (isset($results))
        <p class="mt-4 text-danger">No data found for the selected filters.</p>
    @endif
</div>

<!-- JavaScript Section -->
<script>
    // Toggle the visibility of filters based on the selected filter type
    function toggleFilter() {
        const selectedFilter = document.getElementById('filter_switch').value;
        document.getElementById('filter1').style.display = 'none';
        document.getElementById('filter2').style.display = 'none';

        if (selectedFilter === 'filter1') {
            document.getElementById('filter1').style.display = 'block';
        } else if (selectedFilter === 'filter2') {
            document.getElementById('filter2').style.display = 'block';
        }
    }

    // Set the filter type before submitting the form
    function setFilterType(filterType) {
        document.getElementById('filter_type').value = filterType;
    }

    // Fetch subcategories based on the selected category
    document.getElementById('category_id').addEventListener('change', function () {
        const categoryId = this.value;

        fetch(`/merchant/get-subcategories/${categoryId}`)
            .then(response => response.json())
            .then(data => {
                const subcategorySelect = document.getElementById('subcategory_id');
                subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
                data.forEach(subcategory => {
                    subcategorySelect.innerHTML += `<option value="${subcategory.id}">${subcategory.sub_name}</option>`;
                });
            });
    });
</script>
@endsection
