<!-- resources/views/products/edit.blade.php -->
@extends('layouts.merchant.merchant')
@section('title','Edit Product')
@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Title -->
            <div class="row mb-3">
                <div class="col-12">
                    <h1 class="m-0 text-dark">Edit Product</h1>
                </div>
            </div>

            <!-- Edit Product Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Details</h3>
                </div>
                <div class="card-body">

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


                    <form action="{{ route('merchants.products.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')


                        <div class="tab-content">
                        <div class="tab-pane fade show active" id="top-details" role="tabpanel" aria-labelledby="top-details-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Category -->
                                    <div class="form-group">
                                        <label for="category_id">Category</label>
                                        <select name="category_id" id="category_id" class="form-control" required>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>
                                                    {{ $category->category_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Subcategory -->
                                    <div class="form-group">
                                        <label for="subcategory_id">Subcategory</label>
                                        <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                                            @foreach($subcategories as $subcategory)
                                                <option value="{{ $subcategory->id }}" {{ $subcategory->id == $product->subcategory_id ? 'selected' : '' }}>
                                                    {{ $subcategory->sub_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Brand -->
                                    <div class="form-group">
                                        <label for="brand_id">Brand</label>
                                        <select name="brand_id" id="brand_id" class="form-control" required>
                                            @foreach($brands as $brand)
                                                <option value="{{ $brand->id }}" {{ $brand->id == $product->brand_id ? 'selected' : '' }}>
                                                    {{ $brand->brand_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Short Name -->
                                    <div class="form-group">
                                        <label for="short_name">Short Name</label>
                                        <input type="text" name="short_name" id="short_name" class="form-control" value="{{ $product->short_name }}" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <!-- Description -->
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea name="description" id="description" class="form-control" rows="4">{{ $product->description }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Status -->
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <div class="form-check">
                                            <input type="checkbox" name="status" id="status" class="form-check-input" value="1" {{ $product->status ? 'checked' : '' }}>
                                            <label class="form-check-label" for="status">Active</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Markup -->
                                    <div class="form-group">
                                        <label for="markup">Markup</label>
                                        <input type="number" name="markup" id="markup" class="form-control" value="{{ $product->markup }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Cost Code -->
                                    <div class="form-group">
                                        <label for="cost_code">Cost Code</label>
                                        <input type="text" name="cost_code" id="cost_code" class="form-control" value="{{ $product->cost_code }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Cost Price -->
                                    <div class="form-group">
                                        <label for="cost_price">Cost Price</label>
                                        <input type="number" name="cost_price" id="cost_price" class="form-control" value="{{ $product->cost_price }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Selling Price -->
                                    <div class="form-group">
                                        <label for="selling_price">Selling Price</label>
                                        <input type="number" name="selling_price" id="selling_price" class="form-control" value="{{ $product->selling_price }}" required readonly>
                                    </div>
                                </div>


                                <script>
                                    document.addEventListener("input", function () {
                                        const costPrice = parseFloat(document.getElementById("cost_price").value) || 0;
                                        const markup = parseFloat(document.getElementById("markup").value) || 0;

                                        const sellingPrice = costPrice * (1 + markup / 100);
                                        document.getElementById("selling_price").value = sellingPrice.toFixed(2);
                                    });
                                </script>


                                <div class="col-md-6">
                                    <!-- UOM -->
                                    <div class="form-group">
                                        <label for="uom">UOM</label>
                                        <input type="text" name="uom" id="uom" class="form-control" value="{{ $product->uom }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Barcode -->
                                    <div class="form-group">
                                        <label for="barcode">Barcode</label>
                                        <input type="text" name="barcode" id="barcode" class="form-control" value="{{ $product->barcode }}">
                                    </div>
                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="expiration_date">Expiration Date</label>
                                        <input type="text" name="expiration_date" id="expiration_date" class="form-control" value="{{ $product->expiration_date }}">
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div class="tab-pane fade" id="other-details" role="tabpanel" aria-labelledby="other-details-tab">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="GST">GST</label>
                                    <input type="text" name="GST" id="GST" class="form-control" value="{{ $product->GST }}">
                                </div>
                            </div>

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label for="Max_Level_Qty">Max Level Quantity</label>
                                    <input type="number" name="Max_Level_Qty" id="Max_Level_Qty" class="form-control" value="{{ $product->Max_Level_Qty }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Min_Level_Qty">Min Level Quantity</label>
                                    <input type="number" name="Min_Level_Qty" id="Min_Level_Qty" class="form-control" value="{{ $product->Min_Level_Qty }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Reorder_Level_Qty">Reorder Level Quantity</label>
                                    <input type="number" name="Reorder_Level_Qty" id="Reorder_Level_Qty" class="form-control" value="{{ $product->Reorder_Level_Qty }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Old_Product_Code">Old Product Code</label>
                                    <input type="text" name="Old_Product_Code" id="Old_Product_Code" class="form-control" value="{{ $product->Old_Product_Code }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Min_Selling_Price">Min Selling Price</label>
                                    <input type="number" name="Min_Selling_Price" id="Min_Selling_Price" class="form-control" value="{{ $product->Min_Selling_Price }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Min_Selling_Price_Code">Min Selling Price Code</label>
                                    <input type="text" name="Min_Selling_Price_Code" id="Min_Selling_Price_Code" class="form-control" value="{{ $product->Min_Selling_Price_Code }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Normal_Selling_Price">Normal Selling Price</label>
                                    <input type="number" name="Normal_Selling_Price" id="Normal_Selling_Price" class="form-control" value="{{ $product->Normal_Selling_Price }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Normal_Selling_Price_Code">Normal Selling Price Code</label>
                                    <input type="text" name="Normal_Selling_Price_Code" id="Normal_Selling_Price_Code" class="form-control" value="{{ $product->Normal_Selling_Price_Code }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Discount_Code">Discount Code</label>
                                    <input type="text" name="Discount_Code" id="Discount_Code" class="form-control" value="{{ $product->Discount_Code }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Warranty">Warranty</label>
                                    <input type="text" name="Warranty" id="Warranty" class="form-control" value="{{ $product->Warranty }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Accessories">Accessories</label>
                                    <input type="text" name="Accessories" id="Accessories" class="form-control" value="{{ $product->Accessories }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group form-check">
                                    <input type="hidden" name="Dormant" value="0">
                                    <input type="checkbox" name="Dormant" id="Dormant" class="form-check-input" value="1" {{ $product->Dormant ? 'checked' : '' }}>
                                    <label for="Dormant" class="form-check-label"><b>Dormant</b></label>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="MarketPrice">Market Price</label>
                                    <input type="number" name="MarketPrice" id="MarketPrice" class="form-control" value="{{ $product->MarketPrice }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group form-check">
                                    <input type="hidden" name="Bal_Qty_Check" value="0">
                                    <input type="checkbox" name="Bal_Qty_Check" id="Bal_Qty_Check" class="form-check-input" value="1" {{ $product->Bal_Qty_Check ? 'checked' : '' }}>
                                    <label for="Bal_Qty_Check">Bal. Qty Check</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group form-check">
                                    <input type="hidden" name="Batch_Managed" value="0">
                                    <input type="checkbox" name="Batch_Managed" id="Batch_Managed" class="form-check-input" value="1" {{ $product->Batch_Managed ? 'checked' : '' }}>
                                    <label for="Batch_Managed">Batch Managed</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group form-check">
                                    <input type="hidden" name="Serialized" value="0">
                                    <input type="checkbox" name="Serialized" id="Serialized" class="form-check-input" value="1" {{ $product->Serialized ? 'checked' : '' }}>
                                    <label for="Serialized">Serialized</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group form-check">
                                    <input type="hidden" name="Menu_Item" value="0">
                                    <input type="checkbox" name="Menu_Item" id="Menu_Item" class="form-check-input" value="1" {{ $product->Menu_Item ? 'checked' : '' }}>
                                    <label for="Menu_Item">Menu Item</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group form-check">
                                    <input type="hidden" name="Nett_Item" value="0">
                                    <input type="checkbox" name="Nett_Item" id="Nett_Item" class="form-check-input" value="1" {{ $product->Nett_Item ? 'checked' : '' }}>
                                    <label for="Nett_Item">Nett Item</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group form-check">
                                    <input type="hidden" name="Non_Stock_Item" value="0">
                                    <input type="checkbox" name="Non_Stock_Item" id="Non_Stock_Item" class="form-check-input" value="1" {{ $product->Non_Stock_Item ? 'checked' : '' }}>
                                    <label for="Non_Stock_Item">Non Stock Item</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Project_Price">Project Price</label>
                                    <input type="number" name="Project_Price" id="Project_Price" class="form-control" value="{{ $product->Project_Price }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Project_Commision">Project Commission</label>
                                    <input type="number" name="Project_Commision" id="Project_Commision" class="form-control" value="{{ $product->Project_Commision }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Distributor_Price">Distributor Price</label>
                                    <input type="number" name="Distributor_Price" id="Distributor_Price" class="form-control" value="{{ $product->Distributor_Price }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Distributor_Commision">Distributor Commission</label>
                                    <input type="number" name="Distributor_Commision" id="Distributor_Commision" class="form-control" value="{{ $product->Distributor_Commision }}">
                                </div>
                            </div>            

                        </div>
                        </div>
                        
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
