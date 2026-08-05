<?php

namespace Modules\Accounting\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use JavaScript;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\DenoCashTransaction;
use Modules\Core\Entities\PaymentDetail;
use Modules\User\Entities\User;

class DenominatorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:accounting.chart_of_accounts.index'])->only(['index', 'show']);
        $this->middleware(['permission:accounting.chart_of_accounts.create'])->only(['create', 'store']);
        $this->middleware(['permission:accounting.chart_of_accounts.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:accounting.chart_of_accounts.destroy'])->only(['destroy']);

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

        $users = User::where('branch_id', Auth::user()->branch_id)
            ->select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as name"), 'id')
            ->get();
        JavaScript::put([
            'users' => $users,
        ]);

        $query = DB::table('deno_cash')
            ->join('users', 'users.id', 'deno_cash.user_id')
            ->join('deno_cash_transaction', 'deno_cash_transaction.deno_cahe_id', 'deno_cash.id')
            ->selectRaw('deno_cash.*,users.first_name,users.last_name,sum(deno_cash_transaction.deno_amount) as deno_amount');
        $data = $query->paginate($perPage)->appends($request->except('page'));

        return theme_view('accounting::deno.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $users = User::where('branch_id', Auth::user()->branch_id)
            ->select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as name"), 'id')
            ->get();
        JavaScript::put([
            'users' => $users,
        ]);

        return theme_view('accounting::deno.create');

    }

    public function getCoRepay($id)
    {
        $currentdate = date('Y-m-d');
        $data = PaymentDetail::join('loan_transactions', 'loan_transactions.payment_detail_id', 'payment_details.id')
            ->select(
                'loan_transactions.amount',
                'loan_transactions.submitted_on',
                DB::raw('sum(payment_details.amount_khr) as amount_khr'),
                DB::raw('sum(payment_details.amount_usd) as amount_usd'),
                DB::raw('sum(payment_details.penalty_usd) as penalty_usd'),
                DB::raw('sum(payment_details.penalty_khr) as penalty_khr'),
                'payment_details.collect_by_id as COid',
            )->where('payment_details.collect_by_id', $id)
            ->where('loan_transactions.submitted_on', $currentdate)
            ->groupBy('payment_details.collect_by_id')
            ->first();
        if ($data == null) {

            $denoAmountKHR = 0.00;
            $denoAmountUSD = 0.00;

        } else {
            $denoAmountKHR = $data->amount_khr + $data->penalty_khr;
            $denoAmountUSD = $data->amount_usd + $data->penalty_usd;
        }

        return ['denoAmountKHR' => number_format($denoAmountKHR, 2), 'denoAmountUSD' => number_format($denoAmountUSD, 2)];

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $data = [
            'user_id' => $request->users_id,
            'date' => $request->submit_deno_date,
            'branch_id' => Auth::user()->branch_id,
        ];
        $insert_Id = DB::table('deno_cash')
            ->insertGetId($data);

        if (! empty($request->total_khr_100000) && ! empty($request->khr_100000)) {
            $total_khr_100000 = new DenoCashTransaction;
            $total_khr_100000->deno_id = 1;
            $total_khr_100000->user_id = $request->users_id;
            $total_khr_100000->branch_id = Auth::user()->branch_id;
            $total_khr_100000->deno_amount = $request->total_khr_100000;
            $total_khr_100000->qty_amount = $request->khr_100000;
            $total_khr_100000->deno_ccy = 2;
            $total_khr_100000->date = $request->submit_deno_date;
            $total_khr_100000->deno_cahe_id = $insert_Id;
            $total_khr_100000->save();
        }
        if (! empty($request->khr_50000) && ! empty($request->total_khr_50000)) {
            $total_khr_50000 = new DenoCashTransaction;
            $total_khr_50000->deno_id = 2;
            $total_khr_50000->user_id = $request->users_id;
            $total_khr_50000->branch_id = Auth::user()->branch_id;
            $total_khr_50000->deno_amount = $request->total_khr_50000;
            $total_khr_50000->qty_amount = $request->khr_50000;
            $total_khr_50000->date = $request->submit_deno_date;
            $total_khr_50000->deno_ccy = 2;
            $total_khr_50000->deno_cahe_id = $insert_Id;
            $total_khr_50000->save();
        }
        if (! empty($request->khr_30000) && ! empty($request->total_khr_30000)) {
            $total_khr_30000 = new DenoCashTransaction;
            $total_khr_30000->deno_id = 3;
            $total_khr_30000->user_id = $request->users_id;
            $total_khr_30000->branch_id = Auth::user()->branch_id;
            $total_khr_30000->deno_amount = $request->total_khr_30000;
            $total_khr_30000->qty_amount = $request->khr_30000;
            $total_khr_30000->date = $request->submit_deno_date;
            $total_khr_30000->deno_cahe_id = $insert_Id;
            $total_khr_30000->deno_ccy = 2;
            $total_khr_30000->save();
        }
        if (! empty($request->khr_20000) && ! empty($request->total_khr_20000)) {
            $total_khr_20000 = new DenoCashTransaction;
            $total_khr_20000->deno_id = 4;
            $total_khr_20000->user_id = $request->users_id;
            $total_khr_20000->branch_id = Auth::user()->branch_id;
            $total_khr_20000->deno_amount = $request->total_khr_20000;
            $total_khr_20000->qty_amount = $request->khr_20000;
            $total_khr_20000->date = $request->submit_deno_date;
            $total_khr_20000->deno_cahe_id = $insert_Id;
            $total_khr_20000->deno_ccy = 2;
            $total_khr_20000->save();
        }
        if (! empty($request->khr_15000) && ! empty($request->total_khr_15000)) {
            $total_khr_15000 = new DenoCashTransaction;
            $total_khr_15000->deno_id = 5;
            $total_khr_15000->user_id = $request->users_id;
            $total_khr_15000->deno_amount = $request->total_khr_15000;
            $total_khr_15000->branch_id = Auth::user()->branch_id;
            $total_khr_15000->qty_amount = $request->khr_15000;
            $total_khr_15000->date = $request->submit_deno_date;
            $total_khr_15000->deno_ccy = 2;
            $total_khr_15000->deno_cahe_id = $insert_Id;
            $total_khr_15000->save();
        }
        if (! empty($request->khr_10000) && ! empty($request->total_khr_10000)) {
            $total_khr_10000 = new DenoCashTransaction;
            $total_khr_10000->deno_id = 6;
            $total_khr_10000->user_id = $request->users_id;
            $total_khr_10000->branch_id = Auth::user()->branch_id;
            $total_khr_10000->deno_amount = $request->total_khr_10000;
            $total_khr_10000->qty_amount = $request->khr_10000;
            $total_khr_10000->date = $request->submit_deno_date;
            $total_khr_10000->deno_cahe_id = $insert_Id;
            $total_khr_10000->deno_ccy = 2;
            $total_khr_10000->save();
        }
        if (! empty($request->khr_5000) && ! empty($request->total_khr_5000)) {
            $total_khr_5000 = new DenoCashTransaction;
            $total_khr_5000->deno_id = 7;
            $total_khr_5000->user_id = $request->users_id;
            $total_khr_5000->branch_id = Auth::user()->branch_id;
            $total_khr_5000->deno_amount = $request->total_khr_5000;
            $total_khr_5000->qty_amount = $request->khr_5000;
            $total_khr_5000->date = $request->submit_deno_date;
            $total_khr_5000->deno_cahe_id = $insert_Id;
            $total_khr_5000->deno_ccy = 2;
            $total_khr_5000->save();
        }
        if (! empty($request->khr_2000) && ! empty($request->total_khr_2000)) {
            $total_khr_2000 = new DenoCashTransaction;
            $total_khr_2000->deno_id = 8;
            $total_khr_2000->user_id = $request->users_id;
            $total_khr_2000->deno_amount = $request->total_khr_2000;
            $total_khr_2000->branch_id = Auth::user()->branch_id;
            $total_khr_2000->date = $request->submit_deno_date;
            $total_khr_2000->qty_amount = $request->khr_2000;
            $total_khr_2000->deno_cahe_id = $insert_Id;
            $total_khr_2000->deno_ccy = 2;
            $total_khr_2000->save();
        }
        if (! empty($request->khr_1000) && ! empty($request->total_khr_1000)) {
            $total_khr_1000 = new DenoCashTransaction;
            $total_khr_1000->deno_id = 9;
            $total_khr_1000->user_id = $request->users_id;
            $total_khr_1000->branch_id = Auth::user()->branch_id;
            $total_khr_1000->deno_amount = $request->total_khr_1000;
            $total_khr_1000->qty_amount = $request->khr_1000;
            $total_khr_1000->date = $request->submit_deno_date;
            $total_khr_1000->deno_ccy = 2;
            $total_khr_1000->deno_cahe_id = $insert_Id;
            $total_khr_1000->save();
        }
        if (! empty($request->khr_500) && ! empty($request->total_khr_500)) {
            $total_khr_500 = new DenoCashTransaction;
            $total_khr_500->deno_id = 10;
            $total_khr_500->user_id = $request->users_id;
            $total_khr_500->branch_id = Auth::user()->branch_id;
            $total_khr_500->deno_amount = $request->total_khr_500;
            $total_khr_500->date = $request->submit_deno_date;
            $total_khr_500->qty_amount = $request->khr_500;
            $total_khr_500->deno_cahe_id = $insert_Id;
            $total_khr_500->deno_ccy = 2;
            $total_khr_500->save();
        }

        if (! empty($request->khr_100) && ! empty($request->total_khr_100)) {
            $total_khr_100 = new DenoCashTransaction;
            $total_khr_100->deno_id = 11;
            $total_khr_100->user_id = $request->users_id;
            $total_khr_100->deno_amount = $request->total_khr_100;
            $total_khr_100->qty_amount = $request->khr_100;
            $total_khr_100->date = $request->submit_deno_date;
            $total_khr_100->deno_ccy = 2;
            $total_khr_100->deno_cahe_id = $insert_Id;
            $total_khr_100->save();
        }
        // USD
        if (! empty($request->usd_100) && ! empty($request->total_usd_100)) {
            $usd_100 = new DenoCashTransaction;
            $usd_100->deno_id = 12;
            $usd_100->user_id = $request->users_id;
            $usd_100->branch_id = Auth::user()->branch_id;
            $usd_100->qty_amount = $request->usd_100;
            $usd_100->date = $request->submit_deno_date;
            $usd_100->deno_amount = $request->total_usd_100;
            $usd_100->deno_cahe_id = $insert_Id;
            $usd_100->deno_ccy = 1;
            $usd_100->save();
        }
        if (! empty($request->usd_50) && ! empty($request->total_usd_50)) {
            $usd_50 = new DenoCashTransaction;
            $usd_50->deno_id = 13;
            $usd_50->user_id = $request->users_id;
            $usd_50->branch_id = Auth::user()->branch_id;
            $usd_50->qty_amount = $request->usd_50;
            $usd_50->deno_amount = $request->total_usd_50;
            $usd_50->date = $request->submit_deno_date;
            $usd_50->deno_cahe_id = $insert_Id;
            $usd_50->deno_ccy = 1;
            $usd_50->save();
        }

        if (! empty($request->usd_20) && ! empty($request->total_usd_20)) {
            $usd_20 = new DenoCashTransaction;
            $usd_20->deno_id = 14;
            $usd_20->user_id = $request->users_id;
            $usd_20->branch_id = Auth::user()->branch_id;
            $usd_20->qty_amount = $request->usd_20;
            $usd_20->deno_amount = $request->total_usd_20;
            $usd_20->date = $request->submit_deno_date;
            $usd_20->deno_cahe_id = $insert_Id;
            $usd_20->deno_ccy = 2;
            $usd_20->save();
        }
        if (! empty($request->usd_10) && ! empty($request->total_usd_10)) {
            $usd_10 = new DenoCashTransaction;
            $usd_10->deno_id = 15;
            $usd_10->user_id = $request->users_id;
            $usd_10->branch_id = Auth::user()->branch_id;
            $usd_10->qty_amount = $request->usd_10;
            $usd_10->deno_amount = $request->total_usd_10;
            $usd_10->date = $request->submit_deno_date;
            $usd_10->deno_cahe_id = $insert_Id;
            $usd_10->deno_ccy = 2;
            $usd_10->save();
        }
        if (! empty($request->usd_5) && ! empty($request->total_usd_5)) {
            $usd_5 = new DenoCashTransaction;
            $usd_5->deno_id = 16;
            $usd_5->user_id = $request->users_id;
            $usd_5->branch_id = Auth::user()->branch_id;
            $usd_5->qty_amount = $request->usd_5;
            $usd_5->deno_amount = $request->total_usd_5;
            $usd_5->date = $request->submit_deno_date;
            $usd_5->deno_cahe_id = $insert_Id;
            $usd_5->deno_ccy = 2;
            $usd_5->save();
        }
        if (! empty($request->usd_2) && ! empty($request->total_usd_2)) {
            $usd_2 = new DenoCashTransaction;
            $usd_2->deno_id = 17;
            $usd_2->user_id = $request->users_id;
            $usd_2->branch_id = Auth::user()->branch_id;
            $usd_2->qty_amount = $request->usd_2;
            $usd_2->deno_amount = $request->total_usd_2;
            $usd_2->date = $request->submit_deno_date;
            $usd_2->deno_cahe_id = $insert_Id;
            $usd_2->deno_ccy = 2;
            $usd_2->save();
        }
        if (! empty($request->usd_1) && ! empty($request->total_usd_1)) {
            $usd_1 = new DenoCashTransaction;
            $usd_1->deno_id = 18;
            $usd_1->user_id = $request->users_id;
            $usd_1->branch_id = Auth::user()->branch_id;
            $usd_1->qty_amount = $request->usd_1;
            $usd_1->deno_amount = $request->total_usd_1;
            $usd_1->date = $request->submit_deno_date;
            $usd_1->deno_cahe_id = $insert_Id;
            $usd_1->deno_ccy = 2;
            $usd_1->save();
        }

        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $chart_of_account = ChartOfAccount::find($id);

        return theme_view('accounting::chart_of_account.show', compact('chart_of_account'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $chart_of_account = ChartOfAccount::find($id);
        $chart_of_accounts = ChartOfAccount::where('id', '!=', $id)->orderBy('gl_code')->get();

        return theme_view('accounting::chart_of_account.edit', compact('chart_of_account', 'chart_of_accounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $chart_of_account = ChartOfAccount::find($id);
        $request->validate([
            'name' => ['required'],
            'gl_code' => ['required', 'unique:chart_of_accounts,ccy_type,gl_code'],
        ]);

        $chart_of_account->name = $request->name;
        $chart_of_account->name_khr = $request->name_khr;
        $chart_of_account->parent_id = $request->parent_id;
        $chart_of_account->gl_code = $request->gl_code;
        $chart_of_account->account_type = $request->account_type;
        $chart_of_account->allow_manual = $request->allow_manual;
        $chart_of_account->active = $request->active;
        $chart_of_account->notes = $request->notes;
        $chart_of_account->save();
        activity()->on($chart_of_account)
            ->withProperties(['id' => $chart_of_account->id])
            ->log('Update Chart Of Account');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('accounting/chart_of_account');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $chart_of_account = ChartOfAccount::find($id);
        $chart_of_account->delete();
        activity()->on($chart_of_account)
            ->withProperties(['id' => $chart_of_account->id])
            ->log('Delete Chart Of Account');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }
}
