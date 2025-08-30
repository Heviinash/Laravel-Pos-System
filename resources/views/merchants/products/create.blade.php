<!-- resources/views/products/create.blade.php -->
@extends('layouts.merchant.merchant')
@section('title','Create Product')
@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Title -->
            <div class="row mb-4">
                <div class="col-12">
                    <h1 class="m-0 text-dark">Create New Product</h1>
                </div>
            </div>

            <!-- Product Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Details</h3>
                </div>
                <div class="card-body">
                    <!-- Include Bootstrap CSS -->
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs" id="productFormTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="top-details-tab" data-bs-toggle="tab" data-bs-target="#top-details" type="button" role="tab" aria-controls="top-details" aria-selected="true">
                                Main Details
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="other-details-tab" data-bs-toggle="tab" data-bs-target="#other-details" type="button" role="tab" aria-controls="other-details" aria-selected="false">
                                Other Details
                            </button>
                        </li>
                    </ul>
                    <form action="{{ route('merchants.products.store') }}" method="POST" class="row">
                        @csrf
                        
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="top-details" role="tabpanel" aria-labelledby="top-details-tab">
                            <div class="row">
                                <!-- Category -->
                                <div class="col-md-4 form-group">
                                    <label for="category_id" class="col-form-label">Category</label>
                                    <select name="category_id" id="category_id" class="form-control form-control-sm" required>
                                        <option value="" disabled selected>Select a category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Subcategory -->
                                <div class="col-md-4 form-group">
                                    <label for="subcategory_id" class="col-form-label">Subcategory</label>
                                    <select name="subcategory_id" id="subcategory_id" class="form-control form-control-sm" required>
                                        <option value="" disabled selected>Select a subcategory</option>
                                        @foreach($subcategories as $subcategory)
                                            <option value="{{ $subcategory->id }}">{{ $subcategory->sub_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Brand -->
                                <div class="col-md-4 form-group">
                                    <label for="brand_id" class="col-form-label">Brand</label>
                                    <select name="brand_id" id="brand_id" class="form-control form-control-sm" required>
                                        <option value="" disabled selected>Select a brand</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Short Name -->
                                <div class="col-md-4 form-group">
                                    <label for="short_name" class="col-form-label">Short Name</label>
                                    <input type="text" name="short_name" id="short_name" class="form-control form-control-sm w-70" required>
                                </div>

                                <!-- Description -->
                                <div class="col-md-5 form-group">
                                    <label for="description" class="col-form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control form-control-sm" rows="2"></textarea>
                                </div>

                                <!-- Cost Code -->
                                <div class="col-md-4 form-group">
                                    <label for="cost_code" class="col-form-label">Cost Code</label>
                                    <input type="text" name="cost_code" id="cost_code" class="form-control form-control-sm">
                                </div>
                            
                                <!-- Cost Price -->
                                <div class="col-md-4 form-group">
                                    <label for="cost_price" class="col-form-label">Cost Price</label>
                                    <input type="number" name="cost_price" id="cost_price" class="form-control form-control-sm" required step="0.01">
                                </div>

                                <!-- Markup -->
                                <div class="col-md-4 form-group">
                                    <label for="markup" class="col-form-label">Markup (%)</label>
                                    <input type="number" name="markup" id="markup" class="form-control form-control-sm">
                                </div>

                                <!-- Selling Price -->
                                <div class="col-md-4 form-group">
                                    <label for="selling_price" class="col-form-label">Selling Price</label>
                                    <input type="number" name="selling_price" id="selling_price" class="form-control form-control-sm" required readonly>
                                </div>

                                <!-- Selling Price Calculation -->
                                <script>
                                    document.addEventListener("input", function () {
                                        const costPrice = parseFloat(document.getElementById("cost_price").value) || 0;
                                        const markup = parseFloat(document.getElementById("markup").value) || 0;

                                        const sellingPrice = costPrice * (1 + markup / 100);
                                        document.getElementById("selling_price").value = sellingPrice.toFixed(2);
                                    });
                                </script>

                                <div class="col-md-4 form-group">
                                    <label for="uom" class="col-form-label">UOM</label>
                                    <input type="text" name="uom" id="uom" class="form-control form-control-sm">
                                </div>

                                <!-- Barcode -->
                                <div class="col-md-4 form-group">
                                    <label for="barcode" class="col-form-label">Barcode</label>
                                    <input type="text" name="barcode" id="barcode" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="expiration_date" class="col-form-label">Expiration Date:</label>
                                    <input type="text" name="expiration_date" id="expiration_date" class="form-control form-control-sm">
                                </div>

                                <!-- Status -->
                                <div class="col-md-4 form-group">
                                    <label for="status" class="col-form-label">Status</label>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" name="status" id="status" value="1">
                                        <label class="custom-control-label" for="status">Active</label>
                                    </div>
                                </div>
                            </div>
                            </div>
                            
                            
                            <div class="tab-pane fade" id="other-details" role="tabpanel" aria-labelledby="other-details-tab">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="GST">GST:</label>
                                    <input type="text" name="GST" id="GST" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Max_Level_Qty">Max Level Qty:</label>
                                    <input type="text" name="Max_Level_Qty" id="Max_Level_Qty" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Min_Level_Qty">Min Level Qty:</label>
                                    <input type="text" name="Min_Level_Qty" id="Min_Level_Qty" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Reorder_Level_Qty">Reorder_Level_Qty:</label>
                                    <input type="text" name="Reorder_Level_Qty" id="Reorder_Level_Qty" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Old_Product_Code">Old Product Code</label>
                                    <input type="text" name="Old_Product_Code" id="Old_Product_Code" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Min_Selling_Price">Min Selling Price</label>
                                    <input type="text" name="Min_Selling_Price" id="Min_Selling_Price" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Min_Selling_Price_Code">Min Selling Price Code</label>
                                    <input type="text" name="Min_Selling_Price_Code" id="Min_Selling_Price_Code" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Normal_Selling_Price">Normal Selling Price</label>
                                    <input type="text" name="Normal_Selling_Price" id="Normal_Selling_Price" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Normal_Selling_Price">Normal Selling Price Code</label>
                                    <input type="text" name="Normal_Selling_Price_Code" id="Normal_Selling_Price_Code" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Discount_Code">Discount Code</label>
                                    <input type="text" name="Discount_Code" id="Discount_Code" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Warranty">Warranty</label>
                                    <input type="text" name="Warranty" id="Warranty" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Accessories">Accessories</label>
                                    <input type="text" name="Accessories" id="Accessories" class="form-control form-control-sm">
                                </div>


                                <div class="col-md-4 form-group">
                                    <label for="MarketPrice">Market Price</label>
                                    <input type="text" name="MarketPrice" id="MarketPrice" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Project_Price">Project Price</label>
                                    <input type="text" name="Project_Price" id="Project_Price" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Project_Commision">Project Commision</label>
                                    <input type="text" name="Project_Commision" id="Project_Commision" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Distributor_Price">Distributor Price</label>
                                    <input type="text" name="Distributor_Price" id="Distributor_Price" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="Distributor_Commision">Distributor Commision</label>
                                    <input type="text" name="Distributor_Commision" id="Distributor_Commision" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 form-group">
                                    <!--- For Spacing Line Break--->
                                </div>

                                <div class="col-md-4 form-group form-check">
                                    <input type="hidden" name="Dormant" value="0">
                                    <input type="checkbox" name="Dormant" id="Dormant" class="form-check-input" value="1">
                                    <label for="Dormant">Dormant</label>
                                </div>

                                <div class="col-md-4 form-group form-check">
                                    <input type="hidden" name="Bal_Qty_Check" value="0">
                                    <input type="checkbox" name="Bal_Qty_Check" id="Bal_Qty_Check" class="form-check-input" value="1">
                                    <label for="Bal_Qty_Check">Bal Qty Check</label>
                                </div>

                                <div class="col-md-4 form-group form-check">
                                    <input type="hidden" name="Batch_Managed" value="0">
                                    <input type="checkbox" name="Batch_Managed" id="Batch_Managed" class="form-check-input" value="1">
                                    <label for="Batch_Managed">Batch Managed</label>
                                </div>

                                <div class="col-md-4 form-group form-check">
                                    <input type="hidden" name="Serialized" value="0">
                                    <input type="checkbox" name="Serialized" id="Serialized" class="form-check-input" value="1">
                                    <label for="Serialized">Serialized</label>
                                </div>

                                <div class="col-md-4 form-group form-check">
                                    <input type="hidden" name="Menu_Item" value="0">
                                    <input type="checkbox" name="Menu_Item" id="Menu_Item" class="form-check-input" value="1">
                                    <label for="Menu_Item">Menu Item</label>
                                </div>

                                <div class="col-md-4 form-group form-check">
                                    <input type="hidden" name="Nett_Item" value="0">
                                    <input type="checkbox" name="Nett_Item" id="Nett_Item" class="form-check-input" value="1">
                                    <label for="Nett_Item">Nett Item</label>
                                </div>

                                <div class="col-md-4 form-group form-check">
                                    <input type="hidden" name="Non_Stock_Item" value="0">
                                    <input type="checkbox" name="Non_Stock_Item" id="Non_Stock_Item" class="form-check-input" value="1">
                                    <label for="Non_Stock_Item">Non Stock Item</label>
                                </div>

                            </div>
                            </div>
                        
                        </div>
                        

                        <!-- Submit Button -->
                        <div class="col-12 form-group text-right">
                            <button type="submit" class="btn btn-primary">Create Product</button>
                        </div>
                    </form>

                    <!-- Include Bootstrap JS -->
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

                </div>
            </div>
        </div>
    </section>
@endsection
