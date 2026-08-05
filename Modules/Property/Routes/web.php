<?php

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

Route::prefix('property')->group(function() {
    Route::get('/stock', 'PropertyController@index');
    Route::get('/stock/ajax/listing', 'PropertyController@getPropertyList')->name('property.getPropertyList');
    Route::get('/create', 'PropertyController@create');
    Route::post('/store', 'PropertyController@store');
    Route::get('/edit/{id}.html', 'PropertyController@edit')->name('property.edit');
    Route::POST('/update/{id}.html', 'PropertyController@update')->name('property.update');
    Route::delete('/delete/{id}.html', 'PropertyController@destroy')->name('property.destroy');

    // Sale
    Route::prefix('sale')->group(function () {
        Route::get('/', 'PropertySaleController@index');
        Route::get('/create', 'PropertySaleController@create')->name('sale.create');
        Route::get('/search', 'PropertySaleController@search')->name('sale.search');
        Route::get('/save/property/tmp/{id}', 'PropertySaleController@saveTmp')->name('save.saveTmp');
        Route::delete('/tmp/{id}.html', 'PropertySaleController@destroyTmp')->name('saleTmp.destroy');
        Route::post('/store', 'PropertySaleController@store')->name('sale.store');
        Route::get('/property-sale/ajax/listing', 'PropertySaleController@getPropertySaleList')->name('sale.getPropertySaleList');
        Route::get('/edit/{id}.html', 'PropertySaleController@edit')->name('sale.edit');
        Route::get('/view/{id}.html', 'PropertySaleController@show')->name('sale.show');
        Route::delete('/delete/{id}.html', 'PropertySaleController@destroy')->name('sale.destroy');
        Route::post('/update/{id}', 'PropertySaleController@update')->name('sale.update');
        Route::delete('/tmp/edit/{id}.html', 'PropertySaleController@destroyTmpUpdate')->name('saleTmp.destroyTmpUpdate');

    });
    // Sale Return
    Route::prefix('sale_return')->group(function () {
        Route::get('/', 'PropertySaleReturnController@index')->name('sale_return.index');
        Route::get('/create', 'PropertySaleReturnController@create')->name('sale_return.create');
        Route::get('/property-sale-return/ajax/listing', 'PropertySaleReturnController@getPropertySaleReturnList')->name('sale_return.getPropertySaleReturnList');

    });
});