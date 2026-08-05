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

Route::prefix('payroll')->group(function () {
    // Generate
    Route::get('/generatesalaryhandle', 'PayrollController@GenerateSalaryhandle');
    // Employee
    Route::get('/employee', 'EmployeeController@index')->name('employee.index');
    Route::get('/employee/create', 'EmployeeController@create')->name('employee.create');
    Route::POST('/employee/save', 'EmployeeController@store')->name('employee.store');
    Route::get('/employee/show/{id}', 'EmployeeController@show')->name('employee.show');
    Route::get('/employee/edit/{id}.html', 'EmployeeController@edit')->name('employee.edit');
    Route::get('/employee/delete/{id}.html', 'EmployeeController@destroy')->name('employee.destroy');
    Route::PATCH('/employee/update/{id}.html', 'EmployeeController@update')->name('employee.update');

    // List Off Salary Detail
    Route::get('/list_off_salary_detail', 'PayrollController@exportReviewSalary')->name('loan.exportReviewSalary');

    // Gurantor
    Route::get('{id}/guarantor/create/', 'EmployeeController@guarantor_create');
    Route::POST('/guarantor/save', 'EmployeeController@guarantor_store')->name('gurantor.store');
    Route::get('{id}/guarantor/edit', 'EmployeeController@guarantor_edit');
    Route::PATCH('/guarantor/update/{id}.html', 'EmployeeController@guarantor_update')->name('gurantor.update');

    Route::get('{sid}/guarantor/get_gu_district/{id}', 'EmployeeController@get_gu_district')->name('get_gu_district');
    Route::get('{sid}/guarantor/get_gu_commune/{id}', 'EmployeeController@get_gu_commune')->name('get_gu_commune');
    Route::get('{sid}/guarantor/get_gu_village/{id}', 'EmployeeController@get_gu_village')->name('get_gu_village');

    Route::get('employee/get_co_district/{id}', 'EmployeeController@get_co_district')->name('get_co_district');
    Route::get('employee/get_co_commune/{id}', 'EmployeeController@get_co_commune')->name('get_co_commune');
    Route::get('employee/get_co_village/{id}', 'EmployeeController@get_co_village')->name('get_co_village');

    Route::get('employee/get_district/{id}', 'EmployeeController@get_district')->name('get_district');
    Route::get('employee/get_commune/{id}', 'EmployeeController@get_commune')->name('get_commune');
    Route::get('employee/get_village/{id}', 'EmployeeController@get_village')->name('get_village');

    // Filter
    Route::GET('/employee/district.html', 'EmployeeController@getDistrict')->name('pt.getDistrict');
    Route::GET('/employee/commune.html', 'EmployeeController@getCommune')->name('pt.getCommune');
    Route::GET('/employee/village.html', 'EmployeeController@getVillage')->name('pt.getVillage');

    // Contract
    Route::get('/contract', 'ContractController@index')->name('contract.index');
    Route::get('/contract/create', 'ContractController@create')->name('contract.create');
    Route::get('/download/{file}', 'ContractController@download')->name('download');
    Route::POST('/contract/save', 'ContractController@store')->name('contract.store');

    Route::get('/contract/edit/{id}.html', 'ContractController@edit')->name('contract.edit');
    Route::get('/contract/delete/{id}.html', 'ContractController@destroy')->name('contract.destroy');
    Route::PATCH('/contract/update/{id}.html', 'ContractController@update')->name('contract.update');
    // active and inactive
    Route::get('/contract/active/{id}.html', 'ContractController@active')->name('contract.active');
    Route::get('/contract/inactive/{id}.html', 'ContractController@inactive')->name('contract.inactive');

    // payroll
    Route::get('/', 'PayrollController@index');
    Route::get('get_payroll', 'PayrollController@get_payroll');
    Route::get('create', 'PayrollController@create');
    Route::post('store', 'PayrollController@store');
    Route::get('{id}/show', 'PayrollController@show');
    Route::get('{id}/edit', 'PayrollController@edit');
    Route::post('{id}/update', 'PayrollController@update');
    Route::get('{id}/destroy', 'PayrollController@destroy');
    Route::get('{id}/pdf', 'PayrollController@pdf_payroll');
    Route::get('{id}/print', 'PayrollController@print_payroll');
    Route::get('printpayroll', 'PayrollController@printpayroll');

    Route::get('review_salary', 'PayrollController@review_salary');
    Route::get('generate_salary', 'PayrollController@generate_salary');
    Route::get('review_excel_salary', 'PayrollController@review_excel_salary');
    Route::get('/getcontract/{id}', 'PayrollController@getcontract');
    Route::get('/getAllowance/{id}', 'PayrollController@getAllowance')->name('contract.getAllowance');

    // payments
    Route::get('{id}/payment/', 'PayrollPaymentController@index');
    Route::get('{id}/payment/create', 'PayrollPaymentController@create');
    Route::post('{id}/payment/store', 'PayrollPaymentController@store');
    Route::get('payment/{id}/show', 'PayrollPaymentController@show');
    Route::get('payment/{id}/edit', 'PayrollPaymentController@edit');
    Route::post('payment/{id}/update', 'PayrollPaymentController@update');
    Route::get('payment/{id}/destroy', 'PayrollPaymentController@destroy');
    // items
    Route::prefix('item')->group(function () {
        Route::get('/', 'PayrollItemController@index');
        Route::get('create', 'PayrollItemController@create');
        Route::post('store', 'PayrollItemController@store');
        Route::get('{id}/show', 'PayrollItemController@show');
        Route::get('{id}/edit', 'PayrollItemController@edit');
        Route::post('{id}/update', 'PayrollItemController@update');
        Route::get('{id}/destroy', 'PayrollItemController@destroy');
    });
    // templates
    Route::prefix('template')->group(function () {
        Route::get('/', 'PayrollTemplateController@index');
        Route::get('create', 'PayrollTemplateController@create');
        Route::post('store', 'PayrollTemplateController@store');
        Route::get('{id}/show', 'PayrollTemplateController@show');
        Route::get('{id}/edit', 'PayrollTemplateController@edit');
        Route::post('{id}/update', 'PayrollTemplateController@update');
        Route::get('{id}/destroy', 'PayrollTemplateController@destroy');
    });
    // Position
    Route::get('/position', 'PositionController@index')->name('position.index');
    Route::get('/position/create', 'PositionController@create')->name('position.create');
    Route::POST('/position/save', 'PositionController@store')->name('position.store');
    Route::get('/position/edit/{id}.html', 'PositionController@edit')->name('position.edit');
    Route::get('/position/delete/{id}.html', 'PositionController@destroy')->name('position.destroy');
    Route::PATCH('/position/update/{id}.html', 'PositionController@update')->name('position.update');

    // department
    Route::get('/department', 'DepartmentController@index')->name('department.index');
    Route::get('/department/create', 'DepartmentController@create')->name('department.create');
    Route::POST('/department/save', 'DepartmentController@store')->name('department.store');
    Route::get('/department/edit/{id}.html', 'DepartmentController@edit')->name('department.edit');
    Route::get('/department/delete/{id}.html', 'DepartmentController@destroy')->name('department.destroy');
    Route::PATCH('/department/update/{id}.html', 'DepartmentController@update')->name('department.update');
});
