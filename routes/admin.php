<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CounterController;
use App\Http\Controllers\Admin\OrderController;

Route::group(['namespace'=>'Admin', 'as' => 'admin.', 'prefix'=>'admin'] ,function(){
    Route::group(['namespace' => 'Auth', 'prefix' => 'auth', 'as' => 'auth.'], function(){
        Route::get('/code/captcha/{tmp}', 'LoginController@captcha')->name('default-captcha');
        Route::get('login', 'LoginController@login')->name('login');
        Route::post('login', 'LoginController@submit');
        Route::get('logout', 'LoginController@logout')->name('logout');
    });

    Route::group(['middleware' => ['admin']], function(){
        Route::get('/', 'DashboardController@dashboard')->name('dashboard');
        Route::post('account-status','DashboardController@accountStats')->name('account-status');
        Route::get('settings', 'SystemController@settings')->name('settings');
        Route::post('settings', 'SystemController@settingsUpdate');
        Route::get('settings-password', 'SystemController@settings')->name('settings.password');
        Route::post('settings-password', 'SystemController@settingsPasswordUpdate')->name('settings-password');

        Route::group(['prefix' => 'custom-role', 'as' => 'custom-role.', 'middleware' => ['module:employee_role_section']], function () {
            Route::get('create', 'CustomRoleController@create')->name('create');
            Route::post('create', 'CustomRoleController@store');
            Route::get('edit/{id}', 'CustomRoleController@edit')->name('edit');
            Route::post('update/{id}', 'CustomRoleController@update')->name('update');
            Route::delete('delete/{id}', 'CustomRoleController@distroy')->name('delete');
            Route::post('search', 'CustomRoleController@search')->name('search');
            Route::get('status/{id}/{status}', 'CustomRoleController@status')->name('status');
            Route::get('export-employee-role', 'CustomRoleController@employee_role_export')->name('export-employee-role');
        });

        Route::group(['prefix' => 'employee', 'as' => 'employee.', 'middleware' => ['module:employee_section']], function () {
            Route::get('add-new', 'EmployeeController@add_new')->name('add-new');
            Route::post('add-new', 'EmployeeController@store');
            Route::get('list', 'EmployeeController@list')->name('list');
            Route::get('update/{id}', 'EmployeeController@edit')->name('edit');
            Route::post('update/{id}', 'EmployeeController@update')->name('update');
            Route::delete('delete/{id}', 'EmployeeController@distroy')->name('delete');
            Route::get('export-employee', 'EmployeeController@employee_list_export')->name('export-employee');
        });

        Route::group(['prefix' => 'category', 'as' => 'category.', 'middleware' => ['module:category_section']], function () {
            Route::get('add', 'CategoryController@index')->name('add');
            Route::get('add-sub-category', 'CategoryController@subIndex')->name('add-sub-category');
            Route::post('store', 'CategoryController@store')->name('store');
            Route::post('update/{id}', 'CategoryController@update')->name('update');
            Route::post('update-sub/{id}', 'CategoryController@updateSub')->name('update-sub');
            Route::post('store', 'CategoryController@store')->name('store');
            Route::get('status/{id}/{status}', 'CategoryController@status')->name('status');
            Route::delete('delete/{id}', 'CategoryController@delete')->name('delete');
            Route::get('subcategories', 'CategoryController@getSubCategories')->name('subcategories');
            Route::get('export', 'CategoryController@exportCategory')->name('export');
            Route::get('render-edit-canvas', 'CategoryController@renderEditCanvas')->name('render-edit-canvas');
            Route::get('render-view-canvas', 'CategoryController@renderViewCanvas')->name('render-view-canvas');
            Route::get('delete-after-shifting-modal', 'CategoryController@deleteAfterShiftingModal')->name('delete-after-shifting-modal');
            Route::get('sub-category/render-edit-canvas', 'CategoryController@renderSubCategoryEditCanvas')->name('sub-category.render-edit-canvas');
            Route::get('sub-category/render-view-canvas', 'CategoryController@renderSubCategoryViewCanvas')->name('sub-category.render-view-canvas');
            Route::get('sub-category/delete-after-shifting-modal', 'CategoryController@deleteSubCategoryAfterShiftingModal')->name('sub-category.delete-after-shifting-modal');
        });

        Route::group(['prefix' => 'brand', 'as' => 'brand.', 'middleware' => ['module:brand_section']], function () {
            Route::get('add', 'BrandController@index')->name('add');
            Route::post('store','BrandController@store')->name('store');
            Route::post('update/{id}', 'BrandController@update')->name('update');
            Route::delete('delete/{id}', 'BrandController@delete')->name('delete');
            Route::get('status/{id}/{status}', 'BrandController@status')->name('status');
            Route::get('export', 'BrandController@export')->name('export');
            Route::get('render-edit-canvas', 'BrandController@renderEditCanvas')->name('render-edit-canvas');
            Route::get('render-view-canvas', 'BrandController@renderViewCanvas')->name('render-view-canvas');
            Route::get('delete-after-shifting-modal', 'BrandController@deleteAfterShiftingModal')->name('delete-after-shifting-modal');
        });
        //unit
        Route::group(['prefix' => 'unit', 'as' => 'unit.', 'middleware' => ['module:unit_section']], function () {
            Route::get('index', 'UnitController@index')->name('index');
            Route::post('store', 'UnitController@store')->name('store');
            Route::post('update/{id}', 'UnitController@update')->name('update');
            Route::delete('delete/{id}', 'UnitController@delete')->name('delete');
            Route::get('status/{id}/{status}', 'UnitController@status')->name('status');
            Route::get('export', 'UnitController@export')->name('export');
            Route::get('render-edit-canvas', 'UnitController@renderEditCanvas')->name('render-edit-canvas');
            Route::get('render-view-canvas', 'UnitController@renderViewCanvas')->name('render-view-canvas');
            Route::get('delete-after-shifting-modal', 'UnitController@deleteAfterShiftingModal')->name('delete-after-shifting-modal');
        });

        Route::group(['prefix' => 'product', 'as' => 'product.', 'middleware' => ['module:product_section']], function () {
            Route::get('add', 'ProductController@index')->name('add');
            Route::post('store', 'ProductController@store')->name('store');
            Route::get('list', 'ProductController@list')->name('list');
            Route::get('edit/{id}', 'ProductController@edit')->name('edit');
            Route::get('details/{id}', 'ProductController@show')->name('show');
            Route::post('update/{id}', 'ProductController@update')->name('update');
            Route::delete('delete/{product}', 'ProductController@delete')->name('delete');
            Route::get('export', 'ProductController@export')->name('export');
            Route::get('barcode-generate/{id}', 'ProductController@barcodeGenerate')->name('barcode-generate');
            Route::get('barcode/{id}', 'ProductController@barcode')->name('barcode');
            Route::get('bulk-import', 'ProductController@bulkImportIndex')->name('bulk-import');
            Route::post('bulk-import', 'ProductController@bulkImportData');
            Route::get('bulk-export', 'ProductController@bulkExportData')->name('bulk-export');
            Route::get('status/{id}/{status}', 'ProductController@status')->name('status');
            Route::view('view-pdf', 'admin-views.product.pdf');

            //ajax request
            Route::get('get-categories', 'ProductController@getCategories')->name('get-categories');
            Route::get('remove-image/{id}/{name}', 'ProductController@remove_image')->name('remove-image');
        });

        Route::group(['prefix' => 'pos', 'as' => 'pos.', 'middleware' => ['module:pos_section']], function () {
            Route::get('/', 'POSController@index')->name('index');
            Route::get('quick-view', 'POSController@quickView')->name('quick-view');
            Route::post('variant_price', 'POSController@variant_price')->name('variant_price');
            Route::post('add-to-cart', 'POSController@addToCart')->name('add-to-cart');
            Route::post('add-to-cart-data', 'POSController@addToCartData')->name('add-to-cart-data');
            Route::post('remove-from-cart', 'POSController@removeFromCart')->name('remove-from-cart');
            Route::post('cart-items', 'POSController@cartItems')->name('cart_items');
            Route::post('update-quantity', 'POSController@updateQuantity')->name('updateQuantity');
            Route::post('empty-cart', 'POSController@emptyCart')->name('emptyCart');
            Route::post('tax', 'POSController@updateTax')->name('tax');
            Route::post('discount', 'POSController@updateDiscount')->name('discount');
            Route::get('customers', 'POSController@getCustomers')->name('customers');
            Route::get('customer-balance', 'POSController@customerBalance')->name('customer-balance');
            Route::post('order', 'POSController@placeOrder')->name('order');
            Route::get('orders', 'POSController@orderList')->name('orders');
            Route::get('order-details/{id}', 'POSController@order_details')->name('order-details');
            Route::get('invoice/{id}', 'POSController@generateInvoice')->name('invoice');
            Route::get('search-products','POSController@searchProduct')->name('search-products');
            Route::get('search-by-add','POSController@searchByAddProduct')->name('search-by-add');

            Route::post('coupon-discount', 'POSController@couponDiscount')->name('coupon-discount');
            Route::post('remove-coupon','POSController@removeCoupon')->name('remove-coupon');
            Route::get('change-cart','POSController@changeCart')->name('change-cart');
            Route::get('new-cart-id','POSController@newCartId')->name('new-cart-id');
            Route::get('clear-cart-ids','POSController@clearCartIds')->name('clear-cart-ids');
            Route::get('get-cart-ids','POSController@getCartIds')->name('get-cart-ids');
            Route::post('change-counter','POSController@changeCounter')->name('change-counter');
            Route::get('/get-subcategories', 'POSController@getSubcategories')->name('subcategories');
            Route::get('cancel-hold-order','POSController@cancelHoldOrder')->name('cancel-hold-order');
            Route::get('selected-customer','POSController@selectedCustomer')->name('selected-customer');

            Route::get('get-coupon', 'POSController@getCoupon')->name('get-coupon');

        });

        //account
        Route::group(['prefix' => 'account', 'as' => 'account.', 'middleware' => ['module:account_section']], function () {
            Route::get('add','AccountController@add')->name('add');
            Route::post('store', 'AccountController@store')->name('store');
            Route::get('list', 'AccountController@list')->name('list');
            Route::get('view/{id}', 'AccountController@view')->name('view');
            Route::get('edit/{id}', 'AccountController@edit')->name('edit');
            Route::post('update/{id}', 'AccountController@update')->name('update');
            Route::delete('delete/{id}', 'AccountController@delete')->name('delete');

            //expense
            Route::get('add-expense','ExpenseController@add')->name('add-expense');
            Route::post('store-expense', 'ExpenseController@store')->name('store-expense');

            //income
            Route::get('add-income', 'IncomeController@add')->name('add-income');
            Route::post('store-income', 'IncomeController@store')->name('store-income');
            //transfer
            Route::get('add-transfer', 'TransferController@add')->name('add-transfer');
            Route::post('store-transfer', 'TransferController@store')->name('store-transfer');
            //transection
            Route::get('list-transection', 'TransectionController@list')->name('list-transection');
            Route::get('transection-export', 'TransectionController@export')->name('transection-export');

            //payable
            Route::get('add-payable', 'PayableController@add')->name('add-payable');
            Route::post('store-payable', 'PayableController@store')->name('store-payable');
            Route::post('payable-transfer','PayableController@transfer')->name('payable-transfer');

            //receivable
            Route::get('add-receivable', 'ReceivableController@add')->name('add-receivable');
            Route::post('store-receivable', 'ReceivableController@store')->name('store-receivable');
            Route::post('receivable-transfer','ReceivableController@transfer')->name('receivable-transfer');
        });

        //customer
        Route::group(['prefix' => 'customer', 'as' => 'customer.', 'middleware' => ['module:customer_section']], function () {
            Route::get('add','CustomerController@index')->name('add');
            Route::post('store', 'CustomerController@store')->name('store');
            Route::get('list', 'CustomerController@list')->name('list');
            Route::get('view/{id}', 'CustomerController@view')->name('view');
            Route::get('edit/{id}', 'CustomerController@edit')->name('edit');
            Route::post('update/{id}', 'CustomerController@update')->name('update');
            Route::delete('delete/{id}', 'CustomerController@delete')->name('delete');
            Route::post('update-balance','CustomerController@updateBalance')->name('update-balance');
            Route::get('transaction-list/{id}', 'CustomerController@transactionList')->name('transaction-list');
        });
        //supplier
        Route::group(['prefix' => 'supplier', 'as' => 'supplier.', 'middleware' => ['module:supplier_section']], function () {
            Route::get('add','SupplierController@index')->name('add');
            Route::post('store', 'SupplierController@store')->name('store');
            Route::get('list', 'SupplierController@list')->name('list');
            Route::get('view/{id}', 'SupplierController@view')->name('view');
            Route::get('edit/{id}', 'SupplierController@edit')->name('edit');
            Route::post('update/{id}', 'SupplierController@update')->name('update');
            Route::delete('delete/{id}', 'SupplierController@delete')->name('delete');
            Route::get('products/{id}', 'SupplierController@productList')->name('products');
            Route::get('transaction-list/{id}', 'SupplierController@transactionList')->name('transaction-list');
            Route::post('add-new-purchase','SupplierController@addNewPurchase')->name('add-new-purchase');
            Route::post('pay-due','SupplierController@payDue')->name('pay-due');
        });
        //stock limit
        Route::group(['prefix' => 'stock', 'as' => 'stock.', 'middleware' => ['module:stock_section']], function () {
            Route::get('stock-limit', 'StocklimitController@stockLimit')->name('stock-limit');
            Route::get('render-update-quantity-modal', 'StocklimitController@renderUpdateQuantityModal')->name('render-update-quantity-modal');
            Route::post('update-quantity/{product}', 'StocklimitController@updateQuantity')->name('update-quantity');
            Route::get('export', 'StocklimitController@export')->name('export');
        });
        //business settings
        Route::group(['prefix' => 'business-settings', 'as' => 'business-settings.','middleware'=>['actch','module:setting_section']], function () {
            Route::get('shop-setup', 'BusinessSettingsController@shopIndex')->name('shop-setup');
            Route::post('update-setup', 'BusinessSettingsController@shopSetup')->name('update-setup');
            Route::get('shortcut-keys', 'BusinessSettingsController@shortcutKey')->name('shortcut-keys');
            Route::get('recaptcha-index', 'BusinessSettingsController@recaptchaIndex')->name('recaptcha-index');
            Route::post('recaptcha-update', 'BusinessSettingsController@recaptchaUpdate')->name('recaptcha-update');
        });

        //coupon
        Route::group(['prefix' => 'coupon', 'as' => 'coupon.', 'middleware' => ['module:coupon_section']], function () {
            Route::get('add-new', 'CouponController@addNew')->name('add-new');
            Route::post('store', 'CouponController@store')->name('store');
            Route::get('edit/{id}', 'CouponController@edit')->name('edit');
            Route::post('update/{id}', 'CouponController@update')->name('update');
            Route::get('status/{id}/{status}', 'CouponController@status')->name('status');
            Route::delete('delete/{id}', 'CouponController@delete')->name('delete');
        });

        //coupon
        Route::group(['prefix' => 'counter', 'as' => 'counter.', 'middleware' => ['module:counter_section']], function () {
            Route::get('index', [CounterController::class, 'index'])->name('index');
            Route::get('details/{id}', [CounterController::class, 'details'])->name('details');
            Route::post('store', [CounterController::class, 'store'])->name('store');
            Route::get('edit/{id}', [CounterController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [CounterController::class, 'update'])->name('update');
            Route::delete('delete/{id}', [CounterController::class, 'delete'])->name('delete');
            Route::get('status/{id}/{status}', [CounterController::class, 'changeStatus'])->name('status');
            Route::get('details/{id}', [CounterController::class, 'details'])->name('details');
            Route::get('details/{id}/export', [CounterController::class, 'export'])->name('export');
        });


        Route::group(['prefix' => 'order', 'as' => 'order.', 'middleware' => ['module:order_section']], function() {
            Route::controller(OrderController::class)->group(function() {
                Route::get('list', 'list')->name('list');
                Route::get('order-items-menu/{id}', 'orderItemsMenu')->name('order-items-menu');
                Route::get('search', 'search')->name('search');
                Route::get('export', 'export')->name('export');
                Route::get('details/{id}', 'details')->name('details');
                Route::post('refund/{id}', 'refund')->name('refund');
            });
        });

    });
});
