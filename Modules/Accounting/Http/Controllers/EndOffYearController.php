<?php

namespace Modules\Accounting\Http\Controllers;

use DB;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\EndoffDays;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Core\Entities\PaymentDetail;

class EndOffYearController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function index()
    {
        return view('accounting::index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {

        $end_off_days = EndoffDays::where('branch_id', Auth::user()->branch_id)->where('end_off_day_date', date('Y-m-d'))->count();

        return theme_view('accounting::endoff_year.create', compact('end_off_days'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
        $year = '2023';
        $start_date = '2023-01-01';
        $end_date = '2023-12-31';
        $profit_currecyYear = ChartOfAccount::where('branch_id', Auth::user()->branch_id)->where('gl_code', '419111')->first();
        $total_income_list = DB::select("
            SELECT 
                id,
                SUM(fun_totalincomeByGl(id,'".$start_date."','".$end_date."')) AS income
                FROM chart_of_accounts 
            WHERE branch_id='".Auth::user()->branch_id."' AND account_type ='income' AND fun_totalincomeByGl(id,'2023-01-01','2023-12-31')>0
            GROUP BY id
        ");

        $total_exspace_list = DB::select("
            SELECT 
                id,
                SUM(fun_totalexpenseByGl(id,'".$start_date."','".$end_date."')) AS exspace
                FROM chart_of_accounts 
                WHERE branch_id='".Auth::user()->branch_id."' AND account_type ='expense'
            AND fun_totalexpenseByGl(id,'".$start_date."','".$end_date."')>0
            GROUP BY id
        ");

        // $request->validate([
        //     'branch_id' => ['required'],
        //     'currency_id' => ['required'],
        //     'amount' => ['required'],
        //     'debit' => ['required'],
        //     'credit' => ['required'],
        //     'date' => ['required', 'date']
        // ]);
        $payment_type_id = 1;
        $branch_id = Auth::user()->branch_id;
        $currency_id = 2;

        // Income
        foreach ($total_income_list as $row) {
            $payment_detail = new PaymentDetail;
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id = $payment_type_id;
            $payment_detail->transaction_type = 'journal_manual_entry_eoy';
            $payment_detail->cheque_number = $request->cheque_number;
            $payment_detail->receipt = $request->receipt;
            $payment_detail->account_number = $request->account_number;
            $payment_detail->bank_name = $request->bank_name;
            $payment_detail->routing_code = $request->routing_code;
            $payment_detail->save();

            // debit account
            $transaction_number = uniqid();
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->branch_id = $branch_id;
            $journal_entry->currency_id = $currency_id;

            $journal_entry->chart_of_account_id = $row->id;

            $journal_entry->transaction_type = 'manual_entry_eoy';
            $journal_entry->date = $end_date;
            $date = explode('-', $end_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];

            $journal_entry->debit = $row->income;
            $journal_entry->reference = 'EOY';
            $journal_entry->manual_entry = 1;
            $journal_entry->notes = 'End of Year';
            $journal_entry->save();

            // credit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $branch_id;
            $journal_entry->currency_id = $currency_id;
            $journal_entry->chart_of_account_id = $profit_currecyYear->id;

            $journal_entry->transaction_type = 'manual_entry_eoy';
            $journal_entry->date = $end_date;
            $date = explode('-', $end_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $row->income;
            $journal_entry->reference = 'EOY';
            $journal_entry->manual_entry = 1;
            $journal_entry->notes = 'End of Year';
            $journal_entry->save();
        }

        // exspace
        foreach ($total_exspace_list as $row) {
            $payment_detail = new PaymentDetail;
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id = $payment_type_id;
            $payment_detail->transaction_type = 'journal_manual_entry_eoy';
            $payment_detail->cheque_number = $request->cheque_number;
            $payment_detail->receipt = $request->receipt;
            $payment_detail->account_number = $request->account_number;
            $payment_detail->bank_name = $request->bank_name;
            $payment_detail->routing_code = $request->routing_code;
            $payment_detail->save();

            // debit account
            $transaction_number = uniqid();
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->branch_id = $branch_id;
            $journal_entry->currency_id = $currency_id;

            $journal_entry->chart_of_account_id = $profit_currecyYear->id;

            $journal_entry->transaction_type = 'manual_entry_eoy';
            $journal_entry->date = $end_date;
            $date = explode('-', $end_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];

            $journal_entry->debit = $row->exspace;
            $journal_entry->reference = 'EOY';
            $journal_entry->manual_entry = 1;
            $journal_entry->notes = 'End of Year';
            $journal_entry->save();

            // credit account
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $branch_id;
            $journal_entry->currency_id = $currency_id;
            $journal_entry->chart_of_account_id = $row->id;

            $journal_entry->transaction_type = 'manual_entry_eoy';
            $journal_entry->date = $end_date;
            $date = explode('-', $end_date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $row->exspace;
            $journal_entry->reference = 'EOY';
            $journal_entry->manual_entry = 1;
            $journal_entry->notes = 'End of Year';
            $journal_entry->save();
        }

        activity()->log('Create Journal Entry');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();

    }

    public function backyear($years)
    {

        $year = $years;

        return theme_view('accounting::endoff_year.print_summary_backyear', compact('year'));

    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('accounting::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('accounting::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
