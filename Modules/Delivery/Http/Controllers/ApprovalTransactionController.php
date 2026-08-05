<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laracasts\Flash\Flash;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Loan\Entities\ApprovalTransaction;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;
use Yajra\DataTables\Facades\DataTables;
use Modules\Accounting\Exports\AccountingExport;
use Modules\Loan\Entities\LoanTransaction;
use Modules\Accounting\Entities\JournalEntry;
use Maatwebsite\Excel\Facades\Excel;
use JavaScript;
use Modules\Loan\Events\TransactionUpdated;
class ApprovalTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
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
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        $chart_of_account_id = $request->chart_of_account_id;
        $data = ApprovalTransaction::leftJoin("branches", "branches.id", "approval_transaction.branch_id")
            ->leftJoin("users", "users.id", "approval_transaction.created_by_id")
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($end_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween("approval_transaction.created_on", [$start_date, $end_date]);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where("approval_transaction.branch_id", $branch_id);
            })
            ->when($chart_of_account_id, function ($query) use ($chart_of_account_id) {
                $query->where("approval_transaction.chart_of_account_id", $chart_of_account_id);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('approval_transaction.name', 'like', "%$search%");
                $query->orWhere('chart_of_accounts.name', 'like', "%$search%");
                $query->orWhere('chart_of_accounts.name', 'like', "%$search%");
                $query->orWhere('approval_transaction.debit', 'like', "%$search%");
                $query->orWhere('approval_transaction.credit', 'like', "%$search%");
                $query->orWhere('approval_transaction.id', 'like', "%$search%");
                $query->orWhere('approval_transaction.transaction_number', 'like', "%$search%");
                $query->orWhere('branches.name', 'like', "%$search%");
                $query->orWhere('users.first_name', 'like', "%$search%");
                $query->orWhere('users.last_name', 'like', "%$search%");
            })
            ->selectRaw("approval_transaction.id,approval_transaction.reversed_loan_transaction_type_id,approval_transaction.transaction_id,approval_transaction.name,approval_transaction.amount,approval_transaction.status,approval_transaction.created_on,approval_transaction.currency_id,branches.name branch,concat(users.first_name,' ',users.last_name) created_by")
         
            ->orderBy('approval_transaction.id','desc')
            
            ->paginate($perPage)
            ->appends($request->input());
    
        return theme_view('loan::loan.approval_transaction.index',compact('data'));
    }

    public function get_approval_transaction(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $chart_of_account_id = $request->chart_of_account_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        $query = DB::table("approval_transaction")->leftJoin("branches", "branches.id", "approval_transaction.branch_id")
            ->leftJoin("chart_of_accounts", "chart_of_accounts.id")
            ->leftJoin("users", "users.id", "approval_transaction.created_by_id")
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where("approval_transaction.branch_id", $branch_id);
            })
            // ->when($chart_of_account_id, function ($query) use ($chart_of_account_id) {
            //     $query->where("approval_transaction.chart_of_account_id", $chart_of_account_id);
            // })
            ->selectRaw("approval_transaction.id,approval_transaction.debit,approval_transaction.credit,approval_transaction.transaction_number,branches.name branch,chart_of_accounts.account_type,chart_of_accounts.name account_name,concat(users.first_name,' ',users.last_name) created_by");
        return DataTables::of($query)->editColumn('debit', function ($data) {
            if (!empty($data->debit)) {
                return number_format($data->debit, 2);
            }
        })->editColumn('credit', function ($data) {
            if (!empty($data->credit)) {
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
            $action .= '<li><a href="' . url('accounting/approval_transaction/' . $data->transaction_number . '/show') . '" class="">' . trans_choice('core::general.detail', 2) . '</a></li>';
            $action .= "</ul></li></div>";
            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="' . url('accounting/approval_transaction/' . $data->transaction_number . '/show') . '">' . $data->id . '</a>';

        })->rawColumns(['id', 'action'])->make(true);
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    //approval store
    public function approval_store(Request $request,$id)
    {
        $app_trans = ApprovalTransaction::find($id);
        $transaction_id = $app_trans->transaction_id;
        //reversed_loan_transaction_type_id = 1 from loan module
        if($app_trans->reversed_loan_transaction_type_id==1){
            $loan_transaction = LoanTransaction::find($transaction_id);
            $loan = $loan_transaction->loan;
            $loan_transaction->amount = 0;
            $loan_transaction->debit = $loan_transaction->credit;
            $loan_transaction->reversed = 1;
            $loan_transaction->save();

            $app_trans->status = "approved";
            $app_trans->submitted_on = Date("Y-m-d");
            $app_trans->approval_by_id = Auth::user()->id;
            $app_trans->save();

            JournalEntry::where('payment_detail_id',$loan_transaction->payment_detail_id)->update(['reversed' => 1, 'reversible' => 0]);
            //create new transactions to reverse these
            $transaction_number = uniqid();
                foreach (JournalEntry::where('payment_detail_id',$loan_transaction->payment_detail_id)->get() as $key) {
                    if (empty($key->debit)) {
                        //credit account
                        $journal_entry = new JournalEntry();
                        $journal_entry->created_by_id = Auth::id();
                        $journal_entry->transaction_number = $transaction_number;
                        $journal_entry->payment_detail_id = $key->payment_detail_id;
                        $journal_entry->client_id = $key->client_id;
                        $journal_entry->branch_id = $key->branch_id;
                        $journal_entry->currency_id = $key->currency_id;
                        $journal_entry->chart_of_account_id = $key->chart_of_account_id;
                        $journal_entry->transaction_type = $key->transaction_type;
                        $journal_entry->date = date("Y-m-d");
                        $date = explode('-', date("Y-m-d"));
                        $journal_entry->month = $date[1];
                        $journal_entry->year = $date[0];
                        $journal_entry->debit = $key->credit;
                        $journal_entry->reference = $key->reference;
                        $journal_entry->manual_entry = $key->manual_entry;
                        $journal_entry->notes = $key->notes;
                        $journal_entry->save();
                    } else {
                        //debit account
                        $journal_entry = new JournalEntry();
                        $journal_entry->created_by_id = Auth::id();
                        $journal_entry->transaction_number = $transaction_number;
                        $journal_entry->payment_detail_id = $key->payment_detail_id;
                        $journal_entry->client_id = $key->client_id;
                        $journal_entry->branch_id = $key->branch_id;
                        $journal_entry->currency_id = $key->currency_id;
                        $journal_entry->chart_of_account_id = $key->chart_of_account_id;
                        $journal_entry->transaction_type = $key->transaction_type;
                        $journal_entry->date = date("Y-m-d");
                        $date = explode('-', date("Y-m-d"));
                        $journal_entry->month = $date[1];
                        $journal_entry->year = $date[0];
                        $journal_entry->credit = $key->debit;
                        $journal_entry->reference = $key->reference;
                        $journal_entry->manual_entry = $key->manual_entry;
                        $journal_entry->notes = $key->notes;
                        $journal_entry->save();
                    }
                }
            activity()->on($loan_transaction)
                ->withProperties(['id' => $loan_transaction->id])
                ->log('Reverse Loan Repayment');
            //fire transaction updated event
            event(new TransactionUpdated($loan));
        }
        //reversed_loan_transaction_type_id=2 from GL module
        elseif($app_trans->reversed_loan_transaction_type_id==2){
            $app_trans->status = "approved";
            $app_trans->submitted_on = Date("Y-m-d");
            $app_trans->approval_by_id = Auth::user()->id;
            $app_trans->save();
            
            JournalEntry::where('transaction_number',$transaction_id)->update(['reversed' => 1, 'reversible' => 0]);
            //create new transactions to reverse these       
            $transaction_number = $transaction_id; 
        }
        elseif($app_trans->reversed_loan_transaction_type_id==3){
            $app_trans->status = "approved";
            $app_trans->submitted_on = Date("Y-m-d");
            $app_trans->approval_by_id = Auth::user()->id;
            $app_trans->save();
            
            JournalEntry::where('transaction_number',$transaction_id)->update(['reversed' => 0, 'reversible' => 1]);  
        }
        else{
        }
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect()->back();
    }
  public function reject_store(Request $request,$id)
    {
        $app_trans = ApprovalTransaction::find($id);
        $transaction_id = $app_trans->transaction_id;
        if($app_trans->reversed_loan_transaction_type_id==1){

            $loan_transaction = LoanTransaction::find($transaction_id);
            $loan = $loan_transaction->loan;
            $loan_transaction->is_allow_approval = 0;
            $loan_transaction->save();
            
        }
        elseif($app_trans->reversed_loan_transaction_type_id==2){

            JournalEntry::where('transaction_number',$transaction_id)->update(['reversed' => 0, 'reversible' => 1]);
        }
        elseif($app_trans->reversed_loan_transaction_type_id==3){
            JournalEntry::where('transaction_number',$transaction_id)->update(['reversed' => 1, 'reversible' => 1]);
        }
        $app_trans->status = "rejected";
        $app_trans->submitted_on = Date("Y-m-d");
        $app_trans->rejected_by_id = Auth::user()->id;
        $app_trans->save();
        
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect()->back(); 
    }

    public function storetranfer(Request $request){
        $request->validate([
            'branch_id' => ['required'],
            'currency_id' => ['required'],
            'amount' => ['required'],
            'debit' => ['required'],
            'credit' => ['required'],
            'date' => ['required', 'date']
        ]);
        $payment_detail = new PaymentDetail();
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
        $rate = DB::table("exchange_rate_history")->latest('id')->first();
        $buys_rate = $rate->rate_buy;
        $sale_rate = $rate->rate_sale;
        if($request->currency_id==1){
            //debit account USD
           
            $approval_transaction = new ApprovalTransaction();
            $approval_transaction->created_by_id = Auth::id();
            $approval_transaction->payment_detail_id = $payment_detail->id;
            $approval_transaction->transaction_number = $transaction_number;
            $approval_transaction->branch_id = $request->branch_id;
            $approval_transaction->currency_id = $request->currency_id;
            $approval_transaction->chart_of_account_id = $request->debit;
            $debit_ccytype = ChartOfAccount::where('id',$request->debit)->first();
            $approval_transaction->transaction_type = 'manual_entry';
            $approval_transaction->date = $request->date;
            $date = explode('-', $request->date);
            $approval_transaction->month = $date[1];
            $approval_transaction->year = $date[0];
            $approval_transaction->debit = $request->amount;
            $approval_transaction->reference = $request->reference;
            $approval_transaction->manual_entry = 1;
            $approval_transaction->notes = $request->notes;
            $approval_transaction->save();
            //credit account USD
            $approval_transaction = new ApprovalTransaction();
            $approval_transaction->created_by_id = Auth::id();
            $approval_transaction->transaction_number = $transaction_number;
            $approval_transaction->payment_detail_id = $payment_detail->id;
            $approval_transaction->branch_id = $request->branch_id;
            $approval_transaction->currency_id = $request->currency_id;
            $approval_transaction->chart_of_account_id = $request->credit;
            $credit_ccytype = ChartOfAccount::where('id',$request->credit)->first();        

            $approval_transaction->transaction_type = 'manual_entry';
            $approval_transaction->date = $request->date;
            $date = explode('-', $request->date);
            $approval_transaction->month = $date[1];
            $approval_transaction->year = $date[0];
            $approval_transaction->credit = $request->amount;
            $approval_transaction->reference = $request->reference;
            $approval_transaction->manual_entry = 1;
            $approval_transaction->notes = $request->notes;
            $approval_transaction->save();
            /////////////////////
            //debit account KHR
          
            $approval_transaction = new ApprovalTransaction();
            $approval_transaction->created_by_id = Auth::id();
            $approval_transaction->payment_detail_id = $payment_detail->id;
            $approval_transaction->transaction_number = $transaction_number;
            $approval_transaction->branch_id = $request->branch_id;
            $approval_transaction->currency_id = 2;
            $approval_transaction->chart_of_account_id = 1;
            $debit_ccytype = ChartOfAccount::where('id',$request->debit)->first();
            $approval_transaction->transaction_type = 'manual_entry';
            $approval_transaction->date = $request->date;
            $date = explode('-', $request->date);
            $approval_transaction->month = $date[1];
            $approval_transaction->year = $date[0];
            $approval_transaction->debit = $request->amount * $buys_rate;
            $approval_transaction->reference = $request->reference;
            $approval_transaction->manual_entry = 1;
            $approval_transaction->notes = $request->notes;
            $approval_transaction->save();

            //credit account KHR
            $approval_transaction = new ApprovalTransaction();
            $approval_transaction->created_by_id = Auth::id();
            $approval_transaction->transaction_number = $transaction_number;
            $approval_transaction->payment_detail_id = $payment_detail->id;
            $approval_transaction->branch_id = $request->branch_id;
            $approval_transaction->currency_id = 2;
            $approval_transaction->chart_of_account_id = 103;
            $credit_ccytype = ChartOfAccount::where('id',$request->credit)->first();        
            $approval_transaction->transaction_type = 'manual_entry';
            $approval_transaction->date = $request->date;
            $date = explode('-', $request->date);
            $approval_transaction->month = $date[1];
            $approval_transaction->year = $date[0];
            $approval_transaction->credit = $request->amount * $buys_rate;
            $approval_transaction->reference = $request->reference;
            $approval_transaction->manual_entry = 1;
            $approval_transaction->notes = $request->notes;
            $approval_transaction->save();
        }
        
        if($request->currency_id==2){
            //debit account KHR
            $approval_transaction = new ApprovalTransaction();
            $approval_transaction->created_by_id = Auth::id();
            $approval_transaction->payment_detail_id = $payment_detail->id;
            $approval_transaction->transaction_number = $transaction_number;
            $approval_transaction->branch_id = $request->branch_id;
            $approval_transaction->currency_id = $request->currency_id;
            $approval_transaction->chart_of_account_id = $request->debit;
            $debit_ccytype = ChartOfAccount::where('id',$request->debit)->first();
            $approval_transaction->transaction_type = 'manual_entry';
            $approval_transaction->date = $request->date;
            $date = explode('-', $request->date);
            $approval_transaction->month = $date[1];
            $approval_transaction->year = $date[0];
            $approval_transaction->debit = $request->amount;
            $approval_transaction->reference = $request->reference;
            $approval_transaction->manual_entry = 1;
            $approval_transaction->notes = $request->notes;
            $approval_transaction->save();
            //credit account KHR
            $approval_transaction = new ApprovalTransaction();
            $approval_transaction->created_by_id = Auth::id();
            $approval_transaction->transaction_number = $transaction_number;
            $approval_transaction->payment_detail_id = $payment_detail->id;
            $approval_transaction->branch_id = $request->branch_id;
            $approval_transaction->currency_id = $request->currency_id;
            $approval_transaction->chart_of_account_id = $request->credit;
            $credit_ccytype = ChartOfAccount::where('id',$request->credit)->first();        
            $approval_transaction->transaction_type = 'manual_entry';
            $approval_transaction->date = $request->date;
            $date = explode('-', $request->date);
            $approval_transaction->month = $date[1];
            $approval_transaction->year = $date[0];
            $approval_transaction->credit = $request->amount;
            $approval_transaction->reference = $request->reference;
            $approval_transaction->manual_entry = 1;
            $approval_transaction->notes = $request->notes;
            $approval_transaction->save();
            /////////////////////
            //debit account USD
            $approval_transaction = new ApprovalTransaction();
            $approval_transaction->created_by_id = Auth::id();
            $approval_transaction->payment_detail_id = $payment_detail->id;
            $approval_transaction->transaction_number = $transaction_number;
            $approval_transaction->branch_id = $request->branch_id;
            $approval_transaction->currency_id = 1;
            $approval_transaction->chart_of_account_id = 39;
            $debit_ccytype = ChartOfAccount::where('id',$request->debit)->first();
            $approval_transaction->transaction_type = 'manual_entry';
            $approval_transaction->date = $request->date;
            $date = explode('-', $request->date);
            $approval_transaction->month = $date[1];
            $journalapproval_transaction_entry->year = $date[0];
            $approval_transaction->debit = $request->amount / $sale_rate;
            $approval_transaction->reference = $request->reference;
            $approval_transaction->manual_entry = 1;
            $approval_transaction->notes = $request->notes;
            $approval_transaction->save();
            //credit account USD
            $approval_transaction = new ApprovalTransaction();
            $approval_transaction->created_by_id = Auth::id();
            $approval_transaction->transaction_number = $transaction_number;
            $approval_transaction->payment_detail_id = $payment_detail->id;
            $approval_transaction->branch_id = $request->branch_id;
            $approval_transaction->currency_id = 1;
            $approval_transaction->chart_of_account_id = 104;
            $credit_ccytype = ChartOfAccount::where('id',$request->credit)->first();        

            $approval_transaction->transaction_type = 'manual_entry';
            $approval_transaction->date = $request->date;
            $date = explode('-', $request->date);
            $approval_transaction->month = $date[1];
            $approval_transaction->year = $date[0];
            $approval_transaction->credit = $request->amount / $sale_rate;
            $approval_transaction->reference = $request->reference;
            $approval_transaction->manual_entry = 1;
            $approval_transaction->notes = $request->notes;
            $approval_transaction->save();
        }

        activity()->log('Create Journal Entry');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('loan/loan.approval_transaction/' . $transaction_number . '/show');
    }
    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {

    }

    public function reverse($id)
    {
        $transaction_number = uniqid();
        ApprovalTransaction::where('transaction_number', $id)->update(['reversed' => 1, 'reversible' => 0]);
        activity()->log('Reverse Journal Entry');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect()->back()->with("transaction_number", $transaction_number);
    }
}
