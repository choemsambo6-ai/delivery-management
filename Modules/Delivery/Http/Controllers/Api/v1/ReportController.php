<?php

namespace Modules\Loan\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanTransaction;

class ReportController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('asia/phnom_penh');
        // $this->middleware('auth:api');
        // $this->middleware(['permission:loan.loans.reports.repayments'])->only(['repayment']);
        // $this->middleware(['permission:loan.loans.reports.collection_sheet'])->only(['collection_sheet']);
        // $this->middleware(['permission:loan.loans.reports.expected_repayments'])->only(['expected_repayment']);
        // $this->middleware(['permission:loan.loans.reports.arrears'])->only(['arrears']);
        // $this->middleware(['permission:loan.loans.reports.disbursements'])->only(['disbursement']);
    }


    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function collection_sheet(Request $request)
    {
        
        date_default_timezone_set('asia/phnom_penh');
        $end_date = Date("Y-m-d");
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->user_id;
        $data = [];
        if (!empty($start_date)) {
            $data = DB::table("loan_repayment_schedules")
                ->join("loans", "loan_repayment_schedules.loan_id", "loans.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->when($end_date, function ($query) use ($end_date) {
                    $query->where('loan_repayment_schedules.due_date', $end_date);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                    $query->where('loans.loan_officer_id', $loan_officer_id);
                })
                ->where("loans.status", "active")
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,
                clients.mobile,
                loans.client_id,
                clients.client_code,
                loan_products.name loan_product,
                loan_repayment_schedules.loan_id,
                loans.account_number,
                loans.expected_maturity_date,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                loan_repayment_schedules.total_due,
                (loan_repayment_schedules.principal+loan_repayment_schedules.interest+loan_repayment_schedules.fees+loan_repayment_schedules.penalties-loan_repayment_schedules.principal_written_off_derived-loan_repayment_schedules.interest_written_off_derived-loan_repayment_schedules.fees_written_off_derived-loan_repayment_schedules.penalties_written_off_derived-loan_repayment_schedules.interest_waived_derived-loan_repayment_schedules.fees_waived_derived-loan_repayment_schedules.penalties_waived_derived) expected_amount,
                loan_repayment_schedules.due_date")
                ->get();
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data
        ];
        return response()->json($json);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function repayment(Request $request)
    {
        date_default_timezone_set('asia/phnom_penh');
        $end_date = date('Y-m-d');
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->user_id;
        $limit = $request->limit ? $request->limit : 20;
        $skip = $request->skip ? $request->skip : 0;
        $total_client = 0;
        $total_amount = 0;
        $data = [];
        $total = [];
        if (!empty($end_date)) {
            $data = LoanTransaction::
                join("loans", "loan_transactions.loan_id", "loans.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
                ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
                ->where('loan_transactions.submitted_on',$end_date)
                // ->when($end_date, function ($query) use ($end_date) {
                //     $query->where('loan_transactions.submitted_on',$end_date);
                // })
                ->where('loans.branch_id', $branch_id)
                ->where('loans.loan_officer_id', $loan_officer_id)
                ->where('loan_transaction_type_id', 2)
                ->whereIn('loan_transactions.reversed',[2,0])
                ->selectRaw("
                loans.id,
                concat(clients.first_name,' ',clients.last_name) client,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                concat(users.first_name,' ',users.last_name) loan_officer,branches.name branch,
                cast(loans.client_id as nchar(225)) as client_id,cast(loan_transactions.loan_id as nchar(225)) as loan_id,
                clients.client_code,
                sum(IFNULL(loan_transactions.penalties_repaid_derived,0)) as amount_penalty,
                sum(IFNULL(loan_transactions.principal_repaid_derived,0))+
                sum(IFNULL(loan_transactions.interest_repaid_derived,0))+
                sum(IFNULL(loan_transactions.fees_repaid_derived,0))+
                sum(IFNULL(loan_transactions.penalties_repaid_derived,0))+
                sum(IFNULL(GetRepaymentPenalty(loans.id,loans.client_id,DATE_FORMAT(loan_transactions.submitted_on,'%Y-%m-%d')),0)) as total_repayment,
                loan_transactions.submitted_on,payment_types.name payment_type,
                case when loan_transactions.reversed = 2 then 'មិនទាន់អនុម័ត' else 'អនុម័តរួច' end status_pay
                ")
                ->groupBy('loan_transactions.loan_id')
               
                ->get();


            $total = DB::table("loan_transactions")
            ->join("loans", "loan_transactions.loan_id", "loans.id")
            ->where('loan_transactions.submitted_on',$end_date)
            ->where('loans.loan_officer_id', $loan_officer_id)
            ->where('loans.branch_id', $branch_id)
            // ->when($end_date, function ($query) use ($end_date) {
            //     $query->where('loan_transactions.submitted_on',$end_date);
            // })
            // ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
            //     $query->where('loans.loan_officer_id', $loan_officer_id);
            // })
            // ->when($branch_id, function ($query) use ($branch_id) {
            //     $query->where('loans.branch_id', $branch_id);
            // })
            ->where('loan_transaction_type_id', 2)
           
            ->whereIn('loan_transactions.reversed',[2,0])
            ->selectRaw("COUNT(DISTINCT(loan_transactions.loan_id)) as totalclient,sum(IFNULL(loan_transactions.principal_repaid_derived,0))+
            sum(IFNULL(loan_transactions.interest_repaid_derived,0))+
            sum(IFNULL(loan_transactions.fees_repaid_derived,0))+
            sum(IFNULL(loan_transactions.penalties_repaid_derived,0))+
            sum(IFNULL(GetRepaymentPenalty(loans.id,loans.client_id,DATE_FORMAT(loan_transactions.submitted_on,'%Y-%m-%d')),0)) as totalAmount")
            ->get();
            if(!empty($total[0]->totalAmount)){
                $total_client = (string)$total[0]->totalclient;
                $total_amount = $total[0]->totalAmount;
            }else{
                $total_client = "0";
                $total_amount = "0";
            }
         
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalClient"=>$total_client,
            "totalAmount"=>$total_amount,
            "textSummary" =>'Collected Summary',
            "end_date" => $end_date,
        ];
        return response()->json($json);
    }
    public function repayment_detail($id)
    {
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        $branch_id = '1';

        $data = [];

        if (!empty($start_date)) {
            $data = DB::table("loan_transactions")
                ->join("loans", "loan_transactions.loan_id", "loans.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
                ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->where('loan_transaction_type_id', 2)
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                concat(users.first_name,' ',users.last_name) loan_officer,branches.name branch,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                 cast(loans.client_id as nchar(225)) as client_id,cast(loan_transactions.loan_id as nchar(225)) as loan_id,
                sum(loan_transactions.principal_repaid_derived)+
                sum(loan_transactions.interest_repaid_derived)+
                sum(loan_transactions.fees_repaid_derived)+
                sum(loan_transactions.penalties_repaid_derived) as total_repayment,
                payment_details.receipt,
                loan_transactions.submitted_on,payment_types.name payment_type")
                ->where('loans.id',$id)
                ->get();

            $total = DB::table("loan_transactions")
            ->join("loans", "loan_transactions.loan_id", "loans.id")
            ->join("branches", "loans.branch_id", "branches.id")
            ->join("clients", "loans.client_id", "clients.id")
            ->leftJoin("users", "loans.loan_officer_id", "users.id")
            ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
            ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
            ->when($start_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loans.branch_id', $branch_id);
            })
            ->where('loan_transaction_type_id', 2)
            ->selectRaw("count(loans.id) as totalclient,sum(loan_transactions.principal_repaid_derived)+sum(loan_transactions.interest_repaid_derived)+sum(loan_transactions.fees_repaid_derived)+sum(loan_transactions.penalties_repaid_derived) as totalAmount")
            ->where('loans.id',$id)
            ->get();
      

            $total_client = (string)$total[0]->totalclient;
            $total_amount = (string)$total[0]->totalAmount;
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalClient"=>$total_client,
            "totalAmount"=>$total_amount,
            "textSummary" =>'Collected Summary',
        ];
        return response()->json($json);
    }

    public function repayment_wo(Request $request)
    {
        $end_date = date('Y-m-d');
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->user_id;
        $total_client = 0;
        $total_amount = 0;
        $data = [];
        $total = [];
        if (!empty($end_date)) {
            $data = DB::table("loan_transactions")
                ->join("loans", "loan_transactions.loan_id", "loans.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
                ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
                ->when($end_date, function ($query) use ($end_date) {
                    $query->where('loan_transactions.submitted_on',$end_date);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                    $query->where('loans.loan_officer_id', $loan_officer_id);
                })
                ->where('loans.status','written_off')
                ->where('loan_transaction_type_id', 8)
                ->whereIn('loan_transactions.reversed',[2,0])
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                concat(users.first_name,' ',users.last_name) loan_officer,branches.name branch,
                loans.client_id,loan_transactions.loan_id,
                sum(IFNULL(loan_transactions.principal_repaid_derived,0))+
                sum(IFNULL(loan_transactions.interest_repaid_derived,0))+
                sum(IFNULL(loan_transactions.fees_repaid_derived,0))+
                sum(IFNULL(loan_transactions.penalties_repaid_derived,0))+
                sum(IFNULL(GetRepaymentPenalty(loans.id,loans.client_id,DATE_FORMAT(loan_transactions.submitted_on,'%Y-%m-%d')),0)) as total_repayment,
                loan_transactions.submitted_on,payment_types.name payment_type")
                ->groupBy('loan_transactions.loan_id')
                ->get();


            $total = DB::table("loan_transactions")
            ->join("loans", "loan_transactions.loan_id", "loans.id")
            ->join("branches", "loans.branch_id", "branches.id")
            ->join("clients", "loans.client_id", "clients.id")
            ->leftJoin("users", "loans.loan_officer_id", "users.id")
            ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
            ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
            ->where('loans.status','written_off')
            ->when($end_date, function ($query) use ($end_date) {
                $query->where('loan_transactions.submitted_on',$end_date);
            })
            ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                $query->where('loans.loan_officer_id', $loan_officer_id);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loans.branch_id', $branch_id);
            })
            ->where('loan_transaction_type_id', 8)
           
            ->whereIn('loan_transactions.reversed',[2,0])
            ->selectRaw("count(loans.id) as totalclient,sum(IFNULL(loan_transactions.principal_repaid_derived,0))+
            sum(IFNULL(loan_transactions.interest_repaid_derived,0))+
            sum(IFNULL(loan_transactions.fees_repaid_derived,0))+
            sum(IFNULL(loan_transactions.penalties_repaid_derived,0))+
            sum(IFNULL(GetRepaymentPenalty(loans.id,loans.client_id,DATE_FORMAT(loan_transactions.submitted_on,'%Y-%m-%d')),0)) as totalAmount")
            ->get();
            if(!empty($total[0]->totalAmount)){
                $total_client = (string)$total[0]->totalclient;
                $total_amount = (string)$total[0]->totalAmount;
            }else{
                $total_client = "0";
                $total_amount = "0";
            }
         
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalClient"=>$total_client,
            "totalAmount"=>$total_amount,
            "textSummary" =>'Collected Summary',
        ];
        return response()->json($json);
    }
    public function repayment_detail_wo($id)
    {
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        $branch_id = '1';

        $data = [];

        if (!empty($start_date)) {
            $data = DB::table("loan_transactions")
                ->join("loans", "loan_transactions.loan_id", "loans.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
                ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->where('loan_transaction_type_id', 2)
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                concat(users.first_name,' ',users.last_name) loan_officer,branches.name branch,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                loans.client_id,loan_transactions.loan_id,
                sum(loan_transactions.principal_repaid_derived)+
                sum(loan_transactions.interest_repaid_derived)+
                sum(loan_transactions.fees_repaid_derived)+
                sum(loan_transactions.penalties_repaid_derived) as total_repayment,
                payment_details.receipt,
                loan_transactions.submitted_on,payment_types.name payment_type")
                ->where('loans.id',$id)
                
                ->get();

            $total = DB::table("loan_transactions")
            ->join("loans", "loan_transactions.loan_id", "loans.id")
            ->join("branches", "loans.branch_id", "branches.id")
            ->join("clients", "loans.client_id", "clients.id")
            ->leftJoin("users", "loans.loan_officer_id", "users.id")
            ->leftJoin("payment_details", "loan_transactions.payment_detail_id", "payment_details.id")
            ->leftJoin("payment_types", "payment_details.payment_type_id", "payment_types.id")
            ->when($start_date, function ($query) use ($start_date, $end_date) {
                $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loans.branch_id', $branch_id);
            })
            ->where('loan_transaction_type_id', 2)
            ->selectRaw("count(loans.id) as totalclient,sum(loan_transactions.principal_repaid_derived)+sum(loan_transactions.interest_repaid_derived)+sum(loan_transactions.fees_repaid_derived)+sum(loan_transactions.penalties_repaid_derived) as totalAmount")
            ->where('loans.id',$id)
            ->get();
      

            $total_client = (string)$total[0]->totalclient;
            $total_amount = (string)$total[0]->totalAmount;
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalClient"=>$total_client,
            "totalAmount"=>$total_amount,
            "textSummary" =>'Collected Summary',
        ];
        return response()->json($json);
    }
    public function expected_repayment(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $data = [];

        if (!empty($start_date)) {
            $data = DB::table("loan_repayment_schedules")
                ->join("loans", "loan_repayment_schedules.loan_id", "loans.id")
                ->join("branches", "loans.branch_id", "branches.id")
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_repayment_schedules.due_date', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->where('loans.status', 'active')
                ->selectRaw("branches.name branch,loans.branch_id,coalesce(sum(loan_repayment_schedules.principal-loan_repayment_schedules.principal_written_off_derived),0) principal,coalesce(sum(loan_repayment_schedules.interest-loan_repayment_schedules.interest_written_off_derived-loan_repayment_schedules.interest_waived_derived),0) interest,coalesce(sum(loan_repayment_schedules.fees-loan_repayment_schedules.fees_written_off_derived-loan_repayment_schedules.fees_waived_derived),0) fees,coalesce(sum(loan_repayment_schedules.penalties-loan_repayment_schedules.penalties_written_off_derived-loan_repayment_schedules.penalties_waived_derived),0) penalties,coalesce(sum(loan_repayment_schedules.principal_repaid_derived),0) principal_repaid_derived,coalesce(sum(loan_repayment_schedules.interest_repaid_derived),0) interest_repaid_derived,coalesce(sum(loan_repayment_schedules.fees_repaid_derived),0) fees_repaid_derived,coalesce(sum(loan_repayment_schedules.penalties_repaid_derived),0) penalties_repaid_derived")
                ->groupBy('branches.id')
                ->get();

        }
        return response()->json(['data' => $data]);
    }
    // public function arrears(Request $request){
    //     $start_date = $request->start_date;
    //     $end_date = Date("Y-m-d");
    //     $branch_id = $request->branch_id;
    //     $data = DB::select(
    //         "SELECT 
    //         l.id,
    //         CONCAT(c.first_name,' ',c.last_name) AS client,
    //         c.mobile,
    //         c.id AS client_id,
    //         v.name_kh AS villages_name, 
    //         l.currency_id,
    //         l.approved_amount,
    //         l.disbursed_on_date,
    //         `GetMatDate`(`l`.`id`)AS MatDate,
    //         GetPrepayment(l.id,'2023-12-13') as prepaymentAmts_overdue,
    //         l.id as loan_id,
    //         concat('/storage/uploads/clients/',c.photo) as photo,
    //         RIGHT(l.account_number, 8) as account_number,
    //         GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
    //         IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
    //         IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
    //         IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
    //         IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
    //         IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
    //         IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
    //         GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
    //         FROM loans l
    //         INNER JOIN clients c ON c.id = l.client_id
    //         INNER JOIN villages v ON v.village_id = c.village_id
    //         WHERE 
    //          IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>0
            
    //         ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc limit 20"
    //     );
    //     $json = [
    //         "status"=> "success",
    //         "statusCode"  => "200",
    //         "message"=> "Login successful",
    //         "data" => $data
    //     ];
    //     return response()->json($json);
    // }
    // public function arrearsById($id){
       
    //     $end_date = Date("Y-m-d");
       
    //     $data = DB::select(
    //         "SELECT 
    //         l.id,
    //         CONCAT(c.first_name,' ',c.last_name) AS client,
    //         c.mobile,
    //         c.id AS client_id,
    //         v.name_kh AS villages_name, 
    //         l.currency_id,
    //         l.approved_amount,
    //         l.disbursed_on_date,
    //         `GetMatDate`(`l`.`id`)AS MatDate,
    //         GetPrepayment(l.id,'2023-12-13') as prepaymentAmts_overdue,
    //         l.id as loan_id,
    //         concat('/storage/uploads/clients/',c.photo) as photo,
    //         RIGHT(l.account_number, 8) as account_number,
    //         GetMinDateArrea(l.id,'".date('Y-m-d',strtotime(Now()))."') as DateArrea,
    //         IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
    //         IFNULL(GetPrincipal_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
    //         IFNULL(GetInterat_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
    //         IFNULL(GetPenalty_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
    //         IFNULL(GetFee_due(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
    //         IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
    //         GetBalAmt(l.id) + GetIntAmt(l.id) + GetPenAmt(l.id) + GetChangBalAmt(l.id) as ending_balance
    //         FROM loans l
    //         INNER JOIN clients c ON c.id = l.client_id
    //         INNER JOIN villages v ON v.village_id = c.village_id
    //         WHERE 
    //          IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0)>0
    //         and l.id='".$id."'
    //         ORDER BY IFNULL(GetAgeOfLoanBR(CURDATE(),l.id,0),0) asc"
    //     );
    //     $json = [
    //         "status"=> "success",
    //         "statusCode"  => "200",
    //         "message"=> "Login successful",
    //         "data" => $data
    //     ];
    //     return response()->json($json);
    // }
    public function arrearsById($id){
       
        $end_date = Date("Y-m-d");
        $branch_id = 1;
        $data = [];
        if (!empty($end_date)) {
            $data = Loan::with("repayment_schedules")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->where('loans.status', 'active')
                ->where('loans.id',$id)
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,clients.mobile,cast(loans.client_id as nchar(225)) as client_id,
                loan_products.name loan_product,loans.expected_maturity_date,
                loans.disbursed_on_date,cast(loans.id as nchar(225)) as id,
                cast(GetMinDateArrea(loans.id,'".date('Y-m-d',strtotime(Now()))."') as nchar(225)) as DateArrea,
                IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',loans.id,0),0) AS ageofloan,
                IFNULL(GetPrincipal_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS principal_overdue,
                IFNULL(GetInterat_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS interest_overdue,
                IFNULL(GetPenalty_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS penalties_overdue,
                IFNULL(GetFee_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS fees_overdue,
                IFNULL(GetTotalPaidDue(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue,
                (SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date,loans.principal")
                ->groupBy('loans.id')
                ->get();

        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data
        ];
        return response()->json($json);
    }
    public function arrears(Request $request)
    {
   
        $start_date = Date("Y-m-d");
        $end_date = Date("Y-m-d");
        $branch_id = $request->branch_id;
        $user_id = $request->user_id;
        $data = [];
   
        if (!empty($end_date)) {
            $data = Loan::
        
                join("branches", "loans.branch_id", "branches.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($user_id, function ($query) use ($user_id) {
                    $query->where('loans.loan_officer_id', $user_id);
                })
               
                ->where('loans.status', 'active')
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,clients.mobile,cast(loans.client_id as nchar(225)) as client_id,
                loan_products.name loan_product,loans.expected_maturity_date,
                loans.disbursed_on_date,cast(loans.id as nchar(225)) as id,
                cast(GetMinDateArrea(loans.id,'".Date("Y-m-d")."') as nchar(225)) as DateArrea,
                IFNULL(GetAgeOfLoanBR('".Date("Y-m-d")."',loans.id,0),0) AS ageofloan,
                IFNULL(GetPrincipal_due(loans.id,'".Date("Y-m-d")."'),0) AS principal_overdue,
                IFNULL(GetInterat_due(loans.id,'".Date("Y-m-d")."'),0) AS interest_overdue,
                IFNULL(GetPenalty_due(loans.id,'".Date("Y-m-d")."'),0) AS penalties_overdue,
                IFNULL(GetFee_due(loans.id,'".Date("Y-m-d")."'),0) AS fees_overdue,
                IFNULL(GetTotalPaidDue(loans.id,'".Date("Y-m-d")."'),0) AS total_overdue,
                (SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date,loans.principal")
                ->groupBy('loans.id')
                ->get();
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data
        ];
        return response()->json($json);
    }

    public function un_repayment(Request $request){
        date_default_timezone_set('asia/phnom_penh');
        $end_date = Date("Y-m-d");
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->user_id;
        $data = [];
        $limit = $request->limit ? $request->limit : 1000;
        $skip = $request->skip ? $request->skip : 0;
            $data = Loan::
                join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("villages","villages.village_id","clients.village_id")
                ->Join("users", "loans.loan_officer_id", "users.id")
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                    $query->where("loans.loan_officer_id", $loan_officer_id);
                })
                ->where("loans.status", "active")
                // ->where(DB::raw("`GetTotalPaidDue`(loans.id,'".$end_date."')"),">","0")
                ->selectRaw("
                loans.id,
                concat(clients.first_name,' ',clients.last_name) client,
                concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,
                (CASE WHEN (clients.mobile IS NULL ) THEN '0' ELSE clients.mobile END) AS mobile,
                 loans.principal as disburmentAmt,
                cast(loans.client_id as nchar(255)) as client_id,cast(loans.id as nchar(255)) loan_id,
                clients.client_code,loans.account_number,cast(loans.cycle as nchar(255)) as cycle,cast(loans.loan_term as nchar(255)) as loan_term,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                villages.name_kh as villages_name,
                GetBalAmt(loans.id) as endpricipal,
                IFNULL(GetPrincipal_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as principal,
                IFNULL(GetInterat_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as interest,
                IFNULL(GetFee_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as monthly_fee,
                IFNULL(GetPenalty_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as penalty, 
                cast(IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',loans.id,0),0) as nchar(255)) AS arrea,
                sum(IFNULL(GetPrincipal_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetInterat_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetPenalty_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetFee_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0)) as total_repayment,
                GetBalAmt(loans.id) + GetIntAmt(loans.id) + GetPenAmt(loans.id) + GetChangBalAmt(loans.id) as total_toclose, 
                (SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date")
                ->groupBy('loans.id')
                
                ->get();
       
            $un_collected = DB::select("
                SELECT
                    COUNT(*) AS total_cleint,
                    SUM(`GetTotalPaidDue`(s.id,'".$end_date."')) AS total
                FROM loans s  WHERE  s.`status`='active' and s.branch_id = '".$branch_id."'
                and s.loan_officer_id='".$loan_officer_id."' and `GetTotalPaidDue`(s.id,'".$end_date."') >0
               ");
                
                $total_uncollected = @$un_collected[0]->total ?? 0;
                $client_uncollected = (string)@$un_collected[0]->total_cleint ?? 0;

        
        
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalAmount"=>strtok($total_uncollected,'.'),
            "totalClient"=> (string)$client_uncollected,
            "textSummary" =>"UnCollected Summary",
            "EndData" =>  $end_date,
        ];
        return response()->json($json);
    }
    public function un_repayment_paidoff(Request $request){
        date_default_timezone_set('asia/phnom_penh');
        $end_date = Date("Y-m-d");
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->user_id;
        $data = [];
        $limit = $request->limit ? $request->limit : 1000;
        $skip = $request->skip ? $request->skip : 0;
            $data = Loan::
                join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("villages","villages.village_id","clients.village_id")
                ->Join("users", "loans.loan_officer_id", "users.id")
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                    $query->where("loans.loan_officer_id", $loan_officer_id);
                })
                ->where("loans.status", "active")
                // ->where(DB::raw("`GetTotalPaidDue`(loans.id,'".$end_date."')"),">","0")
                ->selectRaw("
                loans.id,
                concat(clients.first_name,' ',clients.last_name) client,
                concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,
                (CASE WHEN (clients.mobile IS NULL ) THEN '0' ELSE clients.mobile END) AS mobile,
             loans.principal as disburmentAmt,
                cast(loans.client_id as nchar(255)) as client_id,cast(loans.id as nchar(255)) loan_id,
                clients.client_code,loans.account_number,cast(loans.cycle as nchar(255)) as cycle,cast(loans.loan_term as nchar(255)) as loan_term,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                villages.name_kh as villages_name,
                GetBalAmt(loans.id) as endpricipal,
                GetBalAmt(loans.id) as principal,
                GetIntAmt(loans.id) as interest,
                GetChangBalAmt(loans.id) as monthly_fee,
                GetPenAmt(loans.id) as penalty, 
                cast(IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',loans.id,0),0) as nchar(255)) AS arrea,
                GetBalAmt(loans.id) + GetIntAmt(loans.id) + GetPenAmt(loans.id) + GetChangBalAmt(loans.id) as total_repayment, 
                (SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date")
                ->groupBy('loans.id')
                
                ->get();
       
            $un_collected = DB::select("
                SELECT
                    COUNT(*) AS total_cleint,
                    SUM(GetBalAmt(s.id) + GetIntAmt(s.id) + GetPenAmt(s.id) + GetChangBalAmt(s.id)) AS total
                FROM loans s  WHERE  s.`status`='active' and s.branch_id = '".$branch_id."'
                and s.loan_officer_id='".$loan_officer_id."' and `GetTotalPaidDue`(s.id,'".$end_date."') >0
               ");
                
                $total_uncollected = @$un_collected[0]->total ?? 0;
                $client_uncollected = (string)@$un_collected[0]->total_cleint ?? 0;

        
        
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalAmount"=>strtok($total_uncollected,'.'),
            "totalClient"=> (string)$client_uncollected,
            "textSummary" =>"UnCollected Summary",
            "EndData" =>  $end_date,
        ];
        return response()->json($json);
    }
    public function un_repayment_wo(Request $request){
       
        $end_date = Date("Y-m-d");
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->user_id;
        $data = [];

            $data = Loan::
                join("branches", "loans.branch_id", "branches.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("villages","villages.village_id","clients.village_id")
                ->Join("users", "loans.loan_officer_id", "users.id")
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                    $query->where("loans.loan_officer_id", $loan_officer_id);
                })
                ->where("loans.status", "written_off")
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,
                 loans.principal as disburmentAmt,
                (CASE WHEN (clients.mobile IS NULL ) THEN '0' ELSE clients.mobile END) AS mobile,
                '0' as arrea,
                cast(loans.client_id as nchar(225)) as client_id,cast(loans.id as nchar(225)) as loan_id,
                clients.client_code,loans.account_number,cast(loans.cycle as nchar(225)) as cycle, cast(loans.loan_term as nchar(225)) as loan_term,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                loans.applied_amount as principal,villages.name_kh as villages_name,
                GetEndingBalanceWrittenOff(loans.id) as total_repayment,
                GetBalanceWrittenOff(loans.id) as written_of_amount
                ")
                ->groupBy('loans.id')
                ->get();

       
            $un_collected = DB::select("
                SELECT
                    COUNT(*) AS total_cleint,
                    sum(GetEndingBalanceWrittenOff(s.id)) as total
                   
                FROM loans  s  WHERE  s.`status`='written_off' and s.branch_id = '".$branch_id."'
                and s.loan_officer_id='".$loan_officer_id."'
                GROUP BY  s.`status`='written_off'");
                
                
                $total_uncollected = @$un_collected[0]->total ?? 0;
                $client_uncollected =(string)@$un_collected[0]->total_cleint ?? 0;

        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalAmount"=>strtok($total_uncollected,'.'),
            "totalClient"=> $client_uncollected,
            "textSummary" =>"UnCollected Summary"
        ];

        return response()->json($json);
    }

    public function summary_repayment(Request $request){
        $end_date = Date("Y-m-d");
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->user_id;
        $data = [];
        $total_collected=0;
        $total_uncollected=0;
        if (!empty($end_date)) {
            $un_collected = DB::select("
            SELECT
                COUNT(*) AS total_cleint,
                SUM(`GetTotalPaidDue`(s.id,'".$end_date."')) AS total
            FROM loans  s  WHERE  s.`status`='active' AND s.`branch_id`='".$branch_id."' AND s.loan_officer_id='".$loan_officer_id."'
            GROUP BY  s.`status`='active'");
        
            $collected = DB::select("
                    SELECT 
                       COUNT(t.loan_id) AS cleint,
                        SUM(t.`interest_repaid_derived`) AS interest,
                        SUM(t.`fees_repaid_derived`) AS fee,
                        SUM(t.`principal_repaid_derived`) AS principal
                    FROM loan_transactions t
                    INNER JOIN loans s ON s.id = t.`loan_id`
                    WHERE t.`submitted_on`='".$end_date."'
                    AND t.loan_transaction_type_id ='2'
                    AND t.`reversed` IN ('0') AND t.`branch_id`='".$branch_id."' AND s.`loan_officer_id`='".$loan_officer_id."'
                    GROUP BY t.`loan_transaction_type_id`");
            if(!empty($collected)){

                $total_collected =$collected[0]->interest +  $collected[0]->fee +  $collected[0]->principal;
                $client_collected = $collected[0]->cleint;

            }else{

                $total_collected = 0;
                $client_collected = "0";

            }
   
            $total_uncollected = $un_collected[0]->total;
            $client_uncollected = $un_collected[0]->total_cleint;
            $total = $total_collected+ $total_uncollected;
    
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" =>[
                "total_collected"=>"$total_collected",
                "total_uncollected"=>strtok($total_uncollected,'.'),
                "client_uncollected"=>$client_uncollected,
                "client_collected"=>$client_collected,
                "grandtotal"=>"$total",
            ],
            
            "textSummary" =>"Total Summary"
        ];
        return response()->json($json);

    }
    public function summary_repayment_wo(Request $request){
        $end_date = Date("Y-m-d");
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->user_id;
        $data = [];
        $total_collected=0;
        $total_uncollected=0;
        if (!empty($end_date)) {
            $un_collected = DB::select("
            SELECT
                COUNT(*) AS total_cleint,
                sum(GetBalanceWrittenOff(s.id)) as total
            FROM loans  s  WHERE  s.`status`='written_off' AND s.`branch_id`='".$branch_id."' AND s.loan_officer_id='".$loan_officer_id."'
            GROUP BY  s.`status`='written_off'");
        
            $collected = DB::select("
                    SELECT 
                       COUNT(t.loan_id) AS cleint,
                        SUM(t.`interest_repaid_derived`) AS interest,
                        SUM(t.`fees_repaid_derived`) AS fee,
                        SUM(t.`principal_repaid_derived`) AS principal
                    FROM loan_transactions t
                    INNER JOIN loans s ON s.id = t.`loan_id`
                    WHERE t.`submitted_on`='".$end_date."'
                    AND t.loan_transaction_type_id ='2'
                    and s.status='written_off'
                    AND t.`reversed` IN ('0') AND t.`branch_id`='".$branch_id."' AND s.`loan_officer_id`='".$loan_officer_id."'
                    GROUP BY t.`loan_transaction_type_id`");
            if(!empty($collected)){

                $total_collected =$collected[0]->interest +  $collected[0]->fee +  $collected[0]->principal;
                $client_collected = $collected[0]->cleint;

            }else{

                $total_collected = 0;
                $client_collected = "0";

            }
   
            $total_uncollected = $un_collected[0]->total;
            $client_uncollected = $un_collected[0]->total_cleint;
            $total = $total_collected+ $total_uncollected;
    
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" =>[
                "total_collected"=>"$total_collected",
                "total_uncollected"=>strtok($total_uncollected,'.'),
                "client_uncollected"=>$client_uncollected,
                "client_collected"=>$client_collected,
                "grandtotal"=>"$total",
            ],
            
            "textSummary" =>"Total Summary"
        ];
        return response()->json($json);

    }
    
    public function un_repayment_detail($id){
        $start_date = Date("Y-m-d");
        $end_date = Date("Y-m-d");
        $branch_id ='1';
        $data = [];
        if (!empty($end_date)) {
            $data = Loan::
                join("branches", "loans.branch_id", "branches.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
               
                ->where('loans.status', 'active')
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,clients.mobile,cast(loans.client_id as nchar(225)) as client_id,cast(loans.id as nchar(225)) as loan_id,
                sum(IFNULL(GetPrincipal_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetInterat_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetPenalty_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetFee_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0)) as total_repayment,
                GetBalAmt(loans.id) + GetIntAmt(loans.id) + GetPenAmt(loans.id) + GetChangBalAmt(loans.id) as total_toclose, 
                (SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date")
                ->where('loans.id',$id)
                ->get();
          
                    $total_client ='0';
                    $total_amount = '0';

        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalClient"=>$total_client,
            "totalAmount"=>$total_amount,
            "textSummary" =>"UnCollected Summary"
        ];
        return response()->json($json);

    }
    public function un_repayment_detail_wo($id){
        $start_date = Date("Y-m-d");
        $end_date = Date("Y-m-d");
        $branch_id ='1';
        $data = [];
        if (!empty($end_date)) {
            $data = Loan::
                
                join("branches", "loans.branch_id", "branches.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
               
                ->where('loans.status', 'written_off')
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                concat(users.first_name,' ',users.last_name) loan_officer,
                branches.name branch,
                (CASE WHEN (clients.mobile IS NULL ) THEN '0' ELSE clients.mobile END) AS mobile,
                '0' as arrea,
                cast(loans.client_id as nchar(225)) as client_id,cast(loans.id as nchar(225)) as loan_id,
                clients.client_code,loans.account_number,cast(loans.cycle as nchar(225)) as cycle,cast(loans.loan_term as nchar(225)) as loan_term,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                loans.applied_amount as principal,
                GetEndingBalanceWrittenOff(loans.id) as total_repayment,
                GetBalanceWrittenOff(loans.id) as written_of_amount")
                ->where('loans.id',$id)
                ->get();
          
                    $total_client ='0';
                    $total_amount = '0';

        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
            "totalClient"=>$total_client,
            "totalAmount"=>$total_amount,
            "textSummary" =>"UnCollected Summary"
        ];
        return response()->json($json);

    }
    public function repaymentdetail($id){
        $start_date = Date("Y-m-d");
        $end_date = Date("Y-m-d");
       
       
        $data = [];
        if (!empty($end_date)) {
            $data = Loan::
                join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
               
                ->where('loans.status', 'active')
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                
                (CASE WHEN (clients.mobile IS NULL ) THEN '0' ELSE clients.mobile END) AS mobile,
                concat(users.first_name,' ',users.last_name) loan_officer,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,cast(loans.branch_id as nchar(225)) as branch_id,
        
                 branches.name AS branch,

                clients.mobile,cast(loans.client_id as nchar(225)) as client_id,cast(loans.id as nchar(225)) as loan_id,
                IFNULL(GetTotalPaidDue(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_repayment,
                IFNULL(GetPrincipal_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as pricipal,
                IFNULL(GetInterat_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as interest,
                IFNULL(GetFee_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as monthly_fee,
                IFNULL(GetPrepayment(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as prepaymentAmt,

                sum(IFNULL(GetPrincipal_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetInterat_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetPenalty_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetFee_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0)) as total_overdue,
                (SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date")
                ->where('loans.id',$id)
                ->get();
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
        ];
        return response()->json($json);

    }
    public function repaymentdetail_wo($id){
        $start_date = Date("Y-m-d");
        $end_date = Date("Y-m-d");
        $loan = Loan::where('id',$id)->first();
        $branch_id =$loan->branch_id;
        $data = [];
        if (!empty($end_date)) {
            $data = Loan::
                join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->where('loans.status', 'written_off')
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                
                (CASE WHEN (clients.mobile IS NULL ) THEN '0' ELSE clients.mobile END) AS mobile,
                concat(users.first_name,' ',users.last_name) loan_officer,
                case when clients.photo='0' then concat('/storage/uploads/clients/','no_img.png') else
                 concat('/storage/uploads/clients/',clients.photo) end as photo,
                
                cast(loans.branch_id as nchar(225)) as branch_id,
        
                (CASE WHEN (branches.name IS NULL ) THEN '0' ELSE branches.name END) AS branch,

                clients.mobile,cast(loans.client_id as nchar(225)) as client_id,cast(loans.id as nchar(225)) as loan_id,
                IFNULL(GetTotalPaidDue(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_repayment,
                IFNULL(GetPrincipal_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as pricipal,
                IFNULL(GetInterat_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as interest,
                IFNULL(GetFee_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as monthly_fee,
                IFNULL(GetPrepayment(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) as prepaymentAmt,

                sum(IFNULL(GetPrincipal_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetInterat_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetPenalty_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0))+
                sum(IFNULL(GetFee_due(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0)) as total_overdue,
                (SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date")
                ->where('loans.id',$id)
                ->get();
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
        ];
        return response()->json($json);

    }
    public function paidoffdetail($id){
        $start_date = Date("Y-m-d");
        $end_date = Date("Y-m-d");
        $loan = Loan::where('id',$id)->first();
        $branch_id =$loan->branch_id;
        $data = [];
        if (!empty($end_date)) {
            $data = Loan::
                
                join("branches", "loans.branch_id", "branches.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
               
                ->where('loans.status', 'active')
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,
                clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,
                concat('/storage/uploads/clients/',clients.photo) as photo,cast(loans.branch_id as nchar(225)) as branch_id,
                branches.name as branch,clients.mobile,cast(loans.client_id as nchar(255)) as client_id,cast(loans.id as nchar(255)) as loan_id,
                '0' as total_overdue,
                GetBalAmt(loans.id) as pricipal,
                GetIntAmt(loans.id) as interest,
                GetChangBalAmt(loans.id) as monthly_fee, 
                '0' as prepaymentAmt,
                GetBalAmt(loans.id) + GetIntAmt(loans.id) + GetPenAmt(loans.id) + GetChangBalAmt(loans.id) as total_repayment, 
                (SELECT submitted_on FROM loan_transactions WHERE loan_id=loans.id ORDER BY submitted_on DESC LIMIT 1) last_payment_date")
                ->where('loans.id',$id)
                ->groupBy('loans.id')
                ->get();
        }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
        ];
        return response()->json($json);

    }
    public function loantransaction($id){
        $data = [];
        if (!empty($id)) {
            $data = LoanTransaction::where('loan_id',$id)
                ->where('reversed','0')
                ->whereIn('loan_transaction_type_id',['5','2'])
                ->selectRaw("id,
                cast(loan_id as nchar(225)) as loan_id,cast(loan_transaction_type_id as nchar(225)) as loan_transaction_type_id,created_on,submitted_on as paid_date,amount
                ")
                ->orderBy('id', 'ASC')
                ->get();
        
         }
        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data,
        ];
        return response()->json($json);


    }
    public function disbursement(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $loan_product_id = $request->loan_product_id;
        $status = $request->status;
        $loan_officer_id = $request->loan_officer_id;
        $data = [];
        if (!empty($start_date)) {
            $data = Loan::with("repayment_schedules")
                ->join("branches", "loans.branch_id", "branches.id")
                ->join("funds", "loans.fund_id", "funds.id")
                ->join("loan_purposes", "loans.loan_purpose_id", "loan_purposes.id")
                ->join("loan_products", "loans.loan_product_id", "loan_products.id")
                ->join("clients", "loans.client_id", "clients.id")
                ->leftJoin("users", "loans.loan_officer_id", "users.id")
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loans.disbursed_on_date', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                    $query->where('loans.loan_officer_id', $loan_officer_id);
                })
                ->when($loan_product_id, function ($query) use ($loan_product_id) {
                    $query->where('loans.loan_product_id', $loan_product_id);
                })
                ->when($status, function ($query) use ($status) {
                    $query->where('loans.status', $status);
                })
                ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,clients.gender,clients.dob,clients.mobile,concat(users.first_name,' ',users.last_name) loan_officer,loan_purposes.name loan_purpose,funds.name fund,branches.name branch,clients.mobile,loans.client_id,loan_products.name loan_product,loans.expected_maturity_date,loans.disbursed_on_date,loans.id,loans.principal,loans.status,loans.repayment_frequency,loans.repayment_frequency_type")
                ->get();

        }
        return response()->json(['data' => $data]);
    }
    public function LoanAreaByDay(Request $request){
        $loan_officer_id = $request->loan_officer_id;
        $branch_id = $request->branch_id;
        $start_arrear = $request->start_arrear;
        $end_arrear   = $request->end_arrear;
        $currentDate   = $request->currentDate;
        // $data = Loan::
        //         join("clients","clients.id","loans.client_id")
        //         ->where('loans.status','active')
        
        //         ->when($start_arrear, function ($query) use ($start_arrear, $end_arrear,$currentDate) {
        //             $query->whereBetween(DB::raw("GetAgeOfLoanBR(".date('Y-m-d',strtotime($currentDate)).",loans.id,0)"), [$start_arrear, $end_arrear]);
        //         })
        //         ->when($branch_id, function ($query) use ($branch_id) {
        //             $query->where('loans.branch_id', $branch_id);
        //         })
        //         ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
        //             $query->where('loans.loan_officer_id', $loan_officer_id);
        //         })
        //         ->selectRaw("
        //             loans.id,
        //             CONCAT(clients.first_name,' ',clients.last_name) AS client,
        //             IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',loans.id,0),0) AS ageofloan,
        //             IFNULL(GetTotalPaidDue(loans.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue
        //         ")
        //         ->orderBy(DB::raw("IFNULL(GetAgeOfLoanBR(".date('Y-m-d',strtotime(Now())).",loans.id,0),0)"),'ASC')
        //         ->get();

        $data = DB::select("SELECT 
             l.id,
            CONCAT(c.first_name,' ',c.last_name) AS client,
            IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) AS ageofloan,
            IFNULL(GetTotalPaidDue(l.id,'".date('Y-m-d',strtotime(Now()))."'),0) AS total_overdue
        FROM loans l
        INNER JOIN clients c ON c.id = l.client_id
        WHERE l.loan_officer_id ='".$request->loan_officer_id."' 
          
            AND GetAgeOfLoanBR('".$request->currentDate."',l.id,0)>='".$request->start_arrear."'
            AND GetAgeOfLoanBR('".$request->currentDate."',l.id,0)<='".$request->end_arrear."'
            ORDER BY IFNULL(GetAgeOfLoanBR('".date('Y-m-d',strtotime(Now()))."',l.id,0),0) ASC"
        );

        $json = [
            "status"=> "success",
            "statusCode"  => "200",
            "message"=> "Login successful",
            "data" => $data
        ];
        return response()->json($json);
    }
}
