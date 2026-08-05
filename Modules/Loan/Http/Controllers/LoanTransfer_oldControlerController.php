<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\User\Entities\User;
use Auth;
use JavaScript;
use DB;
use Modules\Loan\Entities\Loan;
class LoanTransferControlerController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', '2fa']);
    //     $this->middleware(['permission:loan.transfer.index'])->only(['index', 'show']);
    //     $this->middleware(['permission:loan.transfer.create'])->only(['create', 'store']);
        
    // }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $users = User::where('users.branch_id',auth::user()->branch_id)
                ->join('loans','loans.loan_officer_id','users.id')
                ->where('loans.status','active')                
                ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
                ->distinct()->get();
        $newCos = User::where('users.branch_id',auth::user()->branch_id) ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")->get();
        $data = [];
        if(!empty($request->loan_officer_id)){
                $data = DB::select("
                        SELECT 
                            CONCAT(c.first_name,' ',c.last_name) AS client_name,                          
                            l.id AS acc,
                            c.gis_code,
                            l.account_number,                            
                            sum((lr.principal - lr.principal_repaid_derived)) as principal,
                            sum((lr.interest - lr.interest_repaid_derived)) AS interest,
                            sum((lr.penalties - lr.penalties_repaid_derived)) AS penalties,
                            sum((lr.fees - lr.fees_repaid_derived)) as fees,
                            l.currency_id,
                            sum(lr.total_due) as total_due,                                          
                            sum((lr.principal+lr.interest+lr.fees+lr.penalties-lr.principal_written_off_derived-lr.interest_written_off_derived-lr.fees_written_off_derived-lr.penalties_written_off_derived-lr.interest_waived_derived-lr.fees_waived_derived-lr.penalties_waived_derived)) as expected_amount
                        FROM loans l 
                        INNER JOIN loan_repayment_schedules lr ON lr.loan_id = l.id
                        INNER JOIN clients c ON c.id = l.client_id
                        INNER JOIN branches b ON b.id = l.branch_id
                        INNER JOIN loan_products p ON p.id = l.loan_product_id
                        LEFT JOIN villages v ON v.village_id = c.village_id
                        WHERE l.`status`='active' AND l.loan_officer_id='$request->loan_officer_id'
                        and l.branch_id = ".Auth::user()->branch_id."
                        Group by c.id,l.account_number                    
                        ORDER BY v.village_id,l.account_number asc
                        ");
            }
            JavaScript::put([
                'users' => $users,
                'datas' => $data,
                'newCos'=> $newCos,
            ]);            
        return theme_view('loan::loan_transfer.index',compact('users','data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('loan::create');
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
            'Loan_officer_new' => ['required'],
            'loan_transfer'=>['required'],
            'loan_officer_id'=>['required'],
        ]);
        
        DB::table('loans')->whereIn('id',explode(",",$request->loan_transfer))->update
        (
            [
                'change_loan_officer_old'   => $request->loan_officer_id,
                'loan_officer_id'           => $request->Loan_officer_new,
                'change_loan_officer_at'    =>  date("Y-m-d")
            ]
        );
    
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
         return redirect('loan/transfer');
        
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('loan::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('loan::edit');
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
