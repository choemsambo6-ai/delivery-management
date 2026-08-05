<?php

namespace Modules\Accounting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Modules\Accounting\Entities\CashVaultConfige;
use Modules\Accounting\Entities\CashVaultTransactions;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;

class cashVaultController extends Controller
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

        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('allow_manual', 1)->where('active', 1)->where('ccy_type', 2)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $create_by = DB::table('employee')->select(DB::raw("CONCAT(first_name_kh,'-',last_name_kh) as name"), 'id')->where('branch_id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::cash_vault.index', compact('chart_of_accounts', 'currencies', 'payment_types', 'branches', 'create_by'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('allow_manual', 1)->where('active', 1)->where('ccy_type', 2)->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $create_by = DB::table('employee')->select(DB::raw("CONCAT(first_name_kh,'-',last_name_kh) as name"), 'id')->where('branch_id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::cash_vault.create', compact('chart_of_accounts', 'currencies', 'payment_types', 'branches', 'create_by'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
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
        $vaultKHR = CashVaultConfige::where('branch_id', Auth::user()->branch_id)->where('currency_id', '2')->first()->vault_chart_of_account_id;
        $vaultUSD = CashVaultConfige::where('branch_id', Auth::user()->branch_id)->where('currency_id', '1')->first()->vault_chart_of_account_id;

        $cashKHR = CashVaultConfige::where('branch_id', Auth::user()->branch_id)->where('currency_id', '2')->first()->asset_chart_of_account_id;
        $cashUSD = CashVaultConfige::where('branch_id', Auth::user()->branch_id)->where('currency_id', '1')->first()->asset_chart_of_account_id;

        if ($request->vault_type == 'debit' && $request->currency_id == '1') {
            $debit_id = $vaultUSD;
            $credit_id = $cashUSD;

        } elseif ($request->vault_type == 'debit' && $request->currency_id == '2') {
            $debit_id = $vaultKHR;
            $credit_id = $cashKHR;
        } elseif ($request->vault_type == 'credit' && $request->currency_id == '1') {
            $debit_id = $cashUSD;
            $credit_id = $vaultUSD;
        } else {
            $debit_id = $cashKHR;
            $credit_id = $vaultKHR;
        }
        $transaction_number = uniqid();
        // save cash vault transactions
        $vault_transaction = new CashVaultTransactions;
        $vault_transaction->employee_id = $request->employee_id;
        $vault_transaction->branch_id = $request->branch_id;
        $vault_transaction->currency_id = $request->currency_id;
        $vault_transaction->amount = $request->amount;
        $vault_transaction->debit_gl = $debit_id;
        $vault_transaction->credit_gl = $credit_id;
        $vault_transaction->date = $request->date;
        $vault_transaction->reference = $request->reference;
        $vault_transaction->transaction_number = $transaction_number;
        $vault_transaction->vault_type = $request->vault_type;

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
        $credit_ccytype = ChartOfAccount::where('id', $request->credit)->first();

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
        activity()->log('Create Journal Entry');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/journal_entry/'.$transaction_number.'/show');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $data = JournalEntry::where('transaction_number', $id)->with('chart_of_account')->with('branch')->get();

        return theme_view('accounting::journal_entry.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        return theme_view('accounting::journal_entry.edit');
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
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id) {}
}
