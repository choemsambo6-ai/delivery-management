<?php

namespace Modules\Asset\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Asset\Entities\Asset;
use Modules\Asset\Entities\AssetDepreciation;
use Modules\Asset\Entities\AssetType;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\CustomField\Entities\CustomField;
use Yajra\DataTables\Facades\DataTables;

class AssetController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:asset.assets.index'])->only(['index', 'show']);
        $this->middleware(['permission:asset.assets.create'])->only(['create', 'store']);
        $this->middleware(['permission:asset.assets.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:asset.assets.destroy'])->only(['destroy']);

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
        if (! empty($request->branch_id)) {
            $branch_id = $request->branch_id;
        } else {
            $branch_id = Auth::user()->branch_id;
        }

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
        $data = Asset::leftJoin('branches', 'branches.id', 'assets.branch_id')
            ->leftJoin('asset_types', 'asset_types.id', 'assets.asset_type_id')
            ->leftJoin('users', 'users.id', 'assets.created_by_id')
            ->when($branch_id, function (Builder $query) use ($branch_id) {
                $query->where('assets.branch_id', $branch_id);
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('assets.id', 'like', "%$search%");
                $query->orWhere('branches.name', 'like', "%$search%");
                $query->orWhere('asset_types.name', 'like', "%$search%");
            })
            ->selectRaw("assets.*,branches.name branch,asset_types.name asset_type,concat(users.first_name,' ',users.last_name) created_by")
            ->paginate($perPage)
            ->appends($request->input());
        JavaScript::put([
            'branches' => $branches,
        ]);

        return theme_view('asset::asset.index', compact('data', 'branches', 'branch_id'));
    }

    public function print(Request $request)
    {
        if ($request->id == 'all') {
            $data = Asset::where('branch_id', Auth::user()->branch_id)->get();
        } else {
            $data = Asset::where('id', $request->id)->where('branch_id', Auth::user()->branch_id)->get();
        }

        return theme_view('asset::asset.print', compact('data'));

    }

    public function get_assets(Request $request)
    {

        $farm_id = $request->farm_id;
        $asset_type_id = $request->asset_type_id;

        $query = DB::table('assets')
            ->leftJoin('branches', 'branches.id', 'assets.branch_id')
            ->leftJoin('asset_types', 'asset_types.id', 'assets.asset_type_id')
            ->leftJoin('users', 'users.id', 'assets.created_by_id')
            ->where('assets.branch_id', Auth::user()->branch_id)
            ->when($farm_id, function ($query) use ($farm_id) {
                $query->where('assets.farm_id', $farm_id);
            })
            ->when($asset_type_id, function ($query) use ($asset_type_id) {
                $query->where('assets.asset_type_id', $asset_type_id);
            })
            ->selectRaw("assets.*,branches.name branch,asset_types.name asset_type,concat(users.first_name,' ',users.last_name) created_by");

        return DataTables::of($query)->editColumn('debit', function ($data) {
            return number_format($data->purchase_price, 2);
        })->editColumn('salvage_value', function ($data) {
            return number_format($data->salvage_value, 2);
        })->editColumn('value', function ($data) {
            return number_format($data->value, 2);
        })->editColumn('action', function ($data) {
            $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
            $action .= '<li><a href="'.url('asset/'.$data->id.'/show').'" class="">'.trans_choice('core::general.detail', 2).'</a></li>';
            $action .= '<li><a href="'.url('asset/'.$data->id.'/edit').'" class="">'.trans_choice('core::general.edit', 2).'</a></li>';
            $action .= '<li><a href="'.url('asset/'.$data->id.'/delete').'" class="">'.trans_choice('core::general.delete', 2).'</a></li>';

            $action .= '</ul></li></div>';

            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="'.url('asset/'.$data->id.'/show').'">'.$data->id.'</a>';

        })->rawColumns(['id', 'action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $asset_types = AssetType::where('branch_id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();

        $custom_fields = CustomField::where('category', 'add_asset')->where('active', 1)->get();
        $currencies = Currency::get();
        JavaScript::put([
            'branches' => $branches,
            'currencies' => $currencies,
        ]);

        return theme_view('asset::asset.create', compact('branches', 'asset_types', 'custom_fields', 'currencies'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $branches = Branch::where('id', $request->branch_id)->first();
        $asset = new Asset;
        $asset->created_by_id = Auth::id();
        $asset->asset_type_id = $request->asset_type_id;
        $asset->branch_id = $request->branch_id;
        $asset->name = $request->name;
        $asset->purchase_date = $request->purchase_date;
        $asset->monthly_date = $request->monthly_date;
        $asset->purchase_price = $request->purchase_price;
        $asset->value = $request->purchase_price;
        $asset->life_span = $request->life_span;
        $asset->salvage_value = $request->salvage_value;
        $asset->notes = $request->notes;
        $asset->assetcode = 'KTP-'.$branches->brcode.'-FA-'.$request->name.'-'.sprintf("%'.04d", get_asset_num($request->branch_id));
        $asset->auto_num = get_asset_num($request->branch_id);
        $asset->currency_id = $request->currency_id;
        $asset->save();

        $life_span = $request->life_span;
        $depreciation_value = 0;
        for ($i = 1; $i <= $life_span; $i++) {

            if ($i > 1) {
                $date = \Carbon\Carbon::parse($request->monthly_date)->endOfMonth()->toDateString();
                if (date('Y-m-d', strtotime($request->monthly_date)) == $date) {
                    $monthly_date = date('Y-m-01', strtotime($request->monthly_date));
                    $dates = \Carbon\Carbon::parse($monthly_date)->addMonths($i - 1)->endOfMonth()->format('Y-m-d');
                } else {
                    $dates = \Carbon\Carbon::parse($request->monthly_date)->addMonths($i - 1)->endOfMonth()->format('Y-m-d');
                }

            } else {
                $date = \Carbon\Carbon::parse($request->monthly_date)->endOfMonth()->toDateString();
                if (date('Y-m-d', strtotime($request->monthly_date)) == $date) {
                    $dates = date('Y-m-d', strtotime($request->monthly_date));
                } else {
                    $dates = \Carbon\Carbon::parse($request->monthly_date)->endOfMonth()->toDateString();
                }

            }

            $AssetDepreciation = new AssetDepreciation;
            $AssetDepreciation->asset_id = $asset->id;
            $depreciation_value = $depreciation_value + ($request->purchase_price / $request->life_span);
            $AssetDepreciation->depreciation_value = $request->purchase_price / $request->life_span;
            if ($i > 1) {
                $AssetDepreciation->beginning_value = $request->purchase_price - $depreciation_value;
            } else {
                $AssetDepreciation->beginning_value = $request->purchase_price;
            }

            $AssetDepreciation->cost = $request->purchase_price;
            $AssetDepreciation->accumulated = $depreciation_value;
            $AssetDepreciation->ending_value = $AssetDepreciation->cost - $depreciation_value;
            $AssetDepreciation->eom = $dates;
            $AssetDepreciation->year = date('Y', strtotime($dates));
            $AssetDepreciation->save();

        }
        custom_fields_save_form('add_asset', $request, $asset->id);
        activity()->on($asset)
            ->withProperties(['id' => $asset->id])
            ->log('Create Asset');

        // Entry to account

        $payment_detail = new PaymentDetail;
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = 1;
        $payment_detail->transaction_type = 'fixed_manual_entry';
        if ($request->currency_id == 1) {
            $payment_detail->amount_usd = $request->purchase_price;
        } else {
            $payment_detail->amount_khr = $request->purchase_price;
        }
        $payment_detail->receipt = $request->receipt;
        $payment_detail->save();

        $asset_type_id = Asset::find($asset->id);
        $AssetType = AssetType::find($asset_type_id->asset_type_id);
        // debit account
        $transaction_number = uniqid();
        $journal_entry = new JournalEntry;
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->branch_id = $request->branch_id;
        $journal_entry->currency_id = $request->currency_id;

        $journal_entry->chart_of_account_id = $AssetType->chart_of_account_fixed_asset_id;

        $debit_ccytype = ChartOfAccount::where('id', $AssetType->chart_of_account_fixed_asset_id)->first();

        $journal_entry->transaction_type = 'fixed_manual_entry';
        $journal_entry->date = $request->purchase_date;
        $date = explode('-', $request->purchase_date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];

        $journal_entry->debit = $request->purchase_price;
        $journal_entry->reference = $asset->id;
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
        $journal_entry->chart_of_account_id = $AssetType->chart_of_account_asset_id;
        $credit_ccytype = ChartOfAccount::where('id', $AssetType->chart_of_account_asset_id)->first();

        $journal_entry->transaction_type = 'fixed_manual_entry';
        $journal_entry->date = $request->purchase_date;
        $date = explode('-', $request->purchase_date);
        $journal_entry->month = $date[1];
        $journal_entry->year = $date[0];
        $journal_entry->credit = $request->purchase_price;
        $journal_entry->reference = $asset->id;
        $journal_entry->manual_entry = 1;
        $journal_entry->notes = $request->notes;
        $journal_entry->save();
        activity()->log('Create Journal Entry');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('asset');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $asset = Asset::find($id);
        $custom_fields = CustomField::where('category', 'add_asset')->where('active', 1)->get();

        return theme_view('asset::asset.show', compact('asset', 'custom_fields'));
    }

    /**
     * show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show_JournalEntry($id)
    {
        $data = JournalEntry::where('reference', $id)->where('transaction_type', 'fixed_manual_entry')->with('chart_of_account')->with('branch')->get();

        return theme_view('asset::asset.show_entry', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $branches = Branch::where('branch_id', Auth::user()->branch_id)->all();
        $asset_types = AssetType::all();
        $asset = Asset::find($id);

        $custom_fields = CustomField::where('category', 'add_asset')->where('active', 1)->get();

        return theme_view('asset::asset.edit', compact('branches', 'asset_types', 'asset', 'custom_fields'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $asset = Asset::find($id);
        $asset->asset_type_id = $request->asset_type_id;
        $asset->branch_id = $request->branch_id;
        $asset->name = $request->name;
        $asset->purchase_date = $request->purchase_date;
        $asset->purchase_price = $request->purchase_price;
        $asset->value = $request->purchase_price;
        $asset->life_span = $request->life_span;
        $asset->salvage_value = $request->salvage_value;
        $asset->notes = $request->notes;
        $asset->save();
        custom_fields_save_form('add_asset', $request, $asset->id);
        activity()->on($asset)
            ->withProperties(['id' => $asset->id])
            ->log('Update Asset');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('asset');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $asset = Asset::find($id);
        $asset->delete();
        $AssetDepreciation = AssetDepreciation::where('asset_id', $id)->delete();
        $JournalEntry = JournalEntry::where('reference', $id)->where('transaction_type', 'fixed_manual_entry')->where('branch_id', Auth::user()->branch_id)->get();
        foreach ($JournalEntry as $key) {
            $JournalEntrys = JournalEntry::find($key->id);
            $JournalEntrys->reversed = 1;
            $JournalEntrys->save();
        }

        activity()->on($asset)
            ->withProperties(['id' => $asset->id])
            ->log('Delete Asset');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }

    /**
     * Build Monthly report for monthly depreciation
     */
    public function monthly_Depreciation(Request $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $data = [];
        $currencies = Currency::all();
        $currency_id = $request->currency_id;

        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::get();
        } else {
            $branches = Branch::where('id', auth::user()->branch_id)->get();
        }
        if (! empty($start_date)) {
            $data = DB::select("
            SELECT 
                SUM(ad.depreciation_value) AS debit,
                0 AS credit,
                atp.chart_of_account_expense_id,
                atp.chart_of_account_contra_asset_id,
                ca.ccy_type,
                ca.gl_code,
                ca.name_khr,
                ca.account_type,
                ad.depreciation_status
            FROM asset_depreciation ad
            INNER JOIN assets a ON a.id = ad.asset_id
            INNER JOIN asset_types atp ON atp.id = a.asset_type_id
            INNER JOIN chart_of_accounts ca on ca.id = atp.chart_of_account_expense_id
            WHERE eom<='".$end_date."' AND depreciation_status IS NULL
            and a.branch_id='".Auth::user()->branch_id."'
            GROUP BY atp.id,ad.depreciation_status
            union all
            SELECT 
                0 AS debit,
                SUM(ad.depreciation_value) AS credit,
                atp.chart_of_account_expense_id,
                atp.chart_of_account_contra_asset_id,
                ca1.ccy_type,
                ca1.gl_code,
                ca1.name_khr,
                ca1.account_type,
                ad.depreciation_status 
            FROM asset_depreciation ad
            INNER JOIN assets a ON a.id = ad.asset_id
            INNER JOIN asset_types atp ON atp.id = a.asset_type_id
            INNER JOIN chart_of_accounts ca1 on ca1.id = atp.chart_of_account_contra_asset_id
            WHERE eom<='".$end_date."' AND depreciation_status IS NULL
            and a.branch_id='".Auth::user()->branch_id."'
            GROUP BY atp.id,ad.depreciation_status
            
            "
            );

            // check if we should download
            // if ($request->download) {
            //     if ($request->type == 'pdf') {
            //         $pdf = PDF::loadView(theme_view_file('accounting::report.trial_balance_pdf'), compact('start_date',
            //             'end_date', 'branch_id', 'data', 'branches'));
            //         return $pdf->download(trans_choice('accounting::general.trial_balance', 1) . '(' . $start_date . ' to ' . $end_date . ').pdf');
            //     }
            //     $view = theme_view('accounting::report.trial_balance_pdf',
            //         compact('start_date',
            //             'end_date', 'branch_id', 'data', 'branches'));
            //     if ($request->type == 'excel_2007') {
            //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.trial_balance', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
            //     }
            //     if ($request->type == 'excel') {
            //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.trial_balance', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
            //     }
            //     if ($request->type == 'csv') {
            //         return Excel::download(new AccountingExport($view), trans_choice('accounting::general.trial_balance', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
            //     }
            // }
        }

        return theme_view('asset::asset.depreciation_report',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
    }

    public function printdepreciation(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $data = [];
        $currencies = Currency::all();
        $currency_id = $request->currency_id;
        $data = DB::select("
            SELECT 
                SUM(ad.depreciation_value) AS debit,
                0 AS credit,
                atp.chart_of_account_expense_id,
                atp.chart_of_account_contra_asset_id,
                ca.ccy_type,
                ca.gl_code,
                ca.name_khr,
                ca.account_type 
            FROM asset_depreciation ad
            INNER JOIN assets a ON a.id = ad.asset_id
            INNER JOIN asset_types atp ON atp.id = a.asset_type_id
            INNER JOIN chart_of_accounts ca on ca.id = atp.chart_of_account_expense_id
            WHERE eom='".$end_date."' AND depreciation_status=1
            and a.branch_id='".Auth::user()->branch_id."'
            GROUP BY atp.id
            union all
            SELECT 
                0 AS debit,
                SUM(ad.depreciation_value) AS credit,
                atp.chart_of_account_expense_id,
                atp.chart_of_account_contra_asset_id,
                ca1.ccy_type,
                ca1.gl_code,
                ca1.name_khr,
                ca1.account_type 
            FROM asset_depreciation ad
            INNER JOIN assets a ON a.id = ad.asset_id
            INNER JOIN asset_types atp ON atp.id = a.asset_type_id
            INNER JOIN chart_of_accounts ca1 on ca1.id = atp.chart_of_account_contra_asset_id
            WHERE eom='".$end_date."' AND depreciation_status=1
            and a.branch_id='".Auth::user()->branch_id."'
            GROUP BY atp.id
            "
        );

        return theme_view('asset::asset.depreciation_report_pdf',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'currencies', 'currency_id'));

    }

    public function monthly_DepreciationProcess(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '') {
            $branch_id = Auth::user()->branch_id;
        }
        if ($branch_id == 'All') {
            $branch_id = 'All';
        }
        $data = [];
        $currencies = Currency::all();
        $currency_id = $request->currency_id;

        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::get();
        } else {
            $branches = Branch::where('id', auth::user()->branch_id)->get();
        }
        if (! empty($end_date)) {
            $datas = DB::select("
            SELECT 
                SUM(ad.depreciation_value) AS debit,
                SUM(ad.depreciation_value) AS credit,
                atp.chart_of_account_expense_id,
                atp.chart_of_account_contra_asset_id,
                ad.asset_id
            FROM asset_depreciation ad
            INNER JOIN assets a ON a.id = ad.asset_id
            INNER JOIN asset_types atp ON atp.id = a.asset_type_id
            INNER JOIN chart_of_accounts ca ON ca.id = atp.chart_of_account_expense_id
            INNER JOIN chart_of_accounts ca1 ON ca1.id = atp.chart_of_account_contra_asset_id
            WHERE eom='".$end_date."' AND depreciation_status IS NULL
            and a.branch_id='".Auth::user()->branch_id."'
            GROUP BY ad.asset_id
        ");
            if ($datas) {
                // Entry to account
                foreach ($datas as $key) {
                    $payment_detail = new PaymentDetail;
                    $payment_detail->created_by_id = Auth::id();
                    $payment_detail->payment_type_id = 1;
                    $payment_detail->transaction_type = 'fixed_manual_entry';
                    if ($request->currency_id == 1) {
                        $payment_detail->amount_usd = $key->debit;
                    } else {
                        $payment_detail->amount_khr = $key->debit;
                    }
                    $payment_detail->save();

                    $asset_type_id = Asset::find($key->asset_id);
                    $AssetType = AssetType::find($asset_type_id->asset_type_id);

                    // debit account
                    $transaction_number = uniqid();
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->branch_id = $request->branch_id;
                    $journal_entry->currency_id = $request->currency_id;
                    $journal_entry->chart_of_account_id = $key->chart_of_account_expense_id;

                    $journal_entry->transaction_type = 'fixed_manual_entry';
                    $journal_entry->date = $end_date;
                    $date = explode('-', $end_date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];

                    $journal_entry->debit = $key->debit;
                    $journal_entry->reference = $key->asset_id;
                    $journal_entry->manual_entry = 1;
                    $journal_entry->notes = 'ប្រតិបត្ដិការរំលស់ប្រចាំខែ';
                    $journal_entry->save();

                    // credit account
                    $journal_entry = new JournalEntry;
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = $transaction_number;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $request->branch_id;
                    $journal_entry->currency_id = $request->currency_id;
                    $journal_entry->chart_of_account_id = $key->chart_of_account_contra_asset_id;

                    $journal_entry->transaction_type = 'fixed_manual_entry';
                    $journal_entry->date = $end_date;
                    $date = explode('-', $end_date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->credit = $key->debit;
                    $journal_entry->reference = $key->asset_id;
                    $journal_entry->manual_entry = 1;
                    $journal_entry->notes = 'ប្រតិបត្ដិការរំលស់ប្រចាំខែ';
                    $journal_entry->save();

                    $AssetDepreciation = AssetDepreciation::where('asset_id', $key->asset_id)->where('eom', $end_date)->first();
                    $AssetDepreciation->depreciation_status = 1;
                    $AssetDepreciation->depreciation_date = $end_date;
                    $AssetDepreciation->depreciation_by_id = Auth::id();
                    $AssetDepreciation->save();
                }

                activity()->log('Create Journal Entry');
                \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

                $data = DB::select("
            SELECT 
                SUM(ad.depreciation_value) AS debit,
                0 AS credit,
                atp.chart_of_account_expense_id,
                atp.chart_of_account_contra_asset_id,
                ca.ccy_type,
                ca.gl_code,
                ca.name_khr,
                ca.account_type 
            FROM asset_depreciation ad
            INNER JOIN assets a ON a.id = ad.asset_id
            INNER JOIN asset_types atp ON atp.id = a.asset_type_id
            INNER JOIN chart_of_accounts ca on ca.id = atp.chart_of_account_expense_id
            WHERE eom<='".$end_date."' AND depreciation_status=1
            and a.branch_id='".Auth::user()->branch_id."'
            GROUP BY atp.id
            union all
            SELECT 
                0 AS debit,
                SUM(ad.depreciation_value) AS credit,
                atp.chart_of_account_expense_id,
                atp.chart_of_account_contra_asset_id,
                ca1.ccy_type,
                ca1.gl_code,
                ca1.name_khr,
                ca1.account_type 
            FROM asset_depreciation ad
            INNER JOIN assets a ON a.id = ad.asset_id
            INNER JOIN asset_types atp ON atp.id = a.asset_type_id
            INNER JOIN chart_of_accounts ca1 on ca1.id = atp.chart_of_account_contra_asset_id
            WHERE eom<='".$end_date."' AND depreciation_status=1
            and a.branch_id='".Auth::user()->branch_id."'
            GROUP BY atp.id
            "
                );
            }

            return theme_view('asset::asset.depreciation_report_pdf',
                compact('start_date',
                    'end_date', 'branch_id', 'data', 'branches', 'currencies', 'currency_id'));
        }

    }
}
