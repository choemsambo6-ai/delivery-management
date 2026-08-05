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
Route::get('accounting/journal_entry_batch/get_ChartOfAccount/{id}', 'JournalEntryBatchController@get_ChartOfAccount')->name('get_ChartOfAccount');
// Route::get('accounting/journal_entry/get_ChartOfAccount/{id}', 'JournalEntryController@get_ChartOfAccount')->name('get_ChartOfAccount');
Route::get('accounting/journal_entry/get_ChartOfAccounttransfer/{id}', 'JournalEntryController@get_ChartOfAccounttransfer')->name('get_ChartOfAccounttransfer');

Route::prefix('accounting')->group(function () {
    Route::get('trial_balance', 'AccountingController@trial_balance');
    Route::get('ledger', 'AccountingController@ledger');
    Route::get('balance_sheet', 'AccountingController@balance_sheet');
    Route::get('income_statement', 'AccountingController@income_statement');
    Route::get('cash_flow', 'AccountingController@cash_flow');

    // chart of accounts
    Route::prefix('chart_of_account')->group(function () {
        Route::get('/', 'ChartOfAccountController@index');
        Route::get('get_chart_of_accounts', 'ChartOfAccountController@get_chart_of_accounts');
        Route::get('create', 'ChartOfAccountController@create');
        Route::post('store', 'ChartOfAccountController@store');
        Route::get('{id}/show', 'ChartOfAccountController@show');
        Route::get('{id}/edit', 'ChartOfAccountController@edit');
        Route::post('{id}/update', 'ChartOfAccountController@update');
        Route::get('{id}/destroy', 'ChartOfAccountController@destroy');
    });

    // journal entries
    Route::prefix('journal_entry')->group(function () {
        Route::get('/', 'JournalEntryController@index');
        Route::get('get_journal_entries', 'JournalEntryController@get_journal_entries');
        Route::get('create', 'JournalEntryController@create');
        Route::post('store', 'JournalEntryController@store');
        Route::post('storetranfer', 'JournalEntryController@storetranfer');
        Route::post('storebranchtransfer', 'JournalEntryController@storebranchtransfer');
        Route::get('print', 'JournalEntryController@print');
        Route::get('print_pv', 'JournalEntryController@print_pv');
        Route::get('print_jv', 'JournalEntryController@print_jv');
        Route::get('print_rv', 'JournalEntryController@print_rv');
        Route::get('{id}/show', 'JournalEntryController@show');
        Route::get('{id}/edit', 'JournalEntryController@edit');
        Route::get('{id}/reverse', 'JournalEntryController@reverse');
        Route::post('{id}/update', 'JournalEntryController@update');
        Route::get('{id}/destroy', 'JournalEntryController@destroy');
        Route::get('create_transfer', 'JournalEntryController@create_transfer');
        Route::get('branch_transfer', 'JournalEntryController@branch_transfer');
        Route::get('branch_transfer_list', 'JournalEntryController@branch_transfer_list');
    });

    // journal entries batch
    Route::prefix('journal_entry_batch')->group(function () {
        Route::get('/', 'JournalEntryBatchController@index');
        Route::get('get_journal_entries', 'JournalEntryBatchController@get_journal_entries');
        Route::get('create', 'JournalEntryBatchController@create');
        Route::post('store', 'JournalEntryBatchController@store');
        Route::post('addCapital', 'JournalEntryBatchController@addCapital');  
        
        Route::post('storetranfer', 'JournalEntryBatchController@storetranfer');
        Route::get('{id}/show', 'JournalEntryBatchController@show');
        Route::get('{id}/edit', 'JournalEntryBatchController@edit');
        Route::get('{id}/reverse', 'JournalEntryBatchController@reverse');
        Route::post('{id}/update', 'JournalEntryBatchController@update');
        Route::get('{id}/destroy', 'JournalEntryBatchController@destroy');
        Route::get('create_transfer', 'JournalEntryBatchController@create_transfer');
    });

    // Branch Transfer
    Route::prefix('branch_transfer')->group(function () {
        Route::get('configure_transfer', 'JournalEntryBatchController@configure_transfer');
        Route::post('configtranferstore', 'JournalEntryBatchController@configtranferstore');
    });
    // Cash Vault Transaction
    Route::prefix('cash_vault')->group(function () {
        Route::get('create', 'cashVaultController@create');
        Route::post('store', 'cashVaultController@store');
    });
    // Cash Advance
    Route::prefix('cash_advance')->group(function () {
        Route::get('create', 'CashAdvanceController@create');
        Route::get('{id}/edit', 'CashAdvanceController@edit');
        Route::post('{id}/update', 'CashAdvanceController@update');
        Route::get('{id}/destroy', 'CashAdvanceController@destroy');

        Route::get('index', 'CashAdvanceController@index');
        Route::post('store', 'CashAdvanceController@store');
        Route::get('get_ClearAdv/{id}/{date}', 'CashAdvanceController@get_ClearAdv');

        Route::get('configure_cash_advance', 'CashAdvanceController@configuration');
        Route::post('configure_cash_advance_store', 'CashAdvanceController@configuration_store');
    });
    // Cash Advance SM
    Route::prefix('cash_advance_sm')->group(function () {
        Route::get('/', 'CashAdvanceSMController@index');
        Route::get('{id}/edit', 'CashAdvanceSMController@edit');
        Route::post('{id}/update', 'CashAdvanceSMController@update');
        Route::get('{id}/destroy', 'CashAdvanceSMController@destroy');
        Route::post('cash_advance_teller_store', 'CashAdvanceSMController@cash_advance_teller_store');
        Route::post('cash_advance_sm_store', 'CashAdvanceSMController@cash_advance_sm_store');
    });

    // repayment loan
    Route::prefix('repayment_loan')->group(function () {
        Route::get('/', 'RepaymentLoanController@index');
        Route::get('create', 'RepaymentLoanController@create');
        Route::get('writtenoff_index', 'RepaymentLoanController@writtenoff_index');
        Route::post('store', 'RepaymentLoanController@store');
        Route::post('writtenoff_store', 'RepaymentLoanController@writtenoff_store');
        Route::get('written_off', 'RepaymentLoanController@written_off');
        Route::post('waive_penalty', 'RepaymentLoanController@waive_penalty');
        Route::post('waive_interest', 'RepaymentLoanController@waive_interest');
        Route::post('waive_payoff', 'RepaymentLoanController@waive_payoff');
        Route::post('waive_fee', 'RepaymentLoanController@waive_Fee');
        Route::get('create_batch_posting', 'RepaymentLoanController@create_batch_posting');
        Route::post('store_batch_posting', 'RepaymentLoanController@store_batch_posting');
        Route::get('create_prepayment_posting', 'RepaymentLoanController@create_prepayment_posting');
        Route::post('store_prepayment_posting', 'RepaymentLoanController@store_prepayment_posting');
        Route::get('get_loans', 'RepaymentLoanController@get_loans')->name('repayment_loan.get_loans');

        // entry WO
        Route::get('/written_off_create', 'RepaymentLoanController@writtenoffcreate');
        Route::post('/approval_written', 'RepaymentLoanController@approvalwritten');
    });
    // paid off loan
    Route::prefix('paid_off_loan')->group(function () {
        Route::get('/', 'PaidOffLoanController@index');
        Route::get('create', 'PaidOffLoanController@create');
        Route::post('store', 'PaidOffLoanController@store');
        Route::post('waive_interest', 'PaidOffLoanController@waive_interest');
        Route::post('waive_fee', 'PaidOffLoanController@waive_Fee');
    });
    // End off days
    Route::prefix('end_off_days')->group(function () {
        Route::get('/', 'EndoffDaysController@index')->name('accounting.end_off_days');
        // Route::get('create', 'EndoffDaysController@create');
        Route::get('index', 'EndoffDaysController@index');
        Route::get('backdate/{date}', 'EndoffDaysController@backdate');
        Route::post('store', 'EndoffDaysController@store');
        Route::get('print_total_disbursement', 'EndoffDaysController@print_total_disbursement')->name('accounting.end_off_days.print_total_disbursement');
        Route::get('print_collection_sheet', 'EndoffDaysController@print_collection_sheet')->name('accounting.end_off_days.print_collection_sheet');
        Route::get('print_expense', 'EndoffDaysController@print_total_expense')->name('accounting.end_off_days.print_total_expense');
        Route::get('print_fees', 'EndoffDaysController@print_fees')->name('accounting.end_off_days.print_fees');
    });
    // End off days
    Route::prefix('end_off_year')->group(function () {
        Route::get('create', 'EndOffYearController@create');
        Route::post('store', 'EndOffYearController@store');
        Route::get('backyear/{year}', 'EndOffYearController@backyear');
    });

    Route::prefix('deno')->group(function () {
        Route::get('index', 'DenominatorController@index');
        Route::get('create', 'DenominatorController@create');
        Route::post('store', 'DenominatorController@store');
        Route::get('getCoRepay/{id}', 'DenominatorController@getCoRepay');
        Route::get('get_ClearAdv/{id}/{date}', 'CashAdvanceController@get_ClearAdv');
    });

    Route::prefix('supplier')->group(function () {
        Route::get('/', 'SupplierController@index');
        Route::get('create', 'SupplierController@create');
        Route::post('store', 'SupplierController@store');
        Route::get('{id}/edit', 'SupplierController@edit');
        Route::post('{id}/update', 'SupplierController@update');
        Route::get('{id}/destroy', 'SupplierController@destroy');
    });

});
Route::get('accounting/repayment_loan/getTotalRequiredToClose/{id}', 'RepaymentLoanController@getTotalRequiredToClose');
Route::get('accounting/repayment_loan/getAmountDue/{id}', 'RepaymentLoanController@getAmountDue');
Route::get('accounting/paid_off_loan/getTotalRequiredToClose/{id}', 'PaidOffLoanController@getTotalRequiredToClose');
Route::get('accounting/repayment_loan/getAmountDueWO/{id}', 'RepaymentLoanController@getAmountDueWO');
Route::get('accounting/repayment_loan/getTotalRequiredToCloseWO/{id}', 'RepaymentLoanController@getTotalRequiredToCloseWO');

Route::prefix('report')->group(function () {
    Route::get('accounting', 'ReportController@index');
    Route::get('accounting/trial_balance', 'ReportController@trial_balance');
    Route::get('accounting/trial_balance_print', 'ReportController@trial_balance_print');
    Route::get('accounting/ledger', 'ReportController@ledger');
    Route::get('accounting/ledger_print', 'ReportController@ledger_print');
    Route::get('accounting/balance_sheet', 'ReportController@balance_sheet');
    Route::get('accounting/balance_sheet_print', 'ReportController@balance_sheet_print');
    Route::get('accounting/income_statement', 'ReportController@income_statement');
    Route::get('accounting/income_statement_print', 'ReportController@income_statement_print');
    Route::get('accounting/cash_flow', 'ReportController@cash_flow')->name('accounting.cash_flow');
    Route::get('accounting/cash_flow_print', 'ReportController@cash_flow_print');
    Route::get('accounting/teller_balance', 'ReportController@teller_balance');
    Route::get('accounting/accrued_seniority', 'ReportController@accrued_seniority');
    Route::get('accounting/accrued_seniority_print', 'ReportController@accrued_seniority_print');
    Route::get('accounting/accrued_ceremony', 'ReportController@accrued_ceremony');
    Route::get('accounting/accrued_ceremony_print', 'ReportController@accrued_ceremony_print');
    Route::get('accounting/expanse', 'ReportController@expanse');
    Route::get('accounting/expanse_print', 'ReportController@expanse_print');
    Route::get('accounting/income', 'ReportController@income');
    Route::get('accounting/income_print', 'ReportController@income_print');
    Route::get('accounting/account_statement', 'ReportController@account_statement');
    Route::get('accounting/account_statement_print', 'ReportController@account_statement_print');
    Route::get('accounting/deno_cash', 'ReportController@deno_cash');
    Route::get('accounting/deno_cash_print', 'ReportController@deno_cash');
    Route::get('accounting/cash_vault_report', 'ReportController@cash_vault_report');
    Route::get('accounting/cash_advance_report', 'ReportController@cash_advance_report');

});
