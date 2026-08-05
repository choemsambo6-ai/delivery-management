<?php

namespace Modules\Payroll\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Expense\Entities\Expense;
use Modules\Expense\Entities\ExpenseType;
use Modules\Loan\Exports\LoanExport;
use Modules\Payroll\Entities\ContractModel;
use Modules\Payroll\Entities\EmployeeModel;
use Modules\Payroll\Entities\Payroll;
use Modules\Payroll\Entities\PayrollItem;
use Modules\Payroll\Entities\PayrollItemMeta;
use Modules\Payroll\Entities\PayrollPayment;
use Modules\Payroll\Entities\PayrollTemplate;
use Modules\User\Entities\User;
use PDF;
use Yajra\DataTables\Facades\DataTables;

class PayrollController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:payroll.payroll.index'])->only(['index', 'show', 'get_payroll']);
        $this->middleware(['permission:payroll.payroll.create'])->only(['create', 'store']);
        $this->middleware(['permission:payroll.payroll.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:payroll.payroll.destroy'])->only(['destroy']);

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

        $data = Payroll::leftJoin('branches', 'branches.id', 'payroll.branch_id')
            ->leftJoin('payroll_payments', 'payroll_payments.payroll_id', 'payroll.id')
            ->leftJoin('employee', 'employee.id', 'payroll.user_id')
            ->leftJoin('payroll_templates', 'payroll_templates.id', 'payroll.payroll_template_id')
            ->where('employee.branch_id', Auth::user()->branch_id)
            ->where('payroll.flag', 1)
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('id', 'like', "%$search%");
            })
            ->selectRaw('sum(payroll_payments.amount) payments,branches.name branch,employee.first_name_kh,employee.last_name_kh,payroll_templates.name payroll_template,payroll.*')
            ->groupBy('payroll.id')
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('payroll::payroll.index', compact('data'));
    }

    public function get_payroll(Request $request)
    {

        $user_id = $request->user_id;
        $query = DB::table('payroll')->leftJoin('branches', 'branches.id', 'payroll.branch_id')
            ->leftJoin('payroll_payments', 'payroll_payments.payroll_id', 'payroll.id')
            ->leftJoin('users', 'users.id', 'payroll.user_id')
            ->leftJoin('payroll_templates', 'payroll_templates.id', 'payroll.payroll_template_id')
            ->selectRaw("sum(payroll_payments.amount) payments,branches.name branch,concat(users.first_name,' ',users.last_name) user,payroll_templates.name payroll_template,payroll.*")
            ->where('employee.branch_id', Auth::user()->branch_id)
            ->when($user_id, function ($query) use ($user_id) {
                $query->where('user_id', $user_id);
            })->groupBy('payroll.id');

        return DataTables::of($query)->editColumn('work_duration', function ($data) {
            return number_format($data->work_duration, 2);
        })->editColumn('amount_per_duration', function ($data) {
            return number_format($data->amount_per_duration, 2);
        })->editColumn('total_duration_amount', function ($data) {
            return number_format($data->total_duration_amount, 2);
        })->editColumn('gross_amount', function ($data) {
            return number_format($data->gross_amount, 2);
        })->editColumn('total_allowances', function ($data) {
            return number_format($data->total_allowances, 2);
        })->editColumn('total_deductions', function ($data) {
            return number_format($data->total_deductions, 2);
        })->editColumn('payments', function ($data) {
            return number_format($data->payments, 2);
        })->editColumn('payment_status', function ($data) {
            if ($data->payments >= $data->gross_amount) {
                return '<span class="label label-success">'.trans_choice('payroll::general.paid', 1).'</span>';
            } elseif ($data->payments < $data->gross_amount && $data->payments > 0) {
                return '<span class="label label-warning">'.trans_choice('payroll::general.partially_paid', 1).'</span>';
            } else {
                return '<span class="label label-danger">'.trans_choice('payroll::general.unpaid', 1).'</span>';
            }
        })->editColumn('recurring', function ($data) {
            if ($data->recurring == 1) {
                return trans_choice('core::general.yes', 1);
            }
            if ($data->recurring == 0) {
                return trans_choice('core::general.no', 1);
            }
        })->editColumn('action', function ($data) {
            $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
            $action .= '<li><a href="'.url('payroll/'.$data->id.'/show').'" class="">'.trans_choice('core::general.detail', 2).'</a></li>';
            if (Auth::user()->hasPermissionTo('payroll.payroll.edit')) {
                $action .= '<li><a href="'.url('payroll/'.$data->id.'/edit').'" class="">'.trans_choice('core::general.edit', 2).'</a></li>';
            }
            if (Auth::user()->hasPermissionTo('payroll.payroll.destroy')) {
                $action .= '<li><a href="'.url('payroll/'.$data->id.'/destroy').'" class="confirm">'.trans_choice('core::general.delete', 2).'</a></li>';
            }
            $action .= '</ul></li></div>';

            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="'.url('payroll/'.$data->id.'/show').'">'.$data->id.'</a>';

        })->editColumn('user', function ($data) {
            return '<a href="'.url('user/'.$data->id.'/show').'">'.$data->user.'</a>';

        })->rawColumns(['id', 'payment_status', 'user', 'action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $users = DB::table('employee_contract')
            ->join('employee', 'employee.id', 'employee_contract.employee_id')
            ->join('currencies', 'employee_contract.currency_id', 'currencies.id')
            ->where('employee.branch_id', Auth::user()->branch_id)
            ->where('employee_contract.status', 1)
            ->where('employee_contract.contract_status', 'active')
            ->selectRaw("
        concat(employee.first_name_kh,'',employee.last_name_kh) as full_name,
        employee.id,employee_contract.currency_id,currencies.code")
            ->get();

        $payroll_templates = PayrollTemplate::with('payroll_items')->get();

        $selected_deductions = PayrollItem::where('type', 'deduction')->groupBy('id')->get();

        $payroll_items = PayrollItem::get();

        $deductions = PayrollItem::where('type', 'deduction')->groupBy('id')->get();

        $allowances = PayrollItem::where('type', 'allowance')->groupBy('id')->get();
        $branches = Branch::get();

        \JavaScript::put([
            'allowances' => $allowances,
            'deductions' => $deductions,
            'payroll_items' => $payroll_items->groupBy('id'),
            'original_payroll_items' => $payroll_items,
            'selected_deductions' => $selected_deductions,
            'payroll_templates' => $payroll_templates->groupBy('id'),

            'branches' => $branches,
            'users' => $users,
        ]);

        return theme_view('payroll::payroll.create', compact('users', 'payroll_templates', 'payroll_items', 'branches'));
    }

    public function generate_salary()
    {
        $payroll = DB::select("
       
        SELECT 
        CONCAT(e.`first_name_en`,' ',e.`last_name_en`) AS fullNamen,
        CONCAT(e.`first_name_kh`,' ',e.`last_name_kh`) AS fullNamekh,
         sl.full_name_en AS gender,
         mr.full_name_en AS marital_status,
         e.`dob`,
         e.`wife_husband_name`,
         e.`son_value`,
         e.`daughter_value`,
         ps.name_kh AS position_name,
         c.contract_start_date,
         c.salary
        FROM employee e 
        INNER JOIN `employee_contract` c ON c.employee_id = e.id
        INNER  JOIN `sys_lookup_code` sl ON sl.look_id = e.gender_id
        INNER  JOIN `sys_lookup_code` mr ON mr.look_id = e.marital_status_id
        INNER JOIN `position` ps ON ps.id = c.position_id group by e.id 
        ");
        dd($payroll);

        return theme_view('payroll::payroll.generate_salary', compact('payroll'));

    }

    public function getcontract($id)
    {

        $contract = DB::table('employee_contract')
            ->join('currencies', 'employee_contract.currency_id', 'currencies.id')
            ->selectRaw('employee_contract.currency_id,currencies.code')
            ->where('employee_contract.status', 1)
            ->where('employee_contract.contract_status', 'active')
            ->where('employee_contract.employee_id', $id)->first();

        return ['currency' => $contract->code, 'currency_id' => $contract->currency_id];

    }

    public function getAllowance($id)
    {
        $contract = ContractModel::where('employee_id', $id)
            ->where('employee_contract.status', 1)
            ->where('employee_contract.contract_status', 'active')
            ->first();

        return $contract;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'payroll_template_id' => ['required'],
            'user_id' => ['required'],
        ]);
        $contract = ContractModel::where('status', 1)->where('employee_id', $request->user_id)->first();
        $payroll = new Payroll;
        $payroll->payroll_template_id = $request->payroll_template_id;
        $user = EmployeeModel::where('id', $request->user_id)->first();

        $payroll->created_by_id = Auth::id();
        $payroll->user_id = $request->user_id;
        $payroll->contract_id = $contract->id;
        $payroll->branch_id = $request->branch_id;
        $payroll->currency_id = $request->currency_id;
        $payroll->work_duration = $request->work_duration;
        $payroll->employee_name = $user->first_name_kh.' '.$user->last_name_kh;
        $payroll->duration_unit = $request->duration_unit;
        $payroll->amount_per_duration = $request->amount_per_duration;
        $payroll->total_duration_amount = $request->total_duration_amount;
        $payroll->bank_name = $request->bank_name;
        $payroll->account_number = $request->account_number;
        $payroll->description = $request->description;
        $payroll->recurring = $request->recurring;
        if ($request->recurring == 1) {
            $payroll->recur_frequency = $request->recur_frequency;
            $payroll->recur_start_date = $request->recur_start_date;
            $payroll->recur_end_date = $request->recur_end_date;
            $payroll->recur_next_date = $request->recur_start_date;
            $payroll->recur_type = $request->recur_type;
        }
        $payroll->date = $request->date;
        $date = explode('-', $request->date);
        $payroll->month = $date[1];
        $payroll->year = $date[0];
        $payroll->save();
        $items_count = count($request->payroll_items['id']);
        $gross_amount = $payroll->total_duration_amount;
        $total_allowances = 0;
        $total_deductions = 0;

        for ($i = 0; $i < $items_count; $i++) {
            $payroll_item_meta = new PayrollItemMeta;
            $payroll_item_meta->payroll_id = $payroll->id;
            $payroll_item_meta->payroll_item_id = $request->payroll_items['id'][$i];
            $payroll_item_meta->amount = $request->payroll_items['amount'][$i];
            $payroll_item_meta->amount_type = $request->payroll_items['amount_type'][$i];
            $payroll_item_meta->type = $request->payroll_items['type'][$i];
            $payroll_item_meta->save();

            if ($payroll_item_meta->type == 'allowance') {
                if ($payroll_item_meta->amount_type == 'fixed') {
                    $total_allowances = $total_allowances + $payroll_item_meta->amount;
                    $gross_amount = $gross_amount + $payroll_item_meta->amount;
                }
                if ($payroll_item_meta->amount_type == 'percentage') {
                    $total_allowances = $total_allowances + ($gross_amount * $payroll_item_meta->amount) / 100;
                    $gross_amount = $gross_amount + ($gross_amount * $payroll_item_meta->amount) / 100;
                }
            }
            if ($payroll_item_meta->type == 'deduction') {
                if ($payroll_item_meta->amount_type == 'fixed') {
                    $total_deductions = $total_deductions + $payroll_item_meta->amount;
                    $gross_amount = $gross_amount - $payroll_item_meta->amount;
                }
                if ($payroll_item_meta->amount_type == 'percentage') {
                    $total_deductions = $total_deductions + ($gross_amount * $payroll_item_meta->amount) / 100;
                    $gross_amount = $gross_amount - ($gross_amount * $payroll_item_meta->amount) / 100;
                }
            }
        }
        $payroll->gross_amount = $gross_amount;
        $payroll->total_allowances = $total_allowances;
        $payroll->total_deductions = $total_deductions;
        $payroll->status = 'unpaid';
        $payroll->save();

        activity()->on($payroll)
            ->withProperties(['id' => $payroll->id])
            ->log('Create Payroll');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('payroll');
    }

    public function GenerateSalaryhandle(Request $request)
    {

        $date_payroll = date('Y-m-d', strtotime($request->start_date));

        $payroll_org = Payroll::where('recurring', 1)->where('branch_id', Auth::user()->branch_id);
        // check for recurring payroll
        $payrolls = $payroll_org->get();

        foreach ($payrolls as $payroll) {
            if (empty($payroll->recur_end_date)) {

                if ($payroll->recur_next_date == $date_payroll) {

                    $pay1 = new Payroll;
                    $pay1->payroll_template_id = $payroll->payroll_template_id;
                    $pay1->user_id = $payroll->user_id;
                    $pay1->branch_id = Auth::user()->id;
                    $pay1->employee_name = $payroll->employee_name;
                    // $pay1->business_name = $payroll->business_name;
                    $pay1->payment_method = $payroll->payment_method;
                    $pay1->bank_name = $payroll->bank_name;
                    $pay1->account_number = $payroll->account_number;
                    $pay1->description = $payroll->description;
                    $pay1->comments = $payroll->comments;
                    $pay1->paid_amount = $payroll_org->sum('gross_amount');
                    $date = explode('-', $date_payroll);
                    $pay1->date = $date_payroll;
                    $pay1->year = $date[0];
                    $pay1->month = $date[1];
                    $pay1->save();
                    // save payroll meta

                    $metas = PayrollItemMeta::where('payroll_id', $payroll->id)->get();
                    foreach ($metas as $key) {
                        $meta = new PayrollItemMeta;
                        $meta->amount = $key->amount;
                        $meta->payroll_id = $pay1->id;
                        $meta->payroll_template_meta_id = $key->payroll_template_meta_id;
                        $meta->position = $key->position;
                        $meta->save();
                    }

                    $pay2 = Payroll::find($payroll->id);
                    $pay2->recur_next_date = date_format(date_add(date_create($date_payroll),
                        date_interval_create_from_date_string($payroll->recur_frequency.' '.$payroll->recur_type.'s')), 'Y-m-d');
                    $pay2->save();

                    PayrollController::payment_store($payroll_org->sum('gross_amount'), $payroll->id, $date_payroll, $payroll->payment_type_id);

                } else {
                    if ($date_payroll <= $payroll->recur_end_date) {

                        if ($payroll->recur_next_date == $date_payroll) {
                            $pay1 = new Payroll;
                            $pay1->payroll_template_id = $payroll->payroll_template_id;
                            $pay1->user_id = $payroll->user_id;
                            $pay1->branch_id = Auth::user()->id;
                            $pay1->employee_name = $payroll->employee_name;
                            // $pay1->business_name = $payroll->business_name;
                            $pay1->payment_method = $payroll->payment_method;
                            $pay1->bank_name = $payroll->bank_name;
                            $pay1->account_number = $payroll->account_number;
                            $pay1->description = $payroll->description;
                            $pay1->comments = $payroll->comments;
                            $pay1->paid_amount = $payroll_org->sum('gross_amount');
                            $date = explode('-', $date);
                            $pay1->date = $date_payroll;
                            $pay1->year = $date[0];
                            $pay1->month = $date[1];
                            $pay1->save();
                            // save payroll meta
                            $metas = PayrollItemMeta::where('payroll_id',
                                $payroll->id)->get();
                            foreach ($metas as $key) {
                                $meta = new PayrollItemMeta;
                                $meta->amount = $key->amount;
                                $meta->payroll_id = $pay1->id;
                                $meta->payroll_template_meta_id = $key->payroll_template_meta_id;
                                $meta->position = $key->position;
                                $meta->save();
                            }
                            $pay2 = Payroll::find($payroll->id);
                            $pay2->recur_next_date = date_format(date_add(date_create($date_payroll),
                                date_interval_create_from_date_string($payroll->recur_frequency.' '.$payroll->recur_type.'s')),
                                'Y-m-d');
                            $pay2->save();
                            PayrollController::payment_store($payroll_org->sum('gross_amount'), $payroll->id, $date_payroll, $payroll->payment_type_id);
                        }
                    }
                }
            }
        }

        // check for recurring expenses
        $expenses_org = Expense::where('recurring', 1)->where('branch_id', auth::user()->branch_id)->first();

        $expense_types = ExpenseType::find($expenses_org->expense_type_id);

        $expense = new Expense;
        $expense->created_by_id = Auth::id();
        $expense->expense_type_id = $expenses_org->expense_type_id;
        $expense->currency_id = $expenses_org->currency_id;
        $expense->branch_id = $expenses_org->branch_id;
        $expense->expense_chart_of_account_id = $expense_types->expense_chart_of_account_id;
        $expense->asset_chart_of_account_id = $expense_types->asset_chart_of_account_id;
        $expense->amount = $payroll_org->sum('gross_amount');
        $expense->employee_id = Auth::id();
        $expense->date = $date_payroll;
        $expense->expense_num = get_expense_num(Auth::user()->branch_id);
        $date = explode('-', $date_payroll);
        $expense->year = $date[0];
        $expense->month = $date[1];
        $expense->reference = sprintf("%'.03d", Auth::user()->branch_id).'EXP'.date('Ym', strtotime($date_payroll)).sprintf("%'.04d", get_expense_num(Auth::user()->branch_id));
        $expense->description = 'ចំណាយប្រាក់ខែ';
        $expense->save();

        $exp2 = Expense::find($expenses_org->id);
        $exp2->recur_next_date = date_format(date_add(date_create($date_payroll),
            date_interval_create_from_date_string($expenses_org->recur_frequency.' '.$expenses_org->recur_type.'s')), 'Y-m-d');
        $exp2->save();

        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $expenses_org->payment_type_id;
        $payment_detail->transaction_type = 'expense';
        $payment_detail->save();

        // store journal entries
        if (! empty($expense_types->expense_chart_of_account_id)) {
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $expense->id;
            $journal_entry->branch_id = $expenses_org->branch_id;
            $journal_entry->currency_id = $expenses_org->currency_id;
            $journal_entry->chart_of_account_id = $expense_types->expense_chart_of_account_id;
            $journal_entry->transaction_type = 'expense';
            $journal_entry->date = $date_payroll;
            $date = explode('-', $date_payroll);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $payroll_org->sum('gross_amount');
            $journal_entry->reference = $expense->id;
            $journal_entry->notes = 'ចំណាយប្រាក់ខែ';
            $journal_entry->save();
        }
        if (! empty($expense_types->asset_chart_of_account_id)) {
            $journal_entry = new JournalEntry;
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $expense->id;
            $journal_entry->branch_id = $expenses_org->branch_id;
            $journal_entry->currency_id = $expenses_org->currency_id;
            $journal_entry->chart_of_account_id = $expense_types->asset_chart_of_account_id;
            $journal_entry->transaction_type = 'expense';
            $journal_entry->date = $date_payroll;
            $date = explode('-', $date_payroll);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $payroll_org->sum('gross_amount');
            $journal_entry->reference = $expense->id;
            $journal_entry->notes = 'ចំណាយប្រាក់ខែ';
            $journal_entry->save();
        }

        activity()->on($expense)
            ->withProperties(['id' => $expense->id])
            ->log('Create Expense');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('payroll');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $payroll = Payroll::with('payroll_items')->with('payroll_payments')->find($id);
        $allow = PayrollItemMeta::join('payroll_items', 'payroll_items.id', 'payroll_items_meta.payroll_item_id')
            ->where('payroll_items.type', 'allowance')
            ->where('payroll_items_meta.payroll_id', $id)
            ->select(
                'payroll_items.name',
                'payroll_items_meta.amount',
                'payroll_items.amount_type'
            )
            ->groupBy('payroll_items_meta.payroll_item_id')
            ->get();
        $deduction = PayrollItemMeta::join('payroll_items', 'payroll_items.id', 'payroll_items_meta.payroll_item_id')
            ->where('payroll_items.type', 'deduction')
            ->where('payroll_items_meta.payroll_id', $id)
            ->select(
                'payroll_items.name',
                'payroll_items_meta.amount',
                'payroll_items.amount_type'
            )
            ->groupBy('payroll_items_meta.payroll_item_id')
            ->get();
        $payments = PayrollPayment::where('payroll_id', $id)->sum('amount');
        $balance = $payroll->gross_amount - $payments;

        $users = DB::table('employee')
            ->selectRaw("
        concat(employee.first_name_kh,'',employee.last_name_kh) as full_name,
        employee.id")
            ->where('employee.id', $payroll->user_id)
            ->first();

        return theme_view('payroll::payroll.show', compact('payroll', 'balance', 'payments', 'allow', 'deduction', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {

        $users = DB::table('employee_contract')
            ->join('employee', 'employee.id', 'employee_contract.employee_id')
            ->join('currencies', 'employee_contract.currency_id', 'currencies.id')
            ->selectRaw("
        concat(employee.first_name_kh,'',employee.last_name_kh) as full_name,
        employee.id,employee_contract.currency_id,currencies.code")
            ->get();

        $payroll_templates = PayrollTemplate::with('payroll_items')->get();
        $payroll_items = PayrollItem::get();
        $branches = Branch::get();
        $currencies = Currency::all();
        $payroll = Payroll::with('payroll_items')->find($id);

        $deductions = PayrollItem::where('type', 'deduction')->groupBy('id')->get();
        $allowances = PayrollItem::where('type', 'allowance')->groupBy('id')->get();

        $selected_allowances = [];
        $selected_deductions = [];
        foreach ($payroll->payroll_items as $payroll_item) {
            if ($payroll_item->type == 'deduction') {
                $selected_deductions[] = $payroll_item;
            }
            if ($payroll_item->type == 'allowance') {
                $selected_allowances[] = $payroll_item;
            }
        }
        \JavaScript::put([

            'allowances' => $allowances,
            'deductions' => $deductions,
            'payroll_items' => $payroll_items->groupBy('id'),
            'original_payroll_items' => $payroll_items,
            'payroll_templates' => $payroll_templates->groupBy('id'),
            'selected_allowances' => $selected_allowances,
            'selected_deductions' => $selected_deductions,
            'branches' => $branches,
            'users' => $users,
            'currencies' => $currencies,

        ]);

        return theme_view('payroll::payroll.edit', compact('users', 'payroll_templates', 'payroll_items', 'allowances', 'deductions', 'payroll', 'branches', 'currencies'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {

        $payroll = Payroll::find($id);
        $payroll->payroll_template_id = $request->payroll_template_id;
        $user = User::find($request->user_id);
        $payroll->user_id = $request->user_id;
        $payroll->branch_id = $request->branch_id;
        $payroll->currency_id = $request->currency_id;
        $payroll->work_duration = $request->work_duration;

        $payroll->duration_unit = $request->duration_unit;
        $payroll->amount_per_duration = $request->amount_per_duration;
        $payroll->total_duration_amount = $request->total_duration_amount;
        $payroll->bank_name = $request->bank_name;
        $payroll->account_number = $request->account_number;
        $payroll->description = $request->description;
        $payroll->recurring = $request->recurring;
        if ($request->recurring == 1) {
            $payroll->recur_frequency = $request->recur_frequency;
            $payroll->recur_start_date = $request->recur_start_date;
            $payroll->recur_end_date = $request->recur_end_date;
            $payroll->recur_next_date = $request->recur_next_date;
            $payroll->recur_type = $request->recur_type;
        }
        $payroll->date = $request->date;
        $date = explode('-', $request->date);
        $payroll->month = $date[1];
        $payroll->year = $date[0];
        PayrollItemMeta::where('payroll_id', $id)->delete();
        $items_count = count($request->payroll_items['id']);
        $gross_amount = $payroll->total_duration_amount;
        $total_allowances = 0;
        $total_deductions = 0;
        for ($i = 0; $i < $items_count; $i++) {
            $payroll_item_meta = new PayrollItemMeta;

            $payroll_item_meta->payroll_id = $payroll->id;
            $payroll_item_meta->payroll_item_id = $request->payroll_items['id'][$i];
            $payroll_item_meta->amount = $request->payroll_items['amount'][$i];
            $payroll_item_meta->amount_type = $request->payroll_items['amount_type'][$i];
            $payroll_item_meta->type = $request->payroll_items['type'][$i];
            $payroll_item_meta->save();

            if ($payroll_item_meta->type == 'allowance') {
                if ($payroll_item_meta->amount_type == 'fixed') {
                    $total_allowances = $total_allowances + $payroll_item_meta->amount;
                    $gross_amount = $gross_amount + $payroll_item_meta->amount;
                }
                if ($payroll_item_meta->amount_type == 'percentage') {
                    $total_allowances = $total_allowances + ($gross_amount * $payroll_item_meta->amount) / 100;
                    $gross_amount = $gross_amount + ($gross_amount * $payroll_item_meta->amount) / 100;
                }
            }
            if ($payroll_item_meta->type == 'deduction') {
                if ($payroll_item_meta->amount_type == 'fixed') {
                    $total_deductions = $total_deductions + $payroll_item_meta->amount;
                    $gross_amount = $gross_amount - $payroll_item_meta->amount;
                }
                if ($payroll_item_meta->amount_type == 'percentage') {
                    $total_deductions = $total_deductions + ($gross_amount * $payroll_item_meta->amount) / 100;
                    $gross_amount = $gross_amount - ($gross_amount * $payroll_item_meta->amount) / 100;
                }
            }
        }
        $payroll->gross_amount = $gross_amount;
        $payroll->total_allowances = $total_allowances;
        $payroll->total_deductions = $total_deductions;
        $payroll->status = 'paid';
        $payroll->save();
        activity()->on($payroll)
            ->withProperties(['id' => $payroll->id])
            ->log('Update Payroll');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('payroll');

    }

    public function payment_store($amount, $id, $date, $payment_type_id)
    {

        $payroll = Payroll::find($id);
        $payroll->status = 'paid';
        $payroll->save();
        $payments = PayrollPayment::where('payroll_id', $id)->sum('amount');
        $balance = $payroll->gross_amount - $payments;

        // payment details
        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $payment_type_id;
        $payment_detail->transaction_type = 'payroll_transaction';
        // $payment_detail->cheque_number = $request->cheque_number;
        // $payment_detail->receipt = $request->receipt;
        // $payment_detail->account_number = $request->account_number;
        // $payment_detail->bank_name = $request->bank_name;
        // $payment_detail->routing_code = $request->routing_code;
        // $payment_detail->description = $request->description;
        $payment_detail->save();
        $payroll_payment = new PayrollPayment;
        $payroll_payment->created_by_id = Auth::id();
        $payroll_payment->payroll_id = $payroll->id;
        $payroll_payment->date = date('Y-m-d');

        $payroll_payment->branch_id = $payroll->branch_id;
        $payroll_payment->payment_detail_id = $payment_detail->id;
        $payroll_payment->submitted_on = $date;
        $payroll_payment->amount = $amount;
        $payroll_payment->save();

        // activity()->on($payroll_payment)
        //     ->withProperties(['id' => $payroll_payment->id])
        //     ->log('Create Payroll Payment');
        // //fire transaction updated event
        // \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        // return redirect('payroll/' . $payroll->id . '/show');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {

        $payroll = Payroll::find($id);
        $payroll->flag = 0;
        $payroll->delete_by = Auth::user()->id;
        $payroll->delete_date = date('Y-m-d');
        $payroll->save();

        PayrollItemMeta::where('payroll_id', $id)->delete();
        PayrollPayment::where('payroll_id', $id)->delete();
        activity()->on($payroll)
            ->withProperties(['id' => $payroll->id])
            ->log('Delete Payroll');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }

    public function pdf_payroll($id)
    {
        $payroll = Payroll::with('payroll_items')->with('payroll_payments')->find($id);
        $payments = PayrollPayment::where('payroll_id', $id)->sum('amount');
        $balance = $payroll->gross_amount - $payments;
        $pdf = PDF::loadView('payroll::payroll.pdf', compact('payments', 'payroll', 'balance'));

        return $pdf->download(trans_choice('payroll::general.payroll', 1).' #'.$payroll->id.'.pdf');
    }

    public function print_payroll($id)
    {

        $payroll = Payroll::with('payroll_items')->with('payroll_payments')->find($id);
        $payments = PayrollPayment::where('payroll_id', $id)->sum('amount');
        $balance = $payroll->gross_amount - $payments;

        return theme_view('payroll::payroll.print', compact('payments', 'payroll', 'balance'));
    }

    public function printpayroll(Request $request)
    {
        $start_date = $request->start_date;
        $payroll = [];
        if (! empty($start_date)) {
            $payroll = DB::select("
            SELECT 
            CONCAT(e.`first_name_en`,' ',e.`last_name_en`) AS fullNamen,
            CONCAT(e.`first_name_kh`,' ',e.`last_name_kh`) AS fullNamekh,
            sl.full_name_en AS gender,
            mr.full_name_en AS marital_status,
            e.`dob`,
            e.`wife_husband_name`,
            e.`son_value`,
            e.`daughter_value`,
            ps.name_kh AS position_name,
            c.contract_start_date,
            c.salary,
            p.`gross_amount`
            
            FROM employee e
            INNER JOIN `employee_contract` c ON c.employee_id = e.id
            INNER  JOIN `sys_lookup_code` sl ON sl.look_id = e.gender_id
            INNER  JOIN `sys_lookup_code` mr ON mr.look_id = e.marital_status_id
            INNER JOIN `position` ps ON ps.id = c.position_id 
            INNER JOIN `payroll` p ON p.`user_id` = e.id 
            WHERE p.`date` ='".$start_date."'
            GROUP BY e.id
            ");

        }
        // check if we should download
        if ($request->download) {
            if ($request->type == 'pdf') {

                return theme_view('payroll::payroll.review_salary', compact('start_date', 'payroll'));
            }

            $view = theme_view('payroll::payroll.review_excel_salary', compact('start_date', 'payroll'));

            if ($request->type == 'excel_2007') {
                return Excel::download(new LoanExport($view), trans_choice('loan::general.collection_sheet', 1).'('.$start_date.').xlsx');
            }
            if ($request->type == 'excel') {
                return Excel::download(new LoanExport($view), trans_choice('loan::general.collection_sheet', 1).'('.$start_date.').xls');
            }
            if ($request->type == 'csv') {
                return Excel::download(new LoanExport($view), trans_choice('loan::general.collection_sheet', 1).'('.$start_date.').csv');
            }
        }

        return theme_view('payroll::payroll.viewprint', compact('start_date', 'payroll'));

    }

    // Review Salary
    public function review_salary()
    {
        // $gender  = DB::table('sys_lookup_code')->select(['look_id as id','full_name_'.App::getLocale().' as full_name'])->where('look_code','Gender')->where('flag',1)->get();
        $payroll = DB::select("
       
        SELECT 
        CONCAT(e.`first_name_en`,' ',e.`last_name_en`) AS fullNamen,
        CONCAT(e.`first_name_kh`,' ',e.`last_name_kh`) AS fullNamekh,
         sl.full_name_en AS gender,
         mr.full_name_en AS marital_status,
         e.`dob`,
         e.`wife_husband_name`,
         e.`son_value`,
         e.`daughter_value`,
         ps.name_kh AS position_name,
         c.contract_start_date,
         c.salary
        FROM employee e
        INNER JOIN `employee_contract` c ON c.employee_id = e.id
        INNER  JOIN `sys_lookup_code` sl ON sl.look_id = e.gender_id
        INNER  JOIN `sys_lookup_code` mr ON mr.look_id = e.marital_status_id
        INNER JOIN `position` ps ON ps.id = c.position_id group by e.id"
        );

        return theme_view('payroll::payroll.review_salary', compact('payroll'));
    }

    public function review_excel_salary()
    {
        // $gender  = DB::table('sys_lookup_code')->select(['look_id as id','full_name_'.App::getLocale().' as full_name'])->where('look_code','Gender')->where('flag',1)->get();
        $payroll = DB::select("
        SELECT 
        CONCAT(e.`first_name_en`,' ',e.`last_name_en`) AS fullNamen,
        CONCAT(e.`first_name_kh`,' ',e.`last_name_kh`) AS fullNamekh,
         sl.full_name_en AS gender,
         mr.full_name_en AS marital_status,
         e.`dob`,
         e.`wife_husband_name`,
         e.`son_value`,
         e.`daughter_value`,
         ps.name_kh AS position_name,
         c.contract_start_date,
         c.salary
        FROM employee e
        INNER JOIN `employee_contract` c ON c.employee_id = e.id
        INNER  JOIN `sys_lookup_code` sl ON sl.look_id = e.gender_id
        INNER  JOIN `sys_lookup_code` mr ON mr.look_id = e.marital_status_id
        INNER JOIN `position` ps ON ps.id = c.position_id group by e.id"

        );
        $currentdate = date('yyyy-mm-dd');
        $view = theme_view('payroll::payroll.review_excel_salary',
            compact('payroll'));

        return Excel::download(new LoanExport($view), trans_choice('loan::general.payroll', 1).'('.$currentdate.').xls');

    }

    /**
     * Export
     */
    public function export(request $request)
    {
        return Excel::download(new CustomerExport, 'customer-'.Carbon::now().'.xlsx');
    }
}
