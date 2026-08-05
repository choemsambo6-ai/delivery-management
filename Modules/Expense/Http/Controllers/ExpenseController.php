<?php

namespace Modules\Expense\Http\Controllers;

use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use JavaScript;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Expense\Entities\Expense;
use Modules\Expense\Entities\ExpenseType;
use Yajra\DataTables\Facades\DataTables;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:expense.expenses.index'])->only(['index', 'show', 'get_expenses']);
        $this->middleware(['permission:expense.expenses.create'])->only(['create', 'store']);
        $this->middleware(['permission:expense.expenses.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:expense.expenses.destroy'])->only(['destroy']);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $data = Expense::join('expense_types', 'expense_types.id', 'expenses.expense_type_id')
            ->join('branches', 'expenses.branch_id', 'branches.id')
            ->join('users', 'expenses.employee_id', 'users.id')
            ->where('expenses.branch_id', Auth::user()->branch_id)
            ->where('expenses.is_active', 1)
            ->orderBy('expense_num', 'DESC')
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })

            ->when($search, function (Builder $query) use ($search) {
                $query->where('id', 'like', "%$search%");
            })
            // ->where("expenses.created_at",">=",Date("Y-m-d"))
            ->selectRaw('expenses.*,expense_types.name expense_type,expenses.reference')
            ->paginate($perPage)

            ->appends($request->input());

        return theme_view('expense::expense.index', compact('data'));
    }

    public function get_expenses(Request $request)
    {
        $query = Expense::leftJoin('expense_types', 'expense_types.id', 'expenses.expense_type_id')
            ->leftJoin('chart_of_accounts as expenses_chart', 'expenses_chart.id', 'expenses.expense_chart_of_account_id')
            ->leftJoin('chart_of_accounts as assets_chart', 'assets_chart.id', 'expenses.asset_chart_of_account_id')
            ->where('expenses.branch_id', Auth::user()->branch_id)
            ->selectRaw('expenses.*,expense_types.name expense_type,expenses_chart.name expense_chart_of_account,assets_chart.name asset_chart_of_account');

        return DataTables::of($query)->editColumn('action', function ($data) {
            $action = '';
            if (Auth::user()->hasPermissionTo('expense.expenses.edit')) {
                $action .= '<a href="'.url('expense/'.$data->id.'/edit').'" class="m-2"><i class="fa fa-edit"></i></a>';
            }
            if (Auth::user()->hasPermissionTo('expense.expenses.destroy')) {
                $action .= '<a href="'.url('expense/'.$data->id.'/destroy').'" class="m-2 confirm"><i class="fa fa-trash"></i></a>';
            }

            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="'.url('expense/'.$data->id.'/show').'">'.$data->id.'</a>';

        })->rawColumns(['id', 'action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $expense_types = ExpenseType::where('branch_id', Auth::user()->branch_id)->get();
        $currencies = Currency::get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $expenses_by = DB::table('users')->select(DB::raw("CONCAT(first_name,'-',last_name) as name"), 'id')->where('branch_id', Auth::user()->branch_id)->GET();
        JavaScript::put([
            'branches' => $branches,
            'expenses_by' => $expenses_by,
        ]);

        return theme_view('expense::expense.create', compact('expenses_by', 'expense_types', 'currencies', 'branches'));
    }

    /**show the form for get chart of account */
    public function get_ChartOfAccount($ccy, $eid)
    {
        $expense_types = ExpenseType::find($eid);
        $assets = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('account_type', 'asset')->where('active', 1)->where('ccy_type', $ccy)->where('chart_of_accounts.branch_id', Auth::user()->branch_id)->get();
        $expenses = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('account_type', 'expense')->where('active', 1)->where('ccy_type', $ccy)->where('chart_of_accounts.branch_id', Auth::user()->branch_id)->get();
        $default_gl = ChartOfAccount::where('account_type', 'asset')->where('ccy_type', $ccy)->where('chart_of_accounts.branch_id', Auth::user()->branch_id)->where('defualt', 1)->first();

        return ['assets' => $assets, 'expenses' => $expenses, 'default_gl' => @$default_gl->id];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'expense_type_id' => ['required'],
            'amount' => ['required'],
            'date' => ['required'],
            'currency_id' => ['required'],
            'branch_id' => ['required'],
        ]);

        $expense_types = ExpenseType::find($request->expense_type_id);

        $expense = new Expense;
        $expense->created_by_id = Auth::id();
        $expense->expense_type_id = $request->expense_type_id;
        $expense->currency_id = $request->currency_id;
        $expense->branch_id = $request->branch_id;
        $expense->amount = $request->amount;
        $expense->employee_id = $request->employee_id;
        $expense->date = $request->date;
        $expense->expense_num = get_expense_num(Auth::user()->branch_id);
        $expense->year = date('Y');
        $expense->reference = sprintf("%'.03d", Auth::user()->branch_id).'EXP'.date('Ym', strtotime($request->date)).sprintf("%'.04d", get_expense_num(Auth::user()->branch_id));

        $expense->recurring = $request->recurring;

        if ($request->recurring == 1) {
            $expense->recur_frequency = $request->recur_frequency;
            $expense->recur_start_date = $request->recur_start_date;
            $expense->recur_end_date = $request->recur_end_date;
            $expense->recur_type = $request->recur_type;
        }
        $expense->description = $request->description;
        $expense->save();

        if ($request->recurring == 1) {
            $payment_detail = new PaymentDetail;
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id = $request->payment_type_id;
            $payment_detail->transaction_type = 'expense';
            $payment_detail->cheque_number = $request->cheque_number;
            $payment_detail->receipt = $request->receipt;
            $payment_detail->account_number = $request->account_number;
            $payment_detail->bank_name = $request->bank_name;
            $payment_detail->routing_code = $request->routing_code;
            $payment_detail->save();

            // store journal entries
            if (! empty($expense_types->expense_chart_of_account_id)) {
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $expense->id;
                $journal_entry->branch_id = $request->branch_id;
                $journal_entry->currency_id = $request->currency_id;
                $journal_entry->chart_of_account_id = $expense_types->expense_chart_of_account_id;
                $journal_entry->transaction_type = 'expense';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $request->amount;
                $journal_entry->reference = $expense->id;
                $journal_entry->notes = $request->notes;
                $journal_entry->save();
            }
            if (! empty($expense_types->asset_chart_of_account_id)) {
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $expense->id;
                $journal_entry->branch_id = $request->branch_id;
                $journal_entry->currency_id = $request->currency_id;
                $journal_entry->chart_of_account_id = $expense_types->asset_chart_of_account_id;
                $journal_entry->transaction_type = 'expense';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $request->amount;
                $journal_entry->reference = $expense->id;
                $journal_entry->notes = $request->notes;
                $journal_entry->save();
            }
        }
        activity()->on($expense)
            ->withProperties(['id' => $expense->id])
            ->log('Create Expense');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('expense');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $expense = Expense::find($id);

        return theme_view('expense::expense.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $expense = Expense::find($id);
        $expense_types = ExpenseType::where('branch_id', Auth::user()->branch_id)->get();
        $currencies = Currency::get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $expenses_by = DB::table('users')->select(DB::raw("CONCAT(first_name,'-',last_name) as name"), 'id')->where('branch_id', Auth::user()->branch_id)->get();

        return theme_view('expense::expense.edit', compact('expense', 'expenses_by', 'expense_types', 'currencies', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $expense = Expense::find($id);
        $request->validate([
            'expense_type_id' => ['required'],
            'amount' => ['required'],
            'date' => ['required'],
            'currency_id' => ['required'],
            'branch_id' => ['required'],
        ]);

        $expense_types = ExpenseType::find($request->expense_type_id);
        $expense->expense_type_id = $request->expense_type_id;
        $expense->expense_chart_of_account_id = $expense_types->expense_chart_of_account_id;
        $expense->branch_id = $request->branch_id;
        $expense->currency_id = $request->currency_id;
        $expense->asset_chart_of_account_id = $expense_types->asset_chart_of_account_id;
        $expense->amount = $request->amount;
        $expense->employee_id = $request->employee_id;
        $expense->date = $request->date;
        $expense->recurring = $request->recurring;
        if ($request->recurring == 1) {
            $expense->recur_frequency = $request->recur_frequency;
            $expense->recur_start_date = $request->recur_start_date;
            $expense->recur_end_date = $request->recur_end_date;
            $expense->recur_type = $request->recur_type;
        }
        $expense->description = $request->description;
        $expense->save();
        JournalEntry::where('transaction_number', $expense->id)->where('transaction_type', 'expense')->delete();
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $request->payment_type_id;
        $payment_detail->transaction_type = 'expense';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->save();
        // store journal entries
        if (! empty($expense_types->expense_chart_of_account_id)) {
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $expense->id;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = $request->currency_id;
            $journal_entry->chart_of_account_id = $expense_types->expense_chart_of_account_id;
            $journal_entry->transaction_type = 'expense';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $request->amount;
            $journal_entry->reference = $expense->id;
            $journal_entry->notes = $request->notes;
            $journal_entry->save();
        }
        if (! empty($expense_types->asset_chart_of_account_id)) {
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $expense->id;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = $request->currency_id;
            $journal_entry->chart_of_account_id = $expense_types->asset_chart_of_account_id;
            $journal_entry->transaction_type = 'expense';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $request->amount;
            $journal_entry->reference = $expense->id;
            $journal_entry->notes = $request->notes;
            $journal_entry->save();
        }
        activity()->on($expense)
            ->withProperties(['id' => $expense->id])
            ->log('Update Expense');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('expense');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $expense = Expense::find($id);
        $expense->is_active = 0;
        $expense->save();
        activity()->on($expense)
            ->withProperties(['id' => $expense->id])
            ->log('Delete Expense');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect('expense');
    }
}
