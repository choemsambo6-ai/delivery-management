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
use JavaScript;
use PDF;
use Modules\Core\Entities\Currency;
use Modules\Loan\Entities\LoanTransaction;
use Illuminate\Support\Facades\Cache;
class ReportController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('asia/phnom_penh');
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
        if($branch_id=="0"){ $branch_id="";}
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
                $loan_officer_id_array =  get_member_new($branch_id);
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            } 
        }

        $currency_id = $request->currency_id;

        if($frequency_types_id !='All'){
            $repayment_frequency_types = DB::table("repayment_frequency_type")
            ->where('id',$frequency_types_id)
            ->select('name','id');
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

       

        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();
        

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
        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
             $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }
 
        $data = [];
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
               
                ->selectRaw("loan_products.product_code,villages.name_kh,concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) loan_officer,branches.name branch,clients.mobile,loans.cycle,loans.client_id,loan_products.name loan_product,loan_repayment_schedules.loan_id,loans.expected_maturity_date,loan_repayment_schedules.total_due,(loan_repayment_schedules.principal+loan_repayment_schedules.interest+loan_repayment_schedules.fees+loan_repayment_schedules.penalties-loan_repayment_schedules.principal_written_off_derived-loan_repayment_schedules.interest_written_off_derived-loan_repayment_schedules.fees_written_off_derived-loan_repayment_schedules.penalties_written_off_derived-loan_repayment_schedules.interest_waived_derived-loan_repayment_schedules.fees_waived_derived-loan_repayment_schedules.penalties_waived_derived) expected_amount,loan_repayment_schedules.due_date")
                ->get();

            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {    
                    
                    return theme_view('loan::report.collection_sheet_print',compact('start_date',
                    'end_date', 'branch_id','frequency_types_id','data', 'groupAll','branches','currencies','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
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
    public function collection_sheet_wo(Request $request)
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
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();
        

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
        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
             $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }
 
        $loan_products = LoanProduct::where('branch_id',$branch_id)->get();
        $currencies = Currency::get();
        if (!empty($start_date)) {
            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {    
                    
                    return theme_view('loan::report.collection_sheet_wo_print',compact('start_date',
                    'end_date', 'branch_id','frequency_types_id', 'groupAll','branches','currencies','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
                }

                $view = theme_view('loan::report.collection_sheet_wo_excel',
                compact('start_date',
                'end_date', 'branch_id','frequency_types_id', 'groupAll','branches','currencies','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
               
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
        return theme_view('loan::report.collection_sheet_wo',compact('start_date','end_date', 'branch_id','frequency_types_id', 'currency_id','group','groupAll','branches','currencies','loan_frequency_types','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
    }


    public function collect_by_co(Request $request)
    {
        // Retrieve inputs
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $currency_id = 2;
        $loan_officer_id = $request->loan_officer_id;
        $loan_officer_id_array = '';
        $currencies = Currency::get();
        
        if($branch_id=="0"){ $branch_id="";}

        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();

         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
             $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }

        // Get the latest exchange rate
        $Rate = ExchangeRate::orderBy('rate_date', 'desc')->first();
        // Determine loan officer IDs based on user role

        $whereCo="";
        if($loan_officer_id==''){
            $loan_officer_id_array = get_member_new($branch_id);
        }else{
            if(!empty($request->type)){
                $loan_officer_id_array = json_decode($request->loan_officer_id);
            }else{
                $loan_officer_id_array = array_map('intval',explode(',', $request->loan_officer_id));
            }
        } 

    
        // Determine branch ID based on user role
        if (empty($branch_id)) {
            $branch_id = Auth::user()->branch_id;
        }
        
       // Get the IDs of members assigned to the current manager
       $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
       $assignMemberIds = DB::table('assign_member')
       ->where('menager_id', Auth::user()->id)
       ->pluck('member_id')
       ->toArray(); // Convert to an array
       // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
       $users = User::where('users.branch_id', $branch_id)
       ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
       ->where('loans.status', 'active')
       ->when($is_report_asign, function ($query) use ($is_report_asign) {
           if($is_report_asign!=1){
               $query->whereIn('loans.loan_officer_id', $assignMemberIds);
           }
       })
       ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
       ->distinct()
       ->get();

    
        // Prepare user dropdown data
        $ARRAY = [];
        if (Auth::user()->roles[0]->id != 5) {
            $ARRAY[] = ['name' => 'All', 'id' => ''];
        }
        foreach ($users as $row) {
            $ARRAY[] = ['name' => $row->name, 'id' => $row->id];
        }
    
        // Query data based on user permissions and input filters
     
            $dataQuery = LoanTransaction::join("loans", "loans.id", "loan_transactions.loan_id")
                ->join("clients", "clients.id", "loans.client_id")
                ->join("users", "users.id", "loans.loan_officer_id")
                ->leftJoin("branches", "branches.id", "loan_transactions.branch_id")
                ->whereIn('reversed', [0, 2])
                ->whereBetween('submitted_on', [$start_date, $end_date])
                ->whereIn('loans.loan_officer_id', $loan_officer_id_array)
                
                ->whereIn('loan_transaction_type_id', [2, 5, 8])
                ->selectRaw("CONCAT(users.first_name,' ',users.last_name) as loan_officer,
                             users.staff_code AS staff_code,
                             users.id AS coid,
                             branches.name as branch,
                             loan_transactions.id,
                             loan_transactions.loan_id,
                             loan_transactions.submitted_on")
                ->groupBy("loans.loan_officer_id");
    
            // Filter by branch if user role is not 5
            if (Auth::user()->roles[0]->id == 5) {
                $dataQuery->where("loan_transactions.branch_id", Auth::user()->branch_id);
            }
    
            $data = $dataQuery->get();
        
    
        // Prepare JavaScript variables
        JavaScript::put(['users' => $ARRAY, 'branches' => $branches]);
    
        // Render view with data
        $viewData = compact('Rate', 'start_date', 'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'loan_officer_id_array', 'users', 'currencies', 'currency_id');
        return theme_view('loan::report.collection_by_co', $viewData);
    }

/**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    // public function repayment(Request $request)
    // {
    //     $start_date = $request->start_date;
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;  
    //     $loan_officer_id = $request->loan_officer_id;
    //     $reversed = $request->reversed;
    //     if($branch_id=="0"){ $branch_id="";}
    //     $currency_id = $request->currency_id;
    //     $loan_officer_id_array ='';
    //     $whereCo="";
    //     if($loan_officer_id==''){
    //         $loan_officer_id_array = get_member_new($branch_id);
    //         $co = implode(',', $loan_officer_id_array);
    //         $whereCo=" l.loan_officer_id in(".$co.")";
    //     }else{
    //         if(!empty($request->type)){
    //             $loan_officer_id_array = json_decode($request->loan_officer_id);
    //         }else{
    //             $loan_officer_id_array = array_map('intval',explode(',', $request->loan_officer_id));
    //         }
    //         $co = implode(',', $loan_officer_id_array);
       
    //         $whereCo=" l.loan_officer_id in(".$co.")";
    //     } 

   

    //     // Get the IDs of members assigned to the current manager
    //     $is_report_asign = 0;
    //     if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
    //         $is_report_asign=1;
    //     }
    //     $assignMemberIds = DB::table('assign_member')
    //     ->where('menager_id', Auth::user()->id)
    //     ->pluck('member_id')
    //     ->toArray(); // Convert to an array
    //     // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
    //     $users = User::where('users.branch_id', $branch_id)
    //     ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
    //     ->where('loans.status', 'active')
    //     ->when($is_report_asign, function ($query) use ($is_report_asign) {
    //         if($is_report_asign!=1){
    //             $query->whereIn('loans.loan_officer_id', $assignMemberIds);
    //         }
    //     })
    //     ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
    //     ->distinct()
    //     ->get();


    //     $ARRAY = [];
    //     $d1=[
    //         'name'=> 'All',
    //         'id'  => ''
    //     ];
    //     if(Auth::user()->roles[0]->id!=5){
    //         array_push($ARRAY,$d1);
    //     }
    //     foreach($users as $row){
    //         $d=[
    //             'name'=> $row->name,
    //             'id'  => $row->id
    //         ];
    //         array_push($ARRAY,$d);
    //     }
        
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
    //     $currencies = Currency::get();
    //     $currency_id=2;
       
    //     if (!empty($start_date)) {
           
    //         $data = DB::select("
    //             SELECT 
    //                     'cash' AS payment_type,
    //                             CONCAT(c.first_name, ' ', c.last_name) AS client,
    //                             CONCAT(u.first_name, ' ', u.last_name) AS loan_officer,
    //                             c.id AS client_id,
    //                             lt.loan_id,
    //                             SUM(lt.principal_repaid_derived) AS principal_repaid_derived,
    //                             SUM(lt.interest_repaid_derived) AS interest_repaid_derived,
    //                             SUM(lt.fees_repaid_derived) AS fees_repaid_derived,
    //                             SUM(lt.penalties_repaid_derived) + SUM(GetRepaymentPenalty(l.id, l.client_id, DATE_FORMAT(lt.submitted_on, '%Y-%m-%d'))) AS penalties_repaid_derived,
    //                             lt.submitted_on,
    //                             lt.created_at,
    //                             l.status,
    //                             l.currency_id AS Currency
    //             FROM `loan_transactions` lt 
    //             INNER JOIN loans l ON l.id = lt.loan_id
    //             INNER JOIN clients c ON c.id = l.client_id
    //             INNER JOIN users u ON u.id = l.loan_officer_id
    //             WHERE lt.`submitted_on` BETWEEN '".$start_date."' AND '".$end_date."'
    //             AND lt.branch_id=".$branch_id." AND lt.`loan_transaction_type_id`=2
    //             and lt.reversed='".$reversed."' and ".$whereCo."
    //             GROUP BY lt.`id`
    //             ORDER BY lt.loan_id ASC
    //         ");
            
    //             //check if we should download
    //         if ($request->download) {
    //             if ($request->type == 'pdf') {
    //                 return theme_view('loan::report.repayment_pdf',compact('start_date','loan_officer_id_array','end_date', 'branch_id', 'data', 'branches'));
    //             }

    //             $view = theme_view('loan::report.repayment_excel',
    //                     compact('start_date',
    //             'end_date', 'branch_id', 'data','reversed', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
    //             if ($request->type == 'excel_2007') {
    //                 return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
    //             }
    //             if ($request->type == 'excel') {
                   
    //                 return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
    //             }
    //             if ($request->type == 'csv') {
    //                 return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
    //             }
    //         }
    //     }
    //     JavaScript::put([
    //         'users' => $ARRAY,
    //         'branches'=> $branches
    //     ]);
    //     return theme_view('loan::report.repayment',
    //         compact('start_date',
    //             'end_date', 'branch_id', 'data','reversed', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
    // }

    public function repayment(Request $request)
    {
        // Retrieve input
        $start_date       = $request->input('start_date');
        $end_date         = $request->input('end_date');
        $branch_id        = $request->input('branch_id', '');
        $loan_officer_id  = $request->input('loan_officer_id', '');
        $reversed         = $request->input('reversed');
        $currency_id      = $request->input('currency_id', 2); // default to 2 if not provided

        if ($branch_id == "0") {
            $branch_id = "";
        }

        // Determine loan officer IDs
        if (empty($loan_officer_id)) {
            // If no loan_officer_id is given, get all officers for this branch
            $loan_officer_id_array = get_member_new($branch_id);
        } else {
            // If loan_officer_id is provided, parse it (check if it's JSON or comma-separated)
            if (!empty($request->type)) {
                $loan_officer_id_array = json_decode($loan_officer_id, true);
            } else {
                $loan_officer_id_array = array_map('intval', explode(',', $loan_officer_id));
            }
        }

        // Determine reporting assignment conditions
        $user_role_id = Auth::user()->roles[0]->id;
        // If user is not Manager (3) or Admin (1), we set $is_report_asign = 1
        $is_report_asign = (!in_array($user_role_id, [1,3])) ? 1 : 0;

        $assignMemberIds = DB::table('assign_member')
            ->where('menager_id', Auth::user()->id)
            ->pluck('member_id')
            ->toArray();

        // Fetch users (loan officers) based on conditions
        $cacheKey = "users_{$branch_id}_{$is_report_asign}_" . md5(json_encode($assignMemberIds));

        $users = Cache::remember($cacheKey, 3600, function () use ($branch_id, $is_report_asign, $assignMemberIds) {
            return User::join('loans', 'loans.loan_officer_id', '=', 'users.id')
                ->where('users.branch_id', $branch_id)
                ->where('loans.status', 'active')
                ->when($is_report_asign, function ($query) use ($assignMemberIds) {
                    return $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                })
                ->selectRaw("CONCAT(users.first_name, ' ', users.last_name) as name, users.id")
                ->distinct()
                ->get();
        });
       

        // Prepare users array for the front-end
        $userList = [];
        // If user is not role 5, add 'All' option
        if ($user_role_id != 5) {
            $userList[] = ['name' => 'All', 'id' => ''];
        }

        foreach ($users as $row) {
            $userList[] = ['name' => $row->name, 'id' => $row->id];
        }

        // Prepare branches and currencies
        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();

        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')
                ->get();
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)
                ->orderBy('id', 'ASC')
                ->get();
        }

        $currencies = Currency::all(); // Load all currencies

        // Main query only if we have a date range
        $data = [];
        if (!empty($start_date) && !empty($end_date)) {
            // Build the query for loan transactions
            // Note: We're using whereIn() for loan_officer_id if $loan_officer_id_array is not empty.
            // If it's empty, it means "All," so we skip that filter.
            $data = DB::table('loan_transactions as lt')
                ->selectRaw("
                    'cash' AS payment_type,
                    CONCAT(c.first_name, ' ', c.last_name) AS client,
                    CONCAT(u.first_name, ' ', u.last_name) AS loan_officer,
                    c.id AS client_id,
                    lt.loan_id,
                    SUM(lt.principal_repaid_derived) AS principal_repaid_derived,
                    SUM(lt.interest_repaid_derived) AS interest_repaid_derived,
                    SUM(lt.fees_repaid_derived) AS fees_repaid_derived,
                    SUM(lt.penalties_repaid_derived) + SUM(GetRepaymentPenalty(l.id, l.client_id, DATE_FORMAT(lt.submitted_on, '%Y-%m-%d'))) AS penalties_repaid_derived,
                    lt.submitted_on,
                    lt.created_at,
                    l.status,
                    l.currency_id AS Currency
                ")
                ->join('loans as l', 'l.id', '=', 'lt.loan_id')
                ->join('clients as c', 'c.id', '=', 'l.client_id')
                ->join('users as u', 'u.id', '=', 'l.loan_officer_id')
                ->whereBetween('lt.submitted_on', [$start_date, $end_date])
                ->where('lt.loan_transaction_type_id', 2)
                ->where('lt.branch_id', $branch_id)
                ->where('lt.reversed', $reversed)
                ->when(!empty($loan_officer_id_array), function($query) use ($loan_officer_id_array) {
                    return $query->whereIn('l.loan_officer_id', $loan_officer_id_array);
                })
                ->groupBy('lt.id')
                ->orderBy('lt.loan_id', 'ASC')
                ->get();

                
            // Handle downloads
            if ($request->has('download')) {
                $viewData = compact(
                    'start_date', 'end_date', 'branch_id', 'data', 'reversed', 
                    'branches', 'loan_officer_id', 'loan_officer_id_array', 'users', 'currencies', 'currency_id'
                );

                if ($request->type == 'pdf') {
                    return theme_view('loan::report.repayment_pdf', $viewData);
                }

                $view = theme_view('loan::report.repayment_excel', $viewData);
                $fileName = trans_choice('loan::general.repayment', 1) . "($start_date to $end_date)";

                switch ($request->type) {
                    case 'excel_2007':
                        return Excel::download(new LoanExport($view), "$fileName.xlsx");
                    case 'excel':
                        return Excel::download(new LoanExport($view), "$fileName.xls");
                    case 'csv':
                        return Excel::download(new LoanExport($view), "$fileName.csv");
                }
            }
        }

        // Pass data to JavaScript
        JavaScript::put([
            'users' => $userList,
            'branches' => $branches
        ]);

        return theme_view('loan::report.repayment', compact(
            'start_date',
            'end_date',
            'branch_id',
            'data',
            'reversed',
            'branches',
            'loan_officer_id',
            'loan_officer_id_array',
            'users',
            'currencies',
            'currency_id'
        ));
    }
    public function repayment_writtenoff(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;       
        $loan_officer_id = $request->loan_officer_id;
        $currency_id = $request->currency_id;
        $loan_officer_id_array ='';
        if(is_array(json_decode($loan_officer_id))==true){
            $loan_officer_id_array = json_decode($loan_officer_id);
        }else{
            if($loan_officer_id==''){
                $loan_officer_id_array = $loan_officer_id;
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }  
        }
        if($branch_id=="0"){ $branch_id="";}
        
        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();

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
        $data = [];
       $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }
        $currencies = Currency::all();
        if (!empty($start_date)) {
            $data = DB::table("loan_transactions")
                ->join("loans", "loan_transactions.loan_id", "loans.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->join("loan_products", "loan_products.id", "loans.loan_product_id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->leftJoin("villages", "villages.village_id", "clients.village_id")
                ->leftJoin("communes", "communes.commune_id", "clients.commune_id")
                ->leftJoin("districts", "districts.district_id", "clients.district_id")
                ->leftJoin("provinces", "provinces.province_id", "clients.province_id")
                ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
                ->leftJoin("client_identification_types", "client_identification_types.id", "clients.client_identification_type_id")
                ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
               
                ->where('loan_transactions.reversed',0)
                ->where('loans.status','written_off')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    if($branch_id!="All"){
                        $query->where('loans.branch_id', $branch_id);
                    }
                })
                ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array) {
                    $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
                })
                ->where('loan_transaction_type_id', 8)                               
                ->where('loans.branch_id', $branch_id)
                ->selectRaw("loans.cycle,clients.name_eng as Latam,
                clients.Gender,clients.marital_status as MaritalStatus,
                clients .middle_name as NickName,
                (CASE WHEN (`loans`.`currency_id` = 2) THEN `loans`.`principal` ELSE 0 END) AS `AmountofDisKHR`,
                (CASE WHEN (`loans`.`currency_id` = 1) THEN `loans`.`principal` ELSE 0 END) AS `AmountofDisUSD`,
                concat(clients.first_name,' ',clients.last_name) client,
                clients.client_code,
                concat(users.first_name,' ',users.last_name) loan_officer,
                users.staff_code,
                `loans`.`disbursed_on_date`        AS `DisDate`,
                `GetMatDate`(
              `loans`.`id`)       AS `MatDate`,
                branches.name branch,loans.client_id,
                clients.dob as DateofBirth,clients.mobile as Mobile,
                loan_transactions.id,loan_transactions.loan_id,
                loan_transactions.principal_repaid_derived,
                loan_transactions.interest_repaid_derived,
                loan_transactions.fees_repaid_derived,
                loan_transactions.amount,
                loan_transactions.penalties_repaid_derived,
                loan_transactions.submitted_on,
                loans.status,
                loans.written_off_on_date,
                payment_types.name payment_type,
                loans.currency_id as Currency,
                `villages`.`name_kh`                  AS `Village`,
                `communes`.`name_kh`                 AS `Commune`,
                `districts`.`name_kh`                  AS `District`,
                `provinces`.`name_kh`                 AS `Province`,
                `loan_products`.`name`                     AS `PrName`,
                `loans`.`repayment_frequency`      AS `FreqType`,
                `loans`.`repayment_frequency_type` AS `PaymentFrequency`,
                `loans`.`loan_term`                AS `InstNo`,
                `loans`.`cycle`                    AS `LoanCycle`,
                (CASE WHEN (`loans`.`currency_id` = 2) THEN `GetBalAmt`(`loans`.`id`) ELSE 0 END) AS `OutstandingBalanceKHR`,
        (CASE     WHEN (`loans`.`currency_id` = 1) THEN `GetBalAmt`(`loans`.`id`) ELSE 0 END) AS `OutstandingBalanceUSD`
                ")
                ->orderBy('submitted_on','ASC')
                ->get();
            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.repayment_wo_pdf',compact('start_date','loan_officer_id_array','end_date', 'branch_id', 'data', 'branches'));
                }
                $view = theme_view('loan::report.repayment_wo_pdf',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                    $view = theme_view('loan::report.repayment_wo_excel',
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
        ]);
        return theme_view('loan::report.repayment_wo',
            compact('start_date',
                'end_date', 'branch_id', 'data', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
    }
    public function expected_repayment(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if($branch_id=="0"){ $branch_id="";}
       
        $data = [];
       $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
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
        $start_arrear = $request->start_arrear;
        $end_arrear = $request->end_arrear;
        if(empty($end_date)){
            $end_date = Date("Y-m-d");
        }
        $branch_id = $request->branch_id;
        if($branch_id=="0"){ 
            $branch_id="";
        }
       
        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
        
        $frequency_types_id = $request->frequency_types_id;
        
        $currencies = Currency::get();
        $currency_id = $request->currency_id;
        $loan_frequency_types = DB::table("repayment_frequency_type")->select('name','id')->get();
        // $data = [];
        $group = Loan::selectRaw("group_id")->whereIn('group_id',['1','0'])->groupBY('group_id')->get();
        
        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();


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
        $loan_officer_id_array = "";
        if(is_array(json_decode($loan_officer_id))==true){
            $loan_officer_id_array = json_decode($loan_officer_id);
        }else{
            if($loan_officer_id==''){
                $loan_officer_id_array =  get_member_new($branch_id);
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }
            
        }
       
       $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }
        if (!empty($end_date)) {
            //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.arrears_pdf', compact('start_date',
                    'end_date','end_arrear','start_arrear', 'branch_id','loan_frequency_types','group', 'loan_officer_id_array','branches','repayment_frequency_types','frequency_types_id','users','loan_officer_id','currencies','currency_id')); 
                
                }
                $view = theme_view('loan::report.arrears_excel',
                compact('start_date',
                'end_date', 'branch_id','loan_frequency_types','end_arrear','start_arrear','group', 'loan_officer_id_array','branches','repayment_frequency_types','frequency_types_id','users','loan_officer_id','currencies','currency_id'));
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
                'end_date', 'end_arrear','start_arrear','branch_id','loan_frequency_types','group', 'loan_officer_id_array','branches','repayment_frequency_types','frequency_types_id','users','loan_officer_id','currencies','currency_id'));
    }

    public function disbursement(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if($branch_id=="0"){ $branch_id="";}
        $status = $request->status;
        $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
        $loan_product_id = $request->loan_product_id;
        $loan_officer_id = $request->loan_officer_id;
        
        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }

        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();


        $ARRAY = [];
        $user_add_all=[
            'name'=> 'All',
            'id'  => ''
        ];
        array_push($ARRAY,$user_add_all);
        foreach($users as $row){
            $d=[
                'name'=> $row->name,
                'id'  => $row->id
            ];
            array_push($ARRAY,$d);
        }
        if(is_array(json_decode($loan_officer_id))==true){
            $loan_officer_id_array = json_decode($loan_officer_id);
        }else{
            if($loan_officer_id==''){
                $loan_officer_id_array =  get_member_new($branch_id);
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            } 
        }
        $loan_products = LoanProduct::all();
        $data = [];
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
                ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array) {
                    $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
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
    public function paidoffOLd(Request $request){

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;

        if($branch_id=="0"){ $branch_id="";}
        $status = 'Closed';

        $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
        $loan_product_id = $request->loan_product_id;
        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
       
               // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();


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
        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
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
    public function paidoff(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;  
        $loan_officer_id = $request->loan_officer_id;
        $reversed = $request->reversed;
        if($branch_id=="0"){ $branch_id="";}

        $currency_id = $request->currency_id;
        $loan_officer_id_array ='';
      
        $whereCo="";
        
        if($loan_officer_id==''){
            $loan_officer_id_array = get_member_new($branch_id);
            $co = implode(',', $loan_officer_id_array);
           
            $whereCo=" l.loan_officer_id in(".$co.")";
        }else{
            if(!empty($request->type)){
                $loan_officer_id_array = json_decode($request->loan_officer_id);
            }else{
                $loan_officer_id_array = array_map('intval',explode(',', $request->loan_officer_id));
            }
            
            $co = implode(',', $loan_officer_id_array);
            $whereCo=" l.loan_officer_id in(".$co.")";
        } 

        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();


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
        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();;
        }
        $currencies = Currency::get();
        $currency_id=2;
       
        if (!empty($start_date)) {
            
            $data = DB::select("
                SELECT 
                        'cash' AS payment_type,
                                CONCAT(c.first_name, ' ', c.last_name) AS client,
                                CONCAT(u.first_name, ' ', u.last_name) AS loan_officer,
                                c.id AS client_id,
                                c.id AS mobile,
                                
                                lt.loan_id,
                                SUM(lt.principal_repaid_derived) AS principal_repaid_derived,
                                SUM(lt.interest_repaid_derived) AS interest_repaid_derived,
                                SUM(lt.fees_repaid_derived) AS fees_repaid_derived,
                                SUM(lt.penalties_repaid_derived) + SUM(GetRepaymentPenalty(l.id, l.client_id, DATE_FORMAT(lt.submitted_on, '%Y-%m-%d'))) AS penalties_repaid_derived,
                                lt.submitted_on,
                                lt.created_at,
                                l.status,
                                l.paidoff_date,
                                
                                l.disbursed_on_date,
                                l.currency_id AS Currency
                FROM `loan_transactions` lt 
                INNER JOIN loans l ON l.id = lt.loan_id
                INNER JOIN clients c ON c.id = l.client_id
                INNER JOIN users u ON u.id = l.loan_officer_id
                WHERE l.`paidoff_date` BETWEEN '".$start_date."' AND '".$end_date."'
                and lt.`submitted_on` BETWEEN '".$start_date."' AND '".$end_date."'
                AND lt.branch_id=".$branch_id." AND lt.`loan_transaction_type_id`=2
                and ".$whereCo." and l.status='closed' and lt.reversed='0'
                GROUP BY l.`id`
                ORDER BY lt.loan_id ASC
            ");
                //check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('loan::report.paid_off_loan_pdf',compact('start_date','loan_officer_id_array','end_date', 'branch_id', 'data', 'branches'));
                }

                $view = theme_view('loan::report.repayment_excel',
                        compact('start_date',
                'end_date', 'branch_id', 'data','reversed', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.repayment', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                   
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
        return theme_view('loan::report.paid_off_loan',
            compact('start_date',
                'end_date', 'branch_id', 'data','reversed', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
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

        if($branch_id=="0"){ $branch_id="";}
        $status = 'active';

        $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
        $loan_product_id = $request->loan_product_id;
        if(Auth::user()->roles[0]->id==5){
            $loan_officer_id = Auth::user()->id;
        }else{
            $loan_officer_id = $request->loan_officer_id;
        }
       
                // Get the IDs of members assigned to the current manager
                $is_report_asign = 0;
                    if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
                        $is_report_asign=1;
                    }
                $assignMemberIds = DB::table('assign_member')
                ->where('menager_id', Auth::user()->id)
                ->pluck('member_id')
                ->toArray(); // Convert to an array
                // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
                $users = User::where('users.branch_id', $branch_id)
                ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
                ->where('loans.status', 'active')
                ->when($is_report_asign, function ($query) use ($is_report_asign) {
                    if($is_report_asign!=1){
                        $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                    }
                })
                ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
                ->distinct()
                ->get();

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
        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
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
               
                ->whereRaw(DB::raw("GetMatDate(loans.id) between '".$start_date."' and '".$end_date."'"))
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('loans.currency_id', $currency_id);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    if($branch_id!="All"){
                        $query->where('loans.branch_id', $branch_id);
                    }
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
                     'end_date', 'data','branch_id', 'branches', 'loan_officer_id','currency_id','loan_officer_id_array','loan_product_id', 'loan_products', 'users', 'status'));
                }
                if ($request->type == 'excel') {
                    return theme_view('loan::report.alert_loan_maturity_excel', compact('start_date',
                     'end_date', 'data','branch_id', 'branches', 'loan_officer_id','currency_id','loan_officer_id_array','loan_product_id', 'loan_products', 'users', 'status'));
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
    public function AlertLoanMaturityInstallment(Request $request){

        $start_date = $request->start_date;
        $start_arrear = $request->start_arrear;
        $end_arrear = $request->end_arrear;
        $branch_id = $request->branch_id;
        $currency_id = 2;
        if($branch_id=="0"){ $branch_id="";}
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
                $loan_officer_id_array =  get_member_new($branch_id);
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            } 
        }

        $currency_id = $request->currency_id;

        if($frequency_types_id !='All'){
            $repayment_frequency_types = DB::table("repayment_frequency_type")
            ->where('id',$frequency_types_id)
            ->select('name','id');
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

       

        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();
        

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

        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
             $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }
 
        $data = [];
        $loan_products = LoanProduct::where('branch_id',$branch_id)->get();
        $currencies = Currency::get();

        JavaScript::put([
            'users' => $ARRAY,
            'branches'=> $branches
        ]);
        if ($request->download) {
            if ($request->type == 'pdf') {
                return theme_view('loan::report.alert_loan_maturity_installment_pdf', compact('start_date','start_arrear','end_arrear', 'branch_id','frequency_types_id', 'currency_id','group','groupAll', 'branches','currencies','loan_frequency_types','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
            }
        }
        if ($request->download) {
            if ($request->type == 'excel') {
                $view = theme_view('loan::report.alert_loan_maturity_installment_excel', compact('start_date','start_arrear','end_arrear', 'branch_id','frequency_types_id', 'currency_id','group','groupAll', 'branches','currencies','loan_frequency_types','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
                return Excel::download(new LoanExport($view), trans_choice('loan::general.paid_off_loan', 1) . '(' . $start_date . ' to ' . $start_date . ').xls');
                 
            }
        }
        return theme_view('loan::report.alert_loan_maturity_installment',
            compact('start_date','start_arrear','end_arrear', 'branch_id','frequency_types_id', 'currency_id','group','groupAll', 'branches','currencies','loan_frequency_types','repayment_frequency_types','currency_id','users','loan_officer_id_array', 'loan_officer_id', 'loan_product_id', 'loan_products'));
    }
    public function listOffLoan(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;  
        if($branch_id=="0"){ $branch_id="";}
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
                $loan_officer_id_array = $loan_officer_id;
            }else{
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }
        }
        
        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if(Auth::user()->roles[0]->id!=3 || Auth::user()->roles[0]->id!=1){
            $is_report_asign=1;
        }
        $assignMemberIds = DB::table('assign_member')
        ->where('menager_id', Auth::user()->id)
        ->pluck('member_id')
        ->toArray(); // Convert to an array
        // Fetch users who are loan officers with active loans, are in the specified branch, and are not in the excluded roles
        $users = User::where('users.branch_id', $branch_id)
        ->join('loans', 'loans.loan_officer_id', '=', 'users.id')
        ->where('loans.status', 'active')
        ->when($is_report_asign, function ($query) use ($is_report_asign) {
            if($is_report_asign!=1){
                $query->whereIn('loans.loan_officer_id', $assignMemberIds);
            }
        })
        ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
        ->distinct()
        ->get();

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
        $assignBranchIds = DB::table('assign_branch')
        ->where('user_id', Auth::user()->id)
        ->pluck('branch_id')
        ->toArray();
         if(Auth::user()->is_allow_full==1){
            $branches = Branch::where('active',1)
            ->whereIn('id',$assignBranchIds)
            ->orderBy('id','ASC')->get();
        }else{
            $branches = Branch::where('id',Auth::user()->branch_id)->orderBy('id','ASC')->get();
        }
        $currencies = Currency::all();
        
        if ($request->download) {
            if ($request->type == 'pdf') {
                return  theme_view('loan::report.list_of_loan_pdf',
                compact('start_date',
                'end_date', 'branch_id', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
            }
            $view = theme_view('loan::report.list_of_loan_excel',
                compact('start_date',
                'end_date', 'branch_id', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.list_of_loan', 1) . '(as at ' . $end_date . ').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.list_of_loan', 1) . '(as at ' . $end_date . ').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new LoanExport($view), trans_choice('loan::general.list_of_loan', 1) . '(as at' . $end_date . ').csv');
                }
        }
        JavaScript::put([
            'users' => $ARRAY,
        ]);
        return theme_view('loan::report.list_of_loan',
            compact('start_date',
                'end_date', 'branch_id', 'branches','loan_officer_id','loan_officer_id_array','users','currencies','currency_id'));
    }
   
}
