<?php

namespace Modules\Loan\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Client\Entities\Client;
use Modules\User\Entities\User;
use Modules\Core\Entities\PaymentDetail;
use Modules\CustomField\Entities\CustomField;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanApplication;
use Modules\Loan\Entities\LoanCharge;
use Modules\Loan\Entities\LoanHistory;
use Modules\Loan\Entities\LoanLinkedCharge;
use Modules\Loan\Entities\LoanProductLinkedCharge;
use Modules\Loan\Entities\LoanOfficerHistory;
use Modules\Loan\Entities\LoanProduct;
use Modules\Loan\Entities\LoanContract;
use Modules\Loan\Entities\LoanRepaymentSchedule;
use Modules\Loan\Entities\LoanTransaction;
use Modules\Loan\Events\LoanStatusChanged;
use Modules\Loan\Events\TransactionUpdated;
use Illuminate\Support\Facades\Http;
use Modules\Branch\Entities\Branch;

class LoanController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('asia/phnom_penh');
        // $this->middleware('auth:api');
        // $this->middleware(['permission:loan.loans.index'])->only(['index', 'get_loans', 'show', 'show_application', 'get_applications']);
        // $this->middleware(['permission:loan.loans.create'])->only(['create', 'create_client_loan', 'store_client_loan', 'store']);
        // $this->middleware(['permission:loan.loans.edit'])->only(['edit', 'edit_client_loan', 'update', 'update_client_loan', 'change_loan_officer']);
        // $this->middleware(['permission:loan.loans.destroy'])->only(['destroy']);
        // $this->middleware(['permission:loan.loans.approve_loan'])->only(['approve_loan', 'undo_approval', 'reject_loan', 'undo_rejection', 'approve_application', 'store_approve_application']);
        // $this->middleware(['permission:loan.loans.disburse_loan'])->only(['disburse_loan', 'undo_disbursement']);
        // $this->middleware(['permission:loan.loans.withdraw_loan'])->only(['withdraw_loan', 'undo_withdrawn']);
        // $this->middleware(['permission:loan.loans.write_off_loan'])->only(['write_off_loan', 'undo_write_off']);
        // $this->middleware(['permission:loan.loans.reschedule_loan'])->only(['reschedule_loan']);
        // $this->middleware(['permission:loan.loans.close_loan'])->only(['close_loan', 'undo_close']);
        // $this->middleware(['permission:loan.loans.calculator'])->only(['calculator']);
        // $this->middleware(['permission:loan.loans.transactions.create'])->only(['create_repayment', 'store_repayment', 'create_loan_linked_charge', 'store_loan_linked_charge']);
        // $this->middleware(['permission:loan.loans.transactions.edit'])->only(['edit_repayment', 'reverse_repayment', 'update_repayment', 'waive_interest', 'waive_charge']);

    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {
        $limit = $request->limit ? $request->limit : 20;
        $status = $request->status;
        $client_id = $request->client_id;
        $loan_officer_id = $request->loan_officer_id;
        $branch_id = $request->branch_id;
        $data = DB::table("loans")
            ->leftJoin("clients", "clients.id", "loans.client_id")->leftJoin("loan_repayment_schedules", "loan_repayment_schedules.loan_id", "loans.id")
            ->leftJoin("loan_products", "loan_products.id", "loans.loan_product_id")->leftJoin("branches", "branches.id", "loans.branch_id")
            ->leftJoin("users", "users.id", "loans.loan_officer_id")
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) loan_officer,loans.id,loans.client_id,loans.principal,loans.applied_amount,loans.disbursed_on_date,loans.expected_maturity_date,loan_products.name loan_product,loans.status,loans.decimals,branches.name branch, SUM(loan_repayment_schedules.principal) total_principal, SUM(loan_repayment_schedules.principal_written_off_derived) principal_written_off_derived, SUM(loan_repayment_schedules.principal_repaid_derived) principal_repaid_derived, SUM(loan_repayment_schedules.interest) total_interest, SUM(loan_repayment_schedules.interest_waived_derived) interest_waived_derived,SUM(loan_repayment_schedules.interest_written_off_derived) interest_written_off_derived,  SUM(loan_repayment_schedules.interest_repaid_derived) interest_repaid_derived,SUM(loan_repayment_schedules.fees) total_fees, SUM(loan_repayment_schedules.fees_waived_derived) fees_waived_derived, SUM(loan_repayment_schedules.fees_written_off_derived) fees_written_off_derived, SUM(loan_repayment_schedules.fees_repaid_derived) fees_repaid_derived,SUM(loan_repayment_schedules.penalties) total_penalties, SUM(loan_repayment_schedules.penalties_waived_derived) penalties_waived_derived, SUM(loan_repayment_schedules.penalties_written_off_derived) penalties_written_off_derived, SUM(loan_repayment_schedules.penalties_repaid_derived) penalties_repaid_derived")->when($status, function ($query) use ($status) {
                $query->where("loans.status", $status);
            })->when($client_id, function ($query) use ($client_id) {
                $query->where("loans.client_id", $client_id);
            })->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where("loans.loan_officer_id", $loan_officer_id);
            })->when($branch_id, function ($query) use ($branch_id) {
                $query->where("loans.branch_id", $branch_id);
            })->groupBy("loans.id")->paginate($limit);
        return response()->json([$data]);
    }
    public function get_loans(Request $request){
        $limit = $request->limit ? $request->limit : 10;
        $loan_officer_id = $request->user_id;
        $branch_id = $request->branch_id;
        $data = Loan::
            Join("clients", "clients.id", "loans.client_id")
            ->Join("users", "users.id", "loans.loan_officer_id")
            ->selectRaw("
            concat(clients.first_name,' ',clients.last_name) client,
            loans.id,
            clients.client_code,
            clients.mobile,
            concat('/storage/uploads/clients/',clients.photo) as photo,
            loans.status,
            loans.disbursed_on_date,
            loans.principal
            ")
            ->where("loans.status",'active')
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where("loans.loan_officer_id", $loan_officer_id);
            })->when($branch_id, function ($query) use ($branch_id) {
                $query->where("loans.branch_id", $branch_id);
            })->groupBy("loans.id")
            ->get();

            $json = [
                "status"=> "success",
                "statusCode"  => "200",
                "message"=> "Login successful",
                "data" => $data
            ];
        return response()->json($json);

    }
    // public function get_clientDisb(Request $request){

    //     $loan_officer_id = $request->user_id;
    //     $branch_id = $request->branch_id;


    //     $client_ids = LoanTransaction::join('loans', 'loans.id', '=', 'loan_transactions.loan_id')
    //     ->where('loan_transactions.reversed', 2)
    //     ->pluck('loans.client_id');

    
    //     // $data = DB::select("
    //     //     SELECT 
    //     //         CONCAT(clients.first_name,' ',clients.last_name) AS name,CAST(clients.id AS SIGNED) AS id,clients.client_code
    //     //     FROM 
    //     //         clients
    //     //     WHERE
    //     //        branch_id='".$branch_id."' AND id NOT IN(SELECT client_id FROM loans WHERE branch_id='".$branch_id."' AND STATUS='active')
    //     //      ORDER BY id DESC
    //     //      ");
    //             // Use the client_ids for further queries
                
    //             $data = DB::table('clients')
    //                 ->select(
    //                     DB::raw("CONCAT(clients.first_name, ' ', clients.last_name) AS name"),
    //                     DB::raw("CAST(clients.id AS SIGNED) AS id"),
    //                     'clients.client_code'
    //                 )
    //                 ->where('clients.branch_id', $branch_id)
    //                 ->whereNotIn('clients.id', function ($query) use ($branch_id) {
    //                     $query->select('client_id')
    //                         ->from('loans')
    //                         ->where('branch_id', $branch_id)
    //                         ->where('status', 'active');
    //                 })
    //                 ->whereNotIn('clients.id', $client_ids) // Exclude clients based on client_ids
    //                 ->orderBy('id', 'desc')
    //                 ->get();

    //         $json = [
    //             "status"=> "success",
    //             "statusCode"  => "200",
    //             "message"=> "Login successful",
    //             "data" => $data
    //         ];
    //     return response()->json($json);

    // }
    public function get_clientDisb(Request $request)
    {
        $loanOfficerId = $request->input('user_id');
        $branchId = $request->input('branch_id');

        // Fetch client IDs from loan transactions where reversed status is 2
        $clientIds = LoanTransaction::join('loans', 'loans.id', '=', 'loan_transactions.loan_id')
            ->where('loan_transactions.reversed', 2)
            ->pluck('loans.client_id')
            ->toArray(); // Convert to array for use in whereNotIn

        // Query to get clients not in active loans and not in fetched client IDs
        $clients = DB::table('clients')
            ->select(
                DB::raw("CONCAT(clients.first_name, ' ', clients.last_name) AS name"),
                DB::raw("CAST(clients.id AS SIGNED) AS id"),
                'clients.client_code'
            )
            ->where('clients.branch_id', $branchId)
            ->whereNotIn('clients.id', function ($query) use ($branchId) {
                $query->select('client_id')
                    ->from('loans')
                    ->where('branch_id', $branchId)
                    ->where('status', 'active');
            })
            ->whereNotIn('clients.id', $clientIds) // Exclude clients based on client IDs from loan transactions
            ->orderBy('id', 'desc')
            ->get();

        // Prepare JSON response
        $response = [
            "status" => "success",
            "statusCode" => 200,
            "message" => "Data fetched successfully",
            "data" => $clients
        ];

        return response()->json($response);
    }
    public function get_loans_repay(Request $request){

        $loan_officer_id = $request->user_id;
        $branch_id = $request->branch_id;

        $data = DB::table("loans")
            ->Join("clients", "clients.id", "loans.client_id")
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) name,CAST(loans.id as nchar(255)) AS id,clients.client_code")
            ->where("loans.status",'active')
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where("loans.loan_officer_id", $loan_officer_id);
            })
            ->where("loans.branch_id", $branch_id)
            ->groupBy("loans.id")->get();

            $json = [
                "status"=> "success",
                "statusCode"  => "200",
                "message"=> "Login successful",
                "data" => $data
            ];
        return response()->json($json);

    }


   

    // get payment 
    public function getProduct_type(){
        $product_type = DB::table("product_type")->get();
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> trans_choice("core::general.successfully_saved", 1),
            "data" => $product_type,
        ];

        return response()->json($json);
    }
    public function getRepaymentFrequencyType(){
        $ReFreType = DB::table("repayment_frequency_type")->orderBy("orders","ASC")->get();
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> trans_choice("core::general.successfully_saved", 1),
            "data" => $ReFreType,
        ];
        return response()->json($json);
    }
    public function get_productsByFrequencyType(Request $request){
        $branch_id = $request->branch_id;
        $loan_products = LoanProduct::selectRaw('cast(id as nchar(225)) as id,name,default_interest_rate as interest_rate,default_principal as principal,cast(default_loan_term as nchar(225)) as loan_term')
        ->where('active', 1)->where('use_app',1)->where('branch_id',$branch_id)->orderBy('name','ASC')->get();
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $loan_products,
            // "first_payment" => $first_payment,
            "textSummary" =>"Disbursement Summary"
        ];

        return response()->json($json);

    }
    
    public function application(Request $request)
    {
        $limit = $request->limit ? $request->limit : 20;
        $status = $request->status;
        $client_id = $request->client_id;
        $branch_id = $request->branch_id;

        $data = DB::table("loan_applications")->leftJoin("clients", "clients.id", "loan_applications.client_id")->leftJoin("loan_products", "loan_products.id", "loan_applications.loan_product_id")->leftJoin("branches", "branches.id", "loan_applications.branch_id")->leftJoin("users", "users.id", "loan_applications.created_by_id")->selectRaw("concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) created_by,loan_applications.id,loan_applications.client_id,loan_products.name loan_product,loan_applications.status,loan_applications.loan_id,branches.name branch,loan_applications.amount,loan_applications.created_at")->when($status, function ($query) use ($status) {
            $query->where("loan_applications.status", $status);
        })->when($client_id, function ($query) use ($client_id) {
            $query->where("loan_applications.client_id", $client_id);
        })->when($branch_id, function ($query) use ($branch_id) {
            $query->where("loan_applications.branch_id", $branch_id);
        })->paginate($limit);
        return response()->json([$data]);
    }
    public function get_custom_fields()
    {
        $custom_fields = CustomField::where('category', 'add_loan')->where('active', 1)->get();
        return response()->json(['data' => $custom_fields]);
    }
    public function get_disburse_list(Request $request){
        $end_date = Date("Y-m-d");
        $loan_officer_id = $request->user_id;
        $data = [];

        if (!empty($end_date)) {
            $data = Loan::join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("villages","villages.village_id","clients.village_id")
                ->Join("users", "loans.loan_officer_id", "users.id")
                ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                    $query->where("loans.created_by_id", $loan_officer_id);
                })
                
                ->where("loans.submitted_on_date",$end_date)
                ->whereIn("loans.status", ['active','approved','submitted'])
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,
            
                cast(loans.client_id as nchar(225)) as client_id,cast(loans.id as nchar(225)) as loan_id,
                clients.client_code,
                (CASE WHEN (loans.account_number IS NULL ) THEN '0' ELSE loans.account_number END) AS account_number,
            
                cast(loans.cycle as nchar(225)) as cycle,cast(loans.loan_term as nchar(225)) as loan_term,
                 concat('/storage/uploads/clients/',clients.photo) as photo,
                loans.applied_amount as principal,villages.name_kh as villages_name")
               
                ->get();

       
            $disburse = DB::select("
                SELECT
                    COUNT(*) AS total_cleint,
                    SUM(IFNULL(s.`applied_amount`,0)) AS disburs
                FROM loans  s  WHERE  s.`status` IN('active','approved','submitted') 
                AND s.created_by_id='".$loan_officer_id."' AND s.`submitted_on_date`='".$end_date."'
            ");
            if(!empty($disburse)){
                if($disburse[0]->disburs==""){
                    $totalDisbursement = "0";
                }else{
                    $totalDisbursement = (String)$disburse[0]->disburs;
                }
                
                $client_total = (String)$disburse[0]->total_cleint;
            }else{
                $totalDisbursement = '0';
                $client_total = '0';

            }
                

        }
        
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalDisbursement"=>$totalDisbursement,
            "totalClient"=>$client_total,
            "textSummary" =>"Disbursement Summary"
        ];
        return response()->json($json);
    }
    public function get_cleints(Request $request){
      
        $branch_id = $request->branch_id;
        $clients = DB::select("
        SELECT 
        cast(c.id as nchar(225)) as id,CONCAT(c.`first_name`,' ',c.`last_name`) AS cleintname,cast(c.branch_id as nchar(225)) as branch_id,
        cast((SELECT count(*) FROM loans s WHERE s.`status` IN('pending','approved','active','submitted') AND s.`branch_id`='".$branch_id."' and s.client_id=c.id) as nchar(225)) as is_active
        FROM `clients` c  WHERE  c.`status`='active' AND c.`branch_id`='".$branch_id."'");

        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => [
                "clients" => $clients,
            ],
        
            // "first_payment" => $first_payment,
            "textSummary" =>"Disbursement Summary"
        ];
        return response()->json($json);

    }
  
    public function get_products(Request $request){
        $branch_id = $request->branch_id;
        $loan_products = LoanProduct::
        selectRaw('cast(id as nchar(225)) as id,name,default_interest_rate as interest_rate,default_principal as principal,
        cast(default_loan_term as nchar(225)) as loan_term')
        ->where('active', 1)->where('use_app',1)->where('branch_id',$branch_id)->orderBy('name','ASC')->get();
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $loan_products,
            // "first_payment" => $first_payment,
            "textSummary" =>"Disbursement Summary"
        ];

        return response()->json($json);

    }
    public function get_product_old(Request $request){
        $branch_id      = $request->branch_id;
        $product_type   = $request->product_type;
        $repayment_type = $request->repayment_type;
        $ccy = $request->ccy;
        if($ccy=="SingingCharacter.khr"){
            $ccys = 2;
        }else{
            $ccys = 1;
        }
        if($repayment_type=="2weeks"){
            $repayment_num  = 2;
            $repayment_type = "weeks";
        }elseif($repayment_type=="weeks"){
            $repayment_num  = 1;
            $repayment_type = "weeks";   
        }
        else{
            $repayment_num  = 1;
        }
        
        $loan_products = 
        LoanProduct::
        // Join("loan_product_linked_charges","loan_product_linked_charges.loan_product_id","loan_products.id")
        // ->Join("loan_charges","loan_charges.id","loan_product_linked_charges.loan_charge_id")
        select('loan_products.id','loan_products.name','loan_products.default_interest_rate as interest_rate','default_principal as principal','default_loan_term as loan_term')
        ->where('loan_products.active', 1)
        ->where('loan_products.branch_id',$branch_id)
        ->where('loan_products.currency_id',$ccys)
        ->where('loan_products.term_type',2)
        // ->where('loan_charges.loan_charge_option_id',8)
        ->where('loan_products.product_type',$product_type)
        ->where('loan_products.repayment_frequency_type',$repayment_type)
        ->where('loan_products.repayment_frequency',$repayment_num)
        ->orderBy('loan_products.name','ASC')->get();

        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => [
                "loan_products" => $loan_products,
               
            ],
        
            // "first_payment" => $first_payment,
            "textSummary" =>"Disbursement Summary"
        ];

        return response()->json($json);

    }
   
    public function get_credit_officer(Request $request)
    { 
        
        $co_name =[];
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->loan_officer_id;
        $user = User::
        where('users.branch_id',$branch_id)
        ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
            $query->where("users.id", $loan_officer_id);
        })
        ->get();
        
        foreach($user as $row){
            $d=[
                'full_name'=> $row->first_name.' '.$row->last_name,
                'id'  => $row->id
            ];
            array_push($co_name,$d);
        }

        // $first_payment =date('Y-m-d', strtotime(' +1 day'));
        
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => [
                "co_name" => $co_name,
            ],
        
            // "first_payment" => $first_payment,
            "textSummary" =>"Disbursement Summary"
        ];

        return response()->json($json);
       }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    // public function store(Request $request)
    // {

    //     $validator = Validator::make($request->all(), [
    //         'client_type' => ['required'],
    //         'fund_id' => ['required'],
    //         'loan_product_id' => ['required'],
    //         'loan_purpose_id' => ['required'],
    //         'client_id' => ['required'],
    //         'applied_amount' => ['required', 'numeric'],
    //         'loan_term' => ['required', 'numeric'],
    //         'repayment_frequency' => ['required', 'numeric'],
    //         'repayment_frequency_type' => ['required'],
    //         'interest_rate' => ['required', 'numeric'],
    //         'expected_disbursement_date' => ['required', 'date'],
    //         'loan_officer_id' => ['required'],
    //         'charges' => ['array'],
    //         'expected_first_payment_date' => ['required', 'date'],
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json(["success" => false, "errors" => $validator->errors()], 400);
    //     } else {
    //         $loan_product = LoanProduct::find($request->loan_product_id);
    //         $client = Client::find($request->client_id);
    //         $loan = new Loan();
    //         $loan->currency_id = $loan_product->currency_id;
    //         $loan->loan_product_id = $loan_product->id;
    //         $loan->client_id = $client->id;
    //         $loan->branch_id = $client->branch_id;
    //         $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
    //         $loan->loan_purpose_id = $request->loan_purpose_id;
    //         $loan->loan_officer_id = $request->loan_officer_id;
    //         $loan->expected_disbursement_date = $request->expected_disbursement_date;
    //         $loan->expected_first_payment_date = $request->expected_first_payment_date;
    //         $loan->fund_id = $request->fund_id;
    //         $loan->created_by_id = Auth::id();
    //         $loan->applied_amount = $request->applied_amount;
    //         $loan->loan_term = $request->loan_term;
    //         $loan->repayment_frequency = $request->repayment_frequency;
    //         $loan->repayment_frequency_type = $request->repayment_frequency_type;
    //         $loan->interest_rate = $request->interest_rate;
    //         $loan->interest_rate_type = $loan_product->interest_rate_type;
    //         $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
    //         $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
    //         $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
    //         $loan->interest_methodology = $loan_product->interest_methodology;
    //         $loan->amortization_method = $loan_product->amortization_method;
    //         $loan->auto_disburse = $loan_product->auto_disburse;
    //         $loan->submitted_on_date = date("Y-m-d");
    //         $loan->submitted_by_user_id = Auth::id();
    //         $loan->save();
    //         //save charges
    //         if (!empty($request->charges)) {
    //             foreach ($request->charges as $key => $value) {
    //                 $loan_charge = LoanCharge::find($key);
    //                 $loan_linked_charge = new LoanLinkedCharge();
    //                 $loan_linked_charge->loan_id = $loan->id;
    //                 $loan_linked_charge->name = $loan_charge->name;
    //                 $loan_linked_charge->loan_charge_id = $key;
    //                 if ($loan_charge->allow_override == 1) {
    //                     $loan_linked_charge->amount = $value;
    //                 } else {
    //                     $loan_linked_charge->amount = $loan_charge->amount;
    //                 }
    //                 $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
    //                 $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
    //                 $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
    //                 $loan_linked_charge->save();
    //             }
    //         }
    //         $loan_history = new LoanHistory();
    //         $loan_history->loan_id = $loan->id;
    //         $loan_history->created_by_id = Auth::id();
    //         $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
    //         $loan_history->action = 'Loan Created';
    //         $loan_history->save();
    //         $loan_officer_history = new LoanOfficerHistory();
    //         $loan_officer_history->loan_id = $loan->id;
    //         $loan_officer_history->created_by_id = Auth::id();
    //         $loan_officer_history->loan_officer_id = $request->loan_officer_id;
    //         $loan_officer_history->start_date = date("Y-m-d");
    //         $loan_officer_history->save();
    //         custom_fields_save_form('add_loan', $request, $loan->id);
    //         //fire loan status changed event
    //         event(new LoanStatusChanged($loan));
    //         return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
    //     }
    // }
  
    public function store_disbursement(Request $request)
    {
        $request->applied_amount=preg_replace('/[ ,]+/', '', trim($request->applied_amount));
        $cycle=DB::table("loans") ->where('loans.client_id',$request->client_id)->whereNotIN('status',['rejected'])->count() + 1;
        $request->validate([
            'loan_product_id' => ['required'],
            'client_id' => ['required'],
            'applied_amount' => ['required'],
            'loan_officer_id' => ['required'],
            'first_payment_date' => ['required', 'date'],
        ]);
        $loan_product = LoanProduct::find($request->loan_product_id);
        $loan_product_charge = LoanProductLinkedCharge::join('loan_charges','loan_charges.id','loan_product_linked_charges.loan_charge_id')
        ->select('loan_charges.id','loan_charges.amount')
        ->where('loan_product_linked_charges.loan_product_id',$request->loan_product_id)
        ->where('loan_charge_type_id',1)
        ->get();
        
            $client = Client::find($request->client_id);
            $product_cycle = Loan::where('loan_product_id',$request->loan_product_id)->count();
            $loan = new Loan();
            $loan->currency_id = $loan_product->currency_id;
            $loan->loan_product_id = $loan_product->id;
            $loan->client_id = $client->id;
            if($loan_product->currency_id==1){
                $loan->decimals = 2;
            }
            $request->loan_purpose_id = 1;
            $loan->branch_id = $client->branch_id;
            $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
            $loan->loan_purpose_id = $request->loan_purpose_id;
            $loan->loan_officer_id = $request->loan_officer_id;
            $loan->expected_disbursement_date =date('Y-m-d');
            $loan->expected_first_payment_date = $request->first_payment_date;
            $loan->fund_id = 1;
            $loan->product_cycle = $product_cycle+1;
            $loan->auto_num = get_loan_num($request->branch_id);
            $loan->cycle = $cycle;
            if($loan_product->paid_onlyint=="true"){
                $loan->principal_frequency = $loan_product->default_loan_term;
            }else{
                $loan->principal_frequency = 1;

            }
            $loan->created_by_id = $request->user_id;
            $loan->applied_amount = $request->applied_amount;
            if($loan->repayment_frequency>1 && $request->repayment_frequency=="weeks"){
                $loan->loan_term = $loan_product->default_loan_term * $loan->repayment_frequency;
            }else{
                $loan->loan_term = $loan_product->default_loan_term;
            }
            
            $loan->repayment_frequency = 1;
            $loan->repayment_frequency_type = $loan_product->repayment_frequency_type;
            if($loan->repayment_frequency=="1" && $loan_product->repayment_frequency_type=="weeks"){
                $loan->interest_rate = $loan_product->default_interest_rate * 4; 
            }
            elseif($loan->repayment_frequency=="2" && $loan_product->repayment_frequency_type=="weeks"){
                $loan->interest_rate = $loan_product->default_interest_rate * 2;
            }
            elseif($loan->repayment_frequency=="1" && $loan_product->repayment_frequency_type=="days"){
                $loan->interest_rate = $loan_product->default_interest_rate * 30;
            }
            else{
                $loan->interest_rate = $loan_product->default_interest_rate;
            }
            if($loan_product->product_type=="Semi-Balloon"){
                $loan->principal_frequency= 6;
            }
            //$loan->interest_rate = $request->interest_rate;
            $loan->interest_rate_type = $loan_product->interest_rate_type;
            $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
            $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
            $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
            $loan->interest_methodology = $loan_product->interest_methodology;
            $loan->amortization_method = $loan_product->amortization_method;
            $loan->auto_disburse = $loan_product->auto_disburse;
            $loan->submitted_on_date = date("Y-m-d");
            $loan->submitted_by_user_id = $request->user_id;
            $loan->save();

            //save charges
           
            if (!empty($loan_product_charge)) {
                foreach ($loan_product_charge as $key) {
                    $loan_charge = LoanCharge::find($key->id);
                
                    $loan_linked_charge = new LoanLinkedCharge();
                    $loan_linked_charge->loan_id = $loan->id;
                    $loan_linked_charge->name = $loan_charge->name;
                    $loan_linked_charge->loan_charge_id = $key->id;
                    
                    if ($loan_charge->allow_override == 1) {
                        $loan_linked_charge->amount = $key->amount;
                    } else {
                        $loan_linked_charge->amount = $loan_charge->amount;
                    }
                    $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                    $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                    $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                    if($loan_charge->type=="fix amount"){
                        $loan_linked_charge->type = "fix amount";
                    }else{
                        $loan_linked_charge->type = "percentage";
                    }
                    
                    $loan_linked_charge->is_calu_principal = $loan_charge->is_calu_principal;                    
                    $loan_linked_charge->save();
                    
                }
            }
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = $request->user_id;
            $loan_history->user = '';
            $loan_history->action = 'Loan Created';
            $loan_history->save();
            $loan_officer_history = new LoanOfficerHistory();
            $loan_officer_history->loan_id = $loan->id;
            $loan_officer_history->created_by_id = $request->user_id;
            $loan_officer_history->loan_officer_id = $request->loan_officer_id;
            $loan_officer_history->start_date = date("Y-m-d");
            $loan_officer_history->save();
            // save contract
            $contract_no = LoanContract::where('contract_type_id',1)->where('branch_id',$request->branch_id)->max("contract_no");
            $contract = new LoanContract();
            $contract->contract_type_id = 1;
            $contract->contract_no = $contract_no+1;
            $contract->name = "កិច្ចសន្យាកម្ចីបរិភោគ";
            $contract->branch_id = $client->branch_id;
            $contract->created_by_id =  $request->user_id;
            $contract->client_id = $client->id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan_product->id;
            $contract->status = 1;
            $contract->save();

            $contract_no = LoanContract::where('contract_type_id',2)->where('branch_id',$request->branch_id)->max("contract_no");
            $contract = new LoanContract();
            $contract->contract_type_id = 2;
            $contract->name = "កិច្ចសន្យាដាក់បញ្ចាំ";
            $contract->branch_id = $client->branch_id;
            $contract->contract_no = $contract_no+1;
            $contract->created_by_id =  $request->user_id;
            $contract->client_id = $client->id;
            $contract->loan_id = $loan->id;
            $contract->loan_product_id = $loan_product->id;
            $contract->status = 1;
            $contract->save();

            custom_fields_save_form('add_loan', $request, $loan->id);
            DB::table("custom_fields_meta")         
            ->where("parent_id",$loan->id)
            ->update(["branch_id"=>$client->branch_id]);
            
            activity()->on($loan)
                ->withProperties(['id' => $loan->id])
                ->log('Create Loan');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            //fire loan status changed event
            event(new LoanStatusChanged($loan));
            $json = [
                "status"=> "success",
                "statusCode"  => "200",
                "message"=> "Login successful"
            ];
        return response()->json($json);

    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'loan_product_id' => ['required'],
            'client_id' => ['required'],
            'applied_amount' => ['required', 'numeric'],
            'loan_term' => ['required', 'numeric'],
            'repayment_frequency' => ['required', 'numeric'],
            'repayment_frequency_type' => ['required'],
            'interest_rate' => ['required', 'numeric'],
            'expected_disbursement_date' => ['required', 'date'],
            'loan_officer_id' => ['required'],
            'charges' => ['array'],
            'expected_first_payment_date' => ['required', 'date'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
        
                if($request->client_type=='group'){

                    $loanGroup = new LoanGroup();
                    $loanGroup->group_name_en = "Group Number";
                    $loanGroup->group_name_kh = "ក្រុមទី";
                    $loanGroup->branch_id= Auth::user()->branch_id;
                    $loanGroup->save();

                    $client_id_array = [];
                    $client_id_array=explode(',',$request->client_id_group);           
                    foreach ($client_id_array as $key => $value) {
                        $loan_product = LoanProduct::find($request->loan_product_id);
                        $client = Client::find($value);

                        $cycle=DB::table("loans")                        
                        ->where('loans.client_id',$value)
                        ->whereNotIN('status',['pending','rejected'])
                        ->count();

                        $product_cycle = Loan::where('loan_product_id',$request->loan_product_id)->count();
                        $loan = new Loan();
                        $loan->currency_id = $loan_product->currency_id;
                        $loan->loan_product_id = $loan_product->id;
                        $loan->client_id = $client->id;
                        if($loan_product->currency_id==1){
                            $loan->decimals = 2;
                        }
                    
                        if($request->loan_purpose_id=="" || $request->loan_purpose_id==null){
                            $request->loan_purpose_id = 1;
                        }
                        $loan->branch_id = $client->branch_id;
                        $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
                        $loan->loan_purpose_id = $request->loan_purpose_id;
                        $loan->loan_officer_id = $request->loan_officer_id;
                        $loan->expected_disbursement_date = $request->expected_disbursement_date;
                        $loan->expected_first_payment_date = $request->expected_first_payment_date;
                        $loan->second_payment_date = $request->second_payment_date;
                        $loan->fund_id = $request->fund_id;
                        $loan->product_cycle = $product_cycle+1;
                        $loan->group_id = $request->group_code;
                        $loan->cycle = $cycle+1;
                        $loan->principal_frequency = $request->principal_frequency;
                        $loan->second_payment_date         = $request->second_payment_date;
                        $loan->created_by_id = Auth::id();
                        $loan->applied_amount = $request->applied_amount;

                        if($loan->repayment_frequency>1 && $request->repayment_frequency=="weeks"){
                            $loan->loan_term = $request->loan_term * $loan->repayment_frequency;
                        }else{
                            $loan->loan_term = $request->loan_term;
                        }
                        
                        $loan->repayment_frequency = $request->repayment_frequency;
                        $loan->repayment_frequency_type = $request->repayment_frequency_type;
                        if($loan->repayment_frequency=="1" && $request->repayment_frequency_type=="weeks"){
                            $loan->interest_rate = $request->interest_rate * 4; 
                        }
                        elseif($loan->repayment_frequency=="2" && $request->repayment_frequency_type=="weeks"){
                            $loan->interest_rate = $request->interest_rate * 2;
                        }
                        elseif($loan->repayment_frequency=="1" && $request->repayment_frequency_type=="days"){
                            $loan->interest_rate = $request->interest_rate * 30;
                        }
                        else{
                            $loan->interest_rate = $request->interest_rate;
                        }

                        $loan->interest_rate_type = $loan_product->interest_rate_type;
                        $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
                        $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
                        $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
                        $loan->interest_methodology = $loan_product->interest_methodology;
                        $loan->amortization_method = $loan_product->amortization_method;
                        $loan->auto_disburse = $loan_product->auto_disburse;
                        $loan->submitted_on_date = date("Y-m-d");
                        if($loan_product->product_type=="Semi-Balloon"){
                            $loan->principal_frequency= 6;
                        }
                    
                        $loan->submitted_by_user_id = Auth::id();
                        $loan->save();
                        //save charges
                        if (!empty($request->charges)) {
                            foreach ($request->charges as $key => $value) {
                                $loan_charge = LoanCharge::find($key);
                            
                                $loan_linked_charge = new LoanLinkedCharge();
                                $loan_linked_charge->loan_id = $loan->id;
                                $loan_linked_charge->name = $loan_charge->name;
                                $loan_linked_charge->loan_charge_id = $key;
                                
                                if ($loan_charge->allow_override == 1) {
                                    $loan_linked_charge->amount = $value;
                                } else {
                                    $loan_linked_charge->amount = $loan_charge->amount;
                                }
                                $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                                $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                                $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                                if($loan_charge->type=="fix amount"){
                                    $loan_linked_charge->type = "fix amount";
                                }else{
                                    $loan_linked_charge->type = "percentage";
                                }
                                
                                $loan_linked_charge->is_calu_principal = $loan_charge->is_calu_principal;
                                $loan_linked_charge->save();
                            }
                        }

                        $loan_history = new LoanHistory();
                        $loan_history->loan_id = $loan->id;
                        $loan_history->created_by_id = Auth::id();
                        $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
                        $loan_history->action = 'Loan Created';
                        $loan_history->save();
                        $loan_officer_history = new LoanOfficerHistory();
                        $loan_officer_history->loan_id = $loan->id;
                        $loan_officer_history->created_by_id = Auth::id();
                        $loan_officer_history->loan_officer_id = $request->loan_officer_id;
                        $loan_officer_history->start_date = date("Y-m-d");
                        $loan_officer_history->save();

                        // save contract
                        $contract_no = LoanContract::where('contract_type_id',1)->where('branch_id',Auth::user()->branch_id)->max("contract_no");
                        $contract = new LoanContract();
                        $contract->contract_type_id = 1;
                        $contract->contract_no = $contract_no+1;
                        $contract->name = "កិច្ចសន្យាកម្ចីបរិភោគ";
                        $contract->branch_id = $client->branch_id;
                        $contract->created_by_id =  Auth::id();
                        $contract->client_id = $client->id;
                        $contract->loan_id = $loan->id;
                        $contract->loan_product_id = $loan_product->id;
                        $contract->status = 1;
                        $contract->save();

                        $contract_no = LoanContract::where('contract_type_id',2)->where('branch_id',Auth::user()->branch_id)->max("contract_no");
                        $contract = new LoanContract();
                        $contract->contract_type_id = 2;
                        $contract->name = "កិច្ចសន្យាដាក់បញ្ចាំ";
                        $contract->branch_id = $client->branch_id;
                        $contract->contract_no = $contract_no+1;
                        $contract->created_by_id =  Auth::id();
                        $contract->client_id = $client->id;
                        $contract->loan_id = $loan->id;
                        $contract->loan_product_id = $loan_product->id;
                        $contract->status = 1;
                        $contract->save();

                        custom_fields_save_form('add_loan', $request, $loan->id);
                        DB::table("custom_fields_meta")         
                        ->where("parent_id",$loan->id)
                        ->update(["branch_id"=>$client->branch_id]);
                        
                        activity()->on($loan)
                            ->withProperties(['id' => $loan->id])
                            ->log('Create Loan');                
                        //fire loan status changed event
                        event(new LoanStatusChanged($loan));
                    }
                    \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
                    return redirect('loan/approval');

                }else{

                    $loan_product = LoanProduct::find($request->loan_product_id);
                    $client = Client::find($request->client_id);
                    $product_cycle = Loan::where('loan_product_id',$request->loan_product_id)->count();
                    $loan = new Loan();
                    $loan->currency_id = $loan_product->currency_id;
                    $loan->loan_product_id = $loan_product->id;
                    $loan->client_id = $client->id;
                    if($loan_product->currency_id==1){
                        $loan->decimals = 2;
                    }
                    if($request->loan_purpose_id=="" || $request->loan_purpose_id==null){
                        $request->loan_purpose_id = 1;
                    }
                    $loan->branch_id = $client->branch_id;
                    $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
                    $loan->loan_purpose_id = $request->loan_purpose_id;
                    $loan->loan_officer_id = $request->loan_officer_id;
                    $loan->expected_disbursement_date = $request->expected_disbursement_date;
                    $loan->second_payment_date = $request->second_payment_date;
                    
                    $loan->expected_first_payment_date = $request->expected_first_payment_date;
                    $loan->fund_id = $request->fund_id;
                    $loan->product_cycle = $product_cycle+1;
                    $loan->auto_num = get_loan_num(Auth::user()->branch_id);
                    $loan->cycle = $request->cycle;
                    $loan->principal_frequency = $request->principal_frequency;
                    
                    $loan->created_by_id = Auth::id();
                    $loan->applied_amount = $request->applied_amount;
                    if($loan->repayment_frequency>1 && $request->repayment_frequency=="weeks"){
                        $loan->loan_term = $request->loan_term * $loan->repayment_frequency;
                    }else{
                        $loan->loan_term = $request->loan_term;
                    }
                    
                    $loan->repayment_frequency = $request->repayment_frequency;
                    $loan->repayment_frequency_type = $request->repayment_frequency_type;
                    if($loan->repayment_frequency=="1" && $request->repayment_frequency_type=="weeks"){
                        $loan->interest_rate = $request->interest_rate * 4; 
                    }
                    elseif($loan->repayment_frequency=="2" && $request->repayment_frequency_type=="weeks"){
                        $loan->interest_rate = $request->interest_rate * 2;
                    }
                    elseif($loan->repayment_frequency=="1" && $request->repayment_frequency_type=="days"){
                        $loan->interest_rate = $request->interest_rate * 30;
                    }
                    else{
                        $loan->interest_rate = $request->interest_rate;
                    }
                    if($loan_product->product_type=="Semi-Balloon"){
                        $loan->principal_frequency= 6;
                    }
                    //$loan->interest_rate = $request->interest_rate;
                    $loan->interest_rate_type = $loan_product->interest_rate_type;
                    $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
                    $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
                    $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
                    $loan->interest_methodology = $loan_product->interest_methodology;
                    $loan->amortization_method = $loan_product->amortization_method;
                    $loan->auto_disburse = $loan_product->auto_disburse;
                    $loan->submitted_on_date = date("Y-m-d");
                    $loan->submitted_by_user_id = Auth::id();
                    
                    $loan->save();
                    //save charges
                    $charges = DB::select("SELECT id FROM `loan_charges` WHERE loan_charge_option_id=7 AND ACTIVE=1 AND loan_charge_type_id=1 AND TYPE='percentage' AND currency_id=2 AND use_app=1 and branch_id='".$loan->branch_id."'");
                    if (!empty($request->charges)) {
                        foreach ($request->charges as $key => $value) {
                            $loan_charge = LoanCharge::find($key);
                        
                            $loan_linked_charge = new LoanLinkedCharge();
                            $loan_linked_charge->loan_id = $loan->id;
                            $loan_linked_charge->name = $loan_charge->name;
                            $loan_linked_charge->loan_charge_id = $key;
                            
                            if ($loan_charge->allow_override == 1) {
                                $loan_linked_charge->amount = $value;
                            } else {
                                $loan_linked_charge->amount = $loan_charge->amount;
                            }
                            $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                            $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                            $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                            if($loan_charge->type=="fix amount"){
                                $loan_linked_charge->type = "fix amount";
                            }else{
                                $loan_linked_charge->type = "percentage";
                            }
                            
                            $loan_linked_charge->is_calu_principal = $loan_charge->is_calu_principal;                    
                            $loan_linked_charge->save();
                        }
                    }
                    $loan_history = new LoanHistory();
                    $loan_history->loan_id = $loan->id;
                    $loan_history->created_by_id = Auth::id();
                    $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
                    $loan_history->action = 'Loan Created';
                    $loan_history->save();
                    $loan_officer_history = new LoanOfficerHistory();
                    $loan_officer_history->loan_id = $loan->id;
                    $loan_officer_history->created_by_id = Auth::id();
                    $loan_officer_history->loan_officer_id = $request->loan_officer_id;
                    $loan_officer_history->start_date = date("Y-m-d");
                    $loan_officer_history->save();
                    // save contract
                    $contract_no = LoanContract::where('contract_type_id',1)->where('branch_id',Auth::user()->branch_id)->max("contract_no");
                    $contract = new LoanContract();
                    $contract->contract_type_id = 1;
                    $contract->contract_no = $contract_no+1;
                    $contract->name = "កិច្ចសន្យាកម្ចីបរិភោគ";
                    $contract->branch_id = $client->branch_id;
                    $contract->created_by_id =  Auth::id();
                    $contract->client_id = $client->id;
                    $contract->loan_id = $loan->id;
                    $contract->loan_product_id = $loan_product->id;
                    $contract->status = 1;
                    $contract->save();

                    $contract_no = LoanContract::where('contract_type_id',2)->where('branch_id',Auth::user()->branch_id)->max("contract_no");
                    $contract = new LoanContract();
                    $contract->contract_type_id = 2;
                    $contract->name = "កិច្ចសន្យាដាក់បញ្ចាំ";
                    $contract->branch_id = $client->branch_id;
                    $contract->contract_no = $contract_no+1;
                    $contract->created_by_id =  Auth::id();
                    $contract->client_id = $client->id;
                    $contract->loan_id = $loan->id;
                    $contract->loan_product_id = $loan_product->id;
                    $contract->status = 1;
                    $contract->save();

                    custom_fields_save_form('add_loan', $request, $loan->id);
                    DB::table("custom_fields_meta")         
                    ->where("parent_id",$loan->id)
                    ->update(["branch_id"=>$client->branch_id]);
                    
                    activity()->on($loan)
                        ->withProperties(['id' => $loan->id])
                        ->log('Create Loan');
                    \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
                    //fire loan status changed event
                    event(new LoanStatusChanged($loan));
                    return redirect('loan/' . $loan->id . '/show');
                }
            event(new LoanStatusChanged($loan));
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }
    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show_application($id)
    {

        $loan_application = LoanApplication::with('client')->with('loan_product')->find($id);
        return response()->json(['data' => $loan_application]);
    }

    public function show($id)
    {

        $loan = Loan::with('repayment_schedules')->with('transactions')->with('charges')->with('client')->with('loan_product')->with('notes')->with('guarantors')->with('files')->with('collateral')->with('collateral.collateral_type')->with('notes.created_by')->find($id);
        $custom_fields = custom_fields_build_data_for_json(CustomField::where('category', 'add_loan')->where('active', 1)->get(), $loan);
        $loan->custom_fields = $custom_fields;
        return response()->json(['data' => $loan]);
    }


    public function edit($id)
    {

        $loan = Loan::with('repayment_schedules')->with('transactions')->with('charges')->with('client')->with('loan_product')->with('notes')->with('guarantors')->with('files')->with('collateral')->with('collateral.collateral_type')->with('notes.created_by')->find($id);
        $custom_fields = custom_fields_build_data_for_json(CustomField::where('category', 'add_loan')->where('active', 1)->get(), $loan);
        $loan->custom_fields = $custom_fields;
        return response()->json(['data' => $loan]);
    }

    public function update(Request $request, $id)
    {


        $loan_product = LoanProduct::find($request->loan_product_id);
        $loan = Loan::find($id);
        $validator = Validator::make($request->all(), [
            'fund_id' => ['required'],
            'loan_product_id' => ['required'],
            'loan_purpose_id' => ['required'],
            'applied_amount' => ['required', 'numeric'],
            'loan_term' => ['required', 'numeric'],
            'repayment_frequency' => ['required', 'numeric'],
            'repayment_frequency_type' => ['required'],
            'interest_rate' => ['required', 'numeric'],
            'expected_disbursement_date' => ['required', 'date'],
            'loan_officer_id' => ['required'],
            'charges' => ['array'],
            'expected_first_payment_date' => ['required', 'date'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan->loan_purpose_id = $request->loan_purpose_id;
            $loan->loan_officer_id = $request->loan_officer_id;
            $loan->expected_disbursement_date = $request->expected_disbursement_date;
            $loan->expected_first_payment_date = $request->expected_first_payment_date;
            $loan->fund_id = $request->fund_id;
            $loan->applied_amount = $request->applied_amount;
            $loan->loan_term = $request->loan_term;
            $loan->repayment_frequency = $request->repayment_frequency;
            $loan->repayment_frequency_type = $request->repayment_frequency_type;
            $loan->interest_rate = $request->interest_rate;
            $loan->interest_rate_type = $loan_product->interest_rate_type;
            $loan->save();
            //save charges
            LoanLinkedCharge::where('loan_id', $id)->delete();
            if (!empty($request->charges)) {
                foreach ($request->charges as $key => $value) {
                    $loan_charge = LoanCharge::find($key);
                    $loan_linked_charge = new LoanLinkedCharge();
                    $loan_linked_charge->loan_id = $loan->id;
                    $loan_linked_charge->name = $loan_charge->name;
                    $loan_linked_charge->loan_charge_id = $key;
                    if ($loan_charge->allow_override == 1) {
                        $loan_linked_charge->amount = $value;
                    } else {
                        $loan_linked_charge->amount = $loan_charge->amount;
                    }
                    $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                    $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                    $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                    $loan_linked_charge->save();
                }
            }
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function approve_loan(Request $request, $id)
    {


        $validator = Validator::make($request->all(), [
            'approved_on_date' => ['required', 'date'],
            'approved_amount' => ['required', 'numeric'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan = Loan::find($id);
            $previous_status = $loan->status;
            $loan->approved_by_user_id = Auth::id();
            $loan->approved_amount = $request->approved_amount;
            $loan->approved_on_date = $request->approved_on_date;
            $loan->status = 'approved';
            $loan->approved_notes = $request->approved_notes;
            $loan->save();
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Approved';
            $loan_history->save();
            //fire loan status changed event
            event(new LoanStatusChanged($loan, $previous_status));
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function undo_approval(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->approved_by_user_id = null;
        $loan->approved_amount = null;
        $loan->approved_on_date = null;
        $loan->status = 'submitted';
        $loan->approved_notes = null;
        $loan->save();
        $loan_history = new LoanHistory();
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $loan_history->action = 'Loan Unapproved';
        $loan_history->save();
        //fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

    }

    public function reject_loan(Request $request, $id)
    {


        $validator = Validator::make($request->all(), [
            'rejected_notes' => ['required'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan = Loan::find($id);
            $previous_status = $loan->status;
            $loan->rejected_by_user_id = Auth::id();
            $loan->rejected_on_date = date("Y-m-d");
            $loan->status = 'rejected';
            $loan->rejected_notes = $request->rejected_notes;
            $loan->save();
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Rejected';
            $loan_history->save();
            //fire loan status changed event
            event(new LoanStatusChanged($loan, $previous_status));
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function undo_rejection(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->rejected_by_user_id = null;
        $loan->rejected_on_date = null;
        $loan->status = 'submitted';
        $loan->rejected_notes = null;
        $loan->save();
        $loan_history = new LoanHistory();
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $loan_history->action = 'Loan Unrejected';
        $loan_history->save();
        //fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

    }

    public function withdraw_loan(Request $request, $id)
    {

        $request->validate([
            'withdrawn_notes' => ['required'],
        ]);
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan = Loan::find($id);
            $previous_status = $loan->status;
            $loan->withdrawn_by_user_id = Auth::id();
            $loan->withdrawn_on_date = date("Y-m-d");
            $loan->status = 'withdrawn';
            $loan->withdrawn_notes = $request->withdrawn_notes;
            $loan->save();
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Withdrawn';
            $loan_history->save();
            //fire loan status changed event
            event(new LoanStatusChanged($loan, $previous_status));
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function undo_withdrawn(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->withdrawn_by_user_id = null;
        $loan->withdrawn_on_date = null;
        $loan->status = 'submitted';
        $loan->withdrawn_notes = null;
        $loan->save();
        $loan_history = new LoanHistory();
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $loan_history->action = 'Loan Unwithdrawn';
        $loan_history->save();
        //fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

    }

    public function write_off_loan(Request $request, $id)
    {


        $validator = Validator::make($request->all(), [
            'written_off_on_date' => ['required'],
            'written_off_notes' => ['required'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan = Loan::with('repayment_schedules')->find($id);
            $principal = $loan->repayment_schedules->sum('principal') - $loan->repayment_schedules->sum('principal_written_off_derived') - $loan->repayment_schedules->sum('principal_repaid_derived');
            $interest = $loan->repayment_schedules->sum('interest') - $loan->repayment_schedules->sum('interest_written_off_derived') - $loan->repayment_schedules->sum('interest_repaid_derived') - $loan->repayment_schedules->sum('interest_waived_derived');
            $fees = $loan->repayment_schedules->sum('fees') - $loan->repayment_schedules->sum('fees_written_off_derived') - $loan->repayment_schedules->sum('fees_repaid_derived') - $loan->repayment_schedules->sum('fees_waived_derived');
            $penalties = $loan->repayment_schedules->sum('penalties') - $loan->repayment_schedules->sum('penalties_written_off_derived') - $loan->repayment_schedules->sum('penalties_repaid_derived') - $loan->repayment_schedules->sum('penalties_waived_derived');
            $balance = $principal + $interest + $fees + $penalties;
            $previous_status = $loan->status;
            $loan->written_off_by_user_id = Auth::id();
            $loan->written_off_on_date = date("Y-m-d");
            $loan->status = 'written_off';
            $loan->written_off_notes = $request->written_off_notes;
            $loan->save();
            $loan_transaction = new LoanTransaction();
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->name = trans_choice('loan::general.write_off', 1);
            $loan_transaction->loan_transaction_type_id = 6;
            $loan_transaction->submitted_on = $loan->written_off_on_date;
            $loan_transaction->created_on = date("Y-m-d");
            $loan_transaction->amount = $balance;
            $loan_transaction->credit = $balance;
            $loan_transaction->save();
            //check if accounting is enabled
            if ($loan->loan_product->accounting_rule == "cash" || $loan->loan_product->accounting_rule == "accrual_periodic" || $loan->loan_product->accounting_rule == "accrual_upfront") {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = 'L' . $loan_transaction->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
                $journal_entry->transaction_type = 'loan_write_off';
                $journal_entry->date = $loan->written_off_on_date;
                $date = explode('-', $loan->written_off_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $balance;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = 'L' . $loan_transaction->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->losses_written_off_chart_of_account_id;
                $journal_entry->transaction_type = 'loan_write_off';
                $journal_entry->date = $loan->written_off_on_date;
                $date = explode('-', $loan->written_off_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $balance;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();

            }
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Written off';
            $loan_history->save();
            event(new TransactionUpdated($loan));
            //fire loan status changed event
            event(new LoanStatusChanged($loan, $previous_status));
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function undo_write_off(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->written_off_by_user_id = null;
        $loan->written_off_on_date = null;
        $loan->status = 'active';
        $loan->written_off_notes = null;
        $loan->save();
        foreach (LoanTransaction::where('loan_id', $loan->id)->where('loan_transaction_type_id', 6)->where('reversed', 0)->get() as $key) {
            $key->amount = 0;
            $key->debit = $key->credit;
            $key->reversed = 1;
            $key->save();
        }
        $loan_history = new LoanHistory();
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $loan_history->action = 'Loan Unwritten off';
        $loan_history->save();
        event(new TransactionUpdated($loan));
        //fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

    }

    public function change_loan_officer(Request $request, $id)
    {


        $validator = Validator::make($request->all(), [
            'loan_officer_id' => ['required'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan = Loan::find($id);
            $previous_loan_officer_id = $loan->loan_officer_id;
            $loan->loan_officer_id = $request->loan_officer_id;
            $loan->save();
            if ($previous_loan_officer_id != $request->loan_officer_id) {
                $previous_loan_officer = LoanOfficerHistory::where('loan_id', $loan->id)->where('loan_officer_id', $request->loan_officer_id)->where('end_date', '')->first();
                if (!empty($previous_loan_officer)) {
                    $previous_loan_officer->end_date = date("Y-m-d");
                    $previous_loan_officer->save();
                }
                $loan_officer_history = new LoanOfficerHistory();
                $loan_officer_history->loan_id = $loan->id;
                $loan_officer_history->created_by_id = Auth::id();
                $loan_officer_history->loan_officer_id = $request->loan_officer_id;
                $loan_officer_history->start_date = date("Y-m-d");
                $loan_officer_history->save();
            }
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function disburse_loan(Request $request, $id)
    {


        $validator = Validator::make($request->all(), [
            'disbursed_on_date' => ['required', 'date'],
            'first_payment_date' => ['required', 'date', 'after:disbursed_on_date'],
            'payment_type_id' => ['required'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan = Loan::find($id);
            if ($loan->status != 'approved') {
                return response()->json(['data' => $loan, "message" => trans_choice('loan::general.loan', 1) . ' ' . trans_choice('core::general.not', 1) . ' ' . trans_choice('loan::general.approved', 1), "success" => false]);
            }
            //payment details
            $payment_detail = new PaymentDetail();
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id = $request->payment_type_id;
            $payment_detail->transaction_type = 'loan_transaction';
            $payment_detail->cheque_number = $request->cheque_number;
            $payment_detail->receipt = $request->receipt;
            $payment_detail->account_number = $request->account_number;
            $payment_detail->bank_name = $request->bank_name;
            $payment_detail->routing_code = $request->routing_code;
            $payment_detail->save();
            $previous_status = $loan->status;
            $loan->approved_by_user_id = Auth::id();
            $loan->disbursed_on_date = $request->disbursed_on_date;
            $loan->first_payment_date = $request->first_payment_date;
            $loan->principal = $loan->approved_amount;
            $loan->status = 'active';

            //prepare loan schedule
            //determine interest rate
            $interest_rate = determine_period_interest_rate($loan->interest_rate, $loan->repayment_frequency_type, $loan->interest_rate_type);
            $balance = round($loan->principal, $loan->decimals);
            $period = ($loan->loan_term / $loan->repayment_frequency);
            $payment_from_date = $request->disbursed_on_date;
            $next_payment_date = $request->first_payment_date;
            $total_principal = 0;
            $total_interest = 0;

            for ($i = 1; $i <= $period; $i++) {
                $loan_repayment_schedule = new LoanRepaymentSchedule();
                $loan_repayment_schedule->created_by_id = Auth::id();
                $loan_repayment_schedule->loan_id = $loan->id;
                $loan_repayment_schedule->installment = $i;
                $loan_repayment_schedule->due_date = $next_payment_date;
                $loan_repayment_schedule->from_date = $payment_from_date;
                $date = explode('-', $next_payment_date);
                $loan_repayment_schedule->month = $date[1];
                $loan_repayment_schedule->year = $date[0];
                //determine which method to use
                //flat  method
                if ($loan->interest_methodology == 'flat') {
                    $principal = round($loan->principal / $period, $loan->decimals);
                    $interest = round($interest_rate * $loan->principal, $loan->decimals);
                    if ($loan->grace_on_interest_charged >= $i) {
                        $loan_repayment_schedule->interest = 0;
                    } else {
                        $loan_repayment_schedule->interest = $interest;
                    }
                    if ($i == $period) {
                        //account for values lost during rounding
                        $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                    } else {
                        $loan_repayment_schedule->principal = $principal;
                    }
                    //determine next balance
                    $balance = ($balance - $principal);
                }
                //reducing balance
                if ($loan->interest_methodology == 'declining_balance') {
                    if ($loan->amortization_method == 'equal_installments') {
                        $amortized_payment = round(determine_amortized_payment($interest_rate, $loan->principal, $period), $loan->decimals);
                        //determine if we have grace period for interest
                        $interest = round($interest_rate * $balance, $loan->decimals);
                        $principal = round(($amortized_payment - $interest), $loan->decimals);
                        if ($loan->grace_on_interest_charged >= $i) {
                            $loan_repayment_schedule->interest = 0;
                        } else {
                            $loan_repayment_schedule->interest = $interest;
                        }
                        if ($i == $period) {
                            //account for values lost during rounding
                            $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                        } else {
                            $loan_repayment_schedule->principal = $principal;
                        }
                        //determine next balance
                        $balance = ($balance - $principal);
                    }
                    if ($loan->amortization_method == 'equal_principal_payments') {
                        $principal = round($loan->principal / $period, $loan->decimals);
                        //determine if we have grace period for interest
                        $interest = round($interest_rate * $balance, $loan->decimals);
                        if ($loan->grace_on_interest_charged >= $i) {
                            $loan_repayment_schedule->interest = 0;
                        } else {
                            $loan_repayment_schedule->interest = $interest;
                        }
                        if ($i == $period) {
                            //account for values lost during rounding
                            $loan_repayment_schedule->principal = round($balance, $loan->decimals);
                        } else {
                            $loan_repayment_schedule->principal = $principal;
                        }
                        //determine next balance
                        $balance = ($balance - $principal);
                    }

                }
                $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format("Y-m-d");
                $next_payment_date = Carbon::parse($next_payment_date)->add($loan->repayment_frequency, $loan->repayment_frequency_type)->format("Y-m-d");
                $total_principal = $total_principal + $loan_repayment_schedule->principal;
                $total_interest = $total_interest + $loan_repayment_schedule->interest;
                $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest;
                $loan_repayment_schedule->save();
            }
            $loan->expected_maturity_date = $next_payment_date;
            $loan->principal_disbursed_derived = $total_principal;
            $loan->interest_disbursed_derived = $total_interest;

            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Disbursed';
            $loan_history->save();
            //add disbursal transaction
            $loan_transaction = new LoanTransaction();
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->branch_id = $loan->branch_id;
            $loan_transaction->payment_detail_id = $payment_detail->id;
            $loan_transaction->name = trans_choice('loan::general.disbursement', 1);
            $loan_transaction->loan_transaction_type_id = 1;
            $loan_transaction->submitted_on = $loan->disbursed_on_date;
            $loan_transaction->created_on = date("Y-m-d");
            $loan_transaction->amount = $loan->principal;
            $loan_transaction->debit = $loan->principal;
            $disbursal_transaction_id = $loan_transaction->id;
            $loan_transaction->save();
            //add interest transaction
            $loan_transaction = new LoanTransaction();
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->branch_id = $loan->branch_id;
            $loan_transaction->name = trans_choice('loan::general.interest', 1) . ' ' . $loan_transaction->name = trans_choice('loan::general.applied', 1);
            $loan_transaction->loan_transaction_type_id = 11;
            $loan_transaction->submitted_on = $loan->disbursed_on_date;
            $loan_transaction->created_on = date("Y-m-d");
            $loan_transaction->amount = $total_interest;
            $loan_transaction->debit = $total_interest;
            $loan_transaction->save();
            $installment_fees = 0;
            $disbursement_fees = 0;
            foreach ($loan->charges as $key) {
                //disbursement
                if ($key->loan_charge_type_id == 1) {
                    if ($key->loan_charge_option_id == 1) {
                        $key->calculated_amount = $key->amount;
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 2) {
                        $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 3) {
                        $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 4) {
                        $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 5) {
                        $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 6) {
                        $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 7) {
                        $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                        $key->amount_paid_derived = $key->calculated_amount;
                        $key->is_paid = 1;
                        $disbursement_fees = $disbursement_fees + $key->calculated_amount;
                    }
                }
                //installment_fee
                if ($key->loan_charge_type_id == 3) {
                    if ($key->loan_charge_option_id == 1) {
                        $key->calculated_amount = $key->amount;
                        $installment_fees = $installment_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 2) {
                        $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                        $installment_fees = $installment_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 3) {
                        $key->calculated_amount = round(($key->amount * ($total_interest + $total_principal) / 100), $loan->decimals);
                        $installment_fees = $installment_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 4) {
                        $key->calculated_amount = round(($key->amount * $total_interest / 100), $loan->decimals);
                        $installment_fees = $installment_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 5) {
                        $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                        $installment_fees = $installment_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 6) {
                        $key->calculated_amount = round(($key->amount * $total_principal / 100), $loan->decimals);
                        $installment_fees = $installment_fees + $key->calculated_amount;
                    }
                    if ($key->loan_charge_option_id == 7) {
                        $key->calculated_amount = round(($key->amount * $loan->principal / 100), $loan->decimals);
                        $installment_fees = $installment_fees + $key->calculated_amount;
                    }
                    //create transaction
                    $loan_transaction = new LoanTransaction();
                    $loan_transaction->created_by_id = Auth::id();
                    $loan_transaction->loan_id = $loan->id;
                    $loan_transaction->branch_id = $loan->branch_id;
                    $loan_transaction->name = trans_choice('loan::general.fee', 1) . ' ' . $loan_transaction->name = trans_choice('loan::general.applied', 1);
                    $loan_transaction->loan_transaction_type_id = 10;
                    $loan_transaction->submitted_on = $loan->disbursed_on_date;
                    $loan_transaction->created_on = date("Y-m-d");
                    $loan_transaction->amount = $key->calculated_amount;
                    $loan_transaction->debit = $key->calculated_amount;
                    $loan_transaction->reversible = 1;
                    $loan_transaction->save();
                    $key->loan_transaction_id = $loan_transaction->id;
                    $key->save();
                    //add the charges to the schedule
                    foreach ($loan->repayment_schedules as $loan_repayment_schedule) {
                        if ($key->loan_charge_option_id == 2) {
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->principal / 100), $loan->decimals);
                        } elseif ($key->loan_charge_option_id == 3) {
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * ($loan_repayment_schedule->interest + $loan_repayment_schedule->principal) / 100), $loan->decimals);
                        } elseif ($key->loan_charge_option_id == 4) {
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + round(($key->amount * $loan_repayment_schedule->interest / 100), $loan->decimals);
                        } else {
                            $loan_repayment_schedule->fees = $loan_repayment_schedule->fees + $key->calculated_amount;
                        }
                        $loan_repayment_schedule->total_due = $loan_repayment_schedule->principal + $loan_repayment_schedule->interest + $loan_repayment_schedule->fees;
                        $loan_repayment_schedule->save();
                    }
                }

            }
            if ($disbursement_fees > 0) {
                $loan_transaction = new LoanTransaction();
                $loan_transaction->created_by_id = Auth::id();
                $loan_transaction->loan_id = $loan->id;
                $loan_transaction->branch_id = $loan->branch_id;
                $loan_transaction->name = trans_choice('loan::general.disbursement', 1) . ' ' . $loan_transaction->name = trans_choice('loan::general.charge', 2);
                $loan_transaction->loan_transaction_type_id = 5;
                $loan_transaction->submitted_on = $loan->disbursed_on_date;
                $loan_transaction->created_on = date("Y-m-d");
                $loan_transaction->amount = $disbursement_fees;
                $loan_transaction->credit = $disbursement_fees;
                $loan_transaction->fees_repaid_derived = $disbursement_fees;
                $loan_transaction->save();
                $disbursement_fees_transaction_id = $loan_transaction->id;
            }
            $loan->disbursement_charges = $disbursement_fees;
            $loan->save();
            //check if accounting is enabled
            if ($loan->loan_product->accounting_rule == "cash" || $loan->loan_product->accounting_rule == "accrual_periodic" || $loan->loan_product->accounting_rule == "accrual_upfront") {
                //loan disbursal
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = 'L' . $disbursal_transaction_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'loan_disbursement';
                $journal_entry->date = $loan->disbursed_on_date;
                $date = explode('-', $loan->disbursed_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $loan->principal;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = Auth::id();
                $journal_entry->transaction_number = 'L' . $disbursal_transaction_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
                $journal_entry->transaction_type = 'loan_disbursement';
                $journal_entry->date = $loan->disbursed_on_date;
                $date = explode('-', $loan->disbursed_on_date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $loan->principal;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //
                if ($disbursement_fees > 0) {
                    //credit account
                    $journal_entry = new JournalEntry();
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->transaction_number = 'L' . $disbursement_fees_transaction_id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                    $journal_entry->transaction_type = 'repayment_at_disbursement';
                    $journal_entry->date = $loan->disbursed_on_date;
                    $date = explode('-', $loan->disbursed_on_date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->credit = $loan->principal;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                    //debit account
                    $journal_entry = new JournalEntry();
                    $journal_entry->created_by_id = Auth::id();
                    $journal_entry->transaction_number = 'L' . $disbursement_fees_transaction_id;
                    $journal_entry->payment_detail_id = $payment_detail->id;
                    $journal_entry->branch_id = $loan->branch_id;
                    $journal_entry->currency_id = $loan->currency_id;
                    $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                    $journal_entry->transaction_type = 'repayment_at_disbursement';
                    $journal_entry->date = $loan->disbursed_on_date;
                    $date = explode('-', $loan->disbursed_on_date);
                    $journal_entry->month = $date[1];
                    $journal_entry->year = $date[0];
                    $journal_entry->debit = $loan->principal;
                    $journal_entry->reference = $loan->id;
                    $journal_entry->save();
                }
            }
            //fire loan status changed event
            event(new LoanStatusChanged($loan, $previous_status));
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function undo_disbursement(Request $request, $id)
    {

        $loan = Loan::find($id);
        $previous_status = $loan->status;
        $loan->disbursed_by_user_id = null;
        $loan->disbursed_on_date = null;
        $loan->status = 'approved';
        $loan->disbursed_notes = null;
        $loan->save();
        //destroy loan repayment schedules
        LoanLinkedCharge::where('loan_id', $loan->id)->update(["loan_transaction_id" => null]);
        LoanRepaymentSchedule::where('loan_id', $loan->id)->delete();
        LoanTransaction::where('loan_id', $loan->id)->delete();
        //reverse journal entries
        JournalEntry::whereIn('transaction_type', ['repayment_at_disbursement', 'loan_disbursement', 'loan_repayment'])->where('reference', $loan->id)->update(["reversed" => 1]);
        $loan_history = new LoanHistory();
        $loan_history->loan_id = $loan->id;
        $loan_history->created_by_id = Auth::id();
        $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $loan_history->action = 'Loan Undisbursed';
        $loan_history->save();

        //fire loan status changed event
        event(new LoanStatusChanged($loan, $previous_status));
        return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }

    //transactions
    public function show_transaction($id)
    {
        $loan_transaction = LoanTransaction::with('payment_detail')->with('loan')->find($id);
        return response()->json(['data' => $loan_transaction]);
    }


    //schedules
    public function email_schedule($id)
    {
        $loan = Loan::with('repayment_schedules')->find($id);
        //return theme_view('loan::loan_schedule.email', compact('loan'));
    }
    public function writtenoff_store(Request $request)
    {

        // $request->validate([
        //     'amount' => ['required', 'numeric'],
        //     'date' => ['required', 'date'],
        //     'payment_type_id' => ['required'],
        // ]);
        $loan = Loan::with('loan_product')        
        ->where('loans.id',$request->loan_id)
        ->where('status','written_off')
        ->first();
        
        
        $transaction_number = uniqid();
        //payment details
        $payment_detail = new PaymentDetail();
        $payment_detail->created_by_id = $request->userId;
        $payment_detail->payment_type_id = 1;
        $payment_detail->transaction_type = 'loan_transaction';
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
        $loan_transaction->loan_transaction_type_id = 8;
        $loan_transaction->submitted_on = $request->date;
        $loan_transaction->created_on = date("Y-m-d");
        $loan_transaction->amount = $request->amount;
        $loan_transaction->credit = $request->amount;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->save();

        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Create Loan Repayment');

        //fire transaction updated event
        event(new TransactionUpdated($loan));

        // //check if accounting is enabled
        $loan_transaction_je = LoanTransaction::where('loan_id',$loan->id)->where('payment_detail_id',$payment_detail->id)->first();
        
        if ($loan->loan_product->accounting_rule == "cash" || $loan->loan_product->accounting_rule == "accrual_periodic" || $loan->loan_product->accounting_rule == "accrual_upfront") {
        
             //credit account
             $journal_entry = new JournalEntry();
             $journal_entry->created_by_id = Auth::id();
             $journal_entry->payment_detail_id = $payment_detail->id;
             $journal_entry->transaction_number = $transaction_number;
             $journal_entry->client_id = $request->client_id;
             $journal_entry->branch_id = $loan->branch_id;
             $journal_entry->currency_id = $loan->currency_id;
             $journal_entry->chart_of_account_id = $loan->loan_product->income_from_recovery_chart_of_account_id;
             $journal_entry->transaction_type = 'Repayment';
             $journal_entry->date = $request->date;
             $date = explode('-', $request->date);
             $journal_entry->month = $date[1];
             $journal_entry->year = $date[0];
             $journal_entry->credit = $request->amount;
             $journal_entry->reference = $loan->id;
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
             $journal_entry->debit = $request->amount;
             $journal_entry->reference = $loan->id;
             $journal_entry->save();
        }

        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful"
        ];
        return response()->json($json);
        
    }
    public function store_repayment(Request $request)
    {
       
        $request->validate([
            'loan_id' => ['required'],
        ]);
        $request->date = Date("Y-m-d");
        $loan = Loan::with('loan_product')        
        ->where('loans.id',$request->loan_id)
        ->where('status','active')
        ->first();
        
        $TotalRequiredToClose = loan::
            selectRaw("GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding")
            ->where('status','active')
            ->where('id',$request->loan_id)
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
        $amount_penalty = 0;
        
        $amount=$request->amount;
        $amount_penalty=$request->amount_penalty;
        DB::beginTransaction();
        try{
        $transaction_number = uniqid();
        //payment details
        $payment_detail = new PaymentDetail();
        $payment_detail->created_by_id = $request->created_by_id;
        $payment_detail->payment_type_id = $request->payment_type_id;

        if($loan->currency_id==2){
           $payment_detail->amount_khr = $amount;
           $payment_detail->amount_usd = 0;
           $payment_detail->penalty_khr = $amount_penalty;
           $payment_detail->penalty_usd = 0;

        }else{
            $payment_detail->amount_khr = 0;
           $payment_detail->amount_usd = $amount;
           $payment_detail->penalty_khr = 0;
           $payment_detail->penalty_usd = $amount_penalty;
        }

        $payment_detail->buy_rate = $buys_rate;
        $payment_detail->sale_rate = $sale_rate;
        $payment_detail->transaction_type = 'loan_transaction';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number =$loan->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->description = $request->description;
        $payment_detail->collect_by_id = $request->user_id;
        $payment_detail->save();

        $loan_transaction = new LoanTransaction();
        $loan_transaction->created_by_id = $request->created_by_id;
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
        $loan_transaction->description = $request->description;
        $loan_transaction->gateway_id = $request->gateway_id;
        $loan_transaction->unpost_transaction = $transaction_number;
        $loan_transaction->save();


        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Create Loan Repayment');

        //fire transaction updated event
        event(new TransactionUpdated($loan));

        // //check if accounting is enabled
        $loan_transaction_je = LoanTransaction::where('loan_id',$loan->id)->where('payment_detail_id',$payment_detail->id)->first();
       
        if ($loan->loan_product->accounting_rule == "cash" || $loan->loan_product->accounting_rule == "accrual_periodic" || $loan->loan_product->accounting_rule == "accrual_upfront") {
            //loan disbursal
            //credit account
            if($loan_transaction_je->principal_repaid_derived>0){
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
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
                $journal_entry->created_by_id = $loan->loan_officer_id;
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
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }
            if($amount_penalty>0){
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->credit =  $amount_penalty;
                //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id =$loan->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->debit =  $amount_penalty;
                //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();

            }
           
            if ($loan_transaction_je->interest_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->interest_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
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
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->debit = $loan_transaction_je->interest_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }

            if ($loan_transaction_je->penalties_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->year = $date[0];

                // $journal_entry->credit = $loan->principal;
                // if($repayment->penalties_amount>0){
                //     $journal_entry->credit =  $repayment->penalties_amount;
                // }
                $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();

                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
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
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // if($repayment->penalties_amount>0){
                //     $journal_entry->credit =  $repayment->penalties_amount;
                // }
                $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }

            if ($loan_transaction_je->fees_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = $request->date;
                $date = explode('-', $request->date);
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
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
                $journal_entry->debit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }
             //
             // check amount payment > totoal requrid to closed
             if($amount > $TotalRequiredToClose->total_outstanding){
                $amount = $amount - $TotalRequiredToClose->total_outstanding;
                 //credit account
                 $journal_entry = new JournalEntry();
                 $journal_entry->created_by_id = $loan->loan_officer_id;
                 $journal_entry->payment_detail_id = $payment_detail->id;
                 $journal_entry->transaction_number = $transaction_number;
                 $journal_entry->client_id = $loan->client_id;
                 $journal_entry->branch_id = $loan->branch_id;
                 $journal_entry->currency_id = $loan->currency_id;
                 $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                 $journal_entry->transaction_type = 'Repayment';
                 $journal_entry->date = $request->date;
                 $date = explode('-', $request->date);
                 $journal_entry->month = $date[1];
                 $journal_entry->year = $date[0];
                 $journal_entry->credit =  $amount;
                 $journal_entry->reversed = 2;
                 $journal_entry->unpost_transaction = $transaction_number;
                 //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                 $journal_entry->reference = $loan->id;
                 $journal_entry->save();
                 //debit account
                 $journal_entry = new JournalEntry();
                 $journal_entry->created_by_id = $loan->loan_officer_id;
                 $journal_entry->transaction_number = $transaction_number;
                 $journal_entry->client_id =$loan->client_id;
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
                 $journal_entry->reversed = 2;
                 $journal_entry->unpost_transaction = $transaction_number;
                 //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                 $journal_entry->reference = $loan->id;
                 $journal_entry->save();
            }
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful"
        ];
        $this->sendtotalagramRepayment($loan->client_id,$loan->id,$amount,$request->date,$loan->branch_id);
        
        DB::commit();
        return response()->json($json);

        }catch(\Exception $e){
            DB::rollback();
            $json = [
                "status"=> "warning",
                "statusCode"  => "500",
                "message"=> "Error posting data"
            ];
            return response()->json($json);
        }
        
    }

    public function sendtotalagramRepayment($client_id,$loan_id,$amount,$tran_on,$branch_id){

        $telegram = DB::table('telegram_setting')->where('branch_id',$branch_id)->where('flag',3)->first();

        $botToken = $telegram->telegram_token;
        $chatId = $telegram->chart_id;

        $client = Client::where('id',$client_id)->first();
        $loan = Loan::find($loan_id);
        $user   = User::where('id',$loan->loan_officer_id)->first();
        $currentDate ="ពេលវេលា: ".date('Y-m-d H:i:s');
        $booking_date="កាលបរិច្ឆេទ ".Date("Y-m-d");
        $loanofficer = "អតិថិជនរបស់លោកគ្រូ ".$user->first_name.' '.$user->last_name;
        $reversed_transaction ="កាលបរិច្ឆេទបង់ប្រាក់ " .$tran_on;
        $declare = "អតិថិជន:". $client->first_name.' '.$client->last_name."(លេខគណនី $loan_id)";
        $pho = "ធ្វើប្រតិបត្ដិការដោយ:". $user->first_name.' '. $user->last_name;
        $total_amount = "ទឹកប្រាក់បានបង់ ".number_format($amount,0);
        $tranType="ចេញពី App";
        $branch_name = Branch::where('id',$branch_id)->first()->name_kh;

        $text = "+ $declare\n"
        . "- $loanofficer\n"
        . "- $booking_date\n"
        . "- $currentDate\n"
        . "- $reversed_transaction\n"
        . "- $total_amount\n"
        . "- $pho\n"
        . "- $branch_name\n"
        ."-  $tranType\n";

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
        ]); 

    }
    /// store_prepayment_posting
    public function store_prepayment(Request $request){
    
        $loan = Loan::with('loan_product')        
        ->where('loans.id',$request->loan_id)
        ->where('status','active')
        ->first();
        $use_id = $request->user_id;

        $TotalRequiredToClose = loan::
            selectRaw("GetBalAmt(loans.id)+GetIntAmt(loans.id)+GetPenAmt(loans.id)+GetChangBalAmt(loans.id) as total_outstanding")
            ->where('status','active')
            ->where('id',$request->loan_id)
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

        $amount = 0;
        $amount_penalty = 0;
        
        $amount=$request->amount;
        $amount_penalty=0;
        
        $transaction_number = uniqid();
        //payment details
        $payment_detail = new PaymentDetail();
        $payment_detail->created_by_id = $request->created_by_id;
        $payment_detail->payment_type_id = $request->payment_type_id;

        if($loan->currency_id==2){
           $payment_detail->amount_khr = $amount;
           $payment_detail->amount_usd = 0;
           $payment_detail->penalty_khr = $amount_penalty;
           $payment_detail->penalty_usd = 0;

        }else{
            $payment_detail->amount_khr = 0;
           $payment_detail->amount_usd = $amount;
           $payment_detail->penalty_khr = 0;
           $payment_detail->penalty_usd = $amount_penalty;
        }

        $payment_detail->buy_rate = $buys_rate;
        $payment_detail->sale_rate = $sale_rate;
        $payment_detail->transaction_type = 'loan_transaction';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = '';
        $payment_detail->account_number =$loan->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->description = $request->description;
        $payment_detail->collect_by_id = $use_id;
        $payment_detail->save();

        $loan_transaction = new LoanTransaction();
        $loan_transaction->created_by_id = $use_id;
        $loan_transaction->loan_id = $loan->id;
        $loan_transaction->payment_detail_id = $payment_detail->id;
        $loan_transaction->name = trans_choice('loan::general.repayment', 1);
        $loan_transaction->loan_transaction_type_id = 2;
        $loan_transaction->submitted_on = date('Y-m-d');
        $loan_transaction->created_on = date("Y-m-d");
        $loan_transaction->amount = $amount;
        $loan_transaction->credit = $amount;
        $loan_transaction->branch_id = $loan->branch_id;
        $loan_transaction->reversed = 2;
        $loan_transaction->unpost_transaction = $transaction_number;
        $loan_transaction->description = $request->description;
        $loan_transaction->gateway_id = $request->gateway_id;
        $loan_transaction->repayment_for_id = $request->repayment_for_id;
        $loan_transaction->save();


        activity()->on($loan_transaction)
            ->withProperties(['id' => $loan_transaction->id])
            ->log('Create Loan Repayment');

        //fire transaction updated event
        event(new TransactionUpdated($loan));

        // //check if accounting is enabled
        $loan_transaction_je = LoanTransaction::where('loan_id',$loan->id)->where('payment_detail_id',$payment_detail->id)->first();
       
        if ($loan->loan_product->accounting_rule == "cash" || $loan->loan_product->accounting_rule == "accrual_periodic" || $loan->loan_product->accounting_rule == "accrual_upfront") {
            //loan disbursal
            //credit account
            if($loan_transaction_je->principal_repaid_derived>0){
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->loan_portfolio_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->credit = $loan_transaction_je->principal_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();

                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->debit = $loan_transaction_je->principal_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }
            if($amount_penalty>0){
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->credit =  $amount_penalty;
                //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id =$loan->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->debit =  $amount_penalty;
                //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();

            }
           
            if ($loan_transaction_je->interest_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_interest_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->interest_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->debit = $loan_transaction_je->interest_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }

            if ($loan_transaction_je->penalties_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->year = $date[0];

                // $journal_entry->credit = $loan->principal;
                // if($repayment->penalties_amount>0){
                //     $journal_entry->credit =  $repayment->penalties_amount;
                // }
                $journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();

                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // if($repayment->penalties_amount>0){
                //     $journal_entry->credit =  $repayment->penalties_amount;
                // }
                $journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
            }

            if ($loan_transaction_je->fees_repaid_derived > 0) {
                //credit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->income_from_fees_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                // $journal_entry->credit = $loan->principal;
                $journal_entry->credit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->save();
                //debit account
                $journal_entry = new JournalEntry();
                $journal_entry->created_by_id = $loan->loan_officer_id;
                $journal_entry->transaction_number = $transaction_number;
                $journal_entry->client_id = $loan->client_id;
                $journal_entry->payment_detail_id = $payment_detail->id;
                $journal_entry->branch_id = $loan->branch_id;
                $journal_entry->currency_id = $loan->currency_id;
                $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                $journal_entry->transaction_type = 'Repayment';
                $journal_entry->date = date('Y-m-d');
                $date = explode('-', date('Y-m-d'));
                $journal_entry->month = $date[1];
                $journal_entry->year = $date[0];
                $journal_entry->debit = $loan_transaction_je->fees_repaid_derived;
                $journal_entry->reference = $loan->id;
                $journal_entry->reversed = 2;
                $journal_entry->unpost_transaction = $transaction_number;
                $journal_entry->save();
            }
             //
             // check amount payment > totoal requrid to closed
             if($amount > $TotalRequiredToClose->total_outstanding){
                $amount = $amount - $TotalRequiredToClose->total_outstanding;
                 //credit account
                 $journal_entry = new JournalEntry();
                 $journal_entry->created_by_id = $loan->loan_officer_id;
                 $journal_entry->payment_detail_id = $payment_detail->id;
                 $journal_entry->transaction_number = $transaction_number;
                 $journal_entry->client_id = $loan->client_id;
                 $journal_entry->branch_id = $loan->branch_id;
                 $journal_entry->currency_id = $loan->currency_id;
                 $journal_entry->chart_of_account_id = $loan->loan_product->income_from_penalties_chart_of_account_id;
                 $journal_entry->transaction_type = 'Repayment';
                 $journal_entry->date = date('Y-m-d');
                 $date = explode('-', date('Y-m-d'));
                 $journal_entry->month = $date[1];
                 $journal_entry->year = $date[0];
                 $journal_entry->credit =  $amount;
                 $journal_entry->reversed = 2;
                 $journal_entry->unpost_transaction = $transaction_number;
                 //$journal_entry->credit =  $loan_transaction_je->penalties_repaid_derived;
                 $journal_entry->reference = $loan->id;
                 $journal_entry->save();
                 //debit account
                 $journal_entry = new JournalEntry();
                 $journal_entry->created_by_id = $loan->loan_officer_id;
                 $journal_entry->transaction_number = $transaction_number;
                 $journal_entry->client_id =$loan->client_id;
                 $journal_entry->payment_detail_id = $payment_detail->id;
                 $journal_entry->branch_id = $loan->branch_id;
                 $journal_entry->currency_id = $loan->currency_id;
                 $journal_entry->chart_of_account_id = $loan->loan_product->fund_source_chart_of_account_id;
                 $journal_entry->transaction_type = 'Repayment';
                 $journal_entry->date = date('Y-m-d');
                 $date = explode('-', date('Y-m-d'));
                 $journal_entry->month = $date[1];
                 $journal_entry->year = $date[0];
                 $journal_entry->debit =  $amount;
                 $journal_entry->reversed = 2;
                 $journal_entry->unpost_transaction = $transaction_number;
                 //$journal_entry->debit = $loan_transaction_je->penalties_repaid_derived;
                 $journal_entry->reference = $loan->id;
                 $journal_entry->save();
            }
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful"
        ];
        $this->sendtotalagramRepayment($loan->client_id,$loan->id,$amount,$request->date,$loan->branch_id);
        return response()->json($json);
        
    }
    public function update_repayment(Request $request, $id)
    {
        $loan_transaction = LoanTransaction::find($id);
        $loan = $loan_transaction->loan;
        //payment details
        $payment_detail = PaymentDetail::find($loan_transaction->payment_detail_id);
        $validator = Validator::make($request->all(), [
            'amount' => ['required', 'numeric'],
            'date' => ['required', 'date'],
            'payment_type_id' => ['required'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $payment_detail->payment_type_id = $request->payment_type_id;
            $payment_detail->cheque_number = $request->cheque_number;
            $payment_detail->receipt = $request->receipt;
            $payment_detail->account_number = $request->account_number;
            $payment_detail->bank_name = $request->bank_name;
            $payment_detail->routing_code = $request->routing_code;
            $payment_detail->save();
            $loan_transaction->submitted_on = $request->date;
            $loan_transaction->amount = $request->amount;
            $loan_transaction->credit = $request->amount;
            $loan_transaction->save();
            //fire transaction updated event
            event(new TransactionUpdated($loan));
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function waive_charge(Request $request, $id)
    {

        $loan_linked_charge = LoanLinkedCharge::with('loan')->with('transaction')->find($id);
        $loan_linked_charge->waived = 1;
        $loan_linked_charge->save();
        $loan = $loan_linked_charge->loan;
        $loan_transaction = $loan_linked_charge->transaction;
        $loan_transaction->credit = $loan_transaction->amount;
        $loan_transaction->debit = $loan_transaction->amount;
        $loan_transaction->reversed = 1;
        $loan_transaction->save();
        if ($loan_linked_charge->loan_charge_type_id == 2 || $loan_linked_charge->loan_charge_type_id == 4 || $loan_linked_charge->loan_charge_type_id == 6 || $loan_linked_charge->loan_charge_type_id == 2 || $loan_linked_charge->loan_charge_type_id == 7 || $loan_linked_charge->loan_charge_type_id == 8) {
            $repayment_schedule = LoanRepaymentSchedule::where('loan_id', $loan->id)->where('due_date', $loan_transaction->due_date)->first();
            if ($loan_linked_charge->is_penalty == 1) {
                $repayment_schedule->penalties_waived_derived = $repayment_schedule->penalties_waived_derived + $loan_linked_charge->calculated_amount;
            } else {
                $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $loan_linked_charge->calculated_amount;
            }
            $repayment_schedule->save();
        }
        if ($loan_linked_charge->loan_charge_type_id == 3) {
            $amount = 0;
            foreach ($loan->repayment_schedules as $repayment_schedule) {
                if ($loan_linked_charge->loan_charge_option_id == 1) {
                    $amount = $loan_linked_charge->calculated_amount;
                }
                if ($loan_linked_charge->loan_charge_option_id == 2) {
                    $amount = round(($loan_linked_charge->amount * $repayment_schedule->principal / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 3) {
                    $amount = round(($loan_linked_charge->amount * ($repayment_schedule->interest + $repayment_schedule->principal) / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 4) {
                    $amount = round(($loan_linked_charge->amount * $repayment_schedule->interest / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 5) {
                    $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 6) {
                    $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
                }
                if ($loan_linked_charge->loan_charge_option_id == 7) {
                    $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
                }
                $repayment_schedule->fees_waived_derived = $repayment_schedule->fees_waived_derived + $amount;
                $repayment_schedule->save();
            }
        }
        //fire transaction updated event
        event(new TransactionUpdated($loan));
        return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

    }



    public function store_loan_linked_charge(Request $request, $id)
    {
        $loan = Loan::with('repayment_schedules')->find($id);

        $validator = Validator::make($request->all(), [
            'amount' => ['required'],
            'loan_charge_id' => ['required'],
            'date' => ['required', 'date'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan_charge = LoanCharge::find($request->loan_charge_id);
            $loan_linked_charge = new LoanLinkedCharge();
            $loan_linked_charge->loan_id = $loan->id;
            $loan_linked_charge->name = $loan_charge->name;
            $loan_linked_charge->loan_charge_id = $loan_charge->id;
            if ($loan_charge->allow_override == 1) {
                $loan_linked_charge->amount = $request->amount;
            } else {
                $loan_linked_charge->amount = $loan_charge->amount;
            }
            $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
            $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
            $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
            $loan_linked_charge->save();
            //find schedule to apply this charge
            $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $request->date)->where('from_date', '<=', $request->date)->first();
            if (empty($repayment_schedule)) {
                if (Carbon::parse($request->date)->lessThan($loan->first_payment_date)) {
                    $repayment_schedule = $loan->repayment_schedules->first();
                } else {
                    $repayment_schedule = $loan->repayment_schedules->last();
                }

            }
            //calculate the amount
            if ($loan_linked_charge->loan_charge_option_id == 1) {
                $amount = $loan_linked_charge->amount;
            }
            if ($loan_linked_charge->loan_charge_option_id == 2) {
                $amount = round(($loan_linked_charge->amount * ($repayment_schedule->principal - $repayment_schedule->principal_repaid_derived - $repayment_schedule->principal_written_off_derived) / 100), $loan->decimals);
            }
            if ($loan_linked_charge->loan_charge_option_id == 3) {
                $amount = round(($loan_linked_charge->amount * (($repayment_schedule->interest - $repayment_schedule->interest_repaid_derived - $repayment_schedule->interest_waived_derived - $repayment_schedule->interest_written_off_derived) + ($repayment_schedule->principal - $repayment_schedule->principal_repaid_derived - $repayment_schedule->principal_written_off_derived)) / 100), $loan->decimals);
            }
            if ($loan_linked_charge->loan_charge_option_id == 4) {
                $amount = round(($loan_linked_charge->amount * ($repayment_schedule->interest - $repayment_schedule->interest_repaid_derived - $repayment_schedule->interest_waived_derived - $repayment_schedule->interest_written_off_derived) / 100), $loan->decimals);
            }
            if ($loan_linked_charge->loan_charge_option_id == 5) {
                $amount = round(($loan_linked_charge->amount * ($loan->repayment_schedules->sum('principal') - $loan->repayment_schedules->sum('principal_repaid_derived') - $loan->repayment_schedules->sum('principal_written_off_derived')) / 100), $loan->decimals);
            }
            if ($loan_linked_charge->loan_charge_option_id == 6) {
                $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
            }
            if ($loan_linked_charge->loan_charge_option_id == 7) {
                $amount = round(($loan_linked_charge->amount * $loan->principal / 100), $loan->decimals);
            }
            $repayment_schedule->fees = $repayment_schedule->fees + $amount;
            $repayment_schedule->save();
            $loan_linked_charge->calculated_amount = $amount;
            $loan_linked_charge->due_date = $repayment_schedule->due_date;
            //create transaction
            $loan_transaction = new LoanTransaction();
            $loan_transaction->created_by_id = Auth::id();
            $loan_transaction->loan_id = $loan->id;
            $loan_transaction->name = trans_choice('loan::general.fee', 1) . ' ' . $loan_transaction->name = trans_choice('loan::general.applied', 1);
            $loan_transaction->loan_transaction_type_id = 10;
            $loan_transaction->submitted_on = $repayment_schedule->due_date;
            $loan_transaction->created_on = date("Y-m-d");
            $loan_transaction->amount = $loan_linked_charge->calculated_amount;
            $loan_transaction->due_date = $repayment_schedule->due_date;
            $loan_transaction->debit = $loan_linked_charge->calculated_amount;
            $loan_transaction->reversible = 1;
            $loan_transaction->save();
            $loan_linked_charge->loan_transaction_id = $loan_transaction->id;
            $loan_linked_charge->save();
            //fire transaction updated event
            event(new TransactionUpdated($loan));
            return response()->json(['data' => $loan_linked_charge, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

        }
    }

    public function waive_interest(Request $request, $id)
    {
        $loan = Loan::with('repayment_schedules')->find($id);

        $validator = Validator::make($request->all(), [
            'interest_waived_amount' => ['required'],
            'date' => ['required', 'date'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            //find schedule to apply this charge
            $repayment_schedule = $loan->repayment_schedules->where('due_date', '>=', $request->date)->where('from_date', '<=', $request->date)->first();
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
            //fire transaction updated event
            event(new TransactionUpdated($loan));
            return response()->json(['data' => $loan_transaction, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

        }
    }

    public function reverse_repayment(Request $request, $id)
    {

        $loan_transaction = LoanTransaction::find($id);
        $loan = $loan_transaction->loan;

        $loan_transaction->amount = 0;
        $loan_transaction->debit = $loan_transaction->credit;
        $loan_transaction->reversed = 1;
        $loan_transaction->save();
        //fire transaction updated event
        event(new TransactionUpdated($loan));
        return response()->json(['data' => $loan_transaction, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

    }
    public function process_loan_calculator(Request $request)
    {
        $loan_product = LoanProduct::with('charges')->with('charges.charge')->find($request->loan_product_id);
        $loan_details = [];
        $loan_details['principal'] = $request->applied_amount;
        $loan_details['disbursement_date'] = $request->expected_disbursement_date;

        $schedules = [];
        $loan_principal = $request->applied_amount;
        if($loan_product->repayment_frequency>1 && $loan_product->repayment_frequency=="weeks"){
            $loan_term = $request->loan_term * $loan_product->repayment_frequency;
        }else{
            $loan_term = $request->loan_term;
        }
        
        
        if($loan_product->repayment_frequency=="1" && $request->repayment_frequency_type=="weeks"){
            $interest_rate = $request->interest_rate * 4; 
        }
        elseif($loan_product->repayment_frequency=="2" && $request->repayment_frequency_type=="weeks"){
            $interest_rate = $request->interest_rate * 2;
        }
        elseif($loan_product->repayment_frequency=="1" && $loan_product->repayment_frequency_type=="days"){
            $interest_rate = $request->interest_rate * 30;
        }
        else{
            $interest_rate = $request->interest_rate;
        }

        $interest_rate = determine_period_interest_rate($interest_rate, $loan_product->repayment_frequency_type, $loan_product->interest_rate_type);
       
        $balance = round_up($loan_principal, $loan_product->decimals);
        $period = ($loan_term / $loan_product->repayment_frequency);
        $payment_from_date = $request->expected_disbursement_date;
        $next_payment_date = $request->expected_first_payment_date;
        $num_days = 0;
        $total_principal = 0;
        $total_interest = 0;
        for ($i = 1; $i <= $period; $i++) {
            $schedule = [];

            $schedule['installment'] = $i;
            $schedule['due_date'] = $next_payment_date;
            $schedule['from_date'] = $payment_from_date;
            $schedule['fees'] = 0;
            $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
            if($i>1){
            $num_days = $num_days+1;
            }
            //flat  method
            if ($loan_product->interest_methodology == 'flat') {
                $principal = round_up($loan_principal / $period, $loan_product->decimals);
                $interest = round_up($interest_rate * $loan_principal, $loan_product->decimals);
                if ($loan_product->grace_on_interest_charged >= $i) {
                    $schedule['interest'] = 0;
                } else {
                    $schedule['interest'] = $interest;
                }
                if ($i == $period) {
                    //account for values lost during rounding
                    $schedule['principal'] = round_up($balance, $loan_product->decimals);
                } else {
                    $schedule['principal'] = $principal;
                }
                //determine next balance
                $schedule['amount_due'] =  $interest + $principal;
                $balance = ($balance - $principal);
            }
            //reducing balance
            if ($loan_product->interest_methodology == 'declining_balance') {
                if ($loan_product->amortization_method == 'equal_installments') {                    
                    $interest_rate = determine_period_interest_rate_equal_installments($request->interest_rate, $request->repayment_frequency_type, $request->interest_rate_type);
                    $amortized_payment = round_up(determine_amortized_payment($interest_rate, $loan_principal, $period), $loan_product->decimals);
                    //determine if we have grace period for interest
                    $interest = round_up($interest_rate * $balance, $loan_product->decimals);
                    $principal = round_up(($amortized_payment - $interest), $loan_product->decimals);
                    if ($loan_product->grace_on_interest_charged >= $i) {
                        $schedule['interest'] = 0;
                    } else {
                        $schedule['interest'] = $interest;
                    }
                    if ($i == $period) {
                        //account for values lost during rounding
                        $schedule['principal'] = round_up($balance, $loan_product->decimals);
                    } else {
                        $schedule['principal'] = $principal;
                    }
                    //determine next balance
                    $schedule['amount_due'] =  $interest + $principal;
                    $balance = ($balance - $principal);
                }
                if ($loan_product->amortization_method == 'equal_principal_payments') {
                    $principal = round_up($loan_principal / $period, $loan_product->decimals);
                    //determine if we have grace period for interest
                    $interest = round_up(($interest_rate * $balance) * $num_days, $loan_product->decimals);
                    if ($loan_product->grace_on_interest_charged >= $i) {
                        $schedule['interest'] = 0;
                    } else {
                        $schedule['interest'] = $interest;
                    }
                    if ($i == $period) {
                        //account for values lost during rounding
                        $schedule['principal'] = round_up($balance, $loan_product->decimals);
                    } else {
                        $schedule['principal'] = $principal;
                    }
                    //determine next balance
                    $schedule['amount_due'] =  $interest + $principal;
                    $balance = ($balance - $principal);
                }

            }
            $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format("Y-m-d");
            $next_payment_date = Carbon::parse($next_payment_date)->add($loan_product->repayment_frequency, $loan_product->repayment_frequency_type)->format("Y-m-d");
            $total_principal = $total_principal + $schedule['principal'];
            $total_interest = $total_interest + $schedule['interest'];
            $schedules[] = $schedule;
        }

        $installment_fees = 0;
        $disbursement_fees = 0;
        foreach ($loan_product->charges as $key) {
            //disbursement

            if ($key->charge->loan_charge_type_id == 1) {
                $amount = 0;
                if ($key->charge->loan_charge_option_id == 1) {
                    $amount = $key->charge->amount;

                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $amount = round_up(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $amount = round_up(($key->charge->amount * ($total_interest + $total_principal) / 100), $loan_product->decimals);

                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $amount = round_up(($key->charge->amount * $total_interest / 100), $loan_product->decimals);

                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $amount = round_up(($key->charge->amount * $total_principal / 100), $loan_product->decimals);

                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $amount = round_up(($key->charge->amount * $total_principal / 100), $loan_product->decimals);

                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $amount = round_up(($key->charge->amount * $loan_principal / 100), $loan_product->decimals);

                }
                $disbursement_fees = $disbursement_fees + $amount;
            }
            //installment_fee
            if ($key->charge->loan_charge_type_id == 3) {
                $amount = 0;
                if ($key->charge->loan_charge_option_id == 1) {
                    $amount = $key->charge->amount;
                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $amount = round_up(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $amount = round_up(($key->charge->amount * ($total_interest + $total_principal) / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $amount = round_up(($key->charge->amount * $total_interest / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $amount = round_up(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $amount = round_up(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $amount = round_up(($key->charge->amount * $loan_principal / 100), $loan_product->decimals);
                }
                $installment_fees = $installment_fees + $amount;
                //add the charges to the schedule
                // foreach ($schedules as &$temp) {
                //     if ($key->charge->loan_charge_option_id == 2) {
                //         $temp['fees'] = $temp['fees'] + round(($key->charge->amount * $temp['principal'] / 100), $loan_product->decimals);
                //     } elseif ($key->charge->loan_charge_option_id == 3) {
                //         $temp['fees'] = $temp['fees'] + round(($key->charge->amount * ($temp['interest'] + $temp['principal']) / 100), $loan_product->decimals);
                //     } elseif ($key->charge->loan_charge_option_id == 4) {
                //         $temp['fees'] = $temp['fees'] + round(($key->charge->amount * $temp['interest'] / 100), $loan_product->decimals);
                //     } else {
                //         $temp['fees'] = $temp['fees'] + $key->charge->amount;
                //     }

                // }

            }

        }
        $loan_details['total_interest'] = $total_interest;
        $loan_details['decimals'] = $loan_product->decimals;
        $loan_details['disbursement_fees'] = $disbursement_fees;
        $loan_details['total_fees'] = $disbursement_fees + $installment_fees;
        $loan_details['total_due'] = $disbursement_fees + $installment_fees + $total_interest + $total_principal;
        $loan_details['maturity_date'] = $next_payment_date;
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> trans_choice("core::general.successfully_saved", 1),
            "data" => $schedules,
            "detail"=>$loan_details
        ];
        return response()->json($json);
    }
    public function get_process_calculator_schedule($loan_product_id,$applied_amount,$interest_rate,$loan_term,$expected_disbursement_date,$expected_first_payment_date)
    {
        
        $loan_product = LoanProduct::with('charges')->with('charges.charge')->find($loan_product_id);
        $loan_details = [];
        $loan_details['principal'] = $applied_amount;
        $loan_details['disbursement_date'] = $expected_disbursement_date;

        $schedules = [];
        $loan_principal = $applied_amount;
        $interest_rate = determine_period_interest_rate($interest_rate, $loan_product->repayment_frequency_type, $loan_product->interest_rate_type);
       
        $balance = round($loan_principal, $loan_product->decimals);
        $period = ($request->loan_term / $loan_product->repayment_frequency);
        $payment_from_date = $expected_disbursement_date;
        $next_payment_date = $expected_first_payment_date;
        $num_days = 0;
        $total_principal = 0;
        $total_interest = 0;
        for ($i = 1; $i <= $period; $i++) {
            $schedule = [];

            $schedule['installment'] = $i;
            $schedule['due_date'] = $next_payment_date;
            $schedule['from_date'] = $payment_from_date;
            $schedule['fees'] = 0;
            $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
            if($i>1){
            $num_days = $num_days+1;
            }
            //flat  method
            if ($loan_product->interest_methodology == 'flat') {
                $principal = round($loan_principal / $period, $loan_product->decimals);
                $interest = round($interest_rate * $loan_principal, $loan_product->decimals);
                if ($loan_product->grace_on_interest_charged >= $i) {
                    $schedule['interest'] = 0;
                } else {
                    $schedule['interest'] = $interest;
                }
                if ($i == $period) {
                    //account for values lost during rounding
                    $schedule['principal'] = round($balance, $loan_product->decimals);
                } else {
                    $schedule['principal'] = $principal;
                }
                $schedule['amount_due'] = $fees + $interest + $principal;
                //determine next balance
                $balance = ($balance - $principal);
            }
            //reducing balance
            if ($loan_product->interest_methodology == 'declining_balance') {
                if ($loan_product->amortization_method == 'equal_installments') {                    
                    $interest_rate = determine_period_interest_rate_equal_installments($request->interest_rate, $request->repayment_frequency_type, $request->interest_rate_type);
                    $amortized_payment = round(determine_amortized_payment($interest_rate, $loan_principal, $period), $loan_product->decimals);
                    //determine if we have grace period for interest
                    $interest = round($interest_rate * $balance, $loan_product->decimals);
                    $principal = round(($amortized_payment - $interest), $loan_product->decimals);
                    if ($loan_product->grace_on_interest_charged >= $i) {
                        $schedule['interest'] = 0;
                    } else {
                        $schedule['interest'] = $interest;
                    }
                    if ($i == $period) {
                        //account for values lost during rounding
                        $schedule['principal'] = round($balance, $loan_product->decimals);
                    } else {
                        $schedule['principal'] = $principal;
                    }
                    //determine next balance
                     $schedule['amount_due'] = $fees + $interest + $principal;
                    $balance = ($balance - $principal);
                }
                if ($loan_product->amortization_method == 'equal_principal_payments') {
                    $principal = round($loan_principal / $period, $loan_product->decimals);
                    //determine if we have grace period for interest
                    $interest = round(($interest_rate * $balance) * $num_days, $loan_product->decimals);
                    if ($loan_product->grace_on_interest_charged >= $i) {
                        $schedule['interest'] = 0;
                    } else {
                        $schedule['interest'] = $interest;
                    }
                    if ($i == $period) {
                        //account for values lost during rounding
                        $schedule['principal'] = round($balance, $loan_product->decimals);
                    } else {
                        $schedule['principal'] = $principal;
                    }
                    //determine next balance
                    $schedule['amount_due'] = $fees + $interest + $principal;
                    $balance = ($balance - $principal);
                }

            }
            $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format("Y-m-d");
            $next_payment_date = Carbon::parse($next_payment_date)->add($loan_product->repayment_frequency, $loan_product->repayment_frequency_type)->format("Y-m-d");
            $total_principal = $total_principal + $schedule['principal'];
            $total_interest = $total_interest + $schedule['interest'];
            $schedules[] = $schedule;
        }

        $installment_fees = 0;
        $disbursement_fees = 0;
        foreach ($loan_product->charges as $key) {
            //disbursement

            if ($key->charge->loan_charge_type_id == 1) {
                $amount = 0;
                if ($key->charge->loan_charge_option_id == 1) {
                    $amount = $key->charge->amount;

                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $amount = round(($key->charge->amount * ($total_interest + $total_principal) / 100), $loan_product->decimals);

                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $amount = round(($key->charge->amount * $total_interest / 100), $loan_product->decimals);

                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);

                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);

                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $amount = round(($key->charge->amount * $loan_principal / 100), $loan_product->decimals);

                }
                $disbursement_fees = $disbursement_fees + $amount;
            }
            //installment_fee
            if ($key->charge->loan_charge_type_id == 3) {
                $amount = 0;
                if ($key->charge->loan_charge_option_id == 1) {
                    $amount = $key->charge->amount;
                }
                if ($key->charge->loan_charge_option_id == 2) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 3) {
                    $amount = round(($key->charge->amount * ($total_interest + $total_principal) / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 4) {
                    $amount = round(($key->charge->amount * $total_interest / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 5) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 6) {
                    $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
                }
                if ($key->charge->loan_charge_option_id == 7) {
                    $amount = round(($key->charge->amount * $loan_principal / 100), $loan_product->decimals);
                }
                $installment_fees = $installment_fees + $amount;
                //add the charges to the schedule
                foreach ($schedules as &$temp) {
                    if ($key->charge->loan_charge_option_id == 2) {
                        $temp['fees'] = $temp['fees'] + round(($key->charge->amount * $temp['principal'] / 100), $loan_product->decimals);
                    } elseif ($key->charge->loan_charge_option_id == 3) {
                        $temp['fees'] = $temp['fees'] + round(($key->charge->amount * ($temp['interest'] + $temp['principal']) / 100), $loan_product->decimals);
                    } elseif ($key->charge->loan_charge_option_id == 4) {
                        $temp['fees'] = $temp['fees'] + round(($key->charge->amount * $temp['interest'] / 100), $loan_product->decimals);
                    } else {
                        $temp['fees'] = $temp['fees'] + $key->charge->amount;
                    }

                }

            }

        }
        $loan_details['total_interest'] = $total_interest;
        $loan_details['decimals'] = $loan_product->decimals;
        $loan_details['disbursement_fees'] = $disbursement_fees;
        $loan_details['total_fees'] = $disbursement_fees + $installment_fees;
        $loan_details['total_due'] = $disbursement_fees + $installment_fees + $total_interest + $total_principal;
        $loan_details['maturity_date'] = $next_payment_date;
        
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> trans_choice("core::general.successfully_saved", 1),
            "data" => $schedules,
            "detail"=>$loan_details
        ];
        return response()->json($json);

    }
    

    // public function process_loan_calculator(Request $request)
    // {
    //     $loan_product = LoanProduct::with('charges')->with('charges.charge')->find($request->loan_product_id);
    //     $loan_details = [];
    //     $loan_details['principal'] = $request->applied_amount;
    //     $loan_details['disbursement_date'] = $request->expected_disbursement_date;

    //     $schedules = [];
    //     $loan_principal = $request->applied_amount;
    //     $interest_rate = determine_period_interest_rate($request->interest_rate, $loan_product->repayment_frequency_type, $loan_product->interest_rate_type);
       
    //     $balance = round($loan_principal, $loan_product->decimals);
    //     $period = ($request->loan_term / $loan_product->repayment_frequency);
    //     $payment_from_date = $request->expected_disbursement_date;
    //     $next_payment_date = $request->expected_first_payment_date;
    //     $num_days = 0;
    //     $total_principal = 0;
    //     $total_interest = 0;
    //     for ($i = 1; $i <= $period; $i++) {
    //         $schedule = [];

    //         $schedule['installment'] = $i;
    //         $schedule['due_date'] = $next_payment_date;
    //         $schedule['from_date'] = $payment_from_date;
    //         $schedule['fees'] = 0;
    //         $num_days = \Carbon\Carbon::parse($next_payment_date)->diffInDays(\Illuminate\Support\Carbon::parse($payment_from_date));
    //         if($i>1){
    //         $num_days = $num_days+1;
    //         }
    //         //flat  method
    //         if ($loan_product->interest_methodology == 'flat') {
    //             $principal = round($loan_principal / $period, $loan_product->decimals);
    //             $interest = round($interest_rate * $loan_principal, $loan_product->decimals);
    //             if ($loan_product->grace_on_interest_charged >= $i) {
    //                 $schedule['interest'] = 0;
    //             } else {
    //                 $schedule['interest'] = $interest;
    //             }
    //             if ($i == $period) {
    //                 //account for values lost during rounding
    //                 $schedule['principal'] = round($balance, $loan_product->decimals);
    //             } else {
    //                 $schedule['principal'] = $principal;
    //             }
    //             //determine next balance
    //             $balance = ($balance - $principal);
    //         }
    //         //reducing balance
    //         if ($loan_product->interest_methodology == 'declining_balance') {
    //             if ($loan_product->amortization_method == 'equal_installments') {                    
    //                 $interest_rate = determine_period_interest_rate_equal_installments($request->interest_rate, $request->repayment_frequency_type, $request->interest_rate_type);
    //                 $amortized_payment = round(determine_amortized_payment($interest_rate, $loan_principal, $period), $loan_product->decimals);
    //                 //determine if we have grace period for interest
    //                 $interest = round($interest_rate * $balance, $loan_product->decimals);
    //                 $principal = round(($amortized_payment - $interest), $loan_product->decimals);
    //                 if ($loan_product->grace_on_interest_charged >= $i) {
    //                     $schedule['interest'] = 0;
    //                 } else {
    //                     $schedule['interest'] = $interest;
    //                 }
    //                 if ($i == $period) {
    //                     //account for values lost during rounding
    //                     $schedule['principal'] = round($balance, $loan_product->decimals);
    //                 } else {
    //                     $schedule['principal'] = $principal;
    //                 }
    //                 //determine next balance
    //                 $balance = ($balance - $principal);
    //             }
    //             if ($loan_product->amortization_method == 'equal_principal_payments') {
    //                 $principal = round($loan_principal / $period, $loan_product->decimals);
    //                 //determine if we have grace period for interest
    //                 $interest = round(($interest_rate * $balance) * $num_days, $loan_product->decimals);
    //                 if ($loan_product->grace_on_interest_charged >= $i) {
    //                     $schedule['interest'] = 0;
    //                 } else {
    //                     $schedule['interest'] = $interest;
    //                 }
    //                 if ($i == $period) {
    //                     //account for values lost during rounding
    //                     $schedule['principal'] = round($balance, $loan_product->decimals);
    //                 } else {
    //                     $schedule['principal'] = $principal;
    //                 }
    //                 //determine next balance
    //                 $balance = ($balance - $principal);
    //             }

    //         }
    //         $payment_from_date = Carbon::parse($next_payment_date)->add(1, 'day')->format("Y-m-d");
    //         $next_payment_date = Carbon::parse($next_payment_date)->add($loan_product->repayment_frequency, $loan_product->repayment_frequency_type)->format("Y-m-d");
    //         $total_principal = $total_principal + $schedule['principal'];
    //         $total_interest = $total_interest + $schedule['interest'];
    //         $schedules[] = $schedule;
    //     }

    //     $installment_fees = 0;
    //     $disbursement_fees = 0;
    //     foreach ($loan_product->charges as $key) {
    //         //disbursement

    //         if ($key->charge->loan_charge_type_id == 1) {
    //             $amount = 0;
    //             if ($key->charge->loan_charge_option_id == 1) {
    //                 $amount = $key->charge->amount;

    //             }
    //             if ($key->charge->loan_charge_option_id == 2) {
    //                 $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
    //             }
    //             if ($key->charge->loan_charge_option_id == 3) {
    //                 $amount = round(($key->charge->amount * ($total_interest + $total_principal) / 100), $loan_product->decimals);

    //             }
    //             if ($key->charge->loan_charge_option_id == 4) {
    //                 $amount = round(($key->charge->amount * $total_interest / 100), $loan_product->decimals);

    //             }
    //             if ($key->charge->loan_charge_option_id == 5) {
    //                 $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);

    //             }
    //             if ($key->charge->loan_charge_option_id == 6) {
    //                 $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);

    //             }
    //             if ($key->charge->loan_charge_option_id == 7) {
    //                 $amount = round(($key->charge->amount * $loan_principal / 100), $loan_product->decimals);

    //             }
    //             $disbursement_fees = $disbursement_fees + $amount;
    //         }
    //         //installment_fee
    //         if ($key->charge->loan_charge_type_id == 3) {
    //             $amount = 0;
    //             if ($key->charge->loan_charge_option_id == 1) {
    //                 $amount = $key->charge->amount;
    //             }
    //             if ($key->charge->loan_charge_option_id == 2) {
    //                 $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
    //             }
    //             if ($key->charge->loan_charge_option_id == 3) {
    //                 $amount = round(($key->charge->amount * ($total_interest + $total_principal) / 100), $loan_product->decimals);
    //             }
    //             if ($key->charge->loan_charge_option_id == 4) {
    //                 $amount = round(($key->charge->amount * $total_interest / 100), $loan_product->decimals);
    //             }
    //             if ($key->charge->loan_charge_option_id == 5) {
    //                 $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
    //             }
    //             if ($key->charge->loan_charge_option_id == 6) {
    //                 $amount = round(($key->charge->amount * $total_principal / 100), $loan_product->decimals);
    //             }
    //             if ($key->charge->loan_charge_option_id == 7) {
    //                 $amount = round(($key->charge->amount * $loan_principal / 100), $loan_product->decimals);
    //             }
    //             $installment_fees = $installment_fees + $amount;
    //             //add the charges to the schedule
    //             foreach ($schedules as &$temp) {
    //                 if ($key->charge->loan_charge_option_id == 2) {
    //                     $temp['fees'] = $temp['fees'] + round(($key->charge->amount * $temp['principal'] / 100), $loan_product->decimals);
    //                 } elseif ($key->charge->loan_charge_option_id == 3) {
    //                     $temp['fees'] = $temp['fees'] + round(($key->charge->amount * ($temp['interest'] + $temp['principal']) / 100), $loan_product->decimals);
    //                 } elseif ($key->charge->loan_charge_option_id == 4) {
    //                     $temp['fees'] = $temp['fees'] + round(($key->charge->amount * $temp['interest'] / 100), $loan_product->decimals);
    //                 } else {
    //                     $temp['fees'] = $temp['fees'] + $key->charge->amount;
    //                 }

    //             }

    //         }

    //     }
    //     $loan_details['total_interest'] = $total_interest;
    //     $loan_details['decimals'] = $loan_product->decimals;
    //     $loan_details['disbursement_fees'] = $disbursement_fees;
    //     $loan_details['total_fees'] = $disbursement_fees + $installment_fees;
    //     $loan_details['total_due'] = $disbursement_fees + $installment_fees + $total_interest + $total_principal;
    //     $loan_details['maturity_date'] = $next_payment_date;

    //     $json = [
    //         "status"=> "success",
    //         "statusCode"  => "200",
    //         "message"=> trans_choice("core::general.successfully_saved", 1),
    //         "data" => $schedules,
    //         "detail"=>$loan_details
    //     ];
    //     return response()->json($json);
    //     // return response()->json(['loan_details' => $loan_details, "schedules" => $schedules, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
    // }
    public function store_approve_application(Request $request, $id)
    {


        $loan_product = LoanProduct::find($request->loan_product_id);
        $client = Client::find($request->client_id);
        $validator = Validator::make($request->all(), [
            'fund_id' => ['required'],
            'loan_product_id' => ['required'],
            'client_id' => ['required'],
            'applied_amount' => ['required', 'numeric'],
            'loan_term' => ['required', 'numeric'],
            'repayment_frequency' => ['required', 'numeric'],
            'repayment_frequency_type' => ['required'],
            'interest_rate' => ['required', 'numeric'],
            'expected_disbursement_date' => ['required', 'date'],
            'loan_officer_id' => ['required'],
            'loan_purpose_id' => ['required'],
            'expected_first_payment_date' => ['required', 'date'],
        ]);
        if ($validator->fails()) {
            return response()->json(["success" => false, "errors" => $validator->errors()], 400);
        } else {
            $loan = new Loan();
            $loan->currency_id = $loan_product->currency_id;
            $loan->loan_product_id = $loan_product->id;
            $loan->client_id = $client->id;
            $loan->branch_id = $client->branch_id;
            $loan->loan_transaction_processing_strategy_id = $loan_product->loan_transaction_processing_strategy_id;
            $loan->loan_purpose_id = $request->loan_purpose_id;
            $loan->loan_officer_id = $request->loan_officer_id;
            $loan->expected_disbursement_date = $request->expected_disbursement_date;
            $loan->expected_first_payment_date = $request->expected_first_payment_date;
            $loan->fund_id = $request->fund_id;
            $loan->created_by_id = Auth::id();
            $loan->applied_amount = $request->applied_amount;
            $loan->loan_term = $request->loan_term;
            $loan->repayment_frequency = $request->repayment_frequency;
            $loan->repayment_frequency_type = $request->repayment_frequency_type;
            $loan->interest_rate = $request->interest_rate;
            $loan->interest_rate_type = $loan_product->interest_rate_type;
            $loan->grace_on_principal_paid = $loan_product->grace_on_principal_paid;
            $loan->grace_on_interest_paid = $loan_product->grace_on_interest_paid;
            $loan->grace_on_interest_charged = $loan_product->grace_on_interest_charged;
            $loan->interest_methodology = $loan_product->interest_methodology;
            $loan->amortization_method = $loan_product->amortization_method;
            $loan->auto_disburse = $loan_product->auto_disburse;
            $loan->submitted_on_date = date("Y-m-d");
            $loan->submitted_by_user_id = Auth::id();
            $loan->save();
            //save charges
            if (!empty($request->charges)) {
                foreach ($request->charges as $key => $value) {
                    $loan_charge = LoanCharge::find($key);
                    $loan_linked_charge = new LoanLinkedCharge();
                    $loan_linked_charge->loan_id = $loan->id;
                    $loan_linked_charge->name = $loan_charge->name;
                    $loan_linked_charge->loan_charge_id = $key;
                    if ($loan_charge->allow_override == 1) {
                        $loan_linked_charge->amount = $value;
                    } else {
                        $loan_linked_charge->amount = $loan_charge->amount;
                    }
                    $loan_linked_charge->loan_charge_type_id = $loan_charge->loan_charge_type_id;
                    $loan_linked_charge->loan_charge_option_id = $loan_charge->loan_charge_option_id;
                    $loan_linked_charge->is_penalty = $loan_charge->is_penalty;
                    $loan_linked_charge->save();
                }
            }
            $loan_history = new LoanHistory();
            $loan_history->loan_id = $loan->id;
            $loan_history->created_by_id = Auth::id();
            $loan_history->user = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $loan_history->action = 'Loan Created';
            $loan_history->save();
            $loan_officer_history = new LoanOfficerHistory();
            $loan_officer_history->loan_id = $loan->id;
            $loan_officer_history->created_by_id = Auth::id();
            $loan_officer_history->loan_officer_id = $request->loan_officer_id;
            $loan_officer_history->start_date = date("Y-m-d");
            $loan_officer_history->save();
            //update loan application
            $loan_application = LoanApplication::find($id);
            $loan_application->status = 'approved';
            $loan_application->loan_id = $loan->id;
            $loan_application->save();
            //fire loan status changed event
            event(new LoanStatusChanged($loan));
            return response()->json(['data' => $loan, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
        }
    }

    public function reject_application(Request $request, $id)
    {

        $loan_application = LoanApplication::find($id);
        $loan_application->status = 'rejected';
        $loan_application->save();
        return response()->json(['data' => $loan_application, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);
    }

    public function undo_reject_application(Request $request, $id)
    {

        $loan_application = LoanApplication::find($id);
        $loan_application->status = 'pending';
        $loan_application->save();
        return response()->json(['data' => $loan_application, "message" => trans_choice("core::general.successfully_saved", 1), "success" => true]);

    }
}
