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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::prefix('setting')->group(function () {

    Route::get('/assign_member', 'UserController@assign_member');
    Route::post('/assignmemberStore', 'UserController@assignmemberStore');
    Route::get('{id}/assignmemberdestroy', 'UserController@assignmemberdestroy');
    Route::get('{id}/assignmemberedit', 'UserController@assignmemberedit');
    Route::post('/assignmemberEditStore', 'UserController@assignmemberEditStore');

    Route::prefix('role')->group(function () {
        Route::get('/', 'RoleController@index');
        Route::get('/get_roles', 'RoleController@get_roles');
        Route::get('create', 'RoleController@create');
        Route::post('store', 'RoleController@store');
        Route::get('{id}/show', 'RoleController@show');
        Route::get('{id}/edit', 'RoleController@edit');
        Route::put('{id}/update    ', 'RoleController@update');
        Route::get('{id}/destroy', 'RoleController@destroy');
    });
});
Route::prefix('setting')->group(function () {
    Route::prefix('user')->group(function () {
        Route::get('', 'UserController@index');
        Route::get('menu_user', 'UserController@menu_user');
        Route::get('/get_users', 'UserController@get_users');
        Route::get('list_user_driver', 'UserController@ListDriver');
        Route::get('list_user_client', 'UserController@ListClient');
        Route::get('other_list', 'UserController@OtherList');
        Route::get('/get_branchs/{id}', 'UserController@get_branchs');
        Route::get('create', 'UserController@create');
        Route::post('store', 'UserController@store');
        Route::get('{id}/show', 'UserController@show');
        Route::get('{id}/postbackdate/{sid}', 'UserController@postbackdate');
        Route::get('{id}/edit', 'UserController@edit');
        Route::post('{id}/update', 'UserController@update');
        Route::get('{id}/destroy', 'UserController@destroy');
        Route::get('get_district/{id}', 'UserController@get_district');
        Route::get('get_commune/{id}', 'UserController@get_commune');
        Route::get('get_village/{id}', 'UserController@get_village');
        Route::get('get_co_district/{id}', 'UserController@get_co_district');
        Route::get('get_co_commune/{id}', 'UserController@get_co_commune');
        Route::get('get_co_village/{id}', 'UserController@get_co_village');
        Route::get('edit_profile', 'UserController@edit_profile');
        Route::post('update_profile', 'UserController@update_profile');
        Route::get('profile', 'UserController@profile');
        Route::post('profile/update_profile', 'UserController@update_profile');
        Route::get('profile/change_password', 'UserController@change_password');
        Route::post('profile/update_password', 'UserController@update_password');
        Route::get('profile/note', 'UserController@note');
        Route::get('profile/notification', 'UserController@notification');
        Route::get('profile/notification/mark_all_as_read', 'UserController@mark_all_notifications_as_read');
        Route::get('profile/notification/{id}/mark_as_read', 'UserController@mark_notification_as_read');
        Route::get('profile/notification/{id}/destroy', 'UserController@destroy_notification');
        Route::get('profile/notification/{id}/show', 'UserController@show_notification');
        Route::get('profile/activity_log/get_activity_logs', 'UserController@get_activity_logs');
        Route::get('profile/activity_log', 'UserController@activity_log');
        Route::get('profile/activity_log/{id}/show', 'UserController@show_activity_log');
        Route::get('profile/api', 'UserController@api');
        Route::post('profile/api/store_personal_access_token', 'UserController@store_personal_access_token');
        Route::post('profile/api/update_personal_access_token', 'UserController@update_personal_access_token');
        Route::get('profile/api/personal_access_token/{id}/destroy', 'UserController@destroy_personal_access_token');
        Route::post('profile/api/store_oauth_client', 'UserController@store_oauth_client');
        Route::post('profile/api/update_oauth_client', 'UserController@update_oauth_client');
        Route::get('profile/api/oauth_client/{id}/destroy', 'UserController@destroy_oauth_client');
        Route::get('/users_excel', 'UserController@exportusers_excel')->name('user.exportusers_excel');

        Route::get('/print/{id}', 'UserController@print');
        Route::get('/print_last_day/{id}', 'UserController@printlastday');
        Route::get('/print_provision/{id}', 'UserController@printprovision');
        Route::get('/print_leave/{id}', 'UserController@printleave');
        Route::get('/print_employee/{id}', 'UserController@printemployee');
        Route::get('/print_credit_officer/{id}', 'UserController@printcreditofficer');
        Route::get('/print_resignation/{id}', 'UserController@printresignation');
        Route::get('/print_warranty_letter/{id}', 'UserController@printwarrantyletter');
        Route::get('/print_servejob/{id}', 'UserController@printservejob');
        Route::get('/print_motorcycle/{id}', 'UserController@printmotorcycle');

        Route::get('/assign_branch', 'UserController@assign_branch');
        Route::post('/assignbranchStore', 'UserController@assignbranchStore');
        Route::get('{id}/assignbranchdestroy', 'UserController@assignbranchdestroy');
        Route::get('{id}/assignbranchedit', 'UserController@assignbranchedit');
        Route::post('/assignbranchEditStore', 'UserController@assignbranchEditStore');

        Route::get('profile/two_factor', 'UserController@two_factor');
        Route::post('profile/two_factor/enable', 'UserController@two_factor_enable');
        Route::post('profile/two_factor/disable', 'UserController@two_factor_disable');
        Route::post('profile/api/store_personal_access_token', 'UserController@store_personal_access_token');
        //

    });
});
Route::post('/2fa', function () {
    return redirect(URL()->previous());
})->name('2fa')->middleware('2fa');
// reports
Route::prefix('report')->group(function () {
    Route::get('user', 'ReportController@index');
    Route::get('user/performance', 'ReportController@performance');
    Route::get('user/coperformance', 'ReportController@coperformance');
    Route::get('user/productperformance', 'ReportController@productperformance');
    Route::get('user/coperformance_detail', 'ReportController@coperformance_detail');
    Route::get('user/coperformance_by_month', 'ReportController@coperformance_by_month');
    Route::get('user/locationperformance', 'ReportController@locationperformance');
    Route::get('user/branchperformance', 'ReportController@branchperformance');

    Route::get('user/get_loanofficer/{id}', 'ReportController@getloanofficer');
    Route::get('user/get_district/{id}', 'ReportController@get_district')->name('get_districtu');
    Route::get('user/get_commune/{id}', 'ReportController@get_commune')->name('get_communeu');
    Route::get('user/get_village/{id}', 'ReportController@get_village')->name('get_villageu');
});

Route::get('storage/uploads/{filename}', function ($filename) {

    $path = storage_path('app/public/uploads/'.$filename);

    if (! File::exists($path)) {
        abort(404);
    }

    $file = File::get($path);
    $type = File::mimeType($path);

    $response = Response::make($file, 200);
    $response->header('Content-Type', $type);

    return $response;
});
Route::get('storage/uploads/clients/{filename}', function ($filename) {

    $path = storage_path('app/public/uploads/clients/'.$filename);

    if (! File::exists($path)) {
        abort(404);
    }

    $file = File::get($path);
    $type = File::mimeType($path);

    $response = Response::make($file, 200);
    $response->header('Content-Type', $type);

    return $response;
});
