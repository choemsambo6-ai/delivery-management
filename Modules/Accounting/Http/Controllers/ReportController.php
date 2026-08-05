<?php

namespace Modules\Accounting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\DenoCashType;
use Modules\Accounting\Entities\ReportCaptions;
use Modules\Accounting\Entities\ReportCaptionsInts;
use Modules\Accounting\Exports\AccountingExport;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Loan\Exports\LoanExport;
use Modules\User\Entities\User;
use PDF;

class ReportController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('asia/phnom_penh');
        $this->middleware('auth');
        $this->middleware(['permission:accounting.reports.balance_sheet'])->only(['balance_sheet']);
        $this->middleware(['permission:accounting.reports.trial_balance'])->only(['trial_balance']);
        $this->middleware(['permission:accounting.reports.income_statement'])->only(['income_statement']);
        $this->middleware(['permission:accounting.reports.ledger'])->only(['ledger']);

    }

    public function index()
    {
        return theme_view('accounting::report.index');
    }

    public function trial_balance(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $data = [];
        $currencies = Currency::get();
        if (empty($request->currency_id)) {
            $currency_id = is_home_currency()->id;
        } else {
            $currency_id = $request->currency_id;
        }

        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')->get();
            if (count($branches) == 0) {
                $branches = Branch::where('active', 1)
                    ->orderBy('id', 'ASC')->get();
            }
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }

        if (! empty($start_date)) {
            $data = DB::table('chart_of_accounts')
                ->join('journal_entries', 'journal_entries.chart_of_account_id', 'chart_of_accounts.id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->where('journal_entries.reversed', 0)
                ->when($start_date && $end_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->where(function ($query) use ($currency_id) {
                    if ($currency_id !== 'All') {
                        $query->where('journal_entries.currency_id', $currency_id);
                    }
                })
                ->selectRaw('chart_of_accounts.name, chart_of_accounts.name_khr, chart_of_accounts.gl_code, chart_of_accounts.ccy_type, chart_of_accounts.account_type, branches.name AS branch, SUM(journal_entries.debit) AS debit, SUM(journal_entries.credit) AS credit, chart_of_accounts.id')
                ->groupBy('chart_of_accounts.gl_code')
                ->orderByDesc('chart_of_accounts.bank_and_cash_fitter')
                ->orderBy('chart_of_accounts.lavel1')
                ->get();
            // check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    $pdf = PDF::loadView(theme_view_file('accounting::report.trial_balance_pdf'), compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches'));

                    return $pdf->download(trans_choice('accounting::general.trial_balance', 1).'('.$start_date.' to '.$end_date.').pdf');
                }
                $view = theme_view('accounting::report.trial_balance_pdf',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new AccountingExport($view), trans_choice('accounting::general.trial_balance', 1).'('.$start_date.' to '.$end_date.').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new AccountingExport($view), trans_choice('accounting::general.trial_balance', 1).'('.$start_date.' to '.$end_date.').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new AccountingExport($view), trans_choice('accounting::general.trial_balance', 1).'('.$start_date.' to '.$end_date.').csv');
                }
            }
        }

        return theme_view('accounting::report.trial_balance',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function trial_balance_print(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')->get();
            if (count($branches) == 0) {
                $branches = Branch::where('active', 1)
                    ->orderBy('id', 'ASC')->get();
            }
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('chart_of_accounts')->join('journal_entries', 'journal_entries.chart_of_account_id', 'chart_of_accounts.id')->join('branches', 'journal_entries.branch_id', 'branches.id')->when($start_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
            })->when($branch_id, function ($query) use ($branch_id) {
                $query->where('journal_entries.branch_id', $branch_id);
            })->where('chart_of_accounts.active', 1)
                ->where('journal_entries.reversed', 0)
                ->where('journal_entries.currency_id', $currency_id)
                ->selectRaw('chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.ccy_type,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit')
                ->groupBy('chart_of_accounts.gl_code')
                ->orderBy('chart_of_accounts.bank_and_cash_fitter', 'DESC')
                ->orderBy('chart_of_accounts.lavel1', 'ASC')
                ->get();
            // check if we should download
        }
        if ($request->type == 'excel') {
            // dd($data);
            $view = theme_view('accounting::report.trial_balance_excel',
                compact('start_date',
                    'end_date', 'branch_id', 'data', 'branches'));

            return Excel::download(new AccountingExport($view), trans_choice('accounting::general.trial_balance_excel', 1).$end_date.').xls');
        }

        return theme_view('accounting::report.trial_balance_pdf',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches'));
    }
    // public function income_statement(Request $request)
    // {
    //     $start_date = $request->start_date;
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
    //     $data = [];
    //     $currencies = Currency::get();
    //     $currency_id = $request->currency_id;
    //     $report_captions = ReportCaptionsInts::orderBy('repkey','ASC')->get();
    //     $income=[];
    //     $expense=[];
    //     $assignBranchIds = DB::table('assign_branch')
    //     ->where('user_id', Auth::user()->id)
    //     ->pluck('branch_id')
    //     ->toArray();
    //      if(Auth::user()->is_allow_full==1){
    //         $branches = Branch::where('active',1)
    //         ->whereIn('id',$assignBranchIds)
    //         ->orderBy('id','ASC')->get();
    //         if(count($branches)==0){
    //             $branches = Branch::where('active',1)
    //             ->orderBy('id','ASC')->get();
    //         }
    //     }else{
    //         $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
    //     }
    //     if (!empty($start_date)) {
    //         $income = DB::table("chart_of_accounts")
    //         ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
    //         ->join("branches", "journal_entries.branch_id", "branches.id")

    //         ->when($branch_id, function ($query) use ($branch_id) {
    //             $query->where('journal_entries.branch_id', $branch_id)->where('journal_entries.reversed',0);
    //         })
    //         ->when($currency_id, function ($query) use ($currency_id) {
    //             if($currency_id!='All'){
    //             $query->where('journal_entries.currency_id', $currency_id);
    //             }
    //         })
    //         ->where('chart_of_accounts.active', 1)
    //         ->where('journal_entries.reversed',0)

    //         ->whereIn('chart_of_accounts.account_type', ['income'])
    //         ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,journal_entries.currency_id,chart_of_accounts.ccy_type,chart_of_accounts.gl_code,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")
    //         ->groupBy("chart_of_accounts.gl_code")
    //         ->orderBy('account_type')
    //         ->get();

    //         $expense = DB::table("chart_of_accounts")
    //         ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
    //         ->join("branches", "journal_entries.branch_id", "branches.id")

    //         ->when($branch_id, function ($query) use ($branch_id) {
    //             $query->where('journal_entries.branch_id', $branch_id)->where('journal_entries.reversed',0);
    //         })
    //         ->when($currency_id, function ($query) use ($currency_id) {
    //             if($currency_id!='All'){
    //             $query->where('journal_entries.currency_id', $currency_id);
    //             }
    //         })
    //         ->where('chart_of_accounts.active', 1)
    //         ->where('journal_entries.reversed',0)

    //         ->whereIn('chart_of_accounts.account_type', ['expense'])
    //         ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,journal_entries.currency_id,chart_of_accounts.ccy_type,chart_of_accounts.gl_code,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")
    //         ->groupBy("chart_of_accounts.gl_code")
    //         ->orderBy('account_type')
    //         ->get();

    //         //check if we should download
    //         // if ($request->download) {
    //         //     if ($request->type == 'pdf') {
    //         //         $pdf = PDF::loadView(theme_view_file('accounting::report.income_statement_pdf'), compact('start_date',
    //         //             'end_date', 'branch_id', 'data', 'branches'));
    //         //         return $pdf->download(trans_choice('accounting::general.income_statement', 1) . '(' . $start_date . ' to ' . $end_date . ').pdf');
    //         //     }
    //         //     $view = theme_view('accounting::report.income_statement_pdf',
    //         //         compact('start_date',
    //         //             'end_date', 'branch_id', 'data', 'branches'));
    //         //     if ($request->type == 'excel_2007') {
    //         //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income_statement', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
    //         //     }
    //         //     if ($request->type == 'excel') {
    //         //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income_statement', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
    //         //     }
    //         //     if ($request->type == 'csv') {
    //         //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income_statement', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
    //         //     }
    //         // }
    //     }
    //     return theme_view('accounting::report.income_statement',
    //         compact('start_date',
    //             'end_date', 'branch_id', 'data', 'branches','income','expense','currencies','currency_id','report_captions'));
    // }
    // public function income_statement_print(Request $request)
    // {
    //     $start_date = $request->start_date;
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     $currency_id = $request->currency_id;
    //     if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
    //     $report_captions = ReportCaptionsInts::orderBy('repkey','ASC')->get();
    //     $data = [];
    //     $assignBranchIds = DB::table('assign_branch')
    //     ->where('user_id', Auth::user()->id)
    //     ->pluck('branch_id')
    //     ->toArray();
    //      if(Auth::user()->is_allow_full==1){
    //         $branches = Branch::where('active',1)
    //         ->whereIn('id',$assignBranchIds)
    //         ->orderBy('id','ASC')->get();
    //     }else{
    //         $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
    //     }
    //     if (!empty($start_date)) {
    //         $income = DB::table("chart_of_accounts")
    //         ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
    //         ->join("branches", "journal_entries.branch_id", "branches.id")

    //         ->when($branch_id, function ($query) use ($branch_id) {
    //             $query->where('journal_entries.branch_id', $branch_id)->where('journal_entries.reversed',0);
    //         })
    //         ->when($currency_id, function ($query) use ($currency_id) {
    //             if($currency_id!='All'){
    //             $query->where('journal_entries.currency_id', $currency_id);
    //             }
    //         })
    //         ->where('chart_of_accounts.active', 1)
    //         ->where('journal_entries.reversed',0)

    //         ->whereIn('chart_of_accounts.account_type', ['income'])
    //         ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,journal_entries.currency_id,chart_of_accounts.ccy_type,chart_of_accounts.gl_code,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")
    //         ->groupBy("chart_of_accounts.gl_code")
    //         ->orderBy('account_type')
    //         ->get();

    //         $expense = DB::table("chart_of_accounts")
    //         ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
    //         ->join("branches", "journal_entries.branch_id", "branches.id")

    //         ->when($branch_id, function ($query) use ($branch_id) {
    //             $query->where('journal_entries.branch_id', $branch_id)->where('journal_entries.reversed',0);
    //         })
    //         ->when($currency_id, function ($query) use ($currency_id) {
    //             if($currency_id!='All'){
    //             $query->where('journal_entries.currency_id', $currency_id);
    //             }
    //         })
    //         ->where('chart_of_accounts.active', 1)
    //         ->where('journal_entries.reversed',0)

    //         ->whereIn('chart_of_accounts.account_type', ['expense'])
    //         ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,journal_entries.currency_id,chart_of_accounts.ccy_type,chart_of_accounts.gl_code,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")
    //         ->groupBy("chart_of_accounts.gl_code")
    //         ->orderBy('account_type')
    //         ->get();

    //     }
    //     return theme_view('accounting::report.income_statement_pdf',
    //         compact('start_date',
    //             'end_date', 'branch_id', 'data','income','expense', 'branches','report_captions','currency_id'));
    // }
    // income statement
    // public function income_statement(Request $request)
    // {
    //     $start_date = $request->start_date;
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
    //     $data = [];
    //     $currencies = Currency::where('flag',1)->get();
    //     $currency_id = $request->currency_id;
    //     $report_captions = ReportCaptionsInts::orderBy('repkey','ASC')->get();

    //     $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();

    //     if (!empty($start_date)) {
    //         $data = DB::table("chart_of_accounts")
    //         ->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
    //         ->join("branches", "journal_entries.branch_id", "branches.id")
    //         ->when($start_date, function ($query) use ($start_date, $end_date) {
    //             $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
    //         })->when($branch_id, function ($query) use ($branch_id) {
    //             $query->where('journal_entries.branch_id', $branch_id)->where('journal_entries.reversed',0);
    //         })
    //         ->when($currency_id, function ($query) use ($currency_id) {
    //             if($currency_id!='All'){
    //             $query->where('journal_entries.currency_id', $currency_id);
    //             }
    //         })
    //         ->where('chart_of_accounts.active', 1)
    //         ->where('journal_entries.reversed',0)
    //         ->where('chart_of_accounts.branch_id',$branch_id)
    //         ->whereIn('chart_of_accounts.account_type', ['income', 'expense'])
    //         ->selectRaw("chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,journal_entries.currency_id,chart_of_accounts.ccy_type,chart_of_accounts.gl_code,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")
    //         ->groupBy("chart_of_accounts.id")
    //         ->orderBy('account_type')
    //         ->get();

    //         //check if we should download
    //         // if ($request->download) {
    //         //     if ($request->type == 'pdf') {
    //         //         $pdf = PDF::loadView(theme_view_file('accounting::report.income_statement_pdf'), compact('start_date',
    //         //             'end_date', 'branch_id', 'data', 'branches'));
    //         //         return $pdf->download(trans_choice('accounting::general.income_statement', 1) . '(' . $start_date . ' to ' . $end_date . ').pdf');
    //         //     }
    //         //     $view = theme_view('accounting::report.income_statement_pdf',
    //         //         compact('start_date',
    //         //             'end_date', 'branch_id', 'data', 'branches'));
    //         //     if ($request->type == 'excel_2007') {
    //         //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income_statement', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
    //         //     }
    //         //     if ($request->type == 'excel') {
    //         //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income_statement', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
    //         //     }
    //         //     if ($request->type == 'csv') {
    //         //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income_statement', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
    //         //     }
    //         // }
    //     }
    //     return theme_view('accounting::report.income_statement',
    //         compact('start_date',
    //             'end_date', 'branch_id', 'data', 'branches','currencies','currency_id','report_captions'));
    // }
    // public function income_statement_print(Request $request)
    // {
    //     $start_date = $request->start_date;
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     $currency_id = $request->currency_id;
    //     if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
    //     $report_captions = ReportCaptionsInts::orderBy('repkey','ASC')->get();
    //     $data = [];
    //     $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
    //     if (!empty($start_date)) {
    //         $data = DB::table("chart_of_accounts")->join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")->join("branches", "journal_entries.branch_id", "branches.id")->when($start_date, function ($query) use ($start_date, $end_date) {
    //             $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
    //         })->when($branch_id, function ($query) use ($branch_id) {
    //             $query->where('journal_entries.branch_id', $branch_id)->where('journal_entries.reversed',0);
    //         })->where('chart_of_accounts.active', 1)
    //         ->where('journal_entries.currency_id',$currency_id)
    //         ->where('journal_entries.reversed',0)
    //         ->where('chart_of_accounts.branch_id',$branch_id)
    //         ->whereIn('chart_of_accounts.account_type', ['income', 'expense'])->selectRaw("chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.ccy_type,chart_of_accounts.gl_code,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")->groupBy("chart_of_accounts.id")->orderBy('account_type')->get();

    //     }
    //     return theme_view('accounting::report.income_statement_pdf',
    //         compact('start_date',
    //             'end_date', 'branch_id', 'data', 'branches','report_captions','currency_id'));
    // }
    // balance sheet
    public function balance_sheet(Request $request)
    {
        $start_date = '2000-01-01';
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $currencies = Currency::get();
        $currency_id = $request->currency_id;

        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')->get();
            if (count($branches) == 0) {
                $branches = Branch::where('active', 1)
                    ->orderBy('id', 'ASC')->get();
            }
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }

        $report_captions = ReportCaptions::where('flag', 1)->orderBy('id', 'asc')->get();
        if (! empty($end_date)) {
            $data = DB::table('chart_of_accounts')
                ->leftJoin('journal_entries', function ($join) use ($end_date) {
                    $join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
                        ->when($end_date, function ($query) use ($end_date) {
                            $query->where('journal_entries.date', '<=', $end_date);
                        });
                })->leftJoin('branches', function ($join) use ($branch_id) {
                    $join->on('journal_entries.branch_id', '=', 'branches.id')
                        ->when($branch_id, function ($query) use ($branch_id) {
                            $query->where('journal_entries.branch_id', $branch_id);
                        });
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('journal_entries.currency_id', $currency_id);
                })
                ->where('chart_of_accounts.active', 1)
                ->where('journal_entries.reversed', 0)
                ->where('chart_of_accounts.branch_id', $branch_id)
                ->whereIn('chart_of_accounts.account_type', ['asset', 'equity', 'liability'])
                ->selectRaw('chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.account_type,chart_of_accounts.ccy_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit')->groupBy('chart_of_accounts.id')->orderBy('account_type')->get();

            // check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('accounting::report.balance_sheet_pdf',
                        compact('end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id', 'report_captions'));
                }

            }
        }

        return theme_view('accounting::report.balance_sheet',
            compact('end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id', 'start_date', 'report_captions'));
    }

    public function balance_sheet_print(Request $request)
    {
        $start_date = '2000-01-01';
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')->get();
            if (count($branches) == 0) {
                $branches = Branch::where('active', 1)
                    ->orderBy('id', 'ASC')->get();
            }
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }
        $report_captions = ReportCaptions::where('flag', 1)->orderBy('id', 'asc')->get();
        if (! empty($end_date)) {
            $data = DB::table('chart_of_accounts')
                ->leftJoin('journal_entries', function ($join) use ($end_date) {
                    $join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
                        ->when($end_date, function ($query) use ($end_date) {
                            $query->where('journal_entries.date', '<=', $end_date);
                        });
                })->leftJoin('branches', function ($join) use ($branch_id) {
                    $join->on('journal_entries.branch_id', '=', 'branches.id')
                        ->when($branch_id, function ($query) use ($branch_id) {
                            $query->where('journal_entries.branch_id', $branch_id);
                        });
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('journal_entries.currency_id', $currency_id);
                })
                ->where('chart_of_accounts.active', 1)
                ->where('journal_entries.reversed', 0)
                ->where('chart_of_accounts.branch_id', $branch_id)
                ->whereIn('chart_of_accounts.account_type', ['asset', 'equity', 'liability'])
                ->selectRaw('chart_of_accounts.id,chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.account_type,chart_of_accounts.ccy_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit')->groupBy('chart_of_accounts.id')->orderBy('account_type')->get();

        }

        if ($request->type == 'excel') {
            // dd($data);
            $view = theme_view('accounting::report.balance_sheet_excel',
                compact('end_date', 'branch_id', 'data', 'report_captions', 'currency_id'));

            return Excel::download(new AccountingExport($view), trans_choice('accounting::general.balance_sheet', 1).$end_date.').xls');
        }

        return theme_view('accounting::report.balance_sheet_pdf',
            compact('end_date', 'branch_id', 'data', 'report_captions', 'currency_id'));
    }

    public function ledger(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        if (empty($currency_id)) {
            $currency_id = 1;
        }
        $data = DB::table('chart_of_accounts')
            ->leftJoin('journal_entries', function ($join) use ($end_date) {
                $join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
                    ->when($end_date, function ($query) use ($end_date) {
                        $query->where('journal_entries.date', '<=', $end_date);
                    });
            })
            ->leftJoin('branches', function ($join) use ($branch_id) {
                $join->on('journal_entries.branch_id', '=', 'branches.id')
                    ->when($branch_id, function ($query) use ($branch_id) {
                        $query->where('journal_entries.branch_id', $branch_id)->where('journal_entries.reversed', 0);
                    });
            })
            ->when($currency_id, function ($query) use ($currency_id) {
                $query->where('journal_entries.currency_id', $currency_id);
            })
            ->where('chart_of_accounts.active', 1)
            ->where('journal_entries.reversed', 0)
            ->where('chart_of_accounts.branch_id', $branch_id)
            ->selectRaw('chart_of_accounts.name,chart_of_accounts.gl_code,chart_of_accounts.ccy_type,chart_of_accounts.name_khr,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit')
            ->groupBy('chart_of_accounts.id')
            ->orderBy('account_type')
            ->get();
        // check if we should download
        if ($request->download) {
            if ($request->type == 'pdf') {
                $pdf = PDF::loadView(theme_view_file('accounting::report.ledger_pdf'), compact('start_date', 'end_date', 'branch_id', 'data', 'branches'));

                return $pdf->download(trans_choice('accounting::general.ledger', 1).'.pdf');
            }
            $view = theme_view('accounting::report.ledger_pdf',
                compact('start_date', 'end_date', 'branch_id', 'data', 'branches'));
            if ($request->type == 'excel_2007') {
                return Excel::download(new AccountingExport($view), trans_choice('accounting::general.ledger', 1).'.xlsx');
            }
            if ($request->type == 'excel') {
                return Excel::download(new AccountingExport($view), trans_choice('accounting::general.ledger', 1).'.xls');
            }
            if ($request->type == 'csv') {
                return Excel::download(new AccountingExport($view), trans_choice('accounting::general.ledger', 1).'.csv');
            }
        }

        return theme_view('accounting::report.ledger',
            compact('start_date', 'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function ledger_print(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $currency_id = $request->currency_id;

        $data = DB::table('chart_of_accounts')
            ->leftJoin('journal_entries', function ($join) use ($end_date) {
                $join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
                    ->when($end_date, function ($query) use ($end_date) {
                        $query->where('journal_entries.date', '<=', $end_date);
                    });
            })
            ->leftJoin('branches', function ($join) use ($branch_id) {
                $join->on('journal_entries.branch_id', '=', 'branches.id')
                    ->when($branch_id, function ($query) use ($branch_id) {
                        $query->where('journal_entries.branch_id', $branch_id)->where('journal_entries.reversed', 0);
                    });
            })
            ->where('chart_of_accounts.active', 1)
            ->where('journal_entries.currency_id', $currency_id)
            ->where('journal_entries.reversed', 0)
            ->where('chart_of_accounts.branch_id', $branch_id)
            ->selectRaw('chart_of_accounts.name,chart_of_accounts.gl_code,chart_of_accounts.ccy_type,chart_of_accounts.name_khr,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit')
            ->groupBy('chart_of_accounts.id')
            ->orderBy('account_type')
            ->get();

        return theme_view('accounting::report.ledger_pdf',
            compact('start_date', 'end_date', 'branch_id', 'data'));
    }

    // cash_flow
    // public function cash_flow(Request $request){
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
    //     $data = [];
    //     $currencies = Currency::get();
    //     if(empty($request->currency_id)){
    //         $currency_id = is_home_currency()->id;
    //     }else{
    //         $currency_id = $request->currency_id;
    //     }

    //     if(Auth::user()->is_allow_full==1){
    //         $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->orderBy('id','ASC')->get();
    //     }else{
    //         $branches = Branch::where('id',auth::user()->branch_id)->get();
    //     }
    //     return theme_view('accounting::report.cash_flow',compact('end_date', 'branch_id', 'data', 'branches','currencies','currency_id'));
    // }
    // public function cash_flow_print(Request $request){
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
    //     $data = [];
    //     $currencies = Currency::get();
    //     $currency_id = $request->currency_id;
    //     $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
    //     if ($request->type == 'excel') {
    //         // dd($data);
    //         $view = theme_view('accounting::report.cash_flow_excel',
    //         compact('end_date', 'branch_id', 'data', 'branches','currencies','currency_id'));
    //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.cash_flow', 1). $end_date . ').xls');
    //     }
    //     return theme_view('accounting::report.cash_flow_pdf',compact('end_date', 'branch_id', 'data', 'branches','currencies','currency_id'));
    // }
    public function cash_flow(Request $request)
    {
        $end_date = $request->end_date;
        $start_date = $request->start_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $currencies = Currency::all();
        if (empty($request->currency_id)) {
            $currency_id = is_home_currency()->id;
        } else {
            $currency_id = $request->currency_id;
        }

        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')->get();
            if (count($branches) == 0) {
                $branches = Branch::where('active', 1)
                    ->orderBy('id', 'ASC')->get();
            }
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }

        return theme_view('accounting::report.cash_flow', compact('start_date', 'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function cash_flow_print(Request $request)
    {
        $end_date = $request->end_date;
        $start_date = $request->start_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $currencies = Currency::all();
        $currency_id = $request->currency_id;
        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')->get();
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }

        if ($request->type == 'excel') {
            // dd($data);
            $view = theme_view('accounting::report.cash_flow_excel',
                compact('end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));

            return Excel::download(new AccountingExport($view), trans_choice('accounting::general.cash_flow', 1).$end_date.').xls');
        }

        return theme_view('accounting::report.cash_flow_pdf', compact('start_date', 'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function teller_balance()
    {

        return theme_view('accounting::report.teller_balance');
    }

    public function expanse(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->orderBy('id', 'ASC')->get();
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }
        $currencies = Currency::get();
        $currency_id = $request->currency_id;

        if (! empty($start_date)) {
            $data = DB::table('expenses')
                ->join('expense_types', 'expense_types.id', 'expenses.expense_type_id')
                ->join('branches', 'expenses.branch_id', 'branches.id')
                ->join('users', 'expenses.employee_id', 'users.id')
                ->where('expenses.is_active', '1')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('expenses.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('expenses.branch_id', $branch_id);
                })
                ->selectRaw("expenses.amount,expenses.date,expenses.currency_id,CONCAT(users.first_name,'-',users.last_name) as staff_name,expense_types.name as type_name")
                ->groupBY('expenses.id')->get();
            // check if we should download

            if ($request->download) {
                $view = theme_view('accounting::report.expanse_excel',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
                if ($request->type == 'pdf') {
                    return theme_view('accounting::report.expanse_pdf', compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
                } else {

                    if ($request->type == 'excel_2007') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.expanse', 1).'('.$start_date.' to '.$end_date.').xlsx');
                    }
                    if ($request->type == 'excel') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.expanse', 1).'('.$start_date.' to '.$end_date.').xls');
                    }
                    if ($request->type == 'csv') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.expanse', 1).'('.$start_date.' to '.$end_date.').csv');
                    }
                }

            }

        }

        return theme_view('accounting::report.expanse',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));

    }

    public function expanse_print(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('journal_entries')
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->where('chart_of_accounts.account_type', 'expense')
                ->where('journal_entries.reversed', '0')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('journal_entries.currency_id', $currency_id);
                })
                ->selectRaw('journal_entries.debit as amount,journal_entries.credit,journal_entries.notes,journal_entries.chart_of_account_id,journal_entries.reference,chart_of_accounts.name_khr as name,chart_of_accounts.gl_code,journal_entries.date')
                ->get();
            // check if we should download

        }

        return theme_view('accounting::report.expanse_pdf',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currency_id', 'currencies'));
    }

    public function accrued_seniority(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        $currencies = Currency::where('flag', 1)->get();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('journal_entries')
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->join('users', 'users.id', 'journal_entries.created_by_id')
                ->where('chart_of_accounts.account_type', 'expense')
                ->where('journal_entries.reversed', '0')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('journal_entries.currency_id', $currency_id);
                })
                ->selectRaw("(CASE WHEN (`users`.`gender` = 'female') THEN 'ស្រី' ELSE 'ប្រុស' END) AS `Gender`,users.staff_code,users.first_name,users.last_name,journal_entries.created_by_id as createdBy,journal_entries.debit as amount,chart_of_accounts.name as name,chart_of_accounts.gl_code,journal_entries.date")
                ->get();
            // check if we should download
        }

        return theme_view('accounting::report.accrued_seniority',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function accrued_seniority_print(Request $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        $currencies = Currency::where('flag', 1)->get();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('journal_entries')
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->join('users', 'users.id', 'journal_entries.created_by_id')
                ->where('chart_of_accounts.account_type', 'expense')
                ->where('journal_entries.reversed', '0')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('journal_entries.currency_id', $currency_id);
                })
                ->selectRaw("(CASE WHEN (`users`.`gender` = 'female') THEN 'ស្រី' ELSE 'ប្រុស' END) AS `Gender`,users.staff_code,users.first_name,users.last_name,journal_entries.created_by_id as createdBy,journal_entries.debit as amount,chart_of_accounts.name as name,chart_of_accounts.gl_code,journal_entries.date")
                ->get();
            // check if we should download
        }

        return theme_view('accounting::report.accrued_seniority_print',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function accrued_ceremony(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        $currencies = Currency::where('flag', 1)->get();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('journal_entries')
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->join('users', 'users.id', 'journal_entries.created_by_id')
                ->where('chart_of_accounts.account_type', 'expense')
                ->where('journal_entries.reversed', '0')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('journal_entries.currency_id', $currency_id);
                })
                ->selectRaw("(CASE WHEN (`users`.`gender` = 'female') THEN 'ស្រី' ELSE 'ប្រុស' END) AS `Gender`,users.staff_code,users.first_name,users.last_name,journal_entries.created_by_id as createdBy,journal_entries.debit as amount,chart_of_accounts.name as name,chart_of_accounts.gl_code,journal_entries.date")
                ->get();
            // check if we should download
        }

        return theme_view('accounting::report.accrued_ceremony',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function accrued_ceremony_print(Request $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        $currencies = Currency::where('flag', 1)->get();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('journal_entries')
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->join('users', 'users.id', 'journal_entries.created_by_id')
                ->where('chart_of_accounts.account_type', 'expense')
                ->where('journal_entries.reversed', '0')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('journal_entries.currency_id', $currency_id);
                })
                ->selectRaw("(CASE WHEN (`users`.`gender` = 'female') THEN 'ស្រី' ELSE 'ប្រុស' END) AS `Gender`,users.staff_code,users.first_name,users.last_name,journal_entries.created_by_id as createdBy,journal_entries.debit as amount,chart_of_accounts.name as name,chart_of_accounts.gl_code,journal_entries.date")
                ->get();
            // check if we should download
        }

        return theme_view('accounting::report.accrued_ceremony_print',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function income_print(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('journal_entries')
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->where('chart_of_accounts.account_type', 'income')
                ->where('journal_entries.reversed', '0')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.created_at', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('journal_entries.currency_id', $currency_id);
                })
                ->selectRaw('journal_entries.credit as amount,journal_entries.debit,chart_of_accounts.name_khr as name,chart_of_accounts.gl_code,journal_entries.date')
                ->get();
            // check if we should download

        }

        return theme_view('accounting::report.income_pdf',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function income(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];

        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->orderBy('id', 'ASC')->get();
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $income = DB::table('income')->join('income_types', 'income_types.id', 'income.income_type_id')
                ->join('branches', 'income.branch_id', 'branches.id')
                ->join('users', 'income.collect_by_id', 'users.id')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('income.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('income.branch_id', $branch_id);
                })
                ->selectRaw("income.amount,income.date,income.currency_id,CONCAT(users.first_name,'-',users.last_name) as staff_name,income_types.name as type_name")
                ->groupBy('income.id');

            $incomeFee = DB::table('payment_details')
                ->join('branches', 'payment_details.branch_id', 'branches.id')
                ->join('users', 'payment_details.created_by_id', 'users.id')
                ->join('clients', 'payment_details.client_id', 'clients.id')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('payment_details.created_date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('payment_details.branch_id', $branch_id);
                })
                ->selectRaw("payment_details.service_fee as amount,payment_details.created_date as date,1 as currency_id,CONCAT(users.first_name,' ',users.last_name) as staff_name,CONCAT('សេវាដឹកពីទូទាត់ជាមួយ','-',clients.first_name) as type_name")
                ->groupBy('payment_details.id');
            $data = $income->union($incomeFee)->get();

            // check if we should download
            if ($request->download) {
                $view = theme_view('accounting::report.income_excel',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
                if ($request->type == 'pdf') {
                    return theme_view('accounting::report.income_pdf',
                        compact('start_date',
                            'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
                } else {
                    if ($request->type == 'excel_2007') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income', 1).'('.$start_date.' to '.$end_date.').xlsx');
                    }
                    if ($request->type == 'excel') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income', 1).'('.$start_date.' to '.$end_date.').xls');
                    }
                    if ($request->type == 'csv') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income', 1).'('.$start_date.' to '.$end_date.').csv');
                    }

                }

            }

        }

        return theme_view('accounting::report.income',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));

    }

    public function account_statement(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $chart_of_account_id = $request->chart_of_account_id;
        if ($branch_id == 'All') {
            $branch_id = '';
        } elseif ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }

        $data = [];
        $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        $chartOfAccount = ChartOfAccount::selectRaw("concat(gl_code,'-',name) as gl_code,id")->where('chart_of_accounts.branch_id', Auth::user()->branch_id)->where('allow_manual', 1)->get();

        if (! empty($start_date)) {
            $data = DB::table('journal_entries')
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'journal_entries.chart_of_account_id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->where('journal_entries.reversed', '0')
                ->where('journal_entries.chart_of_account_id', $chart_of_account_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })
                ->selectRaw('journal_entries.credit as credit,journal_entries.notes,journal_entries.reference,journal_entries.chart_of_account_id,journal_entries.date,journal_entries.debit,chart_of_accounts.name as name,chart_of_accounts.gl_code')
                ->orderBy('journal_entries.date')
                ->get();

            // check if we should download
            if ($request->type == 'pdf') {
                return theme_view('accounting::report.account_statement_pdf', compact('start_date',
                    'end_date', 'branch_id', 'chartOfAccount', 'data', 'branches', 'chart_of_account_id'));
            }
        }
        JavaScript::put([
            'chartOfAccount' => $chartOfAccount,
        ]);

        return theme_view('accounting::report.account_statement',
            compact('start_date',
                'end_date', 'branch_id', 'chartOfAccount', 'data', 'branches', 'chart_of_account_id'));
    }

    public function income_statement(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data_expense = [];
        $data_income = [];

        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->orderBy('id', 'ASC')->get();
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            // Expense
            $data_expense = DB::table('expenses')
                ->join('expense_types', 'expense_types.id', 'expenses.expense_type_id')
                ->join('branches', 'expenses.branch_id', 'branches.id')
                ->join('users', 'expenses.employee_id', 'users.id')
                ->where('expenses.is_active', '1')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('expenses.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('expenses.branch_id', $branch_id);
                })
                ->selectRaw("expenses.amount,expenses.date,expenses.currency_id,CONCAT(users.first_name,'-',users.last_name) as staff_name,expense_types.name as type_name")
                ->groupBY('expenses.id')->get();
            // Income
            $income = DB::table('income')->join('income_types', 'income_types.id', 'income.income_type_id')
                ->join('branches', 'income.branch_id', 'branches.id')
                ->join('users', 'income.collect_by_id', 'users.id')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('income.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('income.branch_id', $branch_id);
                })
                ->selectRaw("income.amount,income.date,income.currency_id,CONCAT(users.first_name,'-',users.last_name) as staff_name,income_types.name as type_name")
                ->groupBy('income.id');

            $incomeFee = DB::table('payment_details')
                ->join('branches', 'payment_details.branch_id', 'branches.id')
                ->join('users', 'payment_details.created_by_id', 'users.id')
                ->join('clients', 'payment_details.client_id', 'clients.id')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('payment_details.created_date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('payment_details.branch_id', $branch_id);
                })
                ->selectRaw("payment_details.service_fee as amount,payment_details.created_date as date,1 as currency_id,CONCAT(users.first_name,' ',users.last_name) as staff_name,CONCAT('សេវាដឹកពីទូទាត់ជាមួយ','-',clients.first_name) as type_name")
                ->groupBy('payment_details.id');
            $data_income = $income->union($incomeFee)->get();

            // check if we should download
            if ($request->download) {
                $view = theme_view('accounting::report.income_excel',
                    compact('start_date',
                        'end_date', 'branch_id', 'data_income', 'data_expense', 'branches', 'currencies', 'currency_id'));
                if ($request->type == 'pdf') {
                    return theme_view('accounting::report.income_statement_pdf',
                        compact('start_date',
                            'end_date', 'branch_id', 'data_income', 'data_expense', 'branches', 'currencies', 'currency_id'));
                } else {
                    if ($request->type == 'excel_2007') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income', 1).'('.$start_date.' to '.$end_date.').xlsx');
                    }
                    if ($request->type == 'excel') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income', 1).'('.$start_date.' to '.$end_date.').xls');
                    }
                    if ($request->type == 'csv') {
                        return Excel::download(new AccountingExport($view), trans_choice('accounting::general.income', 1).'('.$start_date.' to '.$end_date.').csv');
                    }

                }

            }

        }

        return theme_view('accounting::report.income_statement',
            compact('start_date',
                'end_date', 'branch_id', 'data_income', 'data_expense', 'branches', 'currencies', 'currency_id'));

    }

    // public function account_statement_print(Request $request){
    //     $start_date = $request->start_date;
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     $chart_of_account_id = $request->chart_of_account_id;
    //     if($branch_id=="" || $branch_id=="All"){ $branch_id="";}
    //     $data = [];
    //     if(Auth::user()->is_allow_full==1){
    //         $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->orderBy('id','ASC')->get();
    //     }else{
    //         $branches = Branch::where('id',auth::user()->branch_id)->where('active',1)->get();
    //     }
    //     $chartOfAccount = ChartOfAccount::selectRaw("concat(gl_code,'-',name) as gl_code,id")->where('chart_of_accounts.branch_id',Auth::user()->branch_id)->where('allow_manual',1)->get();
    //     if (!empty($start_date)) {
    //         $data = DB::table("journal_entries")
    //             ->join('chart_of_accounts',"chart_of_accounts.id","journal_entries.chart_of_account_id")
    //             ->join("branches", "journal_entries.branch_id", "branches.id")
    //             ->where('journal_entries.reversed','0')
    //             ->where('journal_entries.chart_of_account_id',$chart_of_account_id)
    //             ->when($start_date, function ($query) use ($start_date, $end_date) {
    //                 $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
    //             })->when($branch_id, function ($query) use ($branch_id) {
    //                 $query->where('journal_entries.branch_id', $branch_id);
    //             })
    //             ->selectRaw("sum(journal_entries.credit) as credit,journal_entries.notes,journal_entries.reference,journal_entries.chart_of_account_id,journal_entries.date,journal_entries.debit,chart_of_accounts.name as name,chart_of_accounts.gl_code")
    //             ->orderBy('journal_entries.date')
    //             ->get();
    //         //check if we should download

    //     }
    //     JavaScript::put([
    //         'chartOfAccount' => $chartOfAccount,
    //     ]);
    //     return theme_view('accounting::report.account_statement_pdf',
    //         compact('start_date',
    //             'end_date', 'branch_id','chartOfAccount', 'data', 'branches'));
    // }
    // deno cash
    public function deno_cash(Request $request)
    {

        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->loan_officer_id;
        if (is_array(json_decode($loan_officer_id)) == true) {
            $loan_officer_id_array = json_decode($loan_officer_id);
        } else {
            if ($loan_officer_id == '') {
                $loan_officer_id_array = $loan_officer_id;
            } else {
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }

        }
        $denokh = DenoCashType::where('ccy', '2')->get();
        $denousd = DenoCashType::where('ccy', '1')->get();
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $users = User::where('branch_id', $branch_id)
            ->selectRaw("concat(first_name,' ',last_name) as name,id")
            ->distinct()->get();

        $ARRAY = [];
        $d1 = [
            'name' => 'All',
            'id' => '',
        ];
        array_push($ARRAY, $d1);
        foreach ($users as $row) {
            $d = [

                'name' => $row->name,
                'id' => $row->id,

            ];
            array_push($ARRAY, $d);
        }
        $data = [];
        $branches = Branch::where('active', 1)->orderBy('id', 'ASC')->get();
        $currencies = Currency::all();

        if (! empty($end_date)) {

            if ($request->download) {
                if ($request->type == 'pdf') {

                    return theme_view('accounting::report.cash_deno_print',
                        compact('end_date', 'branch_id', 'data', 'loan_officer_id_array', 'loan_officer_id', 'denokh', 'denousd', 'users', 'branches'));

                }

                $view = theme_view('accounting::report.cash_deno_excel',
                    compact('end_date', 'branch_id', 'data', 'loan_officer_id_array', 'loan_officer_id', 'denokh', 'denousd', 'users', 'branches'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').csv');
                }
            }

        }

        return theme_view('accounting::report.cash_deno',
            compact('end_date', 'branch_id', 'data', 'loan_officer_id_array', 'loan_officer_id', 'denokh', 'denousd', 'users', 'branches'));

    }

    // cash vault
    public function cash_vault_report(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $currencies = Currency::all();
        if (empty($request->currency_id)) {
            $currency_id = is_home_currency()->id;
        } else {
            $currency_id = $request->currency_id;
        }

        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')->get();
            if (count($branches) == 0) {
                $branches = Branch::where('active', 1)
                    ->orderBy('id', 'ASC')->get();
            }
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }
        if (! empty($start_date)) {
            $data = DB::table('chart_of_accounts')
                ->join('journal_entries', 'journal_entries.chart_of_account_id', 'chart_of_accounts.id')
                ->join('branches', 'journal_entries.branch_id', 'branches.id')
                ->join('cash_vault_configuration', 'cash_vault_configuration.vault_chart_of_account_id', 'chart_of_accounts.id')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('journal_entries.date', [$start_date, $end_date]);
                })->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('journal_entries.branch_id', $branch_id);
                })->when($currency_id, function ($query) use ($currency_id) {
                    if ($currency_id != 'All') {
                        $query->where('journal_entries.currency_id', $currency_id);
                    }
                })
                ->where('journal_entries.reversed', 0)
                ->selectRaw('chart_of_accounts.name,chart_of_accounts.name_khr,chart_of_accounts.gl_code,chart_of_accounts.ccy_type,chart_of_accounts.account_type,branches.name branch,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit,chart_of_accounts.id')
                ->groupBy('chart_of_accounts.gl_code')
                ->orderBy('chart_of_accounts.bank_and_cash_fitter', 'DESC')
                ->orderBy('chart_of_accounts.lavel1', 'ASC')
                ->get();
            // check if we should download
            if ($request->download) {

                if ($request->type == 'pdf') {

                    return theme_view('accounting::report.cash_vault_pdf',
                        compact('start_date', 'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));

                }

                $view = theme_view('accounting::report.cash_deno_excel',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').csv');
                }

            }
        }

        return theme_view('accounting::report.cash_vault',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    // cash Advance
    public function cash_advance_report(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        $data = [];
        $currencies = Currency::all();
        if (empty($request->currency_id)) {
            $currency_id = is_home_currency()->id;
        } else {
            $currency_id = $request->currency_id;
        }

        $branches = Branch::where('active', 1)->orderBy('id', 'ASC')->get();
        if (! empty($start_date)) {
            $data = DB::table('cash_advance_transactions')
                ->join('users', 'users.id', 'cash_advance_transactions.employee_id')
                ->join('branches', 'branches.id', 'cash_advance_transactions.branch_id')
                ->when($start_date, function ($query) use ($end_date) {
                    $query->where('cash_advance_transactions.date', $end_date);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('cash_advance_transactions.branch_id', $branch_id);
                })
                ->selectRaw("cash_advance_transactions.id,users.first_name,users.last_name,cash_advance_transactions.employee_id,branches.name branch,case when cash_advance_transactions.advance_type='advance' then SUM(amount) end as debit ,case when cash_advance_transactions.advance_type='clear' then sum(amount) end as credit")
                ->groupBy('users.id', 'cash_advance_transactions.advance_type')
                ->get();

            // check if we should download
            if ($request->download) {

                if ($request->type == 'pdf') {

                    return theme_view('accounting::report.cash_advance_pdf',
                        compact('start_date', 'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));

                }

                $view = theme_view('accounting::report.cash_deno_excel',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('accounting::general.cash_deno', 1).'('.$end_date.').csv');
                }

            }
        }

        return theme_view('accounting::report.cash_advance',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }
}
