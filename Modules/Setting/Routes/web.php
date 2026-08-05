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

Route::prefix('setting')->group(function () {
    Route::get('/', 'SettingController@index');
    Route::get('organisation', 'SettingController@organization');
    Route::get('general', 'SettingController@general');
    Route::get('email', 'SettingController@email');
    Route::get('sms', 'SettingController@sms');
    Route::get('system', 'SettingController@system');
    Route::post('update', 'SettingController@update');
    Route::get('system_update', 'SettingController@system_update');
    Route::get('other', 'SettingController@other');
    Route::get('exchangerate', 'SettingController@exchangerate');
    Route::post('exchangerate_store', 'SettingController@exchangerate_store');
    // set holiday
    Route::get('/holiday', 'SettingController@holidaylist');
    Route::get('/holiday/excel', 'SettingController@holidayexcel');
    Route::get('/holiday/create', 'SettingController@holidaycreate');
    Route::post('holiday_store', 'SettingController@holidaystore');
    Route::get('holiday/{date}/edit', 'SettingController@holidayedit');

    // check Error

    Route::get('/checkerror', 'SettingController@checkerror');

      Route::prefix('booking')->group(function () {
        Route::get('booking_type', 'SettingController@bookingType');
        Route::post('store_booking_type', 'SettingController@StoreBookingType');
    });

});
