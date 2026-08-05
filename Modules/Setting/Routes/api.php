<?php

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->group(function () {
    Route::prefix('setting')->group(function () {
        Route::get('/', 'Api\v1\SettingController@index');
        Route::get('organisation', 'Api\v1\SettingController@organisation');
        Route::get('general', 'Api\v1\SettingController@general');
        Route::get('email', 'Api\v1\SettingController@email');
        Route::get('sms', 'Api\v1\SettingController@sms');
        Route::get('system', 'Api\v1\SettingController@system');
        Route::post('update', 'Api\v1\SettingController@update');
        Route::get('system_update', 'Api\v1\SettingController@system_update');
        Route::get('other', 'Api\v1\SettingController@other');
        Route::get('exchangerate', 'Api\v1\SettingController@exchangerate');
        Route::post('exchangerate_store', 'Api\v1\SettingController@exchangerate_store');
        //
    });
});
