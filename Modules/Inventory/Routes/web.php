<?php

use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::group([], function () {
//     Route::resource('inventory', InventoryController::class)->names('inventory');
// });
Route::prefix('inventory')->group(function () {

    // Sale Manage
    Route::get('order_entry_data_item', 'InventoryController@saleList');
    Route::match(['get', 'post'], 'saleList', 'InventoryController@saleList');
    Route::match(['get', 'post'], 'addSale', 'InventoryController@addSale');
    Route::match(['get', 'post'], 'saleEdit/{id}', 'InventoryController@saleEdit');
    Route::get('saleDelete/{id}', 'InventoryController@saleDelete');


    Route::match(['get', 'post'], 'add_stock', 'InventoryController@add_stock');
    Route::match(['get', 'post'], 'add_stock_edit/{id}', 'InventoryController@add_stock_edit');
    Route::match(['get', 'post'], 'add_stock_save', 'InventoryController@add_stock_save');
    Route::get('add_stock_delete/{id}', 'InventoryController@add_stock_delete');
    Route::match(['get', 'post'], 'add_stock_adjustment', 'InventoryController@add_stock_adjustment');
    Route::match(['get', 'post'], 'add_stock_adjustment_edit/{id}', 'InventoryController@add_stock_adjustment_edit');
    Route::match(['get', 'post'], 'add_stock_adjustment_save', 'InventoryController@add_stock_adjustment_save');
    Route::get('add_stock_adjustment_delete/{id}', 'InventoryController@add_stock_adjustment_delete');
    Route::get('stock_transaction', 'InventoryController@stock_transaction');
    Route::get('stock_transactionProduct', 'InventoryController@stock_transactionProduct');
    Route::match(['get', 'post'], 'add_stock_transfer', 'InventoryController@add_stock_transfer');
    Route::match(['get', 'post'], 'addStockTransferEdit/{id}', 'InventoryController@addStockTransferEdit');
    Route::match(['get', 'post'], 'add_stock_transferCreate', 'InventoryController@add_stock_transferCreate');
    Route::get('addStockTransferDelete/{id}', 'InventoryController@addStockTransferDelete');
    Route::get('issuse_item', 'InventoryController@issuse_item');
    Route::get('inventory_setup', 'InventoryController@inventory_setup');
    Route::match(['get', 'post'], 'item_supplier', 'InventoryController@item_supplier');
    Route::match(['get', 'post'], 'item_supplier_edit/{id}', 'InventoryController@item_supplier_edit');
    Route::get('item_supplier_delete/{id}', 'InventoryController@item_supplier_delete');
    Route::match(['get', 'post'], 'item_store', 'InventoryController@item_store');
    Route::match(['get', 'post'], 'item_store_edit/{id}', 'InventoryController@item_store_edit');
    Route::get('item_store_delete/{id}', 'InventoryController@item_store_delete');
    Route::match(['get', 'post'], 'category', 'InventoryController@category');
    Route::match(['get', 'post'], 'category_edit/{id}', 'InventoryController@category_edit');
    Route::get('category_delete/{id}', 'InventoryController@category_delete');
    Route::match(['get', 'post'], 'group', 'InventoryController@group');
    Route::match(['get', 'post'], 'group_edit/{id}', 'InventoryController@group_edit');
    Route::get('group_delete/{id}', 'InventoryController@group_delete');
    Route::match(['get', 'post'], 'add_item', 'InventoryController@add_item');
    Route::match(['get', 'post'], 'add_item_edit/{id}', 'InventoryController@add_item_edit');
    Route::get('add_item_delete/{id}', 'InventoryController@add_item_delete');
    Route::match(['get', 'post'], 'add_item_batch', 'InventoryController@add_item_batch');
    Route::match(['get', 'post'], 'add_item_batch_edit/{id}', 'InventoryController@add_item_batch_edit');
    Route::get('add_item_batch_delete/{id}', 'InventoryController@add_item_batch_delete');

    Route::get('purchase_create', 'InventoryController@purchase_create');
    Route::POST('purchaseStore', 'InventoryController@purchaseStore');
    Route::get('purchaseList', 'InventoryController@purchaseList');
    Route::match(['get', 'post'], 'purchase_edit/{id}', 'InventoryController@purchase_edit');
    Route::get('purchase_delete/{id}', 'InventoryController@purchase_delete');
    Route::get('/get_Products/{id}', 'InventoryController@get_Products');

    Route::match(['get', 'post'], 'purchaseReturnCreate', 'InventoryController@purchaseReturnCreate');

    Route::match(['get', 'post'], 'purchaseReturnList', 'InventoryController@purchaseReturnList');
    Route::match(['get', 'post'], 'purchaseReturnEdit/{id}', 'InventoryController@purchaseReturnEdit');
    Route::get('purchaseReturnDelete/{id}', 'InventoryController@purchaseReturnDelete');

    Route::match(['get', 'post'], 'adjustmentList', 'InventoryController@adjustmentList');
    Route::match(['get', 'post'], 'adjustmentCreate', 'InventoryController@adjustmentCreate');
    Route::match(['get', 'post'], 'adjustmentEdit/{id}', 'InventoryController@adjustmentEdit');
    Route::get('adjustmentDelete/{id}', 'InventoryController@adjustmentDelete');

    Route::match(['get', 'post'], 'inventoryList', 'InventoryController@inventoryList');
    Route::match(['get', 'post'], 'inventoryListCreate', 'InventoryController@inventoryListCreate');
    Route::match(['get', 'post'], 'inventoryListEdit/{id}', 'InventoryController@inventoryListEdit')->name('inventory.inventoryListEdit');
    Route::get('inventoryListDelete/{id}', 'InventoryController@inventoryListDelete');

    Route::match(['get', 'post'], 'categoryList', 'InventoryController@categoryList');
    Route::match(['get', 'post'], 'categoryListCreate', 'InventoryController@categoryListCreate');
    Route::match(['get', 'post'], 'categoryListEdit/{id}', 'InventoryController@categoryListEdit');
    Route::get('categoryListDelete/{id}', 'InventoryController@categoryListDelete');

    Route::match(['get', 'post'], 'countStock', 'InventoryController@countStock');
    Route::match(['get', 'post'], 'countStockCreate', 'InventoryController@countStockCreate');
    Route::match(['get', 'post'], 'countStockEdit/{id}', 'InventoryController@countStockEdit');
    Route::get('countStockDelete/{id}', 'InventoryController@countStockDelete');

    Route::get('setProductAlert', 'InventoryController@setProductAlert');
    Route::match(['get', 'post'], 'printBarcode', 'InventoryController@printBarcode');
    Route::get('printBarcodePDF', 'InventoryController@printBarcodePDF');

    Route::get('units', 'InventoryController@units');
    Route::match(['get', 'post'], 'unitsCreate', 'InventoryController@unitsCreate');
    Route::match(['get', 'post'], 'unitsEdit/{id}', 'InventoryController@unitsEdit');
    Route::get('unitsDelete/{id}', 'InventoryController@unitsDelete');

    Route::match(['get', 'post'], 'discount', 'InventoryController@discount');
    Route::match(['get', 'post'], 'discountEdit/{id}', 'InventoryController@discountEdit');
    Route::get('discountDelete/{id}', 'InventoryController@discountDelete');

    Route::match(['get', 'post'], 'setProductExpire', 'InventoryController@setProductExpire');
    Route::match(['get', 'post'], 'setProductExpireEdit/{id}', 'InventoryController@setProductExpireEdit');
    Route::get('setProductExpireDelete/{id}', 'InventoryController@setProductExpireDelete');

    Route::match(['get', 'post'], 'pos', 'InventoryController@pos');
    Route::get('cart/update', 'InventoryController@cart_update')->name('pos.cart.update');
    Route::get('cart/add', 'InventoryController@cart_update')->name('pos.cart.add');
    Route::get('cart/order/pay', 'InventoryController@cart_update')->name('pos.order.pay');
    Route::get('cart/order/hold', 'InventoryController@cart_update')->name('pos.order.hold');
    Route::get('cart/clear', 'InventoryController@cart_update')->name('pos.cart.clear');

    // Products List by Shop
    Route::get('product_list', 'InventoryController@productlist');

    // Stock Count
    Route::get('report_stock_daily', 'InventoryController@report_stock_daily');

   
});

