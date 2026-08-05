<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Client\Entities\Client;
use Modules\Loan\Entities\Loan;
use Modules\Loan\Entities\LoanApplication;
use Modules\Loan\Entities\LoanCollateral;
use Modules\Loan\Entities\LoanContract;
use Modules\Loan\Entities\LoanContractType;

class LoanContractController extends Controller
{
    /**
     * Display a listing of the resource.
     *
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
        $data = LoanApplication::leftJoin('clients', 'clients.id', 'loan_applications.client_id')
            ->leftJoin('loan_products', 'loan_products.id', 'loan_applications.loan_product_id')
            ->leftJoin('branches', 'branches.id', 'loan_applications.branch_id')
            ->leftJoin('users', 'users.id', 'loan_applications.created_by_id')
            ->when($status, function ($query) use ($status) {
                $query->where('loan_applications.status', $status);
            })
            ->when($branch_id, function ($query) use ($branch_id) {
                $query->where('loan_applications.branch_id', $branch_id);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('loan_products.name', 'like', "%$search%");
                $query->orWhere('clients.first_name', 'like', "%$search%");
                $query->orWhere('clients.last_name', 'like', "%$search%");
                $query->orWhere('loan_applications.id', 'like', "%$search%");
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->where('client_id', session('client_id'))
            ->selectRaw("concat(clients.first_name,' ',clients.last_name) client,concat(users.first_name,' ',users.last_name) created_by,loan_applications.id,loan_applications.client_id,loan_products.name loan_product,loan_applications.status,loan_applications.loan_id,branches.name branch,loan_applications.amount,loan_applications.created_at")
            ->groupBy('loan_applications.id')
            ->paginate($perPage)
            ->appends($request->input());
        $loan_contract_type = LoanContractType::where('active', 1)->get();
        $client_list = Client::where('status', 'active')->where('branch_id', Auth::user()->branch_id)->get();
        \JavaScript::put([
            'loan_contract_type' => $loan_contract_type,
            'client_list' => $client_list,
        ]);

        return theme_view('loan::loan_contract.index', compact('data', 'loan_contract_type'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {
        // return view('loan::create');
        $loan_contract_type = LoanContractType::where('active', 1)->get();
        \JavaScript::put([
            'loan_contract_type' => (string) $loan_contract_type,
        ]);

        return theme_view('loan::loan_contract.create', compact('loan_contract_type'));
    }

    public function print_contract($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')->with('guarantors')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->find($id);

        return theme_view('loan::loan_contract.print_contract', compact('loan', 'contract'));
    }

    public function print_guarantor($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);

        return theme_view('loan::loan_contract.print_guarantor', compact('loan', 'contract'));
    }

    public function buy_land_print_contract($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')->with('guarantors')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);

        return theme_view('loan::loan_contract.buy_land_contract', compact('loan', 'contract'));
    }

    // house
    public function home_op_05_contract_buy_sale_land($id, $collateral_id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')->with('guarantors')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);

        $collateral = LoanCollateral::where('loan_id', $id)->where('id', $collateral_id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.home_op_05_contract_buy_sale_land', compact('loan', 'contract', 'collateral'));
    }

    public function home_op_03_collateral_land($id, $collateral_id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();

        $loan = Loan::with('repayment_schedules')
            ->with('transactions')
            ->with('charges')
            ->with('client')
            ->with('loan_product')
            ->with('notes')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);
        $collateral = LoanCollateral::where('loan_id', $id)->where('id', $collateral_id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.home_op_03_collateral_land', compact('loan', 'contract', 'collateral'));
    }

    public function home_op_02_pawn_agreement($id, $collateral_id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();

        $loan = Loan::with('repayment_schedules')
            ->with('transactions')
            ->with('charges')
            ->with('client')
            ->with('loan_product')
            ->with('notes')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);
        $collateral = LoanCollateral::where('loan_id', $id)->where('id', $collateral_id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.home_op_02_pawn_agreement', compact('loan', 'contract', 'collateral'));
    }

    public function home_op_04_hypotech($id, $collateral_id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();

        $loan = Loan::with('repayment_schedules')
            ->with('transactions')
            ->with('charges')
            ->with('client')
            ->with('loan_product')
            ->with('notes')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);
        $collateral = LoanCollateral::where('loan_id', $id)->where('id', $collateral_id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.home_op_04_hypotech', compact('loan', 'contract', 'collateral'));
    }

    // vehicle
    public function car_op_01_areement_contracct($id, $collateral_id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')->with('guarantors')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);

        $collateral = LoanCollateral::where('loan_id', $id)->where('id', $collateral_id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.car_op_01_areement_contracct', compact('loan', 'contract', 'collateral'));
    }

    public function car_op_02_collateral_vehicle($id, $collateral_id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();

        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')->with('guarantors')
            ->with('charges_debur')
            ->with('charges_penalty')
       // ->with('identifications')
        // ->with('identifications.identification_type')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);
        //  dd($loan->client->identifications);

        $collateral = LoanCollateral::where('loan_id', $id)->where('id', $collateral_id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.car_op_02_collateral_vehicle', compact('loan', 'contract', 'collateral'));
    }

    public function car_op_03_buy_sale_vehicle($id, $collateral_id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')->with('guarantors')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);

        $collateral = LoanCollateral::where('loan_id', $id)->where('id', $collateral_id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.car_op_03_buy_sale_vehicle', compact('loan', 'contract', 'collateral'));
    }

    public function car_4_op_contract_rent_id($id, $collateral_id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')->with('guarantors')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);

        $collateral = LoanCollateral::where('loan_id', $id)->where('id', $collateral_id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.car_4_op_contract_rent_id', compact('loan', 'contract', 'collateral'));
    }

    public function pawn_areement_print_contracct($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')
            ->with('loan_product')->with('notes')->with('guarantors')
            ->with('charges_debur')
            ->with('charges_penalty')
            ->with('charges_conllect')
            ->with('files')
            ->with('collateral')
            ->with('collateral.collateral_type')->with('notes.created_by')
            ->with('next_of_kins')
            ->with('guarantors')
            ->find($id);

        return theme_view('loan::loan_contract.collateral_vehicle_contract', compact('loan', 'contract'));
    }

    public function print_collateral($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 2)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')->with('charges_debur')
            ->with('identifications')
            ->with('charges_penalty')
            ->with('charges_conllect')->with('loan_product')->with('notes')->with('guarantors')->with('files')->with('collateral')->with('collateral.collateral_type')->with('notes.created_by')
            ->find($id);

        $data = Loan::leftJoin('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('client_next_of_kin', 'client_next_of_kin.client_id', 'clients.id')
            ->select('client_next_of_kin.first_name', 'client_next_of_kin.last_name')
            ->where('loans.id', $id)->first();

        return theme_view('loan::loan_contract.print_collateral_contract', compact('loan', 'contract', 'data'));
    }

    public function print_receipt($id)
    {

        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')->with('loan_product')->with('notes')->with('guarantors')->with('files')->with('collateral')->with('collateral.collateral_type')->with('notes.created_by')
            ->find($id);
        $data = Loan::leftJoin('clients', 'clients.id', 'loans.client_id')
            ->leftJoin('client_next_of_kin', 'client_next_of_kin.client_id', 'clients.id')
            ->select('client_next_of_kin.first_name', 'client_next_of_kin.last_name')
            ->where('loans.id', $id)->first();

        return theme_view('loan::loan_contract.print_receipt', compact('loan', 'contract', 'data'));
    }

    public function collateral_receipt($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')->with('loan_product')->with('notes')->with('guarantors')->with('files')->with('collateral')->with('collateral.collateral_type')->with('notes.created_by')
            ->find($id);

        return theme_view('loan::loan_contract.collateral_receipt', compact('loan', 'contract'));

    }

    public function contract_loan_infor($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')
            ->with('charges_conllect_po')
            ->with('clients_assets')
            ->with('clients_expenses')
            ->with('clients_cash_flow')
            ->with('clients_debt')
            ->with('client')->with('loan_product')->with('loan_purpose')
            ->with('notes')->with('guarantors')->with('files')->with('collateral')
            ->with('collateral.collateral_type')
            ->with('notes.created_by')
            ->orderBy('id', 'desc')
            ->find($id);
        $collateral = LoanCollateral::where('loan_id', $id)->where('loan_id', $loan->id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.loan_contract_info', compact('loan', 'contract', 'collateral'));
    }

    public function contract_hypotech($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')->with('loan_product')
            ->with('notes')->with('guarantors')->with('files')->with('collateral')
            ->with('collateral.collateral_type')
            ->with('notes.created_by')
            ->find($id);
        $collateral = LoanCollateral::where('loan_id', $id)->where('loan_id', $loan->id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.contract_hypotech', compact('loan', 'contract', 'collateral'));
    }

    public function contract_pawn_agreement($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')->with('loan_product')
            ->with('notes')->with('guarantors')->with('files')->with('collateral')
            ->with('collateral.collateral_type')
            ->with('notes.created_by')
            ->find($id);
        $collateral = LoanCollateral::where('loan_id', $id)->where('loan_id', $loan->id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.collateral_for_rent', compact('loan', 'contract', 'collateral'));
    }

    public function collateral_contract($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')->with('loan_product')
            ->with('notes')->with('guarantors')->with('files')->with('collateral')
            ->with('collateral.collateral_type')
            ->with('notes.created_by')
            ->find($id);
        $collateral = LoanCollateral::where('loan_id', $id)->where('loan_id', $loan->id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.collateral_ownership', compact('loan', 'contract', 'collateral'));
    }

    public function collateral_receipt_property($id)
    {
        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();
        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')->with('loan_product')
            ->with('notes')->with('guarantors')->with('files')->with('collateral')
            ->with('collateral.collateral_type')
            ->with('notes.created_by')
            ->find($id);
        $collateral = LoanCollateral::where('loan_id', $id)->where('loan_id', $loan->id)->where('status', 'active')->first();

        return theme_view('loan::loan_contract.collateral_receipt_property', compact('loan', 'contract', 'collateral'));
    }

    public function collateral_check_ducoment_co_property($id)
    {

        $contract = LoanContract::where('loan_id', $id)->where('contract_type_id', 1)->first();

        $loan = Loan::with('repayment_schedules')
            ->with('transactions')->with('charges')->with('client')->with('loan_product')
            ->with('notes')->with('guarantors')->with('files')->with('collateral')
            ->with('collateral.collateral_type')
            ->with('notes.created_by')
            ->find($id);

        // $collateral = LoanCollateral::where('loan_id',$id)->where('loan_id',$loan->id)->where('status','active')->first();
        return theme_view('loan::loan_contract.collateral_check_ducoment_co_property', compact('loan', 'contract'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('loan::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('loan::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
