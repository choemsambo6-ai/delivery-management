<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
use App\Http\Controllers\Api\v1\FirebaseLoanController;
Route::prefix('v1')->group(function () {
        Route::prefix('delivery')->group(function () {
            Route::get('list', 'Api\v1\DeliveryController@index');
            Route::get('reason', 'Api\v1\DeliveryController@reason');
            Route::get('payment', 'Api\v1\DeliveryController@payment');
            Route::get('paymentDetail', 'Api\v1\DeliveryController@paymentDetail');
            Route::get('dashboard', 'Api\v1\DeliveryController@dashboard');
            Route::get('scan_product', 'Api\v1\DeliveryController@scanProduct');
            Route::POST('get_product', 'Api\v1\DeliveryController@getProduct');
            Route::get('searchDelivery', 'Api\v1\DeliveryController@searchDelivery');
            Route::get('search', 'Api\v1\DeliveryController@search');
            Route::POST('transferDriver', 'Api\v1\DeliveryController@transferDriver');
            Route::POST('transferDelivery', 'Api\v1\DeliveryController@transferDelivery');
            Route::POST('storePaymentConfirm', 'Api\v1\DeliveryController@storePaymentConfirm');
            Route::POST('send_notification', 'Api\v1\FirebaseLoanController@sendLoanNotification');
            Route::get('getlistbanner', 'Api\v1\DeliveryController@getlistbanner');
            //Scan Stock in
            Route::get('scan_get_product', 'Api\v1\DeliveryController@ScangetProduct');
            Route::POST('store_scan_in', 'Api\v1\DeliveryController@StoreScanIn');

            // Costumer App
            Route::get('client_dashboard', 'Api\v1\DeliveryController@clientdashboard');
            Route::get('client-delivery-list', 'Api\v1\DeliveryController@clientlistdelivery');
            Route::get('client-payment', 'Api\v1\DeliveryController@clientpayment');
            Route::get('client-payment-detail', 'Api\v1\DeliveryController@clientpaymentDetail');
            Route::get('client-payment-print', 'Api\v1\DeliveryController@clientpaymentprint');
            Route::get('client_booking_list', 'Api\v1\DeliveryController@listClientbooking');
            

            // manage booking
            Route::get('booking', 'Api\v1\DeliveryController@booking');
            Route::POST('store_booking', 'Api\v1\DeliveryController@storebooking');
            Route::POST('accept_booking', 'Api\v1\DeliveryController@acceptbooking');
            Route::get('booking_list', 'Api\v1\DeliveryController@booking_list');
            Route::POST('chat_support', 'Api\v1\DeliveryController@chatsupport');
            Route::get('get_chat_support', 'Api\v1\DeliveryController@getChatsupport');
            Route::POST('confirmed_pickup', 'Api\v1\DeliveryController@confirmedPickup');
        });
        Route::prefix('report')->group(function () {
            // delivery report
            Route::get('daily_collection_sheet', 'ReportController@daily_collection_sheet');
            Route::get('collect_by_driver', 'ReportController@collect_by_driver');
            Route::get('collect_by_client', 'ReportController@collect_by_client');
            Route::get('cancel_collect_sheet', 'ReportController@cancel_collect_sheet');
            Route::get('return_collect_sheet', 'ReportController@return_collect_sheet');
            Route::get('pickup_collect_sheet', 'ReportController@pickup_collect_sheet');
            Route::get('delivery_summary', 'ReportController@delivery_summary');
            Route::get('deliverycleint_summary', 'ReportController@deliverycleint_summary');
            Route::get('collect_package_client', 'ReportController@collect_package_client');
            Route::get('delivery_report', 'ReportController@delivery_report');
            Route::get('payment_staff', 'ReportController@payment_staff');
            Route::get('payment_shop', 'ReportController@payment_shop');
            Route::get('get_deliveryofficer/{id}', 'ReportController@getdeliveryofficer');
            Route::get('get_deliverycleint/{id}', 'ReportController@getdeliverycleint');
            // Stock Count
            Route::get('report_stock_daily', 'ReportController@report_stock_daily');
        });
});
