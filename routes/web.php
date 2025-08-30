<?php



use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;



use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Userview Controller
use App\Http\Controllers\UserController; 

// Role Controller
use App\Http\Controllers\RoleController;

// Permission Controller
use App\Http\Controllers\PermissionController;


// Merchant Controller
use App\Http\Controllers\MerchantController;


// Merchant Auth Controller
use App\Http\Controllers\MerchantAuthController;


// Merchant Profile Controller
use App\Http\Controllers\MerchantProfileController;

// Category Controller 
use App\Http\Controllers\CategoryController;

//Subcategory Controller
use App\Http\Controllers\SubcategoryController;

//Brand Controller
use App\Http\Controllers\BrandController;

use App\Http\Controllers\ProductController;

use App\Http\Controllers\BankController;


// Sales Controller
use App\Http\Controllers\SalesController;


use Barryvdh\Snappy\Facades\SnappyPdf;

use App\Http\Controllers\SalesReportController;


use App\Http\Controllers\SupplierController;


use App\Http\Controllers\StockEntryController;

use App\Http\Controllers\StockActivityController;


use App\Http\Controllers\CustomerController;

use App\Http\Controllers\CreditSalesController;



use App\Http\Controllers\CreditPaymentController;

use App\Http\Controllers\CreditSalesReportController;

use App\Http\Controllers\CustomerReportController;

use App\Http\Controllers\CreditNoteController;

use App\Http\Controllers\DebitNoteController;


use App\Http\Controllers\CustomerStatementController;



use App\Http\Controllers\CustomerStatementSummaryController;

use App\Http\Controllers\CustomerOutstandingTransactionController;

use App\Http\Controllers\CustomerOutstandingBalanceReportController;

use App\Http\Controllers\InvoiceSelectedPaymentReportController;

use App\Http\Controllers\CustomerPaymentController;

use App\Http\Controllers\CreditSalesReport2Controller;

use App\Http\Controllers\QuoteController;

use App\Http\Controllers\QuoteReportController;



use App\Http\Controllers\QuotationParameterController;



// Ensure role middleware works as expected
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin', function () {
        return 'Admin Dashboard';
    });
});

// Ensure permission middleware works as expected
Route::middleware(['permission:manage users'])->group(function () {
    Route::get('/manage-users', function () {
        return 'User Management';
    });
});


// Dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');


// Profile Route

Route::middleware('auth')->group(function () {
    // Profile Edit Route
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    // Profile Update Route
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');


    // Profile Delete Route
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Display the profile view
    Route::get('/profile', [ProfileController::class, 'view'])->name('profile.view');
    


});



// Display All User View Controller
Route::middleware(['auth'])->group(function () {
    // Route for displaying all users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // Show form to create a new user
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');

    // Store new user
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    // Show form to edit user
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');

    // Update user
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

    // Delete user
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    
});



// Route to Create Role
Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
// Route to Store Role
Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
// Route to Delete Role
Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');




// Route to Create and Assign Permission
Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
Route::post('/permissions/assign', [PermissionController::class, 'assignRole'])->name('permissions.assign');


// View Roles with Permissions
Route::get('/roles-permissions', [RoleController::class, 'showRolesWithPermissions'])->name('roles.permissions');



// Route for creating permission
Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');

// Route for storing permission
Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');

// Route for deleting permission
Route::delete('/permissions/{id}', [PermissionController::class, 'destroy'])->name('permissions.destroy');



Route::get('/roles/manage', [RoleController::class, 'manageRolesPermissions'])->name('roles.manage');
Route::post('/roles/assign-permissions', [RoleController::class, 'assignPermissions'])->name('permissions.assign');
Route::post('/roles/remove-permission', [RoleController::class, 'removePermission'])->name('permissions.remove');



// Logout route
Route::post('/logout', function (Request $request) {
    Auth::logout(); // Log out the user
    $request->session()->invalidate(); // Invalidate the session
    $request->session()->regenerateToken(); // Regenerate CSRF token

    return redirect('/login'); // Redirect to the login page
})->name('logout');








// Merchant Registration

Route::get('/merchant/register', function () {
    return view('merchants.register');
})->name('merchants.register');

Route::post('/merchant/register', [MerchantController::class, 'store'])->name('merchants.store');



// Merchant Login

Route::prefix('merchant')->group(function () {
    Route::get('/login', [MerchantAuthController::class, 'showLoginForm'])->name('merchants.login');
    Route::post('/login', [MerchantAuthController::class, 'login']);
    Route::post('/logout', [MerchantAuthController::class, 'logout'])->name('merchants.logout');

    Route::middleware('auth:merchant')->group(function () {
        Route::get('/dashboard', function () {
            return view('merchants.dashboard');
        })->name('merchant.dashboard');
    });
});


// User Profile edit
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
});



// Merchant Profile Edit
Route::middleware('auth:merchant')->group(function () {
    // View the merchant's profile
    Route::get('/merchant/profile', [MerchantProfileController::class, 'show'])->name('merchant.profile');

    // Edit the merchant's profile
    Route::get('/merchant/profile/edit', [MerchantProfileController::class, 'edit'])->name('merchants.editProfile');

    // Update the merchant's profile
    Route::put('/merchant/profile', [MerchantProfileController::class, 'update'])->name('merchants.updateProfile');
});





// Merchant Modules



Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('subcategories', SubcategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('products', ProductController::class);
});



Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {

    // Route to display list of products
    Route::get('products', [ProductController::class, 'index'])->name('merchants.products.index');

    // Route to show the form to create a new product
    Route::get('products/create', [ProductController::class, 'create'])->name('merchants.products.create');
    
    // Route to store the new product
    Route::post('products', [ProductController::class, 'store'])->name('merchants.products.store');

    Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('merchants.products.edit');
    
    // Route to update the product information
    Route::put('products/{product}', [ProductController::class, 'update'])->name('merchants.products.update');


});




Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant', 'as' => 'merchants.'], function () {
    // Define the resource routes for banks
    Route::resource('banks', BankController::class);
});

Route::middleware(['auth:merchant'])->prefix('merchant')->name('merchants.')->group(function () {
    Route::get('sales', [SalesController::class, 'index'])->name('sales.index');  // Display sales form
    Route::post('sales', [SalesController::class, 'store'])->name('sales.store');  // Process the sales form  

});


// Don't combine with above cause in controller already define to fetch product based on merchant id
Route::get('/products/details', [SalesController::class, 'getProductDetails'])->name('products.details');





// Route to Generate Receipt
Route::get('sales/{salesId}/receipt', [SalesController::class, 'generateReceipt'])->name('sales.generateReceipt');








Route::middleware(['auth:merchant'])->prefix('merchants')->name('merchants.')->group(function () {
    Route::get('receipt-config', [MerchantController::class, 'showReceiptConfigForm'])->name('receipt-config');
    Route::post('receipt-config/store', [MerchantController::class, 'storeReceiptConfig'])->name('receipt-config.store');
    Route::post('receipt-config/update', [MerchantController::class, 'updateReceiptConfig'])->name('receipt-config.update');
});






Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'],  function () {
    // Route for showing the report form
    Route::get('/reportgeneration', [SalesReportController::class, 'showReportForm'])->name('report.form');

    // Route for generating summary report
    Route::post('/reportgeneration/summary', [SalesReportController::class, 'generateSummaryReport'])->name('report.summary');

    // Route for generating detailed report
    Route::post('/reportgeneration/detailed', [SalesReportController::class, 'generateDetailedReport'])->name('report.detailed');

    // If you have a generate route for the sales report
    Route::post('/reportgeneration/generate', [SalesReportController::class, 'generateReport'])->name('sales.report.generate');
});



Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::resource('suppliers', SupplierController::class);
});





Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    // Route for showing the stock entry form
    Route::get('/stock-entry', [StockEntryController::class, 'index'])->name('stock.entry');
    
    // Route for submitting the stock entry form
    Route::post('/stock-entry', [StockEntryController::class, 'store'])->name('stock.store');

    Route::get('/stock-entry/view', [StockEntryController::class, 'viewStock'])->name('stock.view');

    Route::delete('/merchant/stock-entry/remove/{id}', [StockEntryController::class, 'remove'])->name('stock.remove');

    Route::get('/stock/edit/{id}', [StockEntryController::class, 'edit'])->name('stock.edit');
    
    Route::put('/stock/update/{id}', [StockEntryController::class, 'update'])->name('stock.update');

    //Route::get('stock/activities', [StockEntryController::class, 'showStockActivities'])->name('stock.activities');

    Route::get('/stock/activities', [StockActivityController::class, 'index'])->name('stock.activities');

    Route::get('stock/activities', [StockActivityController::class, 'showStockActivities'])->name('stock.activities');



    // Correct route for fetching the product by barcode
    Route::get('/stock-entry/fetch-product/{barcode}', [StockEntryController::class, 'fetchProduct']);
});



Route::middleware(['auth:merchant'])->prefix('merchant')->name('merchant.')->group(function () {
    // Resource route for customers
    Route::resource('customers', CustomerController::class);

    // Explicitly define the create route
    Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');


    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('merchant.customers.update');



});


Route::middleware(['auth:merchant'])->prefix('merchant')->name('merchants.')->group(function () {
    Route::get('creditsales', [CreditSalesController::class, 'index'])->name('creditsales.index');  // Display sales form
    Route::post('creditsales', [CreditSalesController::class, 'store'])->name('creditsales.store');  // Process the sales form  

});



Route::middleware(['auth:merchant'])->prefix('merchant')->name('merchants.')->group(function () {
    Route::get('creditpayment', [CreditPaymentController::class, 'index'])->name('creditpayment.index');
    Route::post('creditpayment/details', [CreditPaymentController::class, 'fetchDetails'])->name('creditpayment.fetchDetails');
    Route::post('creditpayment/pay', [CreditPaymentController::class, 'pay'])->name('creditpayment.pay');
    
});






Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    // Route for showing the report generation form
    Route::get('/sales/report', [CreditSalesReportController::class, 'showReportForm'])->name('credit.sales.report.form');
    
    // Route for generating the report based on the form submission
    Route::post('/sales/report/generate', [CreditSalesReportController::class, 'generateReport'])->name('credit.sales.report.generate');

    Route::get('/sales/report', [CreditSalesReportController::class, 'showReportForm'])->name('sales.report.form');

});




Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {

    Route::get('/customers-report', [CustomerReportController::class, 'index'])->name('merchant.customersreport.index');
    Route::post('/customers-report/fetch-data', [CustomerReportController::class, 'fetchData'])->name('merchant.customersreport.fetchData');


});





Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::get('/creditnote', [CreditNoteController::class, 'index'])->name('merchant.creditnote.index');
    Route::get('/creditnote/create', [CreditNoteController::class, 'create'])->name('merchant.creditnote.create');
    Route::post('/creditnote/store', [CreditNoteController::class, 'store'])->name('merchant.creditnote.store');

});





Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::get('/debitnote', [DebitNoteController::class, 'index'])->name('merchant.debitnote.index');
    Route::get('/debitnote/create', [DebitNoteController::class, 'create'])->name('merchant.debitnote.create');
    Route::post('/debitnote/store', [DebitNoteController::class, 'store'])->name('merchant.debitnote.store');

});


Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::get('/customer-statement', [CustomerStatementController::class, 'index'])->name('merchant.customer.statement');
    Route::post('/customer-statement/fetch', [CustomerStatementController::class, 'fetchData'])->name('merchant.customer.statement.fetch');
});


Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::get('/customer-statement-summary', [CustomerStatementSummaryController::class, 'index'])->name('customer.statement.summary');
    Route::get('/customer-statement-summary/data', [CustomerStatementSummaryController::class, 'fetchSummaryData']);
});


Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::get('/customer-outstanding-transactions', [CustomerOutstandingTransactionController::class, 'index'])->name('customer.outstanding.transactions');
    Route::post('/customer-outstanding-transactions/fetch', [CustomerOutstandingTransactionController::class, 'fetchData'])->name('customer.outstanding.transactions.fetch');
});


Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {

    Route::get('/customer-outstanding-balance', [CustomerOutstandingBalanceReportController::class, 'index'])->name('customer.outstanding.balance');
    
});


Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {

    Route::get('/invoiceselectedpaymentreport', [InvoiceSelectedPaymentReportController::class, 'index'])->name('merchant.invoiceselectedpaymentreport');

    Route::get('/invoiceselectedpaymentreport/pdf', [InvoiceSelectedPaymentReportController::class, 'generatePDF'])->name('merchant.invoiceselectedpaymentreport.pdf');

    Route::get('creditsalesreport2/pdf', [CreditSalesReport2Controller::class, 'generatePdf'])->name('creditsalesreport2.pdf');


});



Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    
    Route::get('/customer-payment-listing', [CustomerPaymentController::class, 'index'])->name('merchant.customer.payment.listing');

    Route::get('/customer-payment-listing-pdf', [CustomerPaymentController::class, 'generatePdf'])->name('merchant.customer.payment.listing.pdf');

});




Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    
    Route::get('creditsalesreport2', [CreditSalesReport2Controller::class, 'index'])->name('creditsalesreport2.index');
    
    Route::post('creditsalesreport2/filter', [CreditSalesReport2Controller::class, 'filter'])->name('creditsalesreport2.filter');

    Route::get('get-subcategories/{categoryId}', function ($categoryId) {
        return DB::table('subcategories')->where('category_id', $categoryId)->get();
    });
    

});




Route::middleware(['auth:merchant'])->prefix('merchant')->name('merchants.')->group(function () {
    Route::get('quote', [QuoteController::class, 'index'])->name('quote.index');  // Display sales form
    Route::post('quote', [QuoteController::class, 'store'])->name('quote.store');  // Process the sales form  

});


Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::get('quotereport', [QuoteReportController::class, 'index'])->name('merchants.quotereport.index');
    Route::post('quotereport/generate', [QuoteReportController::class, 'generateReport'])->name('merchants.quotereport.generate');

});




Route::group(['middleware' => ['auth:merchant'], 'prefix' => 'merchant'], function () {
    Route::get('quoteparameters', [QuotationParameterController::class, 'index'])->name('merchants.quoteparameters.index');
    Route::post('quoteparameters/save', [QuotationParameterController::class, 'save'])->name('merchants.quoteparameters.save');
});





// Login and Authentication Routes
require __DIR__.'/auth.php';
