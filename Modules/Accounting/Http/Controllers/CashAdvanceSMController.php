<?php

namespace Modules\Accounting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Modules\Accounting\Entities\CashAdvanceTransactions;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentType;
use Modules\Loan\Entities\LoanTransaction;
use Modules\User\Entities\User;

class CashAdvanceSMController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:accounting.journal_entries.index'])->only(['index', 'show', 'get_journal_entries']);
        $this->middleware(['permission:accounting.journal_entries.create'])->only(['create', 'store']);
        $this->middleware(['permission:accounting.journal_entries.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:accounting.journal_entries.reverse'])->only(['destroy', 'reverse']);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $users = User::where('id', auth::user()->id)->first();
        $branch_id = auth::user()->branch_id;
        if (! empty($request->start_date)) {
            $start_date = $request->start_date;
        } else {
            $start_date = date('Y-m-d');
        }
        if (! empty($request->end_date)) {
            $end_date = $request->end_date;
        } else {
            $end_date = date('Y-m-d');
        }
        if (! empty($start_date)) {
            $data = LoanTransaction::join('loans', 'loans.id', 'loan_id')
                ->whereIn('reversed', [0, 2])
                ->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date])
                ->where('loans.loan_officer_id', auth::user()->id)
                ->whereIn('loan_transactions.loan_transaction_type_id', [2, 5])
                ->selectRaw('
                loans.loan_officer_id AS coid
            ')->groupBy('loans.loan_officer_id')->get();

        }
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('allow_manual', 1)->where('active', 1)->where('ccy_type', 2)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::where('id', 2)->get();
        $payment_types = PaymentType::where('active', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $create_by = DB::table('users')->select(DB::raw("CONCAT(first_name,'-',last_name) as name"), 'id')->where('branch_id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::cash_advance_sm.index', compact('users', 'create_by', 'branch_id', 'data', 'start_date', 'end_date', 'branches', 'currencies'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        activity()->log('Create Cash Advance SM');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/journal_entry/'.$transaction_number.'/show');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        return theme_view('accounting::cash_advance_sm.edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        activity()->log('Create Cash Advance');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/cash_advance/index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $vault_transaction = CashAdvanceTransactions::where('id', $id)->first();
        JournalEntry::where('transaction_number', $vault_transaction->transaction_number)->update(['reversed' => 1, 'reversible' => 0]);
        $vault_transaction->flag = 0;
        $vault_transaction->save();
        activity()->log('Delete Cash Advance');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/cash_advance/index');

    }
}
