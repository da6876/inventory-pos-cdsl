<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ecommerce\EcommerceController;
use App\Http\Controllers\inventory\purchase\PurchaseController;
use \App\Http\Controllers\inventory\InventoryController;
use \App\Http\Controllers\inventory\SalesController;
use App\Http\Controllers\product\BrandController;
use App\Http\Controllers\product\CategoryController;
use App\Http\Controllers\product\ProductController;
use App\Http\Controllers\product\ProductTypeController;
use App\Http\Controllers\product\SubCategoryController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login-request', [AuthController::class, 'loginReq'])->name('login-request');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('forget-password', [AuthController::class, 'forgetPassword'])->name('forget.password');
Route::post('forget-password-request', [AuthController::class, 'forgetPasswordReq'])->name('forget-password-request');

Route::resource('ecom/shop', EcommerceController::class);
Route::prefix('select')->group(function () {
    Route::get('categorys', [CategoryController::class, 'getCategorySelect'])->name('select.categorys');
    Route::get('product-types', [ProductTypeController::class, 'getProductTypeSelect'])->name('select.producttype');
    Route::get('suppliers', [CategoryController::class, 'getSupplierSelect'])->name('select.suppliers');
    Route::get('warehouses', [CategoryController::class, 'getWarehouseSelect'])->name('select.warehouses');
    Route::get('subcategories', [SubCategoryController::class, 'getSubCategorySelect'])->name('select.subcategorys');
    Route::get('brands', [BrandController::class, 'getBrandSelect'])->name('select.brands');
    Route::get('products', [ProductController::class, 'getProductSelect'])->name('select.products');
    Route::get('products-inventory', [ProductController::class, 'getProductFromInventory'])->name('select.products.inventory');
    Route::get('products-shop', [ProductController::class, 'getFilteredProducts'])->name('select.products.shop');
    Route::get('roles', [UserManagementController::class, 'getRolesSelect'])->name('select.roles');
});

Route::group(['middleware' => 'auth'], function () {
    Route::resource('dashboard', DashboardController::class);

    Route::resource('brand', BrandController::class);
    Route::get('/brands/get-data', [BrandController::class, 'getData'])->name('brand.getData');

    Route::resource('user', UserManagementController::class);
    Route::get('/users/get-data', [UserManagementController::class, 'getData'])->name('user.getData');

    Route::resource('category', CategoryController::class);
    Route::get('/categorys/get-data', [CategoryController::class, 'getData'])->name('category.getData');

    Route::resource('subcategory', SubCategoryController::class);
    Route::get('/subcategorys/get-data', [SubCategoryController::class, 'getData'])->name('subcategory.getData');

    Route::resource('producttype', ProductTypeController::class);
    Route::get('/producttypes/get-data', [ProductTypeController::class, 'getData'])->name('producttype.getData');

    Route::resource('product', ProductController::class);
    Route::get('/products/get-data', [ProductController::class, 'getData'])->name('product.getData');

    Route::resource('purchase', PurchaseController::class);
    Route::get('/purchases/get-data', [PurchaseController::class, 'getData'])->name('product.getData');

    Route::prefix('inventory')->group(function () {
        Route::get('overview', [InventoryController::class, 'stock']);
        Route::get('getOverview', [InventoryController::class, 'stockOverview']);
        Route::get('movements', [InventoryController::class, 'stockMov']);
        Route::get('getmovements', [InventoryController::class, 'stockMovements']);
    });
    Route::prefix('sales')->group(function () {
        Route::get('pos', [SalesController::class, 'pos']);
        Route::post('save/pos', [SalesController::class, 'store'])->name('pos.save');
        Route::get('sale/{sale}/invoice', [SalesController::class, 'invoice'])->name('pos.sale.invoice');
        Route::get('online', [SalesController::class, 'online']);
        Route::get('returns', [SalesController::class, 'returns']);
    });

});
