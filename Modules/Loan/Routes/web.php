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

use Illuminate\Support\Facades\Route;
use Modules\Loan\Http\Controllers\FirebaseLoanController;

// report sent to customer

Route::get('loan/product/get_ChartOfAccount/{id}/{account_type}', 'LoanProductController@get_ChartOfAccount')->name('get_ChartOfAccount1');
Route::get('loan/test', 'LoanController@test');


// Mini HR
Route::prefix('manage_hr')->group(function () {
    Route::get('list_of_leave', 'ManagementHRController@listofleave');
    Route::get('request_leave', 'ManagementHRController@requestleave');
});

// Manage HR
Route::prefix('manage-hr')->group(function () {
    Route::get('qrcode_list', 'ManagementHRController@qrcodelist');
    Route::get('printqrcode/{id}', 'ManagementHRController@printqrcode');
});









// End Delivery
Route::prefix('loan')->group(function () {
    // load export
    Route::get('/export', 'LoanController@exportLoan')->name('loan.export');
    Route::get('/export_list_of_loan', 'LoanController@exportListOffloan')->name('loan.exportListOffLoan');

    Route::get('/', 'LoanController@index');
    Route::get('/approval', 'LoanController@approvalList');
    Route::post('approval_loanAll', 'LoanController@approval_loanAll');
    Route::post('approval_repaymentAll', 'LoanController@approval_repaymentAll');
    Route::post('approval_PaidoffAll', 'LoanController@approval_PaidoffAll');

    Route::post('disburse_loans_all', 'LoanController@disburse_loans_all');
    Route::get('{id}/approval_repayment/{trn}', 'LoanController@approval_repayment');
    Route::get('{id}/reject_repayment/{trn}', 'LoanController@reject_repayment');
    Route::get('{id}/approval_paidoff/{trn}', 'LoanController@approval_paidoff');
    Route::get('{id}/reject_paidoff/{trn}', 'LoanController@reject_paidoff');

    //  Upload QR Code
    Route::get('/upload_qrcode', 'LoanController@upload_qrcode');
    Route::post('/storeqrcode', 'LoanController@storeqrcode');
    Route::post('updateqrcode/{id}', 'LoanController@updateqrcode');

    // approval transaction
    Route::prefix('approval_transaction')->group(function () {
        Route::get('/', 'ApprovalTransactionController@index');
        Route::get('get_approval_transaction', 'ApprovalTransactionController@get_approval_transaction');
        Route::get('{id}/approval_store', 'ApprovalTransactionController@approval_store');
        Route::get('{id}/reject_store', 'ApprovalTransactionController@reject_store');
        Route::post('storetranfer', 'ApprovalTransactionController@storetranfer');
    });

    route::get('/approve_loans', 'LoanController@approve_loans');
    route::get('/reject_loans', 'LoanController@reject_loans');
    route::get('/disburse_loans', 'LoanController@disburse_loans');
    Route::get('/approval-payment', 'LoanController@approvalPaymentList');
    Route::get('/approval-paid-off', 'LoanController@approvalPaidOffList');
    Route::get('/disbursement', 'LoanController@disbursementList');
    Route::get('/written_off', 'LoanController@written_off');
    Route::get('get_loans', 'LoanController@get_loans');
    Route::get('export_written_off_loan', 'LoanController@export_written_off_loan')->name('loan.export_written_off_loan');

    Route::get('create', 'LoanController@create');
    Route::get('create_client_loan', 'LoanController@create_client_loan');
    Route::post('store', 'LoanController@store');
    Route::get('calculator', 'LoanController@create_loan_calculator');
    Route::post('calculator', 'LoanController@process_loan_calculator');
    Route::get('{id}/show', 'LoanController@show');
    Route::get('{id}/edit', 'LoanController@edit');
    Route::post('{id}/update', 'LoanController@update');
    Route::get('{id}/destroy', 'LoanController@destroy');
    Route::post('{id}/approve_loan', 'LoanController@approve_loan');
    Route::get('{id}/undo_approval', 'LoanController@undo_approval');
    Route::post('{id}/reject_loan', 'LoanController@reject_loan');
    Route::get('{id}/undo_rejection', 'LoanController@undo_rejection');
    Route::post('{id}/withdraw_loan', 'LoanController@withdraw_loan');
    Route::get('{id}/undo_withdrawn', 'LoanController@undo_withdrawn');
    Route::post('{id}/disburse_loan', 'LoanController@disburse_loan');
    Route::get('{id}/undo_disbursement', 'LoanController@undo_disbursement');
    Route::post('{id}/write_off_loan', 'LoanController@write_off_loan');
    Route::get('{id}/undo_write_off', 'LoanController@undo_write_off');
    Route::post('{id}/reschedule_loan', 'LoanController@reschedule_loan');
    Route::get('{id}/undo_reschedule', 'LoanController@undo_reschedule');
    Route::post('{id}/change_loan_officer', 'LoanController@change_loan_officer');
    Route::post('{id}/waive_interest', 'LoanController@waive_interest');
    // applications
    Route::get('application', 'LoanController@application');
    Route::get('application/{id}/show', 'LoanController@show_application');
    Route::get('get_applications', 'LoanController@get_applications');
    Route::get('application/{id}/reject', 'LoanController@reject_application');
    Route::get('application/{id}/undo_reject', 'LoanController@undo_reject_application');
    Route::get('application/{id}/approve', 'LoanController@approve_application');
    Route::post('application/{id}/store_approve', 'LoanController@store_approve_application');
    // loan files
    Route::get('{id}/file/create', 'LoanFileController@create');
    Route::post('{id}/file/store', 'LoanFileController@store');
    Route::get('{id}/file/show', 'LoanFileController@show');
    Route::get('file/{id}/edit', 'LoanFileController@edit');
    Route::post('file/{id}/update', 'LoanFileController@update');
    Route::get('file/{id}/destroy', 'LoanFileController@destroy');
    // collateral
    Route::get('{id}/collateral/create', 'LoanCollateralController@create');
    Route::post('{id}/collateral/store', 'LoanCollateralController@store');
    Route::get('{id}/collateral/show', 'LoanCollateralController@show');
    Route::get('collateral/{id}/edit', 'LoanCollateralController@edit');
    Route::post('collateral/{id}/update', 'LoanCollateralController@update');
    Route::get('collateral/{id}/destroy', 'LoanCollateralController@destroy');
    Route::get('collateral/{id}/withdrawal', 'LoanCollateralController@withdrawal');
    Route::get('collateral/{id}/withdrawalStore', 'LoanCollateralController@withdrawalStore');
    // notes
    Route::get('{id}/note/create', 'LoanNoteController@create');
    Route::post('{id}/note/store', 'LoanNoteController@store');
    Route::get('{id}/note/show', 'LoanNoteController@show');
    Route::get('note/{id}/edit', 'LoanNoteController@edit');
    Route::post('note/{id}/update', 'LoanNoteController@update');
    Route::get('note/{id}/destroy', 'LoanNoteController@destroy');
    // guarantor
    Route::get('{id}/guarantor/create', 'LoanGuarantorController@create');
    Route::post('{id}/guarantor/store', 'LoanGuarantorController@store');
    Route::get('guarantor/{id}/show', 'LoanGuarantorController@show');
    Route::get('guarantor/{id}/edit', 'LoanGuarantorController@edit');
    Route::post('guarantor/{id}/update', 'LoanGuarantorController@update');
    Route::get('guarantor/{id}/destroy', 'LoanGuarantorController@destroy');
    Route::post('guarantor/{id}/change_status', 'LoanGuarantorController@change_status');

    // loan group

    Route::get('get_group_referance', 'LoanController@get_group_referance');
    Route::get('add_group', 'LoanController@addGroup');
    Route::get('getGroupName', 'LoanController@getGroupName');

    // loan transactions
    Route::get('transaction/{id}/show', 'LoanController@show_transaction');
    Route::get('transaction/{id}/pdf', 'LoanController@pdf_transaction');
    Route::get('transaction/{id}/print', 'LoanController@print_transaction');
    // contract
    Route::get('{id}/contract/create', 'LoanController@create_contract');

    // Print Schedule function
    Route::prefix('printschedule-list')->group(function () {
        Route::get('/', 'LoanController@printschedule_list');
    });

    // schedules
    Route::get('{id}/schedule/show', 'LoanController@show_schedule');
    Route::get('{id}/schedule/pdf', 'LoanController@pdf_schedule');
    Route::get('{id}/schedule/print', 'LoanController@print_schedule');
    Route::get('{id}/schedule/print_office', 'LoanController@print_office');
    Route::get('{id}/schedule/history_print', 'LoanController@print_history');
    // repayments
    Route::get('{id}/repayment/create', 'LoanController@create_repayment');
    Route::post('{id}/repayment/store', 'LoanController@store_repayment');
    Route::get('repayment/{id}/edit', 'LoanController@edit_repayment');
    Route::get('repayment/{id}/reverse', 'LoanController@reverse_repayment');
    Route::post('repayment/{id}/update', 'LoanController@update_repayment');
    Route::get('repayment/{id}/destroy', 'LoanController@destroy_repayment');
    // charges
    Route::get('charge/{id}/waive', 'LoanController@waive_charge');
    Route::get('{id}/charge/create', 'LoanController@create_loan_linked_charge');
    Route::post('{id}/charge/store', 'LoanController@store_loan_linked_charge');

    // Client Asset

    Route::post('{id}/client_assets', 'LoanController@client_assets');
    Route::post('{id}/cash_flow', 'LoanController@cash_flow');
    Route::post('{id}/client_exspance', 'LoanController@client_exspance');
    Route::post('{id}/client_debt', 'LoanController@client_debt');

    // funds
    Route::prefix('fund')->group(function () {
        Route::get('/', 'FundController@index');
        Route::get('get_funds', 'FundController@get_funds');
        Route::get('create', 'FundController@create');
        Route::post('store', 'FundController@store');
        Route::get('{id}/show', 'FundController@show');
        Route::get('{id}/edit', 'FundController@edit');
        Route::post('{id}/update', 'FundController@update');
        Route::get('{id}/destroy', 'FundController@destroy');
    });
    // purposes
    Route::prefix('purpose')->group(function () {
        Route::get('/', 'LoanPurposeController@index');
        Route::get('get_purposes', 'LoanPurposeController@get_purposes');
        Route::get('create', 'LoanPurposeController@create');
        Route::post('store', 'LoanPurposeController@store');
        Route::get('{id}/show', 'LoanPurposeController@show');
        Route::get('{id}/edit', 'LoanPurposeController@edit');
        Route::post('{id}/update', 'LoanPurposeController@update');
        Route::get('{id}/destroy', 'LoanPurposeController@destroy');
    });
    // collateral types
    Route::prefix('collateral_type')->group(function () {
        Route::get('/', 'LoanCollateralTypeController@index');
        Route::get('get_collateral_types', 'LoanCollateralTypeController@get_collateral_types');
        Route::get('create', 'LoanCollateralTypeController@create');
        Route::post('store', 'LoanCollateralTypeController@store');
        Route::get('{id}/show', 'LoanCollateralTypeController@show');
        Route::get('{id}/edit', 'LoanCollateralTypeController@edit');
        Route::post('{id}/update', 'LoanCollateralTypeController@update');
        Route::get('{id}/destroy', 'LoanCollateralTypeController@destroy');
    });
    Route::prefix('collateral')->group(function () {
        Route::get('/', 'LoanCollateralController@index');
        Route::get('/createCollateral', 'LoanCollateralController@createCollateral');
    });
    // credit checks
    Route::prefix('credit_check')->group(function () {
        Route::get('/', 'LoanCreditCheckController@index');
        Route::get('{id}/show', 'LoanCreditCheckController@show');
        Route::get('{id}/edit', 'LoanCreditCheckController@edit');
        Route::post('{id}/update', 'LoanCreditCheckController@update');
    });
    // charges
    Route::prefix('charge')->group(function () {
        Route::get('/', 'LoanChargeController@index');
        Route::get('get_charges', 'LoanChargeController@get_charges');
        Route::get('get_charge_types', 'LoanChargeController@get_charge_types');
        Route::get('get_charge_options', 'LoanChargeController@get_charge_options');
        Route::get('create', 'LoanChargeController@create');
        Route::post('store', 'LoanChargeController@store');
        Route::get('{id}/show', 'LoanChargeController@show');
        Route::get('{id}/edit', 'LoanChargeController@edit');
        Route::post('{id}/update', 'LoanChargeController@update');
        Route::get('{id}/destroy', 'LoanChargeController@destroy');
    });

    // loan product
    Route::prefix('product')->group(function () {
        Route::get('/', 'LoanProductController@index');
        Route::get('get_products', 'LoanProductController@get_products');
        Route::get('create', 'LoanProductController@create');
        Route::post('store', 'LoanProductController@store');
        Route::get('{id}/show', 'LoanProductController@show');
        Route::get('{id}/edit', 'LoanProductController@edit');
        Route::post('{id}/update', 'LoanProductController@update');
        Route::get('{id}/destroy', 'LoanProductController@destroy');
        Route::get('{id}/get_charges', 'LoanProductController@get_charges');
    });

    Route::prefix('restructure')->group(function () {
        Route::get('/{id}/restructure_loan', 'LoanController@restructure_loan');
        Route::post('/{id}/restructure_store', 'LoanController@restructure_store');
        Route::get('/{id}/undo_restructure', 'LoanController@undo_restructure');
    });
    // Loan Transfer from CO old to new CO
    Route::prefix('transfer')->group(function () {
        Route::get('/', 'LoanTransferControlerController@index');
        Route::get('/store', 'LoanTransferControlerController@store');
        // print_transfer
        Route::get('{id}/print_transfer', 'LoanTransferControlerController@print_transfer');
    });

    // loan contract
    Route::prefix('contract')->group(function () {
        Route::get('/', 'LoanContractController@index');

        Route::get('{id}/print_contract', 'LoanContractController@print_contract');
        Route::get('{id}/print_collateral', 'LoanContractController@print_collateral');
        Route::get('{id}/print_receipt', 'LoanContractController@print_receipt');
        Route::get('{id}/collateral_receipt', 'LoanContractController@collateral_receipt');

        Route::get('{id}/show', 'LoanContractController@show_application');
        Route::get('get_applications', 'LoanContractController@get_applications');
        Route::get('{id}/reject', 'LoanContractController@reject_application');
        Route::get('{id}/undo_reject', 'LoanContractController@undo_reject_application');
        Route::get('{id}/approve', 'LoanContractController@approve_application');
        Route::post('{id}/store_approve', 'LoanContractController@store_approve_application');
        // contract print
        Route::get('{id}/buy_land_print_contract', 'LoanContractController@buy_land_print_contract');

        // print_guarantor
        Route::get('{id}/print_guarantor', 'LoanContractController@print_guarantor')->name('print_guarantor');
        // vehicles
        Route::get('{id}/car_op_01_areement_contracct/{contract}', 'LoanContractController@car_op_01_areement_contracct');
        Route::get('{id}/car_op_02_collateral_vehicle/{contract}', 'LoanContractController@car_op_02_collateral_vehicle');
        Route::get('{id}/car_op_03_buy_sale_vehicle/{contract}', 'LoanContractController@car_op_03_buy_sale_vehicle');
        Route::get('{id}/car_4_op_contract_rent_id/{contract}', 'LoanContractController@car_4_op_contract_rent_id');

        // home
        Route::get('{id}/home_op_02_pawn_agreement/{contract}', 'LoanContractController@home_op_02_pawn_agreement');
        Route::get('{id}/home_op_03_collateral_land/{contract}', 'LoanContractController@home_op_03_collateral_land');
        Route::get('{id}/home_op_05_contract_buy_sale_land/{contract}', 'LoanContractController@home_op_05_contract_buy_sale_land');

        // New Contract

        Route::get('{id}/contract_loan_infor', 'LoanContractController@contract_loan_infor');
        Route::get('{id}/contract_hypotech', 'LoanContractController@contract_hypotech');
        Route::get('{id}/contract_pawn_agreement', 'LoanContractController@contract_pawn_agreement');
        Route::get('{id}/collateral_contract', 'LoanContractController@collateral_contract');
        Route::get('{id}/collateral_receipt', 'LoanContractController@collateral_receipt');
        Route::get('{id}/collateral_receipt_property', 'LoanContractController@collateral_receipt_property');
        Route::get('{id}/collateral_check_ducoment_co_property', 'LoanContractController@collateral_check_ducoment_co_property');
    });
});
Route::get('loan/{sid}/repayment/getTotalRequiredToClose/{id}', 'LoanController@getTotalRequiredToClose');
Route::get('loan/{sid}/repayment/getAmountDue/{id}', 'LoanController@getAmountDue');
Route::get('loan/{sid}/show/getTotalRequiredToClose_detail/{id}', 'LoanController@getTotalRequiredToClose_detail');

Route::get('loan/guarantor/{Sid}/get_district/{id}', 'LoanGuarantorController@get_district')->name('get_districtg');
Route::get('loan/guarantor/{Sid}/get_commune/{id}', 'LoanGuarantorController@get_commune')->name('get_communeg');
Route::get('loan/guarantor/{Sid}/get_village/{id}', 'LoanGuarantorController@get_village')->name('get_villageg');

Route::get('loan/{Sid}/guarantor/get_district/{id}', 'LoanGuarantorController@get_district')->name('get_districtd');
Route::get('loan/{Sid}/guarantor/get_commune/{id}', 'LoanGuarantorController@get_commune')->name('get_communed');
Route::get('loan/{Sid}/guarantor/get_village/{id}', 'LoanGuarantorController@get_village')->name('get_villaged');

Route::get('loan/{Sid}/collateral/get_district/{id}', 'LoanGuarantorController@get_district')->name('get_districtc');
Route::get('loan/{Sid}/collateral/get_commune/{id}', 'LoanGuarantorController@get_commune')->name('get_communec');
Route::get('loan/{Sid}/collateral/get_village/{id}', 'LoanGuarantorController@get_village')->name('get_villagec');

// reports

Route::prefix('report')->group(function () {
    Route::get('loan', 'ReportController@index');
    Route::get('loan/collection_sheet', 'ReportController@collection_sheet')->name('report.loan.collection_sheet');
    Route::get('loan/collection_sheet_wo', 'ReportController@collection_sheet_wo')->name('report.loan.collection_sheet_wo');
    Route::get('loan/collect_by_co', 'ReportController@collect_by_co')->name('report.loan.collect_by_co');
    Route::get('loan/repayment', 'ReportController@repayment')->name('report.loan.repayment');
    Route::get('loan/expected_repayment', 'ReportController@expected_repayment')->name('report.loan.expected_repayment');
    Route::get('loan/arrears', 'ReportController@arrears')->name('report.loan.arrears');
    Route::get('loan/disbursement', 'ReportController@disbursement')->name('report.loan.disbursement');
    Route::get('loan/portfolio_at_risk', 'ReportController@portfolio_at_risk');
    Route::get('loan/paid_off', 'ReportController@paidoff')->name('report.loan.paidoff');
    Route::get('loan/alert_maturity', 'ReportController@AlertLoanMaturity')->name('report.loan.alert_maturity');
    Route::get('loan/alert_maturity_installment', 'ReportController@AlertLoanMaturityInstallment')->name('report.loan.alert_maturity_installment');
    Route::get('loan/get_loanofficer/{id}', 'ReportController@getloanofficer');
    Route::get('loan/repayment_writtenoff', 'ReportController@repayment_writtenoff')->name('report.loan.repayment_writtenoff');
    Route::get('loan/listOffLoan', 'ReportController@listOffLoan')->name('report.loan.listOffLoan');
    Route::get('loan/collection_sheet_wo', 'ReportController@collection_sheet_wo')->name('report.loan.collection_sheet_wo');
});

Route::get('loan/get_loancycle/{id}', 'LoanController@get_loancycle');

Route::get('public/uploads/clients/{filename}', function ($filename) {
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
