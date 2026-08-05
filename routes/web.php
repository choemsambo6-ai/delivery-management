<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/
// //route for installation
// Route::get('install', 'InstallController@index');
// Route::group(['prefix' => 'install'], function () {
//    Route::get('start', 'InstallController@index');
//    Route::get('requirements', 'InstallController@requirements');
//    Route::get('permissions', 'InstallController@permissions');
//    Route::any('database', 'InstallController@database');
//    Route::any('installation', 'InstallController@installation');
//    Route::get('complete', 'InstallController@complete');
//
// });

Route::get('report_customer', [App\Http\Controllers\Controller::class, 'CustomerReport']);
Route::get('report_customer_detail/{client_id}', [App\Http\Controllers\Controller::class, 'CustomerReportDetail']);
Route::get('report_payment_customer', [App\Http\Controllers\Controller::class, 'report_payment_customer']);
Route::get('report_customer_pickup/{client_id}/{reference}', [App\Http\Controllers\Controller::class, 'sendtotalagramCustomerpickup']);
Route::get('report_customer_pickup/{client_id}', [App\Http\Controllers\Controller::class, 'report_customer_pickup']);

Route::GET('privacy-policy.html', [App\Http\Controllers\Controller::class, 'policy'])->name('policy.index');
Route::get('locale/{locale}', function ($locale) {
    Session::put('locale', $locale);

    // dd(Session::put('locale', $locale));
    return redirect()->back();
});
Route::get('/linkstorage', function () {
    Artisan::call('storage:link'); // this will do the command line job
});

// //cron route
Route::get('cron', 'CronController@index');
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('config:clear');

    return redirect('/');

});

Route::get('changepassword', function () {
    $user = \Modules\User\Entities\User::where('email', 'admin@admin.com')->first();
    $user->password = Hash::make('123456');
    $user->save();
    echo 'Password changed successfully.';
});
//
// Route::get('update',
//    function () {
//        \Illuminate\Support\Facades\Artisan::call('migrate');
//        \Laracasts\Flash\Flash::success("Successfully Updated");
//        return redirect('/');
//    });
Route::get('migrate_seed',
    function () {
        \Illuminate\Support\Facades\Artisan::call('module:migrate');
        \Illuminate\Support\Facades\Artisan::call('module:seed');
        \Laracasts\Flash\Flash::success('Successfully Installed');

        return redirect('/');
    });
// Route::group(['prefix' => 'update'], function () {
//    Route::get('download', 'UpdateController@download');
//    Route::get('install', 'UpdateController@install');
//    Route::get('clean', 'UpdateController@clean');
//    Route::get('finish', 'UpdateController@finish');
// });

Route::get('/image/{name}', function ($name) {
    $path = storage_path('app/images/' . $name);

    return response()->file($path, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
});