<?php

namespace Modules\User\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;
use Modules\Client\Entities\Commune;
use Modules\Core\Entities\Currency;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanProduct;
use Modules\Loan\Entities\LoanTransaction;
use Modules\Savings\Entities\Savings;
use Modules\User\Entities\User;
use Modules\User\Exports\UserExport;
use PDF;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(['permission:user.reports.performance'])->only(['transaction']);
        $this->middleware(['permission:user.reports.index'])->only(['index']);
        $this->middleware(['permission:user.reports.accounts'])->only(['account']);

    }

    public function getloanofficer($id)
    {

        $users = User::where('users.branch_id', $id)
            ->join('loans', 'loans.loan_officer_id', 'users.id')
            ->where('loans.status', 'active')
            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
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

        return $ARRAY;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return theme_view('user::report.index');
    }

    /**Staff performance */
    public function coperformance(Request $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $loan_officer_id = $request->loan_officer_id;
        $data = [];
        if ($branch_id == '0') {
            $branch_id = '';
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

        $branch = Branch::where('id', $branch_id)->first();
        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 || Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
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
                if ($is_report_asign != 1) {
                    $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                }
            })
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();
        $user_Array = [];
        $user_add_all = [
            'name' => 'All',
            'id' => '',
        ];
        array_push($user_Array, $user_add_all);
        foreach ($users as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($user_Array, $d);
        }

        if (is_array(json_decode($loan_officer_id)) == true) {
            $loan_officer_id_array = json_decode($loan_officer_id);
        } else {
            if ($loan_officer_id == '') {
                $loan_officer_id_array = get_member_new($branch_id);
            } else {
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }
        }
        $currencies = Currency::all();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('users')
                ->join('loan_officer_history', 'loan_officer_history.loan_officer_id', 'users.id')
                ->join('loan_transactions', 'loan_transactions.loan_id', 'loan_officer_history.loan_id')
                ->join('loans', 'loan_transactions.loan_id', 'loans.id')
                ->join('branches', 'loans.branch_id', 'branches.id')
                ->where('loans.branch_id', $branch_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('loans.currency_id', $currency_id);
                })

                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array) {
                    $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
                })
                ->selectRaw("distinct(concat(users.first_name,' ',users.last_name)) loan_officer,
                users.id as user_id,branches.name branch,branches.id as branch_id,
                count(loans.id) as loan_disbursement,sum(loans.principal) as principal,
                    sum(loan_transactions.principal_repaid_derived) as principal_repaid_derived,sum(loan_transactions.interest_repaid_derived) interest_repaid_derived,sum(loan_transactions.fees_repaid_derived) fees_repaid_derived,sum(loan_transactions.penalties_repaid_derived) penalties_repaid_derived
                ")
                ->groupBy('loan_officer_history.loan_officer_id')
                ->get();

        }
        // check if we should download
        if ($request->download) {

            if ($request->type == 'pdf') {
                return theme_view('user::report.coperformance_pdf', compact('start_date',
                    'end_date', 'branch', 'branches', 'branch_id', 'loan_officer_id', 'currency_id', 'loan_officer_id_array'));
            }
            $view = theme_view('user::report.coperformance_excel',
                compact('start_date',
                    'end_date', 'branch', 'branches', 'branch_id', 'loan_officer_id', 'currency_id', 'loan_officer_id_array'));
            if ($request->type == 'excel') {

                return Excel::download(new UserExport($view), trans_choice('user::general.coperformance_report', 1).'('.$start_date.' to '.$end_date.').xlsx');
            }

        }
        JavaScript::put([
            'users' => $user_Array,
            'branches' => $branches,
        ]);

        return theme_view('user::report.coperformance', compact('start_date',
            'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'loan_officer_id_array', 'users', 'currencies', 'currency_id'));
    }

    /**Product Performance */
    public function productperformance(Request $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '0') {
            $branch_id = '';
        }
        $loan_product_id = $request->loan_product_id;
        $loan_officer_id = $request->loan_officer_id;
        $data = [];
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
        $currencies = Currency::all();
        $currency_id = 2;
        $loan_products = LoanProduct::join('loans', 'loans.loan_product_id', 'loan_products.id')
            ->selectRaw('distinct(concat(loan_products.name)) name,
        loans.loan_product_id as id')
            ->where('loan_products.branch_id', $branch_id)
            ->get();
        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 || Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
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
                if ($is_report_asign != 1) {
                    $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                }
            })
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();

        $user_Array = [];
        $user_add_all = [
            'name' => 'All',
            'id' => '',
        ];
        array_push($user_Array, $user_add_all);
        foreach ($users as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($user_Array, $d);
        }

        if (! empty($start_date)) {
            $data = DB::table('loan_products')
                ->join('loans', 'loans.loan_product_id', 'loan_products.id')
                ->join('loan_officer_history', 'loan_officer_history.loan_id', 'loans.id')
                ->join('loan_transactions', 'loan_transactions.loan_id', 'loan_officer_history.loan_id')
                ->join('branches', 'loans.branch_id', 'branches.id')
                ->where('loans.branch_id', $branch_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_product_id, function ($query) use ($loan_product_id) {
                    $query->where('loans.loan_product_id', $loan_product_id);
                })
                ->selectRaw('distinct(concat(loan_products.name)) product_name,
                    loans.loan_product_id as loan_product_id,
                    loan_officer_history.loan_officer_id as user_id,branches.name branch,branches.id as branch_id,count(loans.id) as loan_disbursement,sum(loans.principal) as principal,
                        sum(loan_transactions.principal_repaid_derived) as principal_repaid_derived,sum(loan_transactions.interest_repaid_derived) interest_repaid_derived,sum(loan_transactions.fees_repaid_derived) fees_repaid_derived,sum(loan_transactions.penalties_repaid_derived) penalties_repaid_derived
                    ')
                ->groupBy('loans.loan_product_id')
                ->get();

            // check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    return theme_view('user::report.productperformance_pdf', compact('start_date',
                        'end_date', 'branch_id', 'branches', 'loan_product_id', 'currencies', 'currency_id', 'data', 'loan_products', 'branches', 'loan_officer_id', 'users'));

                }
                $view = theme_view('user::report.productperformance_excel',
                    compact('start_date',
                        'end_date', 'branch_id', 'branches', 'loan_product_id', 'currencies', 'currency_id', 'data', 'loan_products', 'branches', 'loan_officer_id', 'users'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new UserExport($view), trans_choice('user::general.performance_report', 1).'('.$start_date.' to '.$end_date.').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new UserExport($view), trans_choice('user::general.performance_report', 1).'('.$start_date.' to '.$end_date.').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new UserExport($view), trans_choice('user::general.performance_report', 1).'('.$start_date.' to '.$end_date.').csv');
                }
            }

        }
        JavaScript::put([
            'users' => $user_Array,
            'branches' => $branches,
        ]);

        return theme_view('user::report.productperformance', compact('start_date',
            'end_date', 'branch_id', 'branches', 'loan_product_id', 'currencies', 'currency_id', 'data', 'loan_products', 'branches', 'loan_officer_id', 'users'));
    }
    /**locationperformance */
    // public function locationperformance(Request $request){

    //     $start_date = $request->start_date;
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     $commune_id = $request->commune_id;
    //     $loan_officer_id = $request->loan_officer_id;
    //     $data = [];
    //     if($branch_id==""){
    //         $branch_id = Auth::user()->branch_id;
    //     }
    //     if(Auth::user()->is_allow_full==1){
    //         $branches = Branch::where('active',1)->get();
    //     }else{
    //         $branches = Branch::where('id',auth::user()->branch_id)->where('active',1)->get();
    //     }
    //     $loan_products = LoanProduct::all();

    //     $users = User::where('users.branch_id',$branch_id)
    //     ->join('loans','loans.loan_officer_id','users.id')
    //             ->where('loans.status','active')
    //             ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
    //             ->distinct()->get();
    //     $user_Array = [];
    //     $user_add_all=[
    //         'name'=> 'All',
    //         'id'  => ''
    //     ];
    //     array_push($user_Array,$user_add_all);
    //     foreach($users as $row){
    //         $d=[
    //             'name'=> $row->name,
    //             'id'  => $row->id
    //         ];
    //         array_push($user_Array,$d);
    //     };

    //     if (!empty($start_date)) {
    //         $data = DB::table('loan_products')
    //                 ->join("loans", "loans.loan_product_id", "loan_products.id")
    //                 ->join('loan_officer_history','loan_officer_history.loan_id','loans.id')
    //                 ->join('loan_transactions','loan_transactions.loan_id','loan_officer_history.loan_id')
    //                 ->join("branches", "loans.branch_id", "branches.id")
    //                 ->join("clients","clients.id","loans.client_id")
    //                 ->join("communes","communes.commune_id","clients.commune_id")
    //                 ->where('loans.branch_id', $branch_id)
    //                 ->when($start_date, function ($query) use ($start_date, $end_date) {
    //                     $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
    //                 })
    //                 ->when($branch_id, function ($query) use ($branch_id) {
    //                     $query->where('loans.branch_id', $branch_id);
    //                 })
    //                 ->when($commune_id, function ($query) use ($commune_id) {
    //                     $query->where('clients.commune_id', $commune_id);
    //                 })
    //                 ->selectRaw("distinct(concat(communes.name_en)) communes_name,
    //                 loans.loan_product_id as loan_product_id,
    //                 loan_officer_history.loan_officer_id as user_id,branches.name branch,branches.id as branch_id,count(loans.id) as loan_disbursement,sum(loans.principal) as principal,
    //                     sum(loan_transactions.principal_repaid_derived) as principal_repaid_derived,sum(loan_transactions.interest_repaid_derived) interest_repaid_derived,sum(loan_transactions.fees_repaid_derived) fees_repaid_derived,sum(loan_transactions.penalties_repaid_derived) penalties_repaid_derived
    //                 ")
    //             ->groupBy('clients.commune_id')
    //             ->get();
    //     }

    //     $commune = Commune::get();
    //     JavaScript::put([
    //         'commune' => $commune,
    //         'branches' => $branches,
    //         'users'=>$user_Array,
    //     ]);

    //     return theme_view('user::report.locationperformance',compact('start_date',
    //     'end_date', 'branch_id','commune','data','loan_products', 'branches', 'loan_officer_id', 'users'));
    // }
    /**Branch Performance */
    public function branchperformance(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        $loan_product_id = $request->loan_product_id;
        $loan_officer_id = $request->loan_officer_id;
        $data = [];

        if ($branch_id == '0') {
            $branch_id = '';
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

        $loan_products = LoanProduct::all();

        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 || Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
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
                if ($is_report_asign != 1) {
                    $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                }
            })
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();

        $user_Array = [];
        $user_add_all = [
            'name' => 'All',
            'id' => '',
        ];
        array_push($user_Array, $user_add_all);
        foreach ($users as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($user_Array, $d);
        }

        if (! empty($start_date)) {
            $data = DB::table('loan_products')
                ->join('loans', 'loans.loan_product_id', 'loan_products.id')
                ->join('loan_officer_history', 'loan_officer_history.loan_id', 'loans.id')
                ->join('loan_transactions', 'loan_transactions.loan_id', 'loan_officer_history.loan_id')
                ->join('branches', 'loans.branch_id', 'branches.id')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_product_id, function ($query) use ($loan_product_id) {
                    $query->where('loans.loan_product_id', $loan_product_id);
                })
                ->selectRaw('distinct(concat(branches.name)) branch_name,                    
                    loan_officer_history.loan_officer_id as user_id,branches.name branch,branches.id as branch_id,count(loans.id) as loan_disbursement,sum(loans.principal) as principal,
                        sum(loan_transactions.principal_repaid_derived) as principal_repaid_derived,sum(loan_transactions.interest_repaid_derived) interest_repaid_derived,sum(loan_transactions.fees_repaid_derived) fees_repaid_derived,sum(loan_transactions.penalties_repaid_derived) penalties_repaid_derived
                    ')
                ->groupBy('loans.branch_id')
                ->get();
        }
        // check if we should download
        if ($request->download) {

            if ($request->type == 'pdf') {
                return theme_view('user::report.branchperformance_pdf', compact('start_date',
                    'end_date', 'branch_id', 'loan_product_id', 'data', 'loan_products', 'branches', 'loan_officer_id', 'users'));
            }

            $view = theme_view('user::report.branchperformance_excel',
                compact('start_date',
                    'end_date', 'branch_id', 'loan_product_id', 'data', 'loan_products', 'branches', 'loan_officer_id', 'users'));
            if ($request->type == 'excel_2007') {
                return Excel::download(new UserExport($view), trans_choice('loan::general.disbursement', 1).'('.$start_date.' to '.$end_date.').xlsx');
            }
            if ($request->type == 'excel') {

                return Excel::download(new UserExport($view), trans_choice('loan::general.disbursement', 1).'('.$start_date.' to '.$end_date.').xls');
            }
            if ($request->type == 'csv') {
                return Excel::download(new UserExport($view), trans_choice('loan::general.disbursement', 1).'('.$start_date.' to '.$end_date.').csv');
            }

        }
        JavaScript::put([
            'users' => $user_Array,
            'branches' => $branches,
        ]);

        return theme_view('user::report.branchperformance', compact('start_date',
            'end_date', 'branch_id', 'loan_product_id', 'users', 'data', 'loan_products', 'branches', 'loan_officer_id', 'users'));
    }

    public function locationperformance(Request $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == 'All') {
            $branch_id = '';
        }
        $commune_id = $request->commune_id;
        $village_id = $request->village_id;
        $loan_officer_id = $request->loan_officer_id;
        $currencies = Currency::all();
        $currency_id = $request->currency_id;
        $data = [];
        $province = DB::select('
                SELECT 
                    DISTINCT(c.province_id) AS province_id,
                    p.`name_kh`
                FROM `clients` c
                INNER JOIN `provinces` p ON p.`province_id` = c.`province_id`');

        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)->orderBy('id', 'ASC')->get();
        } else {
            $branches = Branch::where('id', auth::user()->branch_id)->where('active', 1)->orderBy('id', 'ASC')->get();
        }
        $loan_products = LoanProduct::all();

        $users = User::whereHas('roles', function ($query) {
            return $query->where('name', '!=', 'client');
        })->get();
        if ($request->download) {
            if ($request->type == 'pdf') {
                return theme_view('user::report.locationperformance_pdf', compact('start_date',
                    'end_date', 'branch_id', 'village_id', 'province', 'currency_id', 'currencies', 'branches', 'loan_officer_id', 'users'));
            }
            $view = theme_view('user::report.locationperformance_excel',
                compact('start_date',
                    'end_date', 'branch_id', 'province', 'currency_id', 'village_id', 'currencies', 'branches', 'loan_officer_id', 'users'));
            if ($request->type == 'excel') {
                return Excel::download(new UserExport($view), trans_choice('user::general.locationperformance', 1).'('.$start_date.' to '.$end_date.').xlsx');
            }
        }
        JavaScript::put([
            'province' => $province,
        ]);

        return theme_view('user::report.locationperformance', compact('start_date',
            'end_date', 'branch_id', 'province', 'currency_id', 'village_id', 'currencies', 'branches', 'loan_officer_id', 'users'));
    }

    public function get_district($id)
    {
        $district = DB::select("
        SELECT 
            DISTINCT(d.district_id) AS district_id,
            d.`name_kh`
        FROM `clients` c
        INNER JOIN `districts` d ON d.`district_id` = d.`district_id`
        where d.province_code='".$id."'
        ");

        return $district;
    }

    public function get_commune($id)
    {
        $commune = DB::select("
        SELECT 
            DISTINCT(cc.commune_id) AS commune_id,
            cc.`name_kh`
        FROM `clients` c
        INNER JOIN `communes` cc ON cc.`commune_id` = c.`commune_id`
        where cc.district_code='".$id."'
        ");

        return $commune;
    }

    public function get_village($id)
    {
        $Villages = DB::select("
        SELECT 
            DISTINCT(v.village_id) AS village_id,
            v.`name_kh`
        FROM `clients` c
        INNER JOIN `villages` v ON v.`village_id` = c.`village_id`
        where v.commune_code='".$id."'
        ");

        return $Villages;
    }

    public function get_co_district($id)
    {

        $co_district = District::where('province_code', $id)->get();

        return $co_district;
    }

    public function get_co_commune($id)
    {

        $co_commune = Commune::where('district_code', $id)->get();

        return $co_commune;
    }

    public function get_co_village($id)
    {
        $co_Villages = Villages::where('commune_code', $id)->get();

        return $co_Villages;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function performance(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '0') {
            $branch_id = '';
        }
        $loan_officer_id = $request->loan_officer_id;
        $data = [];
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

        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 || Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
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
                if ($is_report_asign != 1) {
                    $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                }
            })
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();

        $user_Array = [];
        $user_add_all = [
            'name' => 'All',
            'id' => '',
        ];
        array_push($user_Array, $user_add_all);
        foreach ($users as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($user_Array, $d);
        }

        if (! empty($start_date)) {
            $number_of_clients = Client::where('loan_officer_id', $loan_officer_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('created_at', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('branch_id', $branch_id);
                })
                ->count();
            $number_of_loans = Loan::where('loan_officer_id', $loan_officer_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('created_at', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('branch_id', $branch_id);
                })
                ->count();
            $number_of_savings = Savings::where('savings_officer_id', $loan_officer_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('created_at', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('branch_id', $branch_id);
                })
                ->count();
            $disbursed_loans_amount = Loan::where('loan_officer_id', $loan_officer_id)
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('disbursed_on_date', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('branch_id', $branch_id);
                })
                ->sum('principal');
            $total_payments_received = LoanTransaction::join('loans', 'loan_transactions.loan_id', 'loans.id')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->where('loan_officer_id', $loan_officer_id)
                ->where('loan_transaction_type_id', 2)
                ->sum('amount');
            $data = [
                'number_of_clients' => $number_of_clients,
                'number_of_loans' => $number_of_loans,
                'number_of_savings' => $number_of_savings,
                'disbursed_loans_amount' => $disbursed_loans_amount,
                'total_payments_received' => $total_payments_received,
            ];
            // check if we should download
            if ($request->download) {
                if ($request->type == 'pdf') {
                    $pdf = PDF::loadView(theme_view_file('user::report.performance_pdf'), compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches', 'users', 'loan_officer_id'));

                    return $pdf->download(trans_choice('user::general.performance_report', 1).'('.$start_date.' to '.$end_date.').pdf');
                }
                $view = theme_view('user::report.performance_pdf',
                    compact('start_date',
                        'end_date', 'branch_id', 'data', 'branches', 'users', 'loan_officer_id'));
                if ($request->type == 'excel_2007') {
                    return Excel::download(new UserExport($view), trans_choice('user::general.performance_report', 1).'('.$start_date.' to '.$end_date.').xlsx');
                }
                if ($request->type == 'excel') {
                    return Excel::download(new UserExport($view), trans_choice('user::general.performance_report', 1).'('.$start_date.' to '.$end_date.').xls');
                }
                if ($request->type == 'csv') {
                    return Excel::download(new UserExport($view), trans_choice('user::general.performance_report', 1).'('.$start_date.' to '.$end_date.').csv');
                }
            }
        }
        JavaScript::put([
            'users' => $user_Array,
            'branches' => $branches,
        ]);

        return theme_view('user::report.performance',
            compact('start_date', 'branches',
                'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'users'));
    }
    // public function coperformance_detail(Request $request){
    //     $start_date = $request->start_date;
    //     $end_date = $request->end_date;
    //     $branch_id = $request->branch_id;
    //     $loan_officer_id = $request->loan_officer_id;
    //     $data = [];
    //     if(Auth::user()->is_allow_full==1){
    //         $branches = Branch::where('active',1)->get();
    //     }else{
    //         $branches = Branch::where('id',auth::user()->branch_id)->where('active',1)->get();
    //     }

    //     $users = User::where('users.branch_id',auth::user()->branch_id)
    //     ->join('loans','loans.loan_officer_id','users.id')
    //             ->where('loans.status','active')
    //             ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
    //             ->distinct()->get();
    //     $user_Array = [];
    //     $user_add_all=[
    //         'name'=> 'All',
    //         'id'  => ''
    //     ];
    //     array_push($user_Array,$user_add_all);
    //     foreach($users as $row){
    //         $d=[
    //             'name'=> $row->name,
    //             'id'  => $row->id
    //         ];
    //         array_push($user_Array,$d);
    //     }

    //     $currencies = Currency::all();
    //     $currency_id = $request->currency_id;
    //     if (!empty($start_date)) {
    //         $data = DB::table('users')
    //                 ->join('loan_officer_history','loan_officer_history.loan_officer_id','users.id')
    //                 ->join('loan_transactions','loan_transactions.loan_id','loan_officer_history.loan_id')
    //                 ->join("loans", "loan_transactions.loan_id", "loans.id")
    //                 ->join("branches", "loans.branch_id", "branches.id")
    //                 ->where('loans.branch_id', $branch_id)
    //                 ->when($start_date, function ($query) use ($start_date, $end_date) {
    //                     $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
    //                 })
    //                 ->when($currency_id, function ($query) use ($currency_id) {
    //                     $query->where('loans.currency_id', $currency_id);
    //                 })

    //                 ->when($branch_id, function ($query) use ($branch_id) {
    //                     $query->where('loans.branch_id', $branch_id);
    //                 })
    //                 ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
    //                     $query->where('loan_officer_history.loan_officer_id', $loan_officer_id);
    //                 })
    //                 ->selectRaw("distinct(concat(users.first_name,' ',users.last_name)) loan_officer,
    //                 users.id as user_id,branches.name branch,branches.id as branch_id,count(loans.id) as loan_disbursement,sum(loans.principal) as principal,
    //                     sum(loan_transactions.principal_repaid_derived) as principal_repaid_derived,sum(loan_transactions.interest_repaid_derived) interest_repaid_derived,sum(loan_transactions.fees_repaid_derived) fees_repaid_derived,sum(loan_transactions.penalties_repaid_derived) penalties_repaid_derived
    //                 ")
    //                 ->groupBy('loan_officer_history.loan_officer_id')
    //                 ->get();

    //     }
    //     //check if we should download
    //     if ($request->download) {

    //         if ($request->type == 'pdf') {
    //             return theme_view('user::report.coperformance_detail_pdf',compact('start_date',
    //             'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'users','currencies','currency_id'));
    //         }

    //         $view = theme_view('user::report.coperformance_detail_pdf',
    //             compact('start_date',
    //                 'end_date', 'branch_id', 'data', 'branches','users','loan_officer_id'));
    //         if ($request->type == 'excel') {
    //             return Excel::download(new UserExport($view), trans_choice('user::general.performance_report', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
    //         }

    //     }
    //     JavaScript::put([
    //         'users'=>$user_Array,
    //         'branches' => $branches,
    //     ]);
    //     return theme_view('user::report.coperformance_detail',compact('start_date',
    //     'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'users','currencies','currency_id'));
    // }

    /**Staff performance */
    public function coperformance_by_month(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;
        if ($branch_id == '0') {
            $branch_id = '';
        }
        $loan_officer_id = $request->loan_officer_id;
        $data = [];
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
        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 || Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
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
                if ($is_report_asign != 1) {
                    $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                }
            })
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();

        $user_Array = [];
        $user_add_all = [
            'name' => 'All',
            'id' => '',
        ];
        array_push($user_Array, $user_add_all);
        foreach ($users as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($user_Array, $d);
        }
        if (is_array(json_decode($loan_officer_id)) == true) {
            $loan_officer_id_array = json_decode($loan_officer_id);
        } else {
            if ($loan_officer_id == '') {
                $loan_officer_id_array = get_member_new($branch_id);
            } else {
                $loan_officer_id_array = array_map('intval', explode(',', $request->loan_officer_id));
            }
        }
        $currencies = Currency::all();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('users')
                ->join('loan_officer_history', 'loan_officer_history.loan_officer_id', 'users.id')
                ->join('loan_transactions', 'loan_transactions.loan_id', 'loan_officer_history.loan_id')
                ->join('loans', 'loan_transactions.loan_id', 'loans.id')
                ->join('branches', 'loans.branch_id', 'branches.id')

                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('loans.currency_id', $currency_id);
                })

                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                // ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                //     $query->where('loan_officer_history.loan_officer_id', $loan_officer_id);
                // })
                ->when($loan_officer_id_array, function ($query) use ($loan_officer_id_array) {
                    $query->whereIn('loans.loan_officer_id', $loan_officer_id_array);
                })
                ->selectRaw("distinct(concat(users.first_name,' ',users.last_name)) loan_officer,
                users.id as user_id,branches.name branch,branches.id as branch_id,count(loans.id) as loan_disbursement,sum(loans.principal) as principal,
                    sum(loan_transactions.principal_repaid_derived) as principal_repaid_derived,sum(loan_transactions.interest_repaid_derived) interest_repaid_derived,sum(loan_transactions.fees_repaid_derived) fees_repaid_derived,sum(loan_transactions.penalties_repaid_derived) penalties_repaid_derived
                ")
                ->groupBy('loan_officer_history.loan_officer_id')
                ->get();
        }
        // check if we should download
        if ($request->download) {

            if ($request->type == 'pdf') {
                return theme_view('user::report.coperformance_by_month_pdf', compact('start_date', 'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'users', 'currencies', 'currency_id', 'loan_officer_id_array'));
            }
            $view = theme_view('user::report.coperformance_by_month_excel',
                compact('start_date', 'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'users', 'currencies', 'currency_id', 'loan_officer_id_array'));
            if ($request->type == 'excel') {
                return Excel::download(new UserExport($view), trans_choice('loan::general.coperformance_report', 1).'('.$start_date.' to '.$end_date.').xlsx');
            }
        }
        JavaScript::put([
            'users' => $user_Array,
            'branches' => $branches,
        ]);

        return theme_view('user::report.coperformance_by_month', compact('start_date', 'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'users', 'currencies', 'currency_id', 'loan_officer_id_array'));
    }

    public function coperformance_detail(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $branch_id = $request->branch_id;

        $loan_officer_id = $request->loan_officer_id;
        $data = [];

        if ($branch_id == '0') {
            $branch_id = '';
        }

        $assignBranchIds = DB::table('assign_branch')
            ->where('user_id', Auth::user()->id)
            ->pluck('branch_id')
            ->toArray();
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::where('active', 1)->where('franchises_id', Auth::user()->franchises_id)
                ->whereIn('id', $assignBranchIds)
                ->orderBy('id', 'ASC')->get();
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->orderBy('id', 'ASC')->get();
        }

        // Get the IDs of members assigned to the current manager
        $is_report_asign = 0;
        if (Auth::user()->roles[0]->id != 3 || Auth::user()->roles[0]->id != 1) {
            $is_report_asign = 1;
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
                if ($is_report_asign != 1) {
                    $query->whereIn('loans.loan_officer_id', $assignMemberIds);
                }
            })
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name, users.id")
            ->distinct()
            ->get();

        $user_Array = [];
        $user_add_all = [
            'name' => 'All',
            'id' => '',
        ];
        array_push($user_Array, $user_add_all);
        foreach ($users as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($user_Array, $d);
        }

        $currencies = Currency::all();
        $currency_id = $request->currency_id;
        if (! empty($start_date)) {
            $data = DB::table('users')
                ->join('loan_officer_history', 'loan_officer_history.loan_officer_id', 'users.id')
                ->join('loan_transactions', 'loan_transactions.loan_id', 'loan_officer_history.loan_id')
                ->join('loans', 'loan_transactions.loan_id', 'loans.id')
                ->join('branches', 'loans.branch_id', 'branches.id')
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('loan_transactions.submitted_on', [$start_date, $end_date]);
                })
                ->when($currency_id, function ($query) use ($currency_id) {
                    $query->where('loans.currency_id', $currency_id);
                })
                ->when($branch_id, function ($query) use ($branch_id) {
                    $query->where('loans.branch_id', $branch_id);
                })
                ->when($loan_officer_id, function ($query) use ($loan_officer_id) {
                    $query->where('loan_officer_history.loan_officer_id', $loan_officer_id);
                })
                ->selectRaw("distinct(concat(users.first_name,' ',users.last_name)) loan_officer,
                    users.id as user_id,branches.name branch,branches.id as branch_id,count(loans.id) as loan_disbursement,sum(loans.principal) as principal,
                        sum(loan_transactions.principal_repaid_derived) as principal_repaid_derived,sum(loan_transactions.interest_repaid_derived) interest_repaid_derived,sum(loan_transactions.fees_repaid_derived) fees_repaid_derived,sum(loan_transactions.penalties_repaid_derived) penalties_repaid_derived
                    ")
                ->groupBy('loan_officer_history.loan_officer_id')
                ->get();
        }
        // check if we should download
        if ($request->download) {
            if ($request->type == 'pdf') {
                return theme_view('user::report.coperformance_detail_pdf', compact('start_date',
                    'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'users', 'currencies', 'currency_id'));
            }
            $view = theme_view('user::report.coperformance_detail_excel',
                compact('start_date',
                    'end_date', 'branch_id', 'data', 'branches', 'users', 'loan_officer_id'));
            if ($request->type == 'excel') {
                return Excel::download(new UserExport($view), trans_choice('user::general.coperformance_report', 1).'('.$start_date.' to '.$end_date.').xlsx');
            }
        }
        JavaScript::put([
            'users' => $user_Array,
            'branches' => $branches,
        ]);

        return theme_view('user::report.coperformance_detail', compact('start_date',
            'end_date', 'branch_id', 'data', 'branches', 'loan_officer_id', 'users', 'currencies', 'currency_id'));
    }
}
