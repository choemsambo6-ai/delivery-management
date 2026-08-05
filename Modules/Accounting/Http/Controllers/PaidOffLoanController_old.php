<?php

namespace Modules\Accounting\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laracasts\Flash\Flash;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;
use Modules\Core\Entities\Currency;
use Modules\Core\Entities\PaymentDetail;
use Modules\Core\Entities\PaymentType;
use Yajra\DataTables\Facades\DataTables;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanApplication;
use Modules\Loan\Entities\LoanCharge;
use Modules\Loan\Entities\LoanHistory;
use Modules\Loan\Entities\LoanLinkedCharge;
use Modules\Loan\Entities\LoanOfficerHistory;
use Modules\Loan\Entities\LoanProduct;
use Modules\Loan\Entities\LoanPurpose;
use Modules\Loan\Entities\LoanRepaymentSchedule;
use Modules\Loan\Entities\LoanTransaction;
use Modules\Loan\Events\LoanStatusChanged;
use Modules\Loan\Events\TransactionUpdated;
use Modules\User\Entities\User;
use Illuminate\Support\Carbon;
use JavaScript;
class PaidOffLoanController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $status = $request->status;
        $client_id = $request->client_id;
        $loan_officer_id = $request->loan_officer_id;
        $branch_id = $request->branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        $data = Loan::leftJoin("clients", "clients.id", "loans.client_id")
            ->leftJoin("loan_repayment_schedules", "loan_repayment_schedules.loan_id", "loans.id")
            ->leftJoin("loan_products", "loan_products.id", "loans.loan_product_id")
            ->leftJoin("branches", "branches.id", "loans.branch_id")
            ->leftJoin("users", "users.id", "loans.loan_officer_id")
            ->where('loans.status','closed')
            ->where('loans.paidoff_date', date("Y-m-d"))
            ->when($client_id, function ($query) use ($client_id) {
                $query->where("loans.client_id", $client_id);
            })
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where("loans.loan_officer_id", $loan_officer_id);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where("loans.branch_id", $branch_id);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('loan_products.name', 'like', "%$search%");
                $query->orWhere('clients.first_name', 'like', "%$search%");
                $query->orWhere('clients.last_name', 'like', "%$search%");
                $query->orWhere('loans.id', 'like', "%$search%");
                $query->orWhere('loans.account_number', 'like', "%$search%");
                $query->orWhere('loans.external_id', 'like', "%$search%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where("loans.status", $status);
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,loans.paidoff_amount,concat(users.first_name,' ',users.last_name) loan_officer,loans.id,loans.client_id,loans.applied_amount,loans.principal,loans.disbursed_on_date,loans.expected_maturity_date,loan_products.name loan_product,loans.status,loans.decimals,branches.name branch, SUM(loan_repayment_schedules.principal) total_principal, SUM(loan_repayment_schedules.principal_written_off_derived) principal_written_off_derived, SUM(loan_repayment_schedules.principal_repaid_derived) principal_repaid_derived, SUM(loan_repayment_schedules.interest) total_interest, SUM(loan_repayment_schedules.interest_waived_derived) interest_waived_derived,SUM(loan_repayment_schedules.interest_written_off_derived) interest_written_off_derived,  SUM(loan_repayment_schedules.interest_repaid_derived) interest_repaid_derived,SUM(loan_repayment_schedules.fees) total_fees, SUM(loan_repayment_schedules.fees_waived_derived) fees_waived_derived, SUM(loan_repayment_schedules.fees_written_off_derived) fees_written_off_derived, SUM(loan_repayment_schedules.fees_repaid_derived) fees_repaid_derived,SUM(loan_repayment_schedules.penalties) total_penalties, SUM(loan_repayment_schedules.penalties_waived_derived) penalties_waived_derived, SUM(loan_repayment_schedules.penalties_written_off_derived) penalties_written_off_derived, SUM(loan_repayment_schedules.penalties_repaid_derived) penalties_repaid_derived")
            ->groupBy("loans.id")
            ->paginate($perPage)
            ->appends($request->input());
            return theme_view('accounting::paidoff_loan.index', compact('data'));
  
    }
       

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $chart_of_accounts = ChartOfAccount::select(DB::raw("CONCAT(gl_code,'-',name) as gl_code"),"id")->where('active', 1)->where('branch_id',Auth::user()->branch_id)->orderBy('gl_code')->get();
        $currencies = Currency::all();
        $payment_types = PaymentType::where('active', 1)->get();
        $clients = DB::select("
        SELECT
        CONCAT(c.auto_num,'-',CONCAT(c.first_name,'-',c.last_name)) as name,
        c.id
        FROM(
            SELECT
                DISTINCT(client_id) AS client_id
            FROM loans l 
            WHERE l.`status`='active'
        )x
        INNER JOIN clients c ON c.id = x.client_id
        where c.branch_id='".Auth::user()->branch_id."'
        ");
        $data_user =[];
        foreach($clients as $row){
            array_push($data_user,$row);
        }
        $users = User::
        where('branch_id',Auth::user()->branch_id)
        ->select(DB::raw("CONCAT(id,'-',first_name,' ',last_name) as name"),"id")
        ->get();
        $branches = Branch::where('id',Auth::user()->branch_id)->get();
        JavaScript::put([
            'chart_of_accounts' => $chart_of_accounts, 
            'clients' => $clients,
            'users'=> $users        
        ]);
        
        return theme_view('accounting::paidoff_loan.create',compact('chart_of_accounts', 'currencies', 'payment_types', 'branches'));
    }
    public function getTotalRequiredToClose($client_id){

       
        $loan = DB::select("
        SELECT 
            l.id,
            CONCAT(u.first_name,' ',u.last_name) AS loan_offer,
            CONCAT(c.first_name,' ',c.last_name) AS client_name,
            l.account_number,
            `GetBalAmt`(`l`.`id`) AS `BalAmt`,
            `GetIntAmt`(`l`.`id`) AS `IntBalAmt`,
            `GetPenAmt`(`l`.`id`) AS `PenBalAmt`,
            `GetChangBalAmt`(`l`.`id`) AS `ChangBalAmt`,
            (`GetBalAmt`(`l`.`id`) + `GetIntAmt`(`l`.`id`) + `GetPenAmt`(`l`.`id`) + `GetChangBalAmt`(`l`.`id`)) AS total_outstanding
            FROM loans l
           INNER JOIN clients c on c.id = l.client_id
           INNER JOIN users u ON u.id = l.loan_officer_id
           where l.client_id='".$client_id."' and l.status='active' AND (`GetBalAmt`(`l`.`id`) + `GetIntAmt`(`l`.`id`) + `GetPenAmt`(`l`.`id`) + `GetChangBalAmt`(`l`.`id`))>0"
        );
        //dd($client_id);
        $data=[
            "principal"=>number_format($loan[0]->BalAmt,2),
            "fees"=>number_format($loan[0]->ChangBalAmt,2),
            "loan_officer"=> $loan[0]->loan_offer,
            "interest"=>number_format($loan[0]->IntBalAmt,2),
            "penalties"=>number_format($loan[0]->PenBalAmt,2),
            "total_outstanding"=>$loan[0]->total_outstanding,
            "loan_id" =>$loan[0]->id,
            "account_number"=> $loan[0]->account_number,
            "client_name"=> $loan[0]->client_name,
        ];
        return $data;
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            // 'amount_usd' => ['required', 'numeric'],
            'date' => ['required', 'date'],
            'payment_type_id' => ['required'],
        ]);

       

        $loan = Loan::with('loan_product')
        ->where('client_id',$request->client_id)
        ->where('status','active')
        ->first();
        
        //**Check ccy */
        if($loan->currency_id==1){
            $currency = 1;
        }else{
            $currency = 2;
        }

        $rate = DB::table("exchange_rate_history")->latest('id')->first();

        $buys_rate = $rate->rate_buy;
        $sale_rate = $rate->rate_sale;

        // $usd_base = 1;
        // $khr_base = 4000;


        $amount = 0;
        if($request->amount_usd>0 && $currency==1){
            $amount=$request->amount_usd;
        }
        if($request->amount_kh>0 && $currency==1){
            $amount=$amount+($request->amount_kh / $sale_rate);
        }

        if($request->amount_usd>0 && $currency==2){
            $amount=$request->amount_usd * $buys_rate;
        }
        if($request->amount_kh>0 && $currency==2){
            $amount=$amount+$request->amount_kh;
        }

        //payment details
        $payment_detail = new PaymentDetail();
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $request->payment_type_id;

        $payment_detail->amount_usd = $request->amount_usd;
        $payment_detail->amount_khr = $request->amount_kh;
        $payment_detail->buy_rate = $buys_rate;
        $payment_detail->sale_rate = $sale_rate;

        $payment_detail->penalty_usd = $request->penalties_amount_usd;
        $payment_detail->penalty_khr = $request->penalties_amount_kh;
        
        $payment_detail->transaction_type = 'Repayment';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->description = $request->description;
        $payment_detail->collect_by_id = $request->users_id;
        $payment_detail->save();

        $loan_transaction = new LoanTransaction();
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->payment_detail_id = $payment_detail->id;
        $loan_transaction->name = trans_choice('loan::general.repayment', 1);
        $loan_transaction->loan_transaction_type_id = 2;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date("Y-m-d");
        $loan_transaction->amount = $amount;
        $loan_transaction->credit = $amount;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->reversed = 2;
        $loan_transaction->unpost_transaction = $transaction_number;
        $loan_transaction->save();

        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Create Loan Repayment');

        //fire transaction updated event
        event(new TransactionUpdated($loan));
        $transaction_number = uniqid();
        // //check if accounting is enabled
        $loan_transaction_je = LoanTransaction::where('loan_id',$loan->id)->where('payment_detail_id',$payment_detail->id)->first();
        
        if ($loan->loan_product->accounting_rule == "cash" || $loan->loan_product->accounting_rule == "accrual_periodic" || $loan->loan_product->accounting_rule == "accrual_upfront") {
            //loan disbursal
            //credit account
            $journal_entry = new JournalEntry();
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $request->client_id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
            $journal_entry->transaction_type = 'Repayment';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
            $journal_entry->reference = $loan->id;
            $journal_entry->reversed = 2;
            $journal_entry->unpost_transaction = $transaction_number;
            $journal_entry->save();

            //debit account
            $journal_entry = new JournalEntry();
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->client_id = $request->client_id;
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->branch_id = $loan->branch_id;
            $journal_entry->currency_id = $loan->currency_id;
            $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
            $journal_entry->transaction_type = 'Repayment';
            $journal_entry->date = $request->date;
            $date = explode('-', $request->date);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
            $journal_entry->reference = $loan->id;
            $journal_entry->reversed = 2;
            $journal_entry->unpost_transaction = $transaction_number;
            $journal_entry->save();
            //
            if ($loan_transaction_je->interest_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->interest_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $loan_transaction_je->interest_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }
            // check amount payment > totoal requrid to closed
          

            // if($request->penalties_amount > 0){
                
            //     $amount = $request->penalties_amount;
            //      //credit account
            //      $journal_entry = new JournalEntry();
            //      $journal_entry->created_by_id = Auth::id();
            //      $journal_entry->payment_detail_id = $payment_detail->id;
            //      $journal_entry->transaction_number = $transaction_number;
            //      $journal_entry->client_id = $request->client_id;
            //      $journal_entry->branch_id = $loan->branch_id;
            //      $journal_entry->currency_id = $loan->currency_id;
            //      $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
            //      $journal_entry->transaction_type = 'Repayment';
            //      $journal_entry->date = $request->date;
            //      $date = explode('-', $request->date);
            //      $journal_entry->month = $date[1];
            //      $journal_entry->year = $date[0];
            //      $journal_entry->credit =  $amount;
            //      //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
            //      $journal_entry->reference = $loan->id;
            //      $journal_entry->save();
            //      //debit account
            //      $journal_entry = new JournalEntry();
            //      $journal_entry->created_by_id = Auth::id();
            //      $journal_entry->transaction_number = $transaction_number;
            //      $journal_entry->client_id =$request->client_id;
            //      $journal_entry->payment_detail_id = $payment_detail->id;
            //      $journal_entry->branch_id = $loan->branch_id;
            //      $journal_entry->currency_id = $loan->currency_id;
            //      $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
            //      $journal_entry->transaction_type = 'Repayment';
            //      $journal_entry->date = $request->date;
            //      $date = explode('-', $request->date);
            //      $journal_entry->month = $date[1];
            //      $journal_entry->year = $date[0];
            //      $journal_entry->debit =  $amount;
            //      //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
            //      $journal_entry->reference = $loan->id;
            //      $journal_entry->save();
            // }

            if($request->penalties_amount_usd ||  $request->penalties_amount_kh> 0){
                $amount_penalties = 0;
                if($request->penalties_amount_usd>0 && $currency==1){
                    $amount_penalties=$request->penalties_amount_usd;
                }

                if($request->penalties_amount_kh>0 && $currency==1){
                    $amount_penalties=$amount_penalties + ($request->penalties_amount_kh / $sale_rate);
                }

                if($request->penalties_amount_usd>0 && $currency==2){
                    $amount_penalties=$amount_penalties + ($request->penalties_amount_kh * $buys_rate);
                }
        
                if($request->penalties_amount_kh>0 && $currency==2){
                    $amount_penalties=$amount_penalties + $request->penalties_amount_kh;
                }
        
                // if($request->amount_usd>0 && $currency==2){
                //     $amount=$request->penalties_amount_usd * $buys_rate;
                // }
                // if($request->amount_kh>0 && $currency==2){
                //     $amount=$amount+($request->penalties_amount_kh);
                // }

                // $amount = $request->penalties_amount;
                 //credit account
                 $journal_entry = new JournalEntry();
                 $journal_entry->created_by_id = Auth::id();
                 $journal_entry->payment_detail_id = $payment_detail->id;
                 $journal_entry->transaction_number = $transaction_number;
                 $journal_entry->client_id = $request->client_id;
                 $journal_entry->branch_id = $loan->branch_id;
                 $journal_entry->currency_id = $loan->currency_id;
                 $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                 $journal_entry->transaction_type = 'Repayment';
                 $journal_entry->date = $request->date;
                 $date = explode('-', $request->date);
                 $journal_entry->month = $date[1];
                 $journal_entry->year = $date[0];
                 $journal_entry->credit =  $amount_penalties;
                 //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                 $journal_entry->reference = $loan->id;
                 $journal_entry->reversed = 2;
                 $journal_entry->unpost_transaction = $transaction_number;
                 $journal_entry->save();
                 //debit account
                 $journal_entry = new JournalEntry();
                 $journal_entry->created_by_id = Auth::id();
                 $journal_entry->transaction_number = $transaction_number;
                 $journal_entry->client_id =$request->client_id;
                 $journal_entry->payment_detail_id = $payment_detail->id;
                 $journal_entry->branch_id = $loan->branch_id;
                 $journal_entry->currency_id = $loan->currency_id;
                 $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                 $journal_entry->transaction_type = 'Repayment';
                 $journal_entry->date = $request->date;
                 $date = explode('-', $request->date);
                 $journal_entry->month = $date[1];
                 $journal_entry->year = $date[0];
                 $journal_entry->debit =  $amount_penalties;
                 $journal_entry->reversed = 2;
                 $journal_entry->unpost_transaction = $transaction_number;
                 //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                 $journal_entry->reference = $loan->id;
                 $journal_entry->save();
            }
            

            if ($loan_transaction_je->penalties_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                // $journal_entry->credit = $loan->principal;
                if($repayment->penalties_amount>0){
                    $journal_entry->credit =  $repayment->penalties_amount;
                }
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id =$request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                if($repayment->penalties_amount>0){
                    $journal_entry->credit =  $repayment->penalties_amount;
                }
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }

            if ($loan_transaction_je->fees_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $request->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }

            if($request->amount > $request->TotalRequiredToClose){
                $amount = $request->amount - $request->TotalRequiredToClose;
                 //credit account
                 $journal_entry = new JournalEntry();
                 $journal_entry->created_by_id = Auth::id();
                 $journal_entry->payment_detail_id = $payment_detail->id;
                 $journal_entry->transaction_number = $transaction_number;
                 $journal_entry->client_id = $request->client_id;
                 $journal_entry->branch_id = $loan->branch_id;
                 $journal_entry->currency_id = $loan->currency_id;
                 $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                 $journal_entry->transaction_type = 'Repayment';
                 $journal_entry->date = $request->date;
                 $date = explode('-', $request->date);
                 $journal_entry->month = $date[1];
                 $journal_entry->year = $date[0];
                 $journal_entry->credit =  $amount;
                 //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                 $journal_entry->reference = $loan->id;
                 $journal_entry->reversed = 2;
                 $journal_entry->unpost_transaction = $transaction_number;
                 $journal_entry->save();
                 //debit account
                 $journal_entry = new JournalEntry();
                 $journal_entry->created_by_id = Auth::id();
                 $journal_entry->transaction_number = $transaction_number;
                 $journal_entry->client_id =$request->client_id;
                 $journal_entry->payment_detail_id = $payment_detail->id;
                 $journal_entry->branch_id = $loan->branch_id;
                 $journal_entry->currency_id = $loan->currency_id;
                 $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                 $journal_entry->transaction_type = 'Repayment';
                 $journal_entry->date = $request->date;
                 $date = explode('-', $request->date);
                 $journal_entry->month = $date[1];
                 $journal_entry->year = $date[0];
                 $journal_entry->debit =  $amount;
                 //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                 $journal_entry->reference = $loan->id;
                 $journal_entry->reversed = 2;
                 $journal_entry->unpost_transaction = $transaction_number;
                 $journal_entry->save();
            }
        }
       
        DB::table("loans")->where('id',$loan->id)
            ->update(
                [
                    "status"         =>"closed",
                    "paidoff_date"   => date("Y-m-d"),
                    "paidoff_amount" => $request->amount
                ]
            );
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('accounting/paid_off_loan/create');
    }
    public function waive_interest(Request $request)
    {
        $id = $request->loan_id;
        $loan = Loan::with('repayment_schedules')->find($id);
        $request->validate([
            'interest_waived_amount' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $is_interest_waived = DB::select("SELECT `GetIntAmt`(`l`.`id`) AS `IntBalAmt` FROM loans l INNER JOIN users u ON u.id = l.loan_officer_id WHERE l.id='".$id."'");
        if($request->interest_waived_amount>$is_interest_waived[0]->IntBalAmt){
            $request->validate([
                'interest_waived_amount' => ['required'],            
            ]);
            return redirect()->back()->withErrors("ការប្រាក់ដែលត្រូវស្នើរសុំការ (Waive Int) ច្រើនជាទឹកប្រាក់ប្រព័ន្ធតម្រូវ។អរគុណ!");
        }
        $min_due_date = $loan->repayment_schedules->where('total_due', '>', 0)->min('due_date');
        //find schedule to apply this charge
        
        $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=',$min_due_date)->where('total_due', '>', 0)->first();
       
        if (empty($repayment_schedule)) {
            if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                $repayment_schedule = $loan->repayment_schedules->first();
            } else {
                $repayment_schedule = $loan->repayment_schedules->last();
            }

        }
        $amount = $request->interest_waived_amount;
        foreach ($loan->repayment_schedules->where('due_date', '>=', $repayment_schedule->due_date) as $repayment_schedule) {
            $interest = $repayment_schedule->interest - $repayment_schedule->interest_written_off_derived - $repayment_schedule->interest_repaid_derived - $repayment_schedule->interest_waived_derived;
            if ($interest <= 0) {
                continue;
            }
            if ($amount >= $interest) {
                $repayment_schedule->interest_waived_derived = $repayment_schedule->interest_waived_derived + $interest;
                $amount = $amount - $interest;
            } else {
                $repayment_schedule->interest_waived_derived = $repayment_schedule->interest_waived_derived + $amount;
                $amount = 0;
            }
            $repayment_schedule->save();
            if ($amount <= 0) {
                break;
            }
        }
        $repayment_schedule->fees = $repayment_schedule->fees + $amount;
        $repayment_schedule->save();

        //create transaction
        $loan_transaction = new LoanTransaction();
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->name = trans_choice('loan::general.waive', 1) . ' ' . $loan_transaction->name = trans_choice('loan::general.interest', 1);
        $loan_transaction->loan_transaction_type_id = 4;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date("Y-m-d");
        $loan_transaction->amount = $request->interest_waived_amount;
        $loan_transaction->credit = $request->interest_waived_amount;
        $loan_transaction->reversible = 0;
        $loan_transaction->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Waive Loan Interest');
        //fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('accounting/paid_off_loan/create');
    }
    public function waive_Fee(Request $request)
    {
        $id = $request->loan_id;
        $loan = Loan::with('repayment_schedules')->find($id);
        $request->validate([
            'fee_waived_amount' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $is_interest_waived = DB::select("SELECT `GetChangBalAmt`(`l`.`id`) AS `fee` FROM loans l INNER JOIN users u ON u.id = l.loan_officer_id WHERE l.id='".$id."'");
        if($request->fee_waived_amount>$is_interest_waived[0]->fee){
            $request->validate([
                'fee_waived_amount' => ['required'],            
            ]);
            return redirect()->back()->withErrors("សេវារដ្ឋបាលដែលត្រូវស្នើរសុំការ (Waive Fee) ច្រើនជាទឹកប្រាក់ប្រព័ន្ធតម្រូវ។ អរគុណ!");
        }
        $min_due_date = $loan->repayment_schedules->where('total_due', '>', 0)->min('due_date');
        //find schedule to apply this charge
        
        $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=',$min_due_date)->where('total_due', '>', 0)->first();
       
        if (empty($repayment_schedule)) {
            if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                $repayment_schedule = $loan->repayment_schedules->first();
            } else {
                $repayment_schedule = $loan->repayment_schedules->last();
            }

        }
        $amount = $request->fee_waived_amount;
        foreach ($loan->repayment_schedules->where('due_date', '>=', $repayment_schedule->due_date) as $repayment_schedule) {
            $fee = $repayment_schedule->fees - $repayment_schedule->fees_written_off_derived - $repayment_schedule->fees_repaid_derived - $repayment_schedule->fees_waived_derived;
            if ($fee <= 0) {
                continue;
            }
            if ($amount >= $fee) {
                $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $fee;
                $amount = $amount - $fee;
            } else {
                $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $amount;
                $amount = 0;
            }
            $repayment_schedule->save();
            if ($amount <= 0) {
                break;
            }
        }
        $repayment_schedule->fees = $repayment_schedule->fees + $amount;
        $repayment_schedule->save();

        //create transaction
        $loan_transaction = new LoanTransaction();
        $loan_transaction->created_by_id = Auth::id();
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->name = trans_choice('loan::general.waive', 1) . ' ' . $loan_transaction->name = trans_choice('loan::general.interest', 1);
        $loan_transaction->loan_transaction_type_id = 4;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date("Y-m-d");
        $loan_transaction->amount = $request->fee_waived_amount;
        $loan_transaction->credit = $request->fee_waived_amount;
        $loan_transaction->reversible = 0;
        $loan_transaction->save();
        activity()->on($loan)
            ->withProperties(['id' => $loan->id])
            ->log('Waive Loan Interest');
        //fire transaction updated event
        event(new TransactionUpdated($loan));
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('accounting/paid_off_loan/create');
    }
    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('accounting::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('accounting::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
