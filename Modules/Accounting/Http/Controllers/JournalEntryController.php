<?php

namespace Modules\Accounting\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Accounting\Entities\Supplier;
use Modules\Accounting\Exports\AccountingExport;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;
use Yajra\DataTables\Facades\DataTables;

class JournalEntryController extends Controller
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
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if (! empty($request->branch_id)) {
            $branch_id = $request->branch_id;
        } else {
            $branch_id = auth::user()->branch_id;
        }
        $chart_of_account_id = $request->chart_of_account_id;
        $query = JournalEntry::join('branches', 'branches.id', 'journal_entries.branch_id')
            ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
            ->leftJoin('users', 'users.id', 'journal_entries.created_by_id')
            ->where('chart_of_accounts.branch_id', $branch_id)
            ->where('journal_entries.branch_id', $branch_id);
        if (! empty($end_date)) {
            $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
        }
        if (! empty($branch_id)) {
            $query->where('journal_entries.branch_id', $branch_id);
        }
        if (! empty($chart_of_account_id)) {
            $query->where('journal_entries.chart_of_account_id', $chart_of_account_id);
        }
        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('journal_entries.name', 'like', "%$search%")
                    ->orWhere('chart_of_accounts.name', 'like', "%$search%")
                    ->orWhere('chart_of_accounts.name', 'like', "%$search%")
                    ->orWhere('journal_entries.debit', 'like', "%$search%")
                    ->orWhere('journal_entries.credit', 'like', "%$search%")
                    ->orWhere('journal_entries.id', 'like', "%$search%")
                    ->orWhere('journal_entries.transaction_number', 'like', "%$search%")
                    ->orWhere('branches.name', 'like', "%$search%")
                    ->orWhere('users.first_name', 'like', "%$search%")
                    ->orWhere('users.last_name', 'like', "%$search%");
            });
        }
        $query->selectRaw("journal_entries.id,journal_entries.date,journal_entries.debit,journal_entries.currency_id,journal_entries.credit,journal_entries.transaction_number,branches.name branch,chart_of_accounts.account_type,chart_of_accounts.gl_code as glcode,chart_of_accounts.name account_name,concat(users.first_name,' ',users.last_name) created_by")
            ->where('chart_of_accounts.branch_id', $branch_id)
            ->where('journal_entries.branch_id', $branch_id)
            ->orderBy('journal_entries.id', 'desc');
        $data = $query->paginate($perPage)->appends($request->input());

        if ($request->download == 'excel') {
            $data = JournalEntry::join('branches', 'branches.id', 'journal_entries.branch_id')
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
                ->leftJoin('users', 'users.id', 'journal_entries.created_by_id')
                ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                    $query->orderBy($orderBy, $orderByDir);
                })
                ->when($end_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->when($chart_of_account_id, function ($query) use ($chart_of_account_id) {
                    $query->where('journal_entries.chart_of_account_id', $chart_of_account_id);
                })
                ->selectRaw("journal_entries.id,journal_entries.date,journal_entries.debit,journal_entries.currency_id,journal_entries.credit,journal_entries.transaction_number,branches.name branch,chart_of_accounts.account_type,chart_of_accounts.gl_code as glcode,chart_of_accounts.name account_name,concat(users.first_name,' ',users.last_name) created_by")
                ->orderBy('journal_entries.id', 'desc')->get();

            $view = theme_view('accounting::journal_entry.gl_transaction_excel', compact('data'));

            // activity()->log('Create Journal Entry');
            // \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            return Excel::download(new AccountingExport($view), 'GL Transaction'.$start_date.'to'.$end_date.'.xls');
        }

        return theme_view('accounting::journal_entry.index', compact('data'));

    }

    /**show the form for get chart of account */
    public function get_ChartOfAccount($ccy)
    {

        $ChartOfAccount = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')->where('allow_manual', 1)->where('active', 1)
            ->where('ccy_type', $ccy)->where('chart_of_accounts.branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();

        return ['ChartOfAccount' => $ChartOfAccount];
    }

    public function get_ChartOfAccounttransfer($ccy)
    {

        if (is_home_currency()->home_currency == true && $ccy == 1) {
            $ChartOfAccount1 = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')
                ->where('allow_manual', 1)
                ->where('active', 1)->where('id', is_home_currency()->home_ccy_chart_account_id)
                ->where('ccy_type', $ccy)->where('chart_of_accounts.branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc');
            $ChartOfAccount = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')
                ->where('allow_manual', 1)
                ->where('active', 1)->whereIn('id', [DB::raw('SELECT DISTINCT(fund_source_chart_of_account_id) FROM `loan_products` where currency_id=1')])
                ->where('ccy_type', $ccy)
                ->where('chart_of_accounts.branch_id', Auth::user()->branch_id)
                ->orderBy('gl_code', 'asc')
                ->union($ChartOfAccount1)->get();
        } else {
            $ChartOfAccount = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')
                ->where('allow_manual', 1)
                ->where('active', 1)
                ->whereIn('id', [4, is_home_currency()->liability_chart_account_id])
                ->where('ccy_type', $ccy)->where('chart_of_accounts.branch_id', Auth::user()->branch_id)
                ->orderBy('gl_code', 'asc')
                ->get();
        }

        return ['ChartOfAccount' => $ChartOfAccount];
    }

    public function get_journal_entries(Request $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $chart_of_account_id = $request->chart_of_account_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $query = DB::table('journal_entries')->leftJoin('branches', 'branches.id', 'journal_entries.branch_id')
            ->leftJoin('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
            ->leftJoin('users', 'users.id', 'journal_entries.created_by_id')
            ->when($end_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('journal_entries.branch_id', $branch_id);
            })
            ->when($chart_of_account_id, function ($query) use ($chart_of_account_id) {
                $query->where('journal_entries.chart_of_account_id', $chart_of_account_id);
            })
            ->selectRaw("journal_entries.id,journal_entries.date,journal_entries.debit,journal_entries.credit,journal_entries.transaction_number,branches.name branch,chart_of_accounts.account_type,chart_of_accounts.name account_name,concat(users.first_name,' ',users.last_name) created_by");

        return DataTables::of($query)->editColumn('debit', function ($data) {
            if (! empty($data->debit)) {
                return number_format($data->debit, 2);
            }
        })->editColumn('credit', function ($data) {
            if (! empty($data->credit)) {
                return number_format($data->credit, 2);
            }
        })->editColumn('account_type', function ($data) {
            if ($data->account_type == 'asset') {
                return trans_choice('accounting::general.asset', 1);
            }
            if ($data->account_type == 'expense') {
                return trans_choice('accounting::general.expense', 1);
            }
            if ($data->account_type == 'equity') {
                return trans_choice('accounting::general.equity', 1);
            }
            if ($data->account_type == 'liability') {
                return trans_choice('accounting::general.liability', 1);
            }
            if ($data->account_type == 'income') {
                return trans_choice('accounting::general.income', 1);
            }
        })->editColumn('action', function ($data) {
            $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
            $action .= '<li><a href="'.url('accounting/journal_entry/'.$data->transaction_number.'/show').'" class="">'.trans_choice('core::general.detail', 2).'</a></li>';
            $action .= '</ul></li></div>';

            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="'.url('accounting/journal_entry/'.$data->transaction_number.'/show').'">'.$data->id.'</a>';

        })->rawColumns(['id', 'action'])->make(true);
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
        $supplier = Supplier::where('status', 1)->where('branch_id', Auth::user()->branch_id)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::journal_entry.create', compact('chart_of_accounts', 'currencies', 'payment_types', 'branches', 'supplier'));
    }

    public function create_transfer()
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')
            ->where('active', 1)->where('ccy_type', 2)->where('allow_manual', 1)->whereIn('id', [is_home_currency()->liability_chart_account_id, is_home_currency()->home_ccy_chart_account_id])->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();

        $currencies = Currency::where('id', is_home_currency()->id)->get();
        $payment_types = PaymentType::where('active', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::journal_entry.create_transfer', compact('chart_of_accounts', 'currencies', 'payment_types', 'branches'));
    }

    public function branch_transfer()
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"), 'id')
            ->where('active', 1)->where('ccy_type', 2)->where('allow_manual', 1)->whereIn('id', [is_home_currency()->liability_chart_account_id, is_home_currency()->home_ccy_chart_account_id])->where('branch_id', Auth::user()->branch_id)->orderBy('gl_code', 'asc')->get();

        $currencies = Currency::where('id', is_home_currency()->id)->get();
        $payment_types = PaymentType::where('active', 1)->get();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', '1')->get();
        } else {
            $branches = Branch::where('id', auth::user()->branch_id)->get();
        }
        $branches_receive = Branch::where('active', '1')->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts,
        ]);

        return theme_view('accounting::journal_entry.create_transfer', compact('branches_receive', 'chart_of_accounts', 'currencies', 'payment_types', 'branches'));
    }

    public function branch_transfer_list()
    {
        dd('hello');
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
            'debit' => ['required'],
            'credit' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $request->payment_type_id;
        $payment_detail->transaction_type = 'journal_manual_entry';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->save();
        // debit account
        $auto_jg = get_journal_entry_num(Auth::user()->branch_id);
        $transaction_number = uniqid();
        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->auto_jentry = $auto_jg;
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->branch_id = $request->branch_id;
        $journal_entry->currency_id = $request->currency_id;
        $journal_entry->chart_of_account_id = $request->debit;
        $debit_ccytype = ChartOfAccount::where('id', $request->debit)->first();
        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];
        $journal_entry->supplier_id = $request->supplier_id;
        $journal_entry->debit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes;
        $journal_entry->save();
        // credit account
        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->auto_jentry = $auto_jg;
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->branch_id = $request->branch_id;
        $journal_entry->currency_id = $request->currency_id;
        $journal_entry->chart_of_account_id = $request->credit;
        $credit_ccytype = ChartOfAccount::where('id', $request->credit)->first();
        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];
        $journal_entry->supplier_id = $request->supplier_id;
        $journal_entry->credit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes;
        $journal_entry->save();
        activity()->log('Create Journal Entry');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/journal_entry/'.$transaction_number.'/show');
    }

    public function storetranfer(Request $request)
    {
        $request->validate([
            'branch_id' => ['required'],
            'currency_id' => ['required'],
            'amount' => ['required'],
            'debit' => ['required'],
            'credit' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $request->payment_type_id;
        $payment_detail->transaction_type = 'journal_manual_entry';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->save();

        $transaction_number = uniqid();
        $rate = DB::table('exchange_rate_history')->latest('id')->first();

        $buys_rate = $rate->rate_buy;
        $sale_rate = $rate->rate_sale;

        if ($request->currency_id == 1) {
            // debit account USD

            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = $request->currency_id;

            $journal_entry->chart_of_account_id = $request->debit;

            $debit_ccytype = ChartOfAccount::where('id', $request->debit)->first();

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
            // credit account USD
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = $request->currency_id;
            $journal_entry->chart_of_account_id = $request->credit;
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

            // ///////////////////
            // debit account KHR

            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = 2;

            $journal_entry->chart_of_account_id = 4;

            $debit_ccytype = ChartOfAccount::where('id', $request->debit)->first();

            $journal_entry->transaction_type = 'manual_entry';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];

            $journal_entry->debit = $request->amount * $buys_rate;
            $journal_entry->reference = $request->reference;
            $journal_entry->manual_entry = 1;
            $journal_entry->notes = $request->notes;
            $journal_entry->save();

            // credit account KHR
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = 2;
            $journal_entry->chart_of_account_id = 864;
            $credit_ccytype = ChartOfAccount::where('id', $request->credit)->first();

            $journal_entry->transaction_type = 'manual_entry';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $request->amount * $buys_rate;
            $journal_entry->reference = $request->reference;
            $journal_entry->manual_entry = 1;
            $journal_entry->notes = $request->notes;
            $journal_entry->save();

        }

        if ($request->currency_id == 2) {
            // debit account KHR

            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = $request->currency_id;

            $journal_entry->chart_of_account_id = $request->debit;

            $debit_ccytype = ChartOfAccount::where('id', $request->debit)->first();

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
            // credit account KHR
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = $request->currency_id;
            $journal_entry->chart_of_account_id = $request->credit;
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

            // ///////////////////
            // debit account USD

            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = 1;

            $journal_entry->chart_of_account_id = get_cahe_onhand(1);

            $debit_ccytype = ChartOfAccount::where('id', $request->debit)->first();

            $journal_entry->transaction_type = 'manual_entry';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];

            $journal_entry->debit = $request->amount / $sale_rate;
            $journal_entry->reference = $request->reference;
            $journal_entry->manual_entry = 1;
            $journal_entry->notes = $request->notes;
            $journal_entry->save();

            // credit account USD
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = 1;
            $journal_entry->chart_of_account_id = is_home_currency()->home_ccy_chart_account_id;
            $credit_ccytype = ChartOfAccount::where('id', $request->credit)->first();

            $journal_entry->transaction_type = 'manual_entry';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $request->amount / $sale_rate;
            $journal_entry->reference = $request->reference;
            $journal_entry->manual_entry = 1;
            $journal_entry->notes = $request->notes;
            $journal_entry->save();
        }

        activity()->log('Create Journal Entry');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/journal_entry/'.$transaction_number.'/show');
    }

    // store branch transfer current
    public function storebranchtransfer(Request $request)
    {

        if ($request->from_branch_id == $request->to_branch_id) {
            return redirect()->back()->withErrors('សូមជ្រើសរើសឈ្មោះសាខាអោយបានត្រឹមត្រូវ អរគុណ!');
        }
        $request->validate([
            'from_branch_id' => ['required'],
            'to_branch_id' => ['required'],
            'currency_id' => ['required'],
            'amount' => ['required'],
            'date' => ['required', 'date'],
        ]);
        // Amount Transfer
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $request->payment_type_id;
        $payment_detail->transaction_type = 'journal_manual_entry';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->save();
        $transaction_number = uniqid();
        $rate = DB::table('exchange_rate_history')->latest('id')->first();
        // branch_transfer setting
        $from_branch = DB::table('branch_transfer')->where('branch_id', $request->from_branch_id)->first();
        $to_branch = DB::table('branch_transfer')->where('branch_id', $request->to_branch_id)->first();

        $buys_rate = $rate->rate_buy;
        $sale_rate = $rate->rate_sale;
        $note_transaction = 'Transfer from Branch '.get_branchName($request->from_branch_id)->name.' to '.get_branchName($request->to_branch_id)->name;
        // to branch recevice
        // debit account
        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->branch_id = $request->to_branch_id;
        $journal_entry->currency_id = $request->currency_id;

        if ($request->payment_type_id == 1) {

            $journal_entry->chart_of_account_id = $to_branch->asset_chart_of_account_id;

        } else {

            $journal_entry->chart_of_account_id = $to_branch->bank_asset_chart_of_account_id;

        }
        // $debit_ccytype = ChartOfAccount::where('id',$request->debit)->first();

        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];
        $journal_entry->debit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes.$note_transaction;
        $journal_entry->save();

        // credit account
        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->branch_id = $request->to_branch_id;
        $journal_entry->currency_id = $request->currency_id;

        $journal_entry->chart_of_account_id = $to_branch->liability_chart_of_account_id;

        // $credit_ccytype = ChartOfAccount::where('id',$request->credit)->first();

        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];
        $journal_entry->credit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes.$note_transaction;
        $journal_entry->save();
        // ///////////////////
        // from branch
        // debit account

        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->branch_id = $request->from_branch_id;
        $journal_entry->currency_id = $request->currency_id;

        $journal_entry->chart_of_account_id = $from_branch->liability_chart_of_account_id;

        // $debit_ccytype = ChartOfAccount::where('id',$request->debit)->first();

        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];

        $journal_entry->debit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes.$note_transaction;
        $journal_entry->save();

        // credit account
        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->branch_id = $request->from_branch_id;
        $journal_entry->currency_id = $request->currency_id;
        if ($request->payment_type_id == 1) {
            $journal_entry->chart_of_account_id = $from_branch->asset_chart_of_account_id;
        } else {
            $journal_entry->chart_of_account_id = $from_branch->bank_asset_chart_of_account_id;

        }

        // $credit_ccytype = ChartOfAccount::where('id',$request->credit)->first();

        $journal_entry->transaction_type = 'manual_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];
        $journal_entry->credit = $request->amount;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes.$note_transaction;
        $journal_entry->save();

        // Bank Charge Amount
        if ($request->exspance_amount != 0) {

            if ($request->paid_by == 1) {
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->branch_id = $request->from_branch_id;
                $journal_entry->currency_id = $request->currency_id;

                $journal_entry->chart_of_account_id = $from_branch->exspance_chart_of_account_id;

                $journal_entry->transaction_type = 'manual_entry';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $request->exspance_amount;
                $journal_entry->reference = $request->reference;
                $journal_entry->manual_entry = 1;
                $journal_entry->notes = $request->notes.$note_transaction;
                $journal_entry->save();

                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $request->from_branch_id;
                $journal_entry->currency_id = $request->currency_id;
                $journal_entry->chart_of_account_id = $from_branch->asset_chart_of_account_id;
                $journal_entry->transaction_type = 'manual_entry';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $request->exspance_amount;
                $journal_entry->reference = $request->reference;
                $journal_entry->manual_entry = 1;
                $journal_entry->notes = $request->notes.$note_transaction;
                $journal_entry->save();

            } else {
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->branch_id = $request->to_branch_id;
                $journal_entry->currency_id = $request->currency_id;

                $journal_entry->chart_of_account_id = $to_branch->exspance_chart_of_account_id;

                $journal_entry->transaction_type = 'manual_entry';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $request->exspance_amount;
                $journal_entry->reference = $request->reference;
                $journal_entry->manual_entry = 1;
                $journal_entry->notes = $request->notes.$note_transaction;
                $journal_entry->save();

                // credit account
                $journal_entry = new JournalEntry;
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $request->to_branch_id;
                $journal_entry->currency_id = $request->currency_id;
                $journal_entry->chart_of_account_id = $to_branch->asset_chart_of_account_id;
                $journal_entry->transaction_type = 'manual_entry';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $request->exspance_amount;
                $journal_entry->reference = $request->reference;
                $journal_entry->manual_entry = 1;
                $journal_entry->notes = $request->notes.$note_transaction;
                $journal_entry->save();

            }

        }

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
        $id = $id;
        $data = JournalEntry::where('transaction_number', $id)->with('chart_of_account')->with('branch')->with('supplier')->get();

        return theme_view('accounting::journal_entry.show', compact('data', 'id'));
    }

    public function print(Request $request)
    {

        $datas = JournalEntry::with(['branch', 'supplier'])
            ->where('transaction_number', $request->id)
            ->first();
        $data = JournalEntry::where('transaction_number', $request->id)->with('chart_of_account')->with('branch')
            ->where('journal_entries.branch_id', Auth::user()->branch_id);
        if ($datas->transaction_sub_type == '4') {
            $data = $data->where('batch_number', $datas->batch_number)->get();

            return theme_view('accounting::journal_entry.print_pv', compact('data', 'datas'));
        } elseif ($datas->transaction_sub_type == '5') {
            $data = $data->where('batch_number', $datas->batch_number)->get();

            return theme_view('accounting::journal_entry.print_jv', compact('data', 'datas'));
        } elseif ($datas->transaction_sub_type == '6') {
            $data = $data->where('batch_number', $datas->batch_number)->get();

            return theme_view('accounting::journal_entry.print_rv', compact('data', 'datas'));
        } else {
            $data = $data->where('transaction_number', $request->id)->get();

            return theme_view('accounting::journal_entry.print', compact('data', 'datas'));
        }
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

    public function reverse($id)
    {
        $transaction_number = uniqid();
        JournalEntry::where('transaction_number', $id)->update(['reversed' => 1, 'reversible' => 0]);
        // create new transactions to reverse these

        // foreach (JournalEntry::where('transaction_number', $id)->get() as $key) {
        //     if (empty($key->debit)) {
        //         //credit account
        //         $journal_entry = new JournalEntry();
        //         $journal_entry->created_by_id = Auth::id();
        //         $journal_entry->transaction_number = $transaction_number;
        //         $journal_entry->payment_detail_id = $key->payment_detail_id;
        //         $journal_entry->branch_id = $key->branch_id;
        //         $journal_entry->currency_id = $key->currency_id;
        //         $journal_entry->chart_of_account_id = $key->chart_of_account_id;
        //         $journal_entry->transaction_type = $key->transaction_type;
        //         $journal_entry->date = date("Y-m-d");
        //         $date = explode('-', date("Y-m-d"));
        //         $journal_entry->month = $date[1];
        //         $journal_entry->year = $date[0];
        //         $journal_entry->debit = $key->credit;
        //         $journal_entry->reference = $key->reference;
        //         $journal_entry->manual_entry = $key->manual_entry;
        //         $journal_entry->notes = $key->notes;
        //         $journal_entry->save();
        //     } else {
        //         //debit account
        //         $journal_entry = new JournalEntry();
        //         $journal_entry->created_by_id = Auth::id();
        //         $journal_entry->transaction_number = $transaction_number;
        //         $journal_entry->payment_detail_id = $key->payment_detail_id;
        //         $journal_entry->branch_id = $key->branch_id;
        //         $journal_entry->currency_id = $key->currency_id;
        //         $journal_entry->chart_of_account_id = $key->chart_of_account_id;
        //         $journal_entry->transaction_type = $key->transaction_type;
        //         $journal_entry->date = date("Y-m-d");
        //         $date = explode('-', date("Y-m-d"));
        //         $journal_entry->month = $date[1];
        //         $journal_entry->year = $date[0];
        //         $journal_entry->credit = $key->debit;
        //         $journal_entry->reference = $key->reference;
        //         $journal_entry->manual_entry = $key->manual_entry;
        //         $journal_entry->notes = $key->notes;
        //         $journal_entry->save();
        //     }
        // }
        activity()->log('Reverse Journal Entry');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back()->with('transaction_number', $transaction_number);
    }
}
