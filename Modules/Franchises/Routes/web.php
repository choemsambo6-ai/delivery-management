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

Route::prefix('franchises')->group(function () {
    Route::get('/', 'FranchisesController@index');
    Route::get('create', 'FranchisesController@create');
    Route::post('store', 'FranchisesController@store');
    Route::get('{id}/show', 'FranchisesController@show');
    Route::get('{id}/edit', 'FranchisesController@edit');
    Route::post('{id}/update', 'FranchisesController@update');
    Route::get('{id}/destroy', 'FranchisesController@destroy');
});
