
<!--- Remember for EDIT PROFILE merchant got s only edit profile--->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Default Title')</title>
    
    <!--- AdminLTE Library --->
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0-alpha1/css/bootstrap.min.css"> <!-- Bootstrap for dropdown -->

    <style>
        
        .profile-btn {
            position: absolute;
            top: 10px;
            right: 20px;
            z-index: 9999; 
        }

        .profile-icon {
            font-size: 24px;
            margin-right: 10px;
            color: #fff;
        }

        .profile-name {
            font-size: 18px;
            font-weight: 500;
            color: #fff;
            text-transform: capitalize;
            display: inline-block;
            vertical-align: middle;
        }

        .brand-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            text-decoration: none;
            background-color: #343a40;
            border-radius: 5px;
        }

        .brand-link:hover {
            background-color: #495057;
            transition: background-color 0.3s ease;
        }

        
        .content-wrapper {
            margin-top: 0px; /* Adjust this value based on navbar height */
        }

        /* Ensure the submenu is hidden by default */
        .nav .nav-treeview {
            display: none;
            margin-left: 20px;
        }

        /* Show submenu on hover */
        .nav-item.has-treeview:hover > .nav-treeview {
            display: block;
        }

        /* Add some transition effect for smoothness */
        .nav-item.has-treeview > .nav-treeview {
            transition: all 0.3s ease-in-out;
        }



        .nav-item .nav-link.active {
    background-color: #007bff !important; /* Change this to your theme color */
    color: white !important;
}

.nav-item.has-treeview.menu-open > .nav-link {
    background-color: #0069d9 !important; /* Darker shade for open dropdown */
    color: white !important;
}





    </style>
    
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('merchant.dashboard') }}" class="brand-link">
        <i class="fas fa-user-circle profile-icon"></i>
        <span class="brand-text font-weight-light profile-name">{{ Auth::user()->name }} Dashboard</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Dashboard -->
                        <li class="nav-item">
            <a href="{{ route('merchant.dashboard') }}" class="nav-link {{ Route::currentRouteName() == 'merchant.dashboard' ? 'active' : '' }}">
                <i class="nav-icon fas fa-home-alt"></i>
                <p>Home</p>
            </a>
        </li>



                

                <!-- Categories with submenu -->
                <li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['categories.index', 'categories.create', 'subcategories.index', 'subcategories.create']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-th"></i>
        <p>
            Category / SubCategory
            <i class="right fas fa-angle-left"></i> <!-- Arrow icon for the dropdown -->
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('categories.index') }}" class="nav-link {{ Route::currentRouteName() == 'categories.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-th-list"></i>
                <p>View Categories</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('categories.create') }}" class="nav-link {{ Route::currentRouteName() == 'categories.create' ? 'active' : '' }}">
                <i class="nav-icon fas fa-plus-circle"></i>
                <p>Add Category</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('subcategories.index') }}" class="nav-link {{ Route::currentRouteName() == 'subcategories.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-list"></i>
                <p>View SubCategories</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('subcategories.create') }}" class="nav-link {{ Route::currentRouteName() == 'subcategories.create' ? 'active' : '' }}">
                <i class="nav-icon fas fa-folder-plus"></i>
                <p>Create SubCategory</p>
            </a>
        </li>
    </ul>
</li>


                <!-- Other menu items -->
                <li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['brands.index', 'brands.create']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-tag"></i>
        <p>
            Brand
            <i class="right fas fa-angle-left"></i> <!-- Arrow icon for the dropdown -->
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('brands.index') }}" class="nav-link {{ Route::currentRouteName() == 'brands.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-tags"></i>
                <p>View Brands</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('brands.create') }}" class="nav-link {{ Route::currentRouteName() == 'brands.create' ? 'active' : '' }}">
                <i class="nav-icon fas fa-plus-circle"></i>
                <p>Create Brands</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['merchants.products.index', 'merchants.products.create']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-box-open"></i>
        <p>
            Product
            <i class="right fas fa-angle-left"></i> <!-- Arrow icon for the dropdown -->
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('merchants.products.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.products.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-store"></i>   
                <p>All Products</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchants.products.create') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.products.create' ? 'active' : '' }}">
                <i class="nav-icon fas fa-plus-circle"></i>
                <p>Add New Product</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['merchants.banks.index', 'merchants.banks.create']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-university"></i>
        <p>
            Banks
            <i class="right fas fa-angle-left"></i> 
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('merchants.banks.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.banks.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-list ms-2"></i>
                <p>All Banks</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchants.banks.create') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.banks.create' ? 'active' : '' }}">
                <i class="nav-icon fas fa-plus-circle"></i>
                <p>Add New Bank</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['merchants.sales.index', 'report.form']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-dollar-sign"></i>
        <p>
            Cash Sales
            <i class="right fas fa-angle-left"></i> 
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('merchants.sales.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.sales.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-cash-register"></i>
                <p>Cash Sales Entry</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('report.form') }}" class="nav-link {{ Route::currentRouteName() == 'report.form' ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-line"></i>
                <p>Cash Sales Reports</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['merchants.receipt-config']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-cogs"></i>
        <p>
            Settings
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('merchants.receipt-config') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.receipt-config' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-invoice"></i>
                <p>Receipt Settings</p>
            </a>
        </li>
    </ul>
</li>


                

<li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['suppliers.index', 'stock.view', 'stock.entry', 'stock.activities']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-warehouse"></i>
        <p>
            Stock
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('suppliers.index') }}" class="nav-link {{ Route::currentRouteName() == 'suppliers.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-truck"></i>  
                <p>Suppliers</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('stock.view') }}" class="nav-link {{ Route::currentRouteName() == 'stock.view' ? 'active' : '' }}">
                <i class="nav-icon fas fa-box-open"></i>
                <p>View Stock</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('stock.entry') }}" class="nav-link {{ Route::currentRouteName() == 'stock.entry' ? 'active' : '' }}">
                <i class="nav-icon fas fa-plus-circle"></i>
                <p>Stock Entry</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('stock.activities') }}" class="nav-link {{ Route::currentRouteName() == 'stock.activities' ? 'active' : '' }}">
                <i class="nav-icon fas fa-history"></i>
                <p>Stock Activities</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['merchant.customers.index', 'merchant.customersreport.index']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-user"></i> 
        <p>
            Customer
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('merchant.customers.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchant.customers.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-plus"></i>
                <p>Customer Entry</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchant.customersreport.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchant.customersreport.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file"></i>
                <p>Customer Report</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item has-treeview {{ in_array(Route::currentRouteName(), ['merchants.quote.index', 'merchants.quotereport.index', 'merchants.quoteparameters.index']) ? 'menu-open' : '' }}">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-file-invoice"></i>
        <p>
            Quotation
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('merchants.quote.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.quote.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-contract"></i> 
                <p>Quotation Entry</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchants.quotereport.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.quotereport.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-alt"></i>
                <p>Quotation Report</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchants.quoteparameters.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.quoteparameters.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-cogs"></i> 
                <p>Quotation Parameter</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item has-treeview 
    {{ in_array(Route::currentRouteName(), [
        'merchants.creditsales.index', 'merchants.creditpayment.index', 'sales.report.form',
        'merchant.creditnote.index', 'merchant.debitnote.index', 'merchant.customer.statement',
        'customer.statement.summary', 'customer.outstanding.transactions', 
        'customer.outstanding.balance', 'merchant.invoiceselectedpaymentreport', 
        'merchant.customer.payment.listing', 'creditsalesreport2.index'
    ]) ? 'menu-open' : '' }}">
    
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-hand-holding-usd"></i>
        <p>
            Credit Sales
            <i class="fas fa-angle-left right"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('merchants.creditsales.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.creditsales.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-credit-card"></i> 
                <p>Credit Sales Entry</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchants.creditpayment.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchants.creditpayment.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-money-bill-wave"></i> 
                <p>Credit Payment</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('sales.report.form') }}" class="nav-link {{ Route::currentRouteName() == 'sales.report.form' ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-line"></i>
                <p>Credit Sales Report</p>  
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchant.creditnote.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchant.creditnote.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-receipt"></i>
                <p>Credit Note Entry</p>  
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchant.debitnote.index') }}" class="nav-link {{ Route::currentRouteName() == 'merchant.debitnote.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-receipt"></i>
                <p>Debit Note Entry</p>  
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchant.customer.statement') }}" class="nav-link {{ Route::currentRouteName() == 'merchant.customer.statement' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file"></i> 
                <p>Customer Statement Accounts</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('customer.statement.summary') }}" class="nav-link {{ Route::currentRouteName() == 'customer.statement.summary' ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-line"></i>
                <p>Customer Statement Summary</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('customer.outstanding.transactions') }}" class="nav-link {{ Route::currentRouteName() == 'customer.outstanding.transactions' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-invoice-dollar"></i>
                <p>Customer Outstanding Transaction</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('customer.outstanding.balance') }}" class="nav-link {{ Route::currentRouteName() == 'customer.outstanding.balance' ? 'active' : '' }}">
                <i class="nav-icon fas fa-balance-scale"></i>
                <p>Customer Outstanding Balance Report</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchant.invoiceselectedpaymentreport') }}" class="nav-link {{ Route::currentRouteName() == 'merchant.invoiceselectedpaymentreport' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-invoice-dollar"></i>
                <p>Invoice Selected Payment Report</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('merchant.customer.payment.listing') }}" class="nav-link {{ Route::currentRouteName() == 'merchant.customer.payment.listing' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-invoice"></i>
                <p>Customer Payment Received Listing</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('creditsalesreport2.index') }}" class="nav-link {{ Route::currentRouteName() == 'creditsalesreport2.index' ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-line"></i>
                <p>Credit Sales Report II</p>  
            </a>
        </li>
    </ul>
</li>


                





                

            </ul>
        </nav>
    </div>
</aside>


        <!-- Navbar with profile dropdown -->
    <nav class="main-header navbar navbar-expand navbar-light bg-white shadow-sm" style="height: 50px; border-bottom: 1px solid #dee2e6;">
        <div class="container-fluid">
            <!-- Navbar Content -->
            <div class="navbar-nav ml-auto">
                <button id="fullscreenBtn" class="btn btn-link text-dark d-flex align-items-center" style="font-size: 16px; padding: 0; border: none; background: transparent;">
                    <i class="fas fa-expand me-2"></i>FullScreen
                </button>
                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-link text-dark d-flex align-items-center" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                        <i class="fas fa-user-circle me-2" style="font-size: 20px;"></i>
                        <span style="font-size: 16px; font-weight: 500;">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item" href="{{ route('merchants.editProfile') }}">Edit Profile</a></li>
                        <li>
                            <form action="{{ route('merchants.logout') }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>


<script>
    document.getElementById('fullscreenBtn').addEventListener('click', function () {
        if (!document.fullscreenElement) {
            if (document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen();
            } else if (document.documentElement.mozRequestFullScreen) { 
                document.documentElement.mozRequestFullScreen();
            } else if (document.documentElement.webkitRequestFullscreen) { 
                document.documentElement.webkitRequestFullscreen();
            } else if (document.documentElement.msRequestFullscreen) { 
                document.documentElement.msRequestFullscreen();
            }
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.mozCancelFullScreen) { 
                document.mozCancelFullScreen();
            } else if (document.webkitExitFullscreen) { 
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) { 
                document.msExitFullscreen();
            }
        }
    });
</script>


        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                          
                        </div>
                    </div>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">


                    @yield('content')
                </div>
            </section>
        </div>

    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0-alpha1/js/bootstrap.bundle.min.js"></script> <!-- Bootstrap JS for dropdown functionality -->
    
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>

</body>
</html>
