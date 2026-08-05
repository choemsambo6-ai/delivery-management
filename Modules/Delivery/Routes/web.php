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
Route::prefix('location')->group(function () {
    Route::get('/tracking-view', 'LocationController@getlocationview');
});

Route::prefix('pickup')->group(function () {
    // delivery
    Route::get('/pickup_list', 'DeliveryController@pickuplist');
    Route::get('pickup_assign', 'DeliveryController@pickupassign');
    Route::get('assign_delivery_qrcodepickup', 'DeliveryController@assign_delivery_qrcode_pickup');
    Route::get('delivery_qrcode_pickup/{id}', 'DeliveryController@delivery_qrcodepickup');
    Route::post('store_scan_assignpickup', 'DeliveryController@store_scan_assignpickup');
});

// booking
Route::prefix('booking')->group(function () {
    Route::get('list', 'DeliveryController@listbooking');
    Route::get('list_confirmed_booking', 'DeliveryController@listConfirmedBooking');
    Route::get('create', 'DeliveryController@createbooking');
    Route::post('store', 'DeliveryController@storebooking');
    Route::post('store_pickup', 'DeliveryController@storebookingpickup');
    Route::get('{id}/cancel', 'DeliveryController@cancelbooking');
    Route::get('sendAssignPickupTelegramByBookingId/{id}', 'DeliveryController@sendAssignPickupTelegramByBookingId');
    Route::post('{id}/confirm', 'DeliveryController@Confirmbooking');
    Route::get('check-qrcode/{qrcode}', 'DeliveryController@checkQrCode');
   

  
});
Route::prefix('delivery')->group(function () {
    Route::get('/', 'DeliveryController@index')->name('delivery.exportListDelivery');
    // Route::get('send-notification', [FirebaseLoanController::class, 'sendLoanNotification']);
    Route::get('create', 'DeliveryController@create');
    Route::get('entry_data_item', 'DeliveryController@entry_data_item');
    Route::post('store_data_item', 'DeliveryController@store_data_item');
    Route::post('update_pickup', 'DeliveryController@update_pickup')->name('delivery.update_pickup');
    Route::post('store', 'DeliveryController@store');
    Route::get('{id}/show', 'DeliveryController@show');
    Route::get('{id}/print_delivery', 'DeliveryController@print_delivery');
    Route::get('assigndeliveryby', 'DeliveryController@assigndeliveryby');
    Route::post('store_assigndelivery', 'DeliveryController@store_assigndelivery');
    Route::post('storecomplete', 'DeliveryController@storecomplete');
    Route::get('complete', 'DeliveryController@complete');
    Route::get('{id}/edit_delivery', 'DeliveryController@edit_delivery')->name('delivery.index');
    Route::put('{id}/update_delivery', 'DeliveryController@update_delivery')->name('delivery.update_delivery');
    Route::get('{id}/destroy', 'DeliveryController@destroy');
    Route::get('list_print_qrcode', 'DeliveryController@listPrintqrcode')->name('delivery.list_print_qrcode');
    Route::post('store_print_qrcode', 'DeliveryController@store_print_qrcode');
    Route::post('modify_servicefee', 'DeliveryController@modify_servicefee');
    Route::get('tracking_delivery', 'DeliveryController@tracking');
   // Route::get('tracking', 'DeliveryController@tracking');
   
   //clear  daata on databass
   Route::get('clear_data', 'DeliveryController@Cleardata');
   Route::post('confirm_clear_data','DeliveryController@ConfirmCleardata');

    // Mange print qrcode Proccess
    Route::get('menu_print_qrcode', 'DeliveryController@menu_print_qrcode');
    Route::get('print_qrcodeblank', 'DeliveryController@print_Qrcodeblank');
    Route::post('store_qrcodeblank', 'DeliveryController@store_qrcodeblank');
    Route::get('qrcodeblank/{id}', 'DeliveryController@qrcodeblank');
    Route::get('list_history_qrocode', 'DeliveryController@list_history_qrocode');
    Route::get('scan_qrcode', 'DeliveryController@entryScanqrcode');
    Route::post('store_scan_qrcode', 'DeliveryController@storeScanQrcode');
    Route::get('scan_assign', 'DeliveryController@scanAssign');
    Route::get('delivery_qrcode/{id}', 'DeliveryController@deliveryqrcode');
    Route::get('scan_in', 'DeliveryController@scanIn');
    Route::get('get_barcodecode/{id}', 'DeliveryController@getBarcodecode');
    Route::post('store_scan_in', 'DeliveryController@storeScanIn');
    
    
    Route::get('get_qrcode/{id}', 'DeliveryController@getqrcode');
    Route::get('checking_qrcode/{id}', 'DeliveryController@checkingQrcode');
    Route::post('store_scan_assign', 'DeliveryController@store_scan_assign');

    // scanner qrcode
    Route::get('qrcode_scanner', 'DeliveryController@qrcode_scanner');
    Route::post('store_qrcodscanner', 'DeliveryController@store_qrcodescanner');
    Route::get('qrcodescanner/{id}', 'DeliveryController@qrcodescanner');
    Route::post('scanner_qrcode/storescannercode', 'DeliveryController@store_scannercode');

    // list qrcode
    Route::get('list_qrcode', 'DeliveryController@list_qrcode');
    // cancel and return
    Route::post('reasoncancel', 'DeliveryController@reasoncancel');
    Route::get('cancel_list', 'DeliveryController@cancel_list');
    Route::get('invoice_return', 'DeliveryController@invoice_return');
    Route::post('store_return', 'DeliveryController@store_return');
    Route::get('view_return', 'DeliveryController@view_return');
    Route::get('{id}/return_view_detail', 'DeliveryController@return_view_detail');
    Route::get('{id}/print_cancelList', 'DeliveryController@print_cancelList');

    Route::get('printQrcode/{id}', 'DeliveryController@printQrcode');
    // banner
    Route::prefix('banner')->group(function () {
        Route::get('/', 'BannerController@index');
        Route::post('store', 'BannerController@store');
        Route::get('{id}/edit', 'BannerController@edit');
        Route::post('{id}/update', 'BannerController@update');
        Route::delete('{id}', 'BannerController@destroy');
    });
    Route::prefix('reason_cancel')->group(function () {
        Route::get('/', 'ReasonCancelController@index');
        Route::get('create', 'ReasonCancelController@create');
        Route::post('store', 'ReasonCancelController@store');
        Route::get('{id}/edit', 'ReasonCancelController@edit');
        Route::post('{id}/update', 'ReasonCancelController@update');
        Route::get('{id}/destroy', 'ReasonCancelController@destroy');
        Route::get('remark', 'ReasonCancelController@remark');
        Route::get('remark_create', 'ReasonCancelController@CreateRemark');
        Route::post('store_remark', 'ReasonCancelController@storeRemark');
        Route::get('{id}/edit_remark', 'ReasonCancelController@editRemark');
        Route::post('{id}/update_remark', 'ReasonCancelController@updateRemark');
        Route::get('{id}/destroy_remark', 'ReasonCancelController@destroyRemark');
    });
    // payment-detail
  
  
});
Route::prefix('payment')->group(function () {
    // staff clear payment
    Route::get('staff', 'PaymentCollectionController@staff');
    Route::get('list_invoicestaff', 'PaymentCollectionController@list_invoicestaff');
    Route::post('store_clearpaymentstaff', 'PaymentCollectionController@store_clearpaymentstaff');
    Route::get('staff_confirm_payment', 'PaymentCollectionController@staff_confirm_payment');
    Route::get('confirm_payment_staff', 'PaymentCollectionController@confirm_payment_staff');
    Route::get('view_payment_staff', 'PaymentCollectionController@view_payment_staff');
    Route::get('{id}/detail_payment_staff', 'PaymentCollectionController@detail_payment_staff');
    Route::get('staff_confirm_payment', 'PaymentCollectionController@staff_confirm_payment');
    Route::get('{id}/detail_payment_pdf', 'PaymentCollectionController@detail_payment_pdf');
    Route::post('modify_amount', 'PaymentCollectionController@modify_amount');
    // shop clear payment
    Route::get('shop', 'PaymentCollectionController@shop');
    Route::get('list_invoice_shop', 'PaymentCollectionController@invoice_shop');
    Route::post('shopClearPayment', 'PaymentCollectionController@shopClearPayment');
    Route::get('confirm_payment_shop', 'PaymentCollectionController@confirm_payment_shop');
    Route::get('store_confirm_payment', 'PaymentCollectionController@store_confirm_payment');
    Route::get('view_payment_shop', 'PaymentCollectionController@view_payment_shop');
    Route::get('{id}/detail_payment_shop', 'PaymentCollectionController@detail_payment_shop');
    Route::get('sendtotalagramCustomerpayment/{id}/{reference}', 'PaymentCollectionController@sendtotalagramCustomer');
    //  Transaction EOD
    // Route::get('end_of_days', 'PaymentCollectionController@endofdays');

    // clear payment pickup
    Route::get('payment_pickup', 'PaymentCollectionController@pickupPayment');
    Route::post('shopPaymentPickup', 'PaymentCollectionController@shopPaymentPickup');
    Route::get('sendtotalagramCustomerPickup/{id}/{reference}', 'PaymentCollectionController@sendtotalagramCustomerPickup');

});
Route::prefix('setting')->group(function () {
    Route::prefix('zone_type')->group(function () {
        Route::get('/', 'ZoneTypeController@index');
        Route::get('create', 'ZoneTypeController@create');
        Route::post('store', 'ZoneTypeController@store');
        Route::get('{id}/edit', 'ZoneTypeController@edit');
        Route::post('{id}/update', 'ZoneTypeController@update');
        Route::get('{id}/destroy', 'ZoneTypeController@destroy');
        Route::get('pickup_by_customer', 'ZoneTypeController@PickupByCustomer');
        Route::post('storeAssigpickup', 'ZoneTypeController@storeAssigpickup');
        
        
    });

    // zone
    Route::prefix('zone')->group(function () {
        Route::get('/', 'ZoneController@index');
        Route::get('create', 'ZoneController@create');
        Route::post('store', 'ZoneController@store');
        Route::get('{id}/edit', 'ZoneController@edit');
        Route::post('{id}/update', 'ZoneController@update');
        Route::get('{id}/destroy', 'ZoneController@destroy');
    });
});
Route::prefix('report')->group(function () {
    //delivery report
    Route::get('daily_collection_sheet', 'DeliveryController@daily_collection_sheet');
    Route::get('collect_by_driver', 'DeliveryController@collect_by_driver');
    Route::get('collect_by_client', 'DeliveryController@collect_by_client');
    Route::get('cancel_collect_sheet', 'DeliveryController@cancel_collect_sheet');
    Route::get('return_collect_sheet', 'DeliveryController@return_collect_sheet');
    Route::get('pickup_collect_sheet', 'DeliveryController@pickup_collect_sheet');
    Route::get('delivery_summary', 'DeliveryController@delivery_summary');
    Route::get('deliverycleint_summary', 'DeliveryController@deliverycleint_summary');
    Route::get('collect_package_client', 'DeliveryController@collect_package_client');
    Route::get('delivery_report', 'DeliveryController@delivery_report');
    Route::get('payment_staff', 'DeliveryController@payment_staff');
    Route::get('payment_shop', 'DeliveryController@payment_shop');
    Route::get('clear_payment_customer', 'DeliveryController@clear_payment_customer');

    
   

    
});
// get data delivery
Route::get('delivery/repayment_loan/getTotalRequiredToClose/{id}', 'RepaymentLoanController@getTotalRequiredToClose');
Route::get('delivery/get_cycle/{id}', 'DeliveryController@get_cycle');

Route::prefix('accounting/end_of_days')->group(function () {
    Route::get('create', 'PaymentCollectionController@endofdays');
    Route::get('store_eod', 'PaymentCollectionController@storeendofdays');
    Route::get('print_eod/{date}', 'PaymentCollectionController@printeod')->name('end_of_days.print_eod');
    Route::get('start_days', 'PaymentCollectionController@start_days');
    Route::post('openday_store', 'PaymentCollectionController@openday_store');
});