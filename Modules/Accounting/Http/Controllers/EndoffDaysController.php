<?php

namespace Modules\Accounting\Http\Controllers;

use DB;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Accounting\Entities\EndoffDays;
use Modules\Branch\Entities\Branch;

class EndoffDaysController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function index()
    {
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->get();
        } else {
            $branches = Branch::where('id', auth::user()->branch_id)->get();
        }
        $end_off_days = EndoffDays::where('branch_id', Auth::user()->branch_id)->first();

        return theme_view('accounting::endoff_days.start_of_day', compact('end_off_days', 'branches'));
    }

    public function backdate($date)
    {
        $date = $date;

        return theme_view('accounting::endoff_days.print.print_summary_backday', compact('date'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {

        $end_off_days = EndoffDays::where('branch_id', Auth::user()->branch_id)->where('end_off_day_date', date('Y-m-d'))->count();

        return theme_view('accounting::endoff_days.create_old', compact('end_off_days'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'balance_cash_on_head' => ['required'],
            'balance_cash_on_head_usd' => ['required'],
        ]);
        //

        // $list_transaction = DB::select("
        //     SELECT * from(SELECT 1 as id,
        //     'ប្រតិបត្ដិការបញ្ចេញឥណទាន (Total Disbursement)' AS TransactioinType,
        //     0 AS Debit,
        //     IFNULL((SELECT SUM(amount) FROM loan_transactions t
        //     INNER JOIN loans l ON l.id = t.loan_id
        //     WHERE loan_transaction_type_id=1
        //     AND reversed=0
        //     AND l.created_at>='".Date('Y-m-d')."' AND l.disbursed_on_date>='".Date('Y-m-d')."'
        //     ORDER BY l.id),0) AS Credit
        //     UNION all
        //     SELECT
        //     2 as id,
        //     'ប្រតិបត្ដិការប្រមូលពីអតិថិជន (Total Collection Sheet)' AS TransactioinType,
        //     IFNULL((
        //         SELECT SUM(amount) FROM (SELECT
        //             DISTINCT(t.payment_detail_id) AS payment_detail_id,
        //             t.amount
        //         FROM loan_transactions t
        //         LEFT JOIN journal_entries j ON j.payment_detail_id = t.payment_detail_id
        //         LEFT JOIN clients c ON c.id = j.client_id
        //         INNER JOIN users u ON u.id = j.created_by_id
        //         INNER JOIN branches b ON b.id =t.branch_id
        //         INNER JOIN payment_details p ON p.id = t.payment_detail_id
        //         LEFT JOIN users uu ON uu.id = p.collect_by_id
        //         WHERE j.transaction_type='Repayment' AND t.reversed=0 AND j.created_at >= '".Date('Y-m-d')."'
        //         )X

        //     ),0) AS Debit,
        //     0 AS Credit
        //     UNION ALL
        //     SELECT
        //     3 as id,
        //         'ប្រតិបត្ដិការចំណាយ (Total Expense)' AS TransactioinType,
        //         0 AS Debit,
        //         IFNULL((SELECT SUM(ifnull(debit,0))-SUM(ifnull(credit,0)) AS total_expense FROM journal_entries j
        //             INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
        //             WHERE c.account_type='expense' AND j.reversed=0 AND j.created_at>='".Date('Y-m-d')."'),0) AS Credit
        //     UNION ALL
        //     SELECT
        //         4 as id,
        //         'ប្រតិបត្ដិការចំណូលពីសេវារដ្ឋបាលពេលផ្ដល់កម្ចី (Total Service Fees and Commis on loans)' AS TransactioinType,
        //         IFNULL((SELECT SUM(amount) from loan_transactions WHERE loan_transaction_type_id=5 AND reversed=0 AND created_on = '".Date('Y-m-d')."'),0) AS Debit,
        //         0 AS Credit
        //         )X
        // ");

        // $total_balance_cash = DB::select("
        //     SELECT
        //     IFNULL((SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) FROM journal_entries j
        //         INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
        //         WHERE c.account_type='asset' AND c.id IN(1) AND j.reversed=0),0
        //     ) AS BalanceCash,
        //     IFNULL((SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) FROM journal_entries j
        //     INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
        //     WHERE c.account_type='asset' AND c.id IN(2)
        //     AND j.reversed=0
        // ),0) AS BalanceCashTrueMoney,

        //     IFNULL((SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) FROM journal_entries j
        //         INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
        //         WHERE c.account_type='asset' AND c.id IN(2) AND j.created_at<'".Date('Y-m-d')."'
        //         AND j.reversed=0
        //     ),0) AS BalanceCashForward
        // ");

        $end_off_days = EndoffDays::where('branch_id', Auth::user()->branch_id)->where('end_off_day_date', date('Y-m-d'))->count();

        $list_transaction = DB::select("
            SELECT * from(SELECT
            'ប្រតិបត្ដិការបញ្ចេញឥណទាន (Total Disbursement)' AS TransactioinType,
            0 AS Debit,
            IFNULL((SELECT SUM(amount) FROM loan_transactions t
            INNER JOIN loans l ON l.id = t.loan_id
            WHERE loan_transaction_type_id=1 
            AND reversed=0 
            AND l.created_at>='".date('Y-m-d')."' AND l.disbursed_on_date>='".date('Y-m-d')."'
            ORDER BY l.id),0) AS Credit
            UNION all
            SELECT
            'ប្រតិបត្ដិការប្រមូលពីអតិថិជន (Total Collection Sheet)' AS TransactioinType,
            IFNULL((SELECT SUM(amount) from loan_transactions WHERE loan_transaction_type_id=2 AND reversed=0 AND created_on = '".date('Y-m-d')."'),0) AS Debit,
            0 AS Credit
            UNION ALL
            SELECT
                'ប្រតិបត្ដិការចំណាយ (Total Expense)' AS TransactioinType,
                IFNULL((SELECT SUM(ifnull(debit,0))-SUM(ifnull(credit,0)) AS total_expense FROM journal_entries j 
                    INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                    WHERE c.account_type='expense' AND j.reversed=0),0) AS Debit,
                0 AS Credit
            UNION ALL
            SELECT
                'ប្រតិបត្ដិការចំណូលពីសេវារដ្ឋបាលពេលផ្ដល់កម្ចី (Total Service Fees and Commis on loans)' AS TransactioinType,
                IFNULL((SELECT SUM(amount) from loan_transactions WHERE loan_transaction_type_id=5 AND reversed=0 AND created_on = '".date('Y-m-d')."'),0) AS Debit,
                0 AS Credit
                )X
        ");

        $total_balance_cash = DB::select("
        SELECT
            IFNULL((SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) FROM journal_entries j 
                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                WHERE c.account_type='asset' AND c.id IN(1) AND j.reversed=0),0
            ) AS BalanceCash,
            IFNULL((SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) FROM journal_entries j 
                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                WHERE c.account_type='asset' AND c.id IN(39) AND j.reversed=0),0
            ) AS BalanceCash_USD,
            IFNULL((SELECT SUM(IFNULL(debit,0))-SUM(IFNULL(credit,0)) FROM journal_entries j 
                INNER JOIN chart_of_accounts c ON c.id = j.chart_of_account_id
                WHERE c.account_type='asset' AND c.id IN(1,2,4) AND j.created_at<'".date('Y-m-d')."'
                AND j.reversed=0                
            ),0) AS BalanceCashForward
        ");

        if ($total_balance_cash[0]->BalanceCash != $request->balance_cash_on_head && $total_balance_cash[0]->BalanceCash_USD != $request->balance_cash_on_head_usd) {
            $request->validate([
                'balance_cash_on_head' => ['required'],
                'balance_cash_on_head_usd' => ['required'],
            ]);

            return redirect()->back()->withErrors('ទឹកប្រាក់នៅក្នុងប្រព័ន្ធ និងទឹកប្រាក់ជាក់ស្ដែងមិនស្មើរគ្នា! សូមធ្វើការផ្ទៀងផ្ទាត់ម្ដង់ទៀត');
        }

        $end_off_days = new EndoffDays;

        $end_off_days->total_disbursement = $list_transaction[0]->Credit;
        $end_off_days->total_collection_sheet = $list_transaction[1]->Debit;
        $end_off_days->total_expense = $list_transaction[2]->Credit;
        $end_off_days->total_service_fees = $list_transaction[3]->Debit;
        $end_off_days->balance_cash_forward = $total_balance_cash[0]->BalanceCashForward;
        $end_off_days->balance_cash = $total_balance_cash[0]->BalanceCash;
        $end_off_days->balance_cash_on_head = $request->balance_cash_on_head;
        $end_off_days->end_off_day_date = date('Y-m-d');
        $end_off_days->branch_id = Auth::user()->branch_id;
        $end_off_days->save();
        $date = $request->end_off_day;
        $user = DB::select("
            update users set eod_enable=1,allow_backdate=0 where branch_id='".Auth::user()->branch_id."'
        ");

        return theme_view('accounting::endoff_days.print.print_summary_endoffday', compact('date', 'list_transaction', 'total_balance_cash', 'end_off_days'));

        // die;
        // return theme_view('accounting::endoff_days.print.print_total_disbursement');
        // return redirect('accounting/end_off_days');
    }

    public function print_total_disbursement()
    {
        return theme_view('accounting::endoff_days.print.print_total_disbursement');
    }

    public function print_collection_sheet()
    {
        return theme_view('accounting::endoff_days.print.print_total_collection_sheet');
    }

    public function print_total_expense()
    {
        return theme_view('accounting::endoff_days.print.print_total_expense');
    }

    public function print_fees()
    {
        return theme_view('accounting::endoff_days.print.print_total_fees');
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
