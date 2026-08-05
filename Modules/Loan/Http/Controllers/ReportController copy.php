<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Branch\Entities\Branch;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanProduct;
use Modules\Setting\Entities\ExchangeRate;
use Modules\Loan\Exports\LoanExport;
use Modules\User\Entities\User;
use PDF;
use JavaScript;
use Modules\Core\Entities\Currency;
use Modules\Loan\Entities\LoanTransaction;
class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(['permission:loan.loans.reports.repayments'])->only(['repayment']);
        $this->middleware(['permission:loan.loans.reports.collection_sheet'])->only(['collection_sheet']);
        $this->middleware(['permission:loan.loans.reports.expected_repayments'])->only(['expected_repayment']);
        $this->middleware(['permission:loan.loans.reports.arrears'])->only(['arrears']);
        $this->middleware(['permission:loan.loans.reports.disbursements'])->only(['disbursement']);
       
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return theme_view('loan::report.index');
    }
    public function getloanofficer($id){
        
        $users = User::where('users.branch_id',$id)
        ->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')                
                ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                ->distinct()->get();
        $ARRAY = [];
        $d1=[
            'name'=> 'All',
            'id'  => ''
        ];
        array_push($ARRAY,$d1);
        foreach($users as $row){
            $d=[

                'name'=> $row->name,
                'id'  => $row->id
                
            ];
            array_push($ARRAY,$d);
        }
        return $ARRAY;
    }
    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function collection_sheet(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $currency_id = 2;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        $frequency_types_id = $request->frequency_types_id;
        $group = Loan::leftJoin('loan_group','loan_group.id','=','loans.group_id')
        ->select([
            'loans.group_id',
            'loan_group.group_name_kh as groupName'])
        ->whereIn('loans.group_id',['1','0'])->groupBY('loans.group_id')->get();
        $groupAll = Loan::leftJoin('loan_group','loan_group.id','=','loans.group_id')
        ->select([
            'loans.group_id',
            'loan_group.group_name_kh as groupName'])
        ->where('loans.group_id','<>',null)->groupBY('loans.group_id')->get();

        
        $loan_officer_id = $request->loan_officer_id;
        $loan_product_id = $request->loan_product_id;
        $loan_frequency_types = DB::table("repayment_frequency_type")->select('name','id')->get();
        if(is_array(json_decode($loan_officer_id))==true){
            $loan_officer_id_array = json_decode($loan_officer_id);
        }else{
            if($loan_officer_id==''){
                $loan_officer_id_array =  get_member();
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            } 
        }
        $currency_id = $request->currency_id;
        if($frequency_types_id !='All'){
            $repayment_frequency_types = DB::table("repayment_frequency_type")->where('id',$frequency_types_id)->select('name','id');
        }
        else{
            $repayment_frequency_types = DB::table("repayment_frequency_type")->select('name','id');
        }
        $addFreqAll = [];
        $addFre = [
            'name'  => 'All',
            'id'    =>0
        ];
        array_push($addFreqAll,$addFre);
        foreach($repayment_frequency_types->get() as $row){
            $d=[
                'name'=> $row->name,
                'id'  => $row->id
            ];
            array_push($addFreqAll,$d);
        }
        if(Auth::user()->roles[0]->id!=5){
           
                    if(Auth::user()->is_report_assign==1){
                        $users = User::where('users.branch_id',$branch_id)
                            ->join('loans','loans.loan_officer_id','users.id')
                            ->where('loans.status','active')     
                            ->whereIn('loans.loan_officer_id', get_member())
                            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                            ->distinct()->get();
                    }else{
                        $users = User::where('users.branch_id',$branch_id)
                            ->join('loans','loans.loan_officer_id','users.id')
                            ->where('loans.status','active') 
                            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                                $query->where("loans.loan_officer_id", $loan_officer_id);
                            })               
                            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                            ->distinct()->get();
                    }

        }else{
            $users = User::where('users.branch_id',$branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->where("loans.loan_officer_id", Auth::user()->id)            
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
        }
       
        $ARRAY = [];
        $d1=[
            'name'=> 'All',
            'id'  => ''
        ];
        if(Auth::user()->roles[0]->id!=5){
            array_push($ARRAY,$d1);
        }
        foreach($users as $row){
            $d=[
                'name'=> $row->name,
                'id'  => $row->id
            ];
            array_push($ARRAY,$d);
        }
       
    
        $data = [];
         if(Auth::user()->is_allow_full==1 && Auth::user()->roles[0]->id!=5){
            $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->orderBy('id','ASC')->get();;
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }
        
        $loan_products = LoanProduct::where('branch_id',$branch_id)->get();
        $currencies = Currency::get();
        if (!empty($start_date)) {
            $data = DB::table("loan_repayment_schedules")
                ->join("loans", "loan_repayment_schedules.loan_id", "loans.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->leftJoin("villages","villages.village_id","clients.village_id")
                ->where('loans.branch_id',$branch_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_repayment_schedules.due_date', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array) {
                    $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
                })
                ->when($loan_product_id, function ($query) use ($loan_product_id) {
                    $query->where('loans.loan_product_id', $loan_product_id);
                })
                ->where('loans.status', 'active')
                ->where('loan_repayment_schedules.total_due', '>',0)
                ->where('loans.branch_id', $branch_id)
                ->selectRaw("loan_products.product_code,villages.name_kh,concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) loan_officer,branches.name branch,clients.mobile,loans.cycle,loans.client_id,loan_products.name loan_product,loan_repayment_schedules.loan_id,loans.expected_maturity_date,loan_repayment_schedules.total_due,(loan_repayment_schedules.principal+loan_repayment_schedules.interest+loan_repayment_schedules.fees+loan_repayment_schedules.penalties-loan_repayment_schedules.principal_written_off_derived-loan_repayment_schedules.interest_written_off_derived-loan_repayment_schedules.fees_written_off_derived-loan_repayment_schedules.penalties_written_off_derived-loan_repayment_schedules.interest_waived_derived-loan_repayment_schedules.fees_waived_derived-loan_repayment_schedules.penalties_waived_derived) expected_amount,loan_repayment_schedules.due_date")
                ->get();
            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {    
                    
                    return theme_view('loan::report.collection_sheet_print',compact('start_date',
                    'end_date', 'branch_id','frequency_types_id','data', 'groupAll','branches','currencies','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
                       
                    // $pdf = PDF::loadView(theme_view_file('loan::report.collection_sheet_pdf'), compact('start_date',
                    // 'end_date', 'branch_id', 'data', 'branches', 'users', 'loan_officer_id', 'loan_product_id', 'loan_products'));
                    // return $pdf->download(trans_choice('loan::general.collection_sheet', 1) . '(' . $start_date . ' to ' . $end_date . ').pdf');
                }

                $view = theme_view('loan::report.collection_sheet_excel',
                compact('start_date',
                'end_date', 'branch_id','frequency_types_id','data', 'groupAll','branches','currencies','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
               
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.collection_sheet', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.collection_sheet', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.collection_sheet', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
                }
            }
        }
        JavaScript::put([
            'users' => $ARRAY,
            'branches'=> $branches
        ]);

      
        return theme_view('loan::report.collection_sheet',
            compact('start_date',
                'end_date', 'branch_id','frequency_types_id', 'currency_id','group','groupAll','data', 'branches','currencies','loan_frequency_types','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
    }


    public function collect_by_co(Request $request)
    {
  
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;       
        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
        $currency_id =$request->currency_id;
        $loan_officer_id_array ='';
        $Rate =  ExchangeRate::orderBy('rate_date','desc')->first();
        
        if(is_array(json_decode($loan_officer_id))==true){
            $loan_officer_id_array = json_decode($loan_officer_id);
        }else{
            if($loan_officer_id==''){
                $loan_officer_id_array =  get_member();
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }
            
        }
       
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        
        if(Auth::user()->roles[0]->id!=5){

                    if(Auth::user()->is_report_assign==1){
                       
                        $users = User::where('users.branch_id',auth::user()->branch_id)
                            ->join('loans','loans.loan_officer_id','users.id')
                            ->where('loans.status','active')     
                            ->whereIn('loans.loan_officer_id', get_member())
                            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                            ->distinct()->get();
                       
                    }else{
                        $users = User::where('users.branch_id',auth::user()->branch_id)
                            ->join('loans','loans.loan_officer_id','users.id')
                            ->where('loans.status','active') 
                                          
                            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                            ->distinct()->get();
                    }

        }else{
            $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                     ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                                $query->where("loans.loan_officer_id", $loan_officer_id);
                            })
                    ->where("loans.loan_officer_id", Auth::user()->id)            
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
        }

        $ARRAY = [];
        $d1=[
            'name'=> 'All',
            'id'  => ''
        ];
        if(Auth::user()->roles[0]->id!=5){
        array_push($ARRAY,$d1);
        }
        foreach($users as $row){
            $d=[
                'name'=> $row->name,
                'id'  => $row->id
            ];
            array_push($ARRAY,$d);
        }
        
        $data = [];
        if(Auth::user()->is_allow_full==1 && Auth::user()->roles[0]->id!=5){
            $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
        }else{
            $branches = Branch::where('id',auth::user()->branch_id)->get();
        }
        $currencies = Currency::get();
        

        if (!empty($start_date)) {
            if(Auth::user()->roles[0]->id!=5){
                
              $data = LoanTransaction::
                join("loans","loans.id","loan_id")
                ->join("clients","clients.id","loans.client_id")
                ->join("users","users.id","loans.loan_officer_id")
                ->leftJoin("branches","branches.id","loan_transactions.branch_id")
                ->whereIn('reversed',[0,2])->whereBetween('submitted_on',[$start_date,$end_date])
                ->whereIn('loans.loan_officer_id', $loan_officer_id_array)
                ->whereIn('loan_transaction_type_id',[2,5])
            ->selectRaw("
                CONCAT(users.first_name,' ',users.last_name) loan_officer,
                users.staff_code AS staff_code,
                users.id AS coid,
                branches.name branch,   
                loan_transactions.id,loan_transactions.loan_id,
                loan_transactions.submitted_on
            ")->groupBy("loans.loan_officer_id")->get();
                
                
            }

            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.collection_by_co_pdf',compact('Rate','start_date','loan_officer_id_array','end_date', 'branch_id', 'data', 'branches'));
                }
                $view = theme_view('loan::report.collection_by_co_pdf',
                    compact('Rate','start_date',
                        'end_date', 'branch_id', 'data', 'branches'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                    $view = theme_view('loan::report.collection_by_co_excel',
                    compact('Rate','start_date',
                        'end_date', 'branch_id', 'data', 'branches'));
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
                }
            }
        }
        JavaScript::put([
            'users' => $ARRAY,
            'branches'=> $branches
        ]);

        return theme_view('loan::report.collection_by_co',
            compact('Rate','start_date',
                'end_date', 'branch_id', 'data', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
    }

/**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function repayment(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;  
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}

        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
        
        $currency_id = $request->currency_id;
        $loan_officer_id_array ='';

        if(is_array(json_decode($loan_officer_id))==true){
            $loan_officer_id_array = json_decode($loan_officer_id);
        }else{
            if($loan_officer_id==''){
                if(Auth::user()->roles[0]->id!=5){
                    $loan_officer_id_array = get_member();
                }else{
                    $loan_officer_id_array = User::select("id")->get();
                }
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }
            
        }
       
       
        if(Auth::user()->roles[0]->id!=5){

            if(Auth::user()->is_report_assign==1){
               
                $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')     
                    ->whereIn('loans.loan_officer_id', get_member())
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
               
            }else{
                $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active') 
                                  
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
            }

        }else{
            $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                                $query->where("loans.loan_officer_id", $loan_officer_id);
                            })
                    ->where("loans.loan_officer_id", Auth::user()->id)            
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
        }

        $ARRAY = [];
        $d1=[
            'name'=> 'All',
            'id'  => ''
        ];
        if(Auth::user()->roles[0]->id!=5){
            array_push($ARRAY,$d1);
        }
        foreach($users as $row){
            $d=[
                'name'=> $row->name,
                'id'  => $row->id
            ];
            array_push($ARRAY,$d);
        }
        
        $data = [];
        if(Auth::user()->is_allow_full==1 && Auth::user()->roles[0]->id!=5){
            $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
        }else{
            $branches = Branch::where('id',auth::user()->branch_id)->get();
        }
        $currencies = Currency::get();
        $currency_id=2;
      
        if (!empty($start_date)) {
            // if(Auth::user()->roles[0]->id!=5){

            //     if($loan_officer_id!=""){
            //         $data = DB::select("
            //         SELECT 
            //             loans.cycle,clients.name_eng AS Latam,

            //             clients.Gender,clients.marital_status AS MaritalStatus,
            //             clients .middle_name AS NickName,
            //             (CASE WHEN (`loans`.`currency_id` = 2) THEN `loans`.`principal` ELSE 0 END) AS `AmountofDisKHR`,
            //             (CASE WHEN (`loans`.`currency_id` = 1) THEN `loans`.`principal` ELSE 0 END) AS `AmountofDisUSD`,
            //             CONCAT(clients.first_name,' ',clients.last_name) client,
            //             CONCAT(users.first_name,' ',users.last_name) loan_officer,
            //             `loans`.`disbursed_on_date`        AS `DisDate`,
            //             `GetMatDate`(
            //             `loans`.`id`)       AS `MatDate`,
            //             branches.name branch,loans.client_id,
            //             clients.dob AS DateofBirth,clients.mobile AS Mobile,
            //             loan_transactions.id,loan_transactions.loan_id,
            //             loan_transactions.principal_repaid_derived,
            //             loan_transactions.interest_repaid_derived,
            //             loan_transactions.fees_repaid_derived,
            //             loan_transactions.amount,
            //             GetRepaymentPenalty(loans.id,loans.client_id,loan_transactions.submitted_on) AS penalties_repaid_derived,
            //             loan_transactions.submitted_on,
            //             loans.status,
            //             loan_transactions.created_at,
            //             loans.currency_id AS Currency,
            //             'Cash' as payment_type,
            //             `loans`.`repayment_frequency`      AS `FreqType`,
            //             `loans`.`repayment_frequency_type` AS `PaymentFrequency`,
            //             `loans`.`loan_term`                AS `InstNo`,
            //             `loans`.`cycle`                    AS `LoanCycle`,
            //             (CASE WHEN (`loans`.`currency_id` = 2) THEN `GetBalAmt`(`loans`.`id`) ELSE 0 END) AS `OutstandingBalanceKHR`,
            //             (CASE WHEN (`loans`.`currency_id` = 1) THEN `GetBalAmt`(`loans`.`id`) ELSE 0 END) AS `OutstandingBalanceUSD`
            //             FROM `loan_transactions` 
            //             INNER JOIN `loans` ON `loan_transactions`.`loan_id` = `loans`.`id` 
            //             INNER JOIN `branches` ON `loans`.`branch_id` = `branches`.`id` 
            //             INNER JOIN `clients` ON `loans`.`client_id` = `clients`.`id` 
            //             INNER JOIN `users` ON `loans`.`loan_officer_id` = `users`.`id`  
            //             LEFT JOIN villages v ON v.village_id = clients.village_id
            //             WHERE `loans`.`branch_id` = '".auth::user()->branch_id."' AND `loan_transactions`.`reversed` in(0,2)
            //             AND `loan_transactions`.`submitted_on` BETWEEN '".$start_date."' AND '".$end_date."' AND `loans`.`branch_id` = '".auth::user()->branch_id."' 
            //             and loans.loan_officer_id='".$loan_officer_id."'
            //             AND `loans`.`currency_id` = '".$currency_id."' AND `loan_transaction_type_id` = 2 AND `loans`.`branch_id` = '".auth::user()->branch_id."'
            //             ORDER BY v.name_kh asc
            //     ");
            //     }else{
            //         $data = DB::select("
            //         SELECT 
            //             loans.cycle,clients.name_eng AS Latam,

            //             clients.Gender,clients.marital_status AS MaritalStatus,
            //             clients .middle_name AS NickName,
            //             (CASE WHEN (`loans`.`currency_id` = 2) THEN `loans`.`principal` ELSE 0 END) AS `AmountofDisKHR`,
            //             (CASE WHEN (`loans`.`currency_id` = 1) THEN `loans`.`principal` ELSE 0 END) AS `AmountofDisUSD`,
            //             CONCAT(clients.first_name,' ',clients.last_name) client,
            //             CONCAT(users.first_name,' ',users.last_name) loan_officer,
            //             `loans`.`disbursed_on_date`        AS `DisDate`,
            //             `GetMatDate`(
            //             `loans`.`id`)       AS `MatDate`,
            //             branches.name branch,loans.client_id,
            //             clients.dob AS DateofBirth,clients.mobile AS Mobile,
            //             loan_transactions.id,loan_transactions.loan_id,
            //             loan_transactions.principal_repaid_derived,
            //             loan_transactions.interest_repaid_derived,
            //             loan_transactions.fees_repaid_derived,
            //             loan_transactions.amount,
            //             GetRepaymentPenalty(loans.id,loans.client_id,loan_transactions.submitted_on) AS penalties_repaid_derived,
            //             loan_transactions.submitted_on,
            //             loan_transactions.created_at,
            //             loans.status,
            //             loans.currency_id AS Currency,
            //             'Cash' as payment_type,
            //             `loans`.`repayment_frequency`      AS `FreqType`,
            //             `loans`.`repayment_frequency_type` AS `PaymentFrequency`,
            //             `loans`.`loan_term`                AS `InstNo`,
            //             `loans`.`cycle`                    AS `LoanCycle`,
            //             (CASE WHEN (`loans`.`currency_id` = 2) THEN `GetBalAmt`(`loans`.`id`) ELSE 0 END) AS `OutstandingBalanceKHR`,
            //             (CASE WHEN (`loans`.`currency_id` = 1) THEN `GetBalAmt`(`loans`.`id`) ELSE 0 END) AS `OutstandingBalanceUSD`
            //             FROM `loan_transactions` 
            //             INNER JOIN `loans` ON `loan_transactions`.`loan_id` = `loans`.`id` 
            //             INNER JOIN `branches` ON `loans`.`branch_id` = `branches`.`id` 
            //             INNER JOIN `clients` ON `loans`.`client_id` = `clients`.`id` 
            //             INNER JOIN `users` ON `loans`.`loan_officer_id` = `users`.`id`  
            //             LEFT JOIN villages v ON v.village_id = clients.village_id
            //             WHERE `loans`.`branch_id` = '".auth::user()->branch_id."' AND `loan_transactions`.`reversed` in(0,2) 
            //             AND `loan_transactions`.`submitted_on` BETWEEN '".$start_date."' AND '".$end_date."' AND `loans`.`branch_id` = '".auth::user()->branch_id."' 
            //             AND `loans`.`currency_id` = '".$currency_id."' AND `loan_transaction_type_id` = 2 AND `loans`.`branch_id` = '".auth::user()->branch_id."'
            //             ORDER BY v.name_kh asc
            //     ");
            //     }
                
                
            // }else{
            //     $data = DB::select("
            //     SELECT 
            //         loans.cycle,clients.name_eng AS Latam,

            //         clients.Gender,clients.marital_status AS MaritalStatus,
            //         clients .middle_name AS NickName,
            //         (CASE WHEN (`loans`.`currency_id` = 2) THEN `loans`.`principal` ELSE 0 END) AS `AmountofDisKHR`,
            //         (CASE WHEN (`loans`.`currency_id` = 1) THEN `loans`.`principal` ELSE 0 END) AS `AmountofDisUSD`,
            //         CONCAT(clients.first_name,' ',clients.last_name) client,
            //         CONCAT(users.first_name,' ',users.last_name) loan_officer,
            //         `loans`.`disbursed_on_date`        AS `DisDate`,
            //         `GetMatDate`(
            //         `loans`.`id`)       AS `MatDate`,
            //         branches.name branch,loans.client_id,
            //         clients.dob AS DateofBirth,clients.mobile AS Mobile,
            //         loan_transactions.id,loan_transactions.loan_id,
            //         loan_transactions.principal_repaid_derived,
            //         loan_transactions.interest_repaid_derived,
            //         loan_transactions.fees_repaid_derived,
            //         loan_transactions.amount,
            //         GetRepaymentPenalty(loans.id,loans.client_id,loan_transactions.submitted_on) AS penalties_repaid_derived,
            //         loan_transactions.submitted_on,
            //         loan_transactions.created_at,
            //         loans.status,
            //         loans.currency_id AS Currency,
            //         'Cash' as payment_type,
            //         `loans`.`repayment_frequency`      AS `FreqType`,
            //         `loans`.`repayment_frequency_type` AS `PaymentFrequency`,
            //         `loans`.`loan_term`                AS `InstNo`,
            //         `loans`.`cycle`                    AS `LoanCycle`,
            //         (CASE WHEN (`loans`.`currency_id` = 2) THEN `GetBalAmt`(`loans`.`id`) ELSE 0 END) AS `OutstandingBalanceKHR`,
            //         (CASE WHEN (`loans`.`currency_id` = 1) THEN `GetBalAmt`(`loans`.`id`) ELSE 0 END) AS `OutstandingBalanceUSD`
            //         FROM `loan_transactions` 
            //         INNER JOIN `loans` ON `loan_transactions`.`loan_id` = `loans`.`id` 
            //         INNER JOIN `branches` ON `loans`.`branch_id` = `branches`.`id` 
            //         INNER JOIN `clients` ON `loans`.`client_id` = `clients`.`id` 
            //         INNER JOIN `users` ON `loans`.`loan_officer_id` = `users`.`id`  
            //         LEFT JOIN villages v ON v.village_id = clients.village_id
            //         WHERE `loans`.`branch_id` = '".auth::user()->branch_id."' AND `loan_transactions`.`reversed` in(0,2)
            //         AND `loan_transactions`.`submitted_on` BETWEEN '".$start_date."' AND '".$end_date."' AND `loans`.`branch_id` = '".auth::user()->branch_id."' 
            //         AND `loans`.`currency_id` = '".$currency_id."' 
            //         and loans.loan_officer_id='".$loan_officer_id."'
            //         AND `loan_transaction_type_id` = 2 AND `loans`.`branch_id` = '".auth::user()->branch_id."'
            //         and loans.loan_officer_id='".auth::user()->id."'
            //         ORDER BY v.name_kh asc
            //     ");
            // }
            
            $data = LoanTransaction::
            join("loans","loans.id","loan_id")
            ->join("clients","clients.id","loans.client_id")
            ->join("users","users.id","loans.loan_officer_id")
            ->leftJoin("payment_details","payment_details.id","loan_transactions.payment_detail_id")
            ->leftJoin("payment_types","payment_types.id","payment_details.payment_type_id")
            ->whereIn('reversed',[0,2])->whereBetween('submitted_on',[$start_date,$end_date])
            ->whereIn('loans.loan_officer_id', $loan_officer_id_array)
            ->where('loan_transaction_type_id',2)
        ->selectRaw("
             payment_types.name as payment_type,
            CONCAT(clients.first_name,' ',clients.last_name) client,
            CONCAT(users.first_name,' ',users.last_name) loan_officer,
            loan_transactions.id,loan_transactions.loan_id,
            SUM(IFNULL(loan_transactions.principal_repaid_derived,0)) as principal_repaid_derived,
            SUM(IFNULL(loan_transactions.interest_repaid_derived,0)) as interest_repaid_derived,
            SUM(IFNULL(loan_transactions.fees_repaid_derived,0)) as fees_repaid_derived,
            SUM(IFNULL(loan_transactions.penalties_repaid_derived,0))+ sum(IFNULL(GetRepaymentPenalty(loans.id,loans.client_id,DATE_FORMAT(loan_transactions.submitted_on,'%Y-%m-%d')),0)) as penalties_repaid_derived,
            loan_transactions.submitted_on,
            loan_transactions.created_at,
            loans.status,
            loans.currency_id AS Currency
        ")->groupBy("loans.id")->get();
                //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.repayment_pdf',compact('start_date','loan_officer_id_array','end_date', 'branch_id', 'data', 'branches'));
                }
                $view = theme_view('loan::report.repayment_pdf',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                    $view = theme_view('loan::report.repayment_excel',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches'));
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
                }
            }
        }
        JavaScript::put([
            'users' => $ARRAY,
            'branches'=> $branches
        ]);
        return theme_view('loan::report.repayment',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
    }
    
    public function expected_repayment(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        $data = [];
        if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
        }else{
            $branches = Branch::where('id',auth::user()->branch_id)->get();
        }
        if (!empty($start_date)) {
            $data = DB::table("loan_repayment_schedules")
                ->join("loans", "loan_repayment_schedules.loan_id", "loans.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("currencies","currencies.id","loans.currency_id")
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_repayment_schedules.due_date', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    if($branch_id!='All'){
                        $query->where('loans.branch_id', $branch_id);
                    }
                   
                })
                ->where('loans.status', 'active')
               
                ->selectRaw("branches.name branch,currencies.code as currency,loans.branch_id,coalesce(sum(loan_repayment_schedules.principal-loan_repayment_schedules.principal_written_off_derived),0) principal,coalesce(sum(loan_repayment_schedules.interest-loan_repayment_schedules.interest_written_off_derived-loan_repayment_schedules.interest_waived_derived),0) interest,coalesce(sum(loan_repayment_schedules.fees-loan_repayment_schedules.fees_written_off_derived-loan_repayment_schedules.fees_waived_derived),0) fees,coalesce(sum(loan_repayment_schedules.penalties-loan_repayment_schedules.penalties_written_off_derived-loan_repayment_schedules.penalties_waived_derived),0) penalties,coalesce(sum(loan_repayment_schedules.principal_repaid_derived),0) principal_repaid_derived,coalesce(sum(loan_repayment_schedules.interest_repaid_derived),0) interest_repaid_derived,coalesce(sum(loan_repayment_schedules.fees_repaid_derived),0) fees_repaid_derived,coalesce(sum(loan_repayment_schedules.penalties_repaid_derived),0) penalties_repaid_derived")
                ->groupBy('branches.id','loans.currency_id')
                ->get();
            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.expected_repayment_pdf',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches')); 
                    // return theme_view('loan::report.expected_repayment_pdf', compact('start_date','end_date', 'branch_id', 'data', 'branches'));
                    // $pdf = PDF::loadView(theme_view_file('loan::report.expected_repayment_pdf'), compact('start_date',
                    //     'end_date', 'branch_id', 'data', 'branches'));
                    // return $pdf->download(trans_choice('loan::general.expected', 1) . ' ' . trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').pdf');
                }
                $view = theme_view('loan::report.expected_repayment_pdf',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.expected', 1) . ' ' . trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.expected', 1) . ' ' . trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.expected', 1) . ' ' . trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
                }
            }
        }
        return theme_view('loan::report.expected_repayment',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches'));
    }

    public function arrears(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
        $frequency_types_id = $request->frequency_types_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        $loan_frequency_types = DB::table("repayment_frequency_type")->select('name','id')->get();
        // $data = [];
        $group = Loan::selectRaw("group_id")->whereIn('group_id',['1','0'])->groupBY('group_id')->get();
        
        if(Auth::user()->roles[0]->id!=5){
            if(Auth::user()->is_report_assign==1){
                $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')     
                    ->whereIn('loans.loan_officer_id', get_member())
                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                        $query->where("loans.loan_officer_id", $loan_officer_id);
                    })   
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
            }else{
                $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active') 
                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                        $query->where("loans.loan_officer_id", $loan_officer_id);
                    })               
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
            }
        }else{
            $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->where("loans.loan_officer_id", Auth::user()->id)            
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
        }

        $ARRAY = [];
        $d1=[
            'name'=> 'All',
            'id'  => ''
        ];
        if(Auth::user()->roles[0]->id!=5){
        array_push($ARRAY,$d1);
        }
        foreach($users as $row){
            $d=[
                'name'=> $row->name,
                'id'  => $row->id
            ];
            array_push($ARRAY,$d);
        }

        if($frequency_types_id !='All'){

            $repayment_frequency_types = DB::table("repayment_frequency_type")->where('id',$frequency_types_id)->select('name','id');
        }
        else{

            $repayment_frequency_types = DB::table("repayment_frequency_type")->select('name','id');
        }
        if(is_array(json_decode($loan_officer_id))==true){
            $loan_officer_id_array = json_decode($loan_officer_id);
        }else{
            if($loan_officer_id==''){
                $loan_officer_id_array =  get_member();
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }
            
        }
       
        if(Auth::user()->is_allow_full==1 && Auth::user()->roles[0]->id!=5){
            $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
        }else{
            $branches = Branch::where('id',auth::user()->branch_id)->get();
        }
        if (!empty($end_date)) {
            // $data = Loan::with("repayment_schedules")
            //     ->join(DB::raw("(select*from loan_repayment_schedules where loan_repayment_schedules.due_date<'$end_date' and total_due>0) loan_repayment_schedules"), "loan_repayment_schedules.loan_id", "loans.id")
            //     ->join("branches", "loans.branch_id", "branches.id")
            //     ->join("loan_products", "loans.loan_product_id", "loan_products.id")
            //     ->join("clients", "loans.client_id", "clients.id")
            //     ->leftJoin("users", "loans.loan_officer_id", "users.id")
            //     ->when($branch_id, function ($query) use ($branch_id) {
            //         $query->where('loans.branch_id', $branch_id);
            //     })
            //     ->where('loans.status', 'active')
            //     ->where('loans.branch_id', $branch_id)
            //     ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,branches.name branch,clients.mobile,loans.client_id,loan_products.name loan_product,loans.expected_maturity_date,loans.disbursed_on_date,loans.id,(SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date,loans.principal")
            //     ->groupBy('loans.id')
            //     ->get();
            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.arrears_pdf', compact('start_date',
                    'end_date', 'branch_id','loan_frequency_types','group', 'loan_officer_id_array','branches','repayment_frequency_types','frequency_types_id','users','loan_officer_id','currencies','currency_id')); 
                    // $pdf = PDF::loadView(theme_view_file('loan::report.arrears_pdf'), compact('start_date',
                    //     'end_date', 'branch_id', 'branches'))->setPaper('A4', 'landscape');
                    // return $pdf->download(trans_choice('loan::general.arrears', 1) . '( as at ' . $end_date . ').pdf');
                }
                $view = theme_view('loan::report.arrears_excel',
                compact('start_date',
                'end_date', 'branch_id','loan_frequency_types','group', 'loan_officer_id_array','branches','repayment_frequency_types','frequency_types_id','users','loan_officer_id','currencies','currency_id'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.arrears', 1) . '(as at ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.arrears', 1) . '(as at ' . $end_date . ').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.arrears', 1) . '(as at' . $end_date . ').csv');
                }
            }
        }
        JavaScript::put([
            'users' => $ARRAY,
            'branches'=> $branches
        ]);

        return theme_view('loan::report.arrears',
            compact('start_date',
                'end_date', 'branch_id','loan_frequency_types','group', 'loan_officer_id_array','branches','repayment_frequency_types','frequency_types_id','users','loan_officer_id','currencies','currency_id'));
    }

    public function disbursement(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
       
        $status = $request->status;
        $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
 
        $loan_product_id = $request->loan_product_id;
        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
       
        if(Auth::user()->roles[0]->id!=5){
            if(Auth::user()->is_report_assign==1){
                $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')     
                    ->whereIn('loans.loan_officer_id', get_member())
                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                        $query->where("loans.loan_officer_id", $loan_officer_id);
                    })   
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
            }else{
                $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active') 
                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                        $query->where("loans.loan_officer_id", $loan_officer_id);
                    })               
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
            }
        }else{
            $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->where("loans.loan_officer_id", Auth::user()->id)            
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
        }
                $ARRAY = [];
                $d1=[
                    'name'=> 'All',
                    'id'  => ''
                ];
                if(Auth::user()->roles[0]->id!=5){
                array_push($ARRAY,$d1);
                }
                foreach($users as $row){
                    $d=[
                        'name'=> $row->name,
                        'id'  => $row->id
                    ];
                    array_push($ARRAY,$d);
                }

                

        $loan_products = LoanProduct::all();
        $data = [];
        if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
        }else{
            $branches = Branch::where('id',auth::user()->branch_id)->get();
        }
        
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        if (!empty($start_date)) {
             
            $data = Loan::with("repayment_schedules")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("funds", "loans.fund_id", "funds.id")
                ->join("loan_purposes", "loans.loan_purpose_id", "loan_purposes.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->where('loans.branch_id', $branch_id)
                ->whereIn('loans.status',['active','closed'])
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loans.disbursed_on_date', [$start_date, $end_date]);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    if($currency_id!='All'){
                        $query->where('loans.currency_id', $currency_id);
                    }
                    
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array,$request,$users) {
                    if($request->loan_officer_id==null){
                        $loan_officer_id_arrays = array();
                        foreach($users as $row){
                            $d=$row->id;
                            array_push($loan_officer_id_arrays,$d);
                        }
                        $query->whereIn('loans.loan_officer_id', $loan_officer_id_arrays);
                    } else{
                        $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
                    } 
                    
                })
                
                ->when($loan_product_id, function ($query) use ($loan_product_id) {
                    $query->where('loans.loan_product_id', $loan_product_id);
                })
                ->when($status, function ($query) use ($status) {
                    $query->where('loans.status', $status);
                })
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                clients.gender,right(loans.account_number,8) as account_number,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,
                loan_purposes.name loan_purpose,loans.disbursement_charges,funds.name fund,branches.name branch,clients.mobile,loans.client_id,loan_products.name loan_product,loans.expected_maturity_date,loans.disbursed_on_date,loans.id,loans.principal,loans.status,loans.repayment_frequency,loans.repayment_frequency_type,loans.currency_id")
                ->get();
                
            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.disbursement_pdf', compact('start_date',
                     'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id','currency_id','loan_officer_id_array','loan_product_id', 'loan_products', 'users', 'status'));
                     
                    // $pdf = PDF::loadView(theme_view_file('loan::report.disbursement_pdf'), compact('start_date',
                    //     'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'loan_product_id', 'loan_products', 'users', 'status'))->setPaper('A4', 'landscape');
                    // return $pdf->download(trans_choice('loan::general.disbursement', 1) . '(' . $start_date . '  to ' . $end_date . ').pdf');
                }
                $view = theme_view('loan::report.disbursement_excel',
                    compact('start_date',
                    'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id','currency_id','loan_officer_id_array','loan_product_id', 'loan_products', 'users', 'status'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.disbursement', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.disbursement', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.disbursement', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
                }
            }
        }
        JavaScript::put([
            'users' => $ARRAY,
            'branches'=> $branches
        ]);

        return theme_view('loan::report.disbursement',
            compact('start_date',
                'end_date', 'branch_id', 'data','currencies','currency_id', 'branches','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products', 'users', 'status'));
    }
    /**Store a newly created resource in storage. 
     * @param Request @request
     * @return Respone
     * 
    */
    public function paidoff(Request $request){

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;

        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        $status = 'Closed';

        $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
        $loan_product_id = $request->loan_product_id;
        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
       
                if(Auth::user()->is_report_assign==1){
                    $users = User::where('users.branch_id',auth::user()->branch_id)
                        ->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active')     
                        ->whereIn('loans.loan_officer_id', get_member())
                        ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                            $query->where("loans.loan_officer_id", $loan_officer_id);
                        })   
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                        ->distinct()->get();
                }else{
                    $users = User::where('users.branch_id',auth::user()->branch_id)
                        ->join('loans','loans.loan_officer_id','users.id')
                        ->where('loans.status','active') 
                        ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                            $query->where("loans.loan_officer_id", $loan_officer_id);
                        })               
                        ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                        ->distinct()->get();
                }

                $ARRAY = [];
                $d1=[
                    'name'=> 'All',
                    'id'  => ''
                ];
                if(Auth::user()->roles[0]->id!=5){
                    array_push($ARRAY,$d1);
                }
                foreach($users as $row){
                    $d=[
                        'name'=> $row->name,
                        'id'  => $row->id
                    ];
                    array_push($ARRAY,$d);
                }

                

        $loan_products = LoanProduct::all();
        $data = [];
        if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
        }else{
            $branches = Branch::where('id',auth::user()->branch_id)->get();
        }
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        if (!empty($start_date)) {
             
            $data = Loan::with("repayment_schedules")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("funds", "loans.fund_id", "funds.id")
                ->join("loan_purposes", "loans.loan_purpose_id", "loan_purposes.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->where('loans.branch_id', $branch_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loans.paidoff_date', [$start_date, $end_date]);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    if($currency_id!="All"){
                        $query->where('loans.currency_id', $currency_id);
                    }
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array,$request,$users) {
                    if($request->loan_officer_id==null){
                        $loan_officer_id_arrays = array();
                        foreach($users as $row){
                            $d=$row->id;
                            array_push($loan_officer_id_arrays,$d);
                        }
                        $query->whereIn('loans.loan_officer_id', $loan_officer_id_arrays);
                    } else{
                        $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
                    } 
                    
                })
                
                ->when($loan_product_id, function ($query) use ($loan_product_id) {
                    $query->where('loans.loan_product_id', $loan_product_id);
                })
                ->when($status, function ($query) use ($status) {
                    $query->where('loans.status', $status);
                })
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,clients.gender,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,loan_purposes.name loan_purpose,funds.name fund,branches.name branch,clients.mobile,loans.client_id,loan_products.name loan_product,loans.paidoff_date,loans.disbursed_on_date,loans.id,loans.principal,loans.status,loans.repayment_frequency,loans.repayment_frequency_type,loans.currency_id")
                ->get();

            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.paid_off_loan_pdf', compact('start_date',
                     'end_date', 'branch_id', 'branches', 'loan_officer_id','currency_id','loan_officer_id_array','loan_product_id', 'loan_products', 'users', 'status'));
                }
            }
            if ($request->download) {
                if ($request->type == 'excel') {
                    $view = theme_view('loan::report.paid_off_loan_excel', compact('start_date',
                     'end_date', 'branch_id', 'branches', 'loan_officer_id','currency_id','loan_officer_id_array','loan_product_id', 'loan_products', 'users', 'status'));
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.paid_off_loan', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
                     
                }
            }
        }
        JavaScript::put([
            'users' => $ARRAY,
            'branches'=> $branches
        ]);

        return theme_view('loan::report.paid_off_loan',
            compact('start_date',
                'end_date', 'branch_id', 'data','currencies','currency_id', 'branches','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products', 'users', 'status'));
    }
    /**Store a newly created resource in storage. 
     * @param Request @request
     * @return Respone
     * 
    */
    public function AlertLoanMaturity(Request $request){

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;

        if($branch_id==""){ $branch_id= Auth::user()->branch_id;}
        $status = 'active';

        $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
        $loan_product_id = $request->loan_product_id;
        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
       
        if(Auth::user()->roles[0]->id!=5){
            $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                        $query->where("loans.loan_officer_id", $loan_officer_id);
                    })             
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
        }else{
            $users = User::where('users.branch_id',auth::user()->branch_id)
                    ->join('loans','loans.loan_officer_id','users.id')
                    ->where('loans.status','active')   
                    ->where("loans.loan_officer_id", Auth::user()->id)            
                    ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                    ->distinct()->get();
        }

                $ARRAY = [];
                $d1=[
                    'name'=> 'All',
                    'id'  => ''
                ];
                if(Auth::user()->roles[0]->id!=5){
                array_push($ARRAY,$d1);
                }
                foreach($users as $row){
                    $d=[
                        'name'=> $row->name,
                        'id'  => $row->id
                    ];
                    array_push($ARRAY,$d);
                }

                

        $loan_products = LoanProduct::all();
        $data = [];
        if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)->where('franchises_id',Auth::user()->franchises_id)->get();
        }else{
            $branches = Branch::where('id',auth::user()->branch_id)->get();
        }
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        if (!empty($start_date)) {
             
            $data = Loan::
                join("branches", "loans.branch_id", "branches.id")
                ->join("funds", "loans.fund_id", "funds.id")
                ->join("loan_purposes", "loans.loan_purpose_id", "loan_purposes.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->where('loans.branch_id', $branch_id)
                ->whereRaw(DB::raw("GetMatDate(loans.id) between '".$start_date."' and '".$end_date."'"))
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('loans.currency_id', $currency_id);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array,$request,$users) {
                    if($request->loan_officer_id==null){
                        $loan_officer_id_arrays = array();
                        foreach($users as $row){
                            $d=$row->id;
                            array_push($loan_officer_id_arrays,$d);
                        }
                        $query->whereIn('loans.loan_officer_id', $loan_officer_id_arrays);
                    } else{
                        $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
                    } 
                    
                })
                
                ->when($loan_product_id, function ($query) use ($loan_product_id) {
                    $query->where('loans.loan_product_id', $loan_product_id);
                })
                ->when($status, function ($query) use ($status) {
                    $query->where('loans.status', $status);
                })
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,clients.gender,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,loan_purposes.name loan_purpose,funds.name fund,branches.name branch,clients.mobile,loans.client_id,GetMatDate(loans.id) as expected_maturity_date,loan_products.name loan_product,loans.paidoff_date,loans.disbursed_on_date,loans.id,loans.id as loan_id,loans.principal,loans.status,loans.repayment_frequency,loans.repayment_frequency_type,loans.currency_id")
                ->get();

            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.alert_loan_maturity_pdf', compact('start_date',
                     'end_date', 'branch_id', 'branches', 'loan_officer_id','currency_id','loan_officer_id_array','loan_product_id', 'loan_products', 'users', 'status'));
                }
                if ($request->type == 'excel') {
                    return theme_view('loan::report.alert_loan_maturity_excel', compact('start_date',
                     'end_date', 'branch_id', 'branches', 'loan_officer_id','currency_id','loan_officer_id_array','loan_product_id', 'loan_products', 'users', 'status'));
                }
            }
        }
        JavaScript::put([
            'users' => $ARRAY,
            'branches'=> $branches
        ]);

        return theme_view('loan::report.alert_loan_maturity',
            compact('start_date',
                'end_date', 'branch_id', 'data','currencies','currency_id', 'branches','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products', 'users', 'status'));
    }
}
