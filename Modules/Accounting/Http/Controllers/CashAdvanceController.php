<?php

namespace Modules\Accounting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Modules\Accounting\Entities\CashAdvanceConfiguration;
use Modules\Accounting\Entities\CashAdvanceTransactions;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanTransaction;
use Modules\User\Entities\User;

class CashAdvanceController extends Controller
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
        $perPage = $request->input('per_page', 10);
        $search = $request->input('s');
        $branch_id = $request->input('branch_id', Auth::user()->branch_id);

        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('allow_manual', 1)->where('active', 1)->where('ccy_type', 2)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::where('id', 2)->get();
        $payment_types = PaymentType::where('active', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();

        $query = CashAdvanceTransactions::join('users', 'users.id', 'cash_advance_transactions.employee_id')
            ->selectRaw('cash_advance_transactions.*,users.first_name,users.last_name')
            ->where('flag', 1)
            ->orderBy('cash_advance_transactions.date', 'desc');

        $create_by = User::select(DB::raw("CONCAT(first_name, '-', last_name) as name"), 'id')
            ->where('branch_id', Auth::user()->branch_id)
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', 'admin');
            })->get();
        // ->whereIn('id', function($query) {
        //     $query->select('employee_id')
        //         ->from('cash_advance_transactions');
        // })
        $adv_list = $query->paginate($perPage)->appends($request->except('page'));

        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::cash_advance.index', compact('adv_list', 'chart_of_accounts', 'currencies', 'payment_types', 'branches', 'create_by'));

    }

    public function get_ClearAdv($id, $date)
    {
        $CashAdv = CashAdvanceTransactions::where('employee_id', $id)->where('date', $date)->sum('amount');
        $Disb = Loan::whereIn('loan_officer_id', array_unique(get_memberByUserID($id)))->where('disbursed_on_date', $date)->sum('principal');
        $Repay = LoanTransaction::join('loans', 'loans.id', 'loan_id')->where('reversed', 0)->where('submitted_on', $date)->whereIn('loans.loan_officer_id', get_memberByUserID($id))->where('loan_transaction_type_id', 2)
            ->selectRaw(" SUM(IFNULL(loan_transactions.principal_repaid_derived,0)) +
        SUM(IFNULL(loan_transactions.interest_repaid_derived,0)) +
        SUM(IFNULL(loan_transactions.fees_repaid_derived,0)) +
        SUM(IFNULL(loan_transactions.penalties_repaid_derived,0)) + sum(IFNULL(GetRepaymentPenalty(loans.id,loans.client_id,DATE_FORMAT('".$date."','%Y-%m-%d')),0)) as total")->get();
        $FeeAmt = LoanTransaction::join('loans', 'loans.id', 'loan_id')->where('reversed', 0)->where('submitted_on', $date)->whereIn('loans.loan_officer_id', get_memberByUserID($id))->where('loan_transaction_type_id', 5)->sum('amount');

        $data = ['CashAdv' => number_format($CashAdv, 0), 'Disb' => number_format($Disb, 0), 'Repay' => number_format($Repay[0]->total, 0), 'FeeAmt' => number_format($FeeAmt, 0)];

        return $data;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('allow_manual', 1)->where('active', 1)->where('ccy_type', 2)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::where('id', 2)->get();
        $payment_types = PaymentType::where('active', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $create_by = DB::table('users')->select(DB::raw("CONCAT(first_name,'-',last_name) as name"), 'id')->where('branch_id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::cash_advance.create', compact('chart_of_accounts', 'currencies', 'payment_types', 'branches', 'create_by'));

    }

    // configuretion
    public function configuration()
    {

        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')
            ->where('active', 1)->where('ccy_type', 2)->where('allow_manual', 1)->where('account_type', 'asset')->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::where('code', 'KHR')->get();
        $currencies = Currency::where('code', 'KHR')->get();

        $payment_types = PaymentType::where('active', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,

        ]);

        return theme_view('accounting::cash_advance.configuration', compact('chart_of_accounts', 'currencies', 'payment_types', 'branches'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function configuration_store(Request $request)
    {
        $configureTransfer = new CashAdvanceConfiguration;
        $configureTransfer->name = $request->name;
        $configureTransfer->branch_id = Auth::user()->branch_id;
        $configureTransfer->currency_id = $request->currency_id;
        $configureTransfer->cash_advance_chart_of_account_id = $request->cash_advance_chart_of_account_id;
        $configureTransfer->asset_chart_of_account_id = $request->asset_chart_of_account_id;
        $configureTransfer->notes = $request->notes;
        $configureTransfer->save();
        activity()->log('Create Configuration Cash Advance');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/cash_advance/configure_cash_advance');

    }

    public function store(Request $request)
    {

        $request->validate([
            'branch_id' => ['required'],
            'currency_id' => ['required'],
            'amount' => ['required'],
            'employee_id' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = 1;
        $payment_detail->transaction_type = 'journal_manual_entry';
        $payment_detail->receipt = $request->receipt;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->save();

        $debit_id = 0;
        $credit_id = 0;
        $advanceKHR = CashAdvanceConfiguration::where('branch_id', Auth::user()->branch_id)->where('currency_id', '2')->first()->cash_advance_chart_of_account_id;

        $cashKHR = CashAdvanceConfiguration::where('branch_id', Auth::user()->branch_id)->where('currency_id', '2')->first()->asset_chart_of_account_id;

        if ($request->advance_type == 'advance' && $request->currency_id == '2') {
            $debit_id = $advanceKHR;
            $credit_id = $cashKHR;
        } else {
            $debit_id = $cashKHR;
            $credit_id = $advanceKHR;
        }
        $transaction_number = uniqid();
        // save cash vault transactions
        $vault_transaction = new CashAdvanceTransactions;
        $vault_transaction->employee_id = $request->employee_id;
        $vault_transaction->branch_id = $request->branch_id;
        $vault_transaction->currency_id = $request->currency_id;
        $vault_transaction->amount = $request->amount;
        $vault_transaction->chart_of_account_id = $advanceKHR;
        $vault_transaction->date = $request->date;
        $vault_transaction->reference = $request->reference;
        $vault_transaction->transaction_number = $transaction_number;
        $vault_transaction->advance_type = $request->advance_type;
        $vault_transaction->receipt = $request->receipt;
        $vault_transaction->notes = $request->notes;
        $vault_transaction->save();

        // debit account

        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->branch_id = $request->branch_id;
        $journal_entry->currency_id = $request->currency_id;

        $journal_entry->chart_of_account_id = $debit_id;

        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];

        $journal_entry->debit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes;
        $journal_entry->save();
        // credit account
        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->branch_id = $request->branch_id;
        $journal_entry->currency_id = $request->currency_id;
        $journal_entry->chart_of_account_id = $credit_id;

        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];
        $journal_entry->credit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes;
        $journal_entry->save();
        activity()->log('Create Cash Advance');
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
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('allow_manual', 1)->where('active', 1)->where('ccy_type', 2)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::where('id', 2)->get();
        $payment_types = PaymentType::where('active', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $create_by = DB::table('users')->select(DB::raw("CONCAT(first_name,'-',last_name) as name"), 'id')->where('branch_id', Auth::user()->branch_id)->get();

        $edit_query = CashAdvanceTransactions::join('users', 'users.id', 'cash_advance_transactions.employee_id')
            ->selectRaw('cash_advance_transactions.*,users.first_name,users.last_name')
            ->where('cash_advance_transactions.id', $id)
            ->first();

        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::cash_advance.edit', compact('edit_query', 'chart_of_accounts', 'currencies', 'payment_types', 'branches', 'create_by'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
        $vault_transaction = CashAdvanceTransactions::where('id', $id)->first();
        JournalEntry::where('transaction_number', $vault_transaction->transaction_number)->update(['reversed' => 1, 'reversible' => 0]);

        $request->validate([
            'branch_id' => ['required'],
            'currency_id' => ['required'],
            'amount' => ['required'],
            'employee_id' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = 1;
        $payment_detail->transaction_type = 'journal_manual_entry';
        $payment_detail->receipt = $request->receipt;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->save();

        $debit_id = 0;
        $credit_id = 0;
        $advanceKHR = CashAdvanceConfiguration::where('branch_id', Auth::user()->branch_id)->where('currency_id', '2')->first()->cash_advance_chart_of_account_id;

        $cashKHR = CashAdvanceConfiguration::where('branch_id', Auth::user()->branch_id)->where('currency_id', '2')->first()->asset_chart_of_account_id;

        if ($request->advance_type == 'advance' && $request->currency_id == '2') {
            $debit_id = $advanceKHR;
            $credit_id = $cashKHR;
        } else {
            $debit_id = $cashKHR;
            $credit_id = $advanceKHR;
        }
        $transaction_number = uniqid();
        // save cash vault transactions
        // $vault_transaction= new  CashAdvanceTransactions();
        $vault_transaction->employee_id = $request->employee_id;
        $vault_transaction->branch_id = $request->branch_id;
        $vault_transaction->currency_id = $request->currency_id;
        $vault_transaction->amount = $request->amount;
        $vault_transaction->chart_of_account_id = $advanceKHR;
        $vault_transaction->date = $request->date;
        $vault_transaction->reference = $request->reference;
        $vault_transaction->transaction_number = $transaction_number;
        $vault_transaction->advance_type = $request->advance_type;
        $vault_transaction->receipt = $request->receipt;
        $vault_transaction->notes = $request->notes;
        $vault_transaction->save();

        // debit account

        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->branch_id = $request->branch_id;
        $journal_entry->currency_id = $request->currency_id;

        $journal_entry->chart_of_account_id = $debit_id;

        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];

        $journal_entry->debit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes;
        $journal_entry->save();
        // credit account
        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->branch_id = $request->branch_id;
        $journal_entry->currency_id = $request->currency_id;
        $journal_entry->chart_of_account_id = $credit_id;

        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];
        $journal_entry->credit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes;
        $journal_entry->save();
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
