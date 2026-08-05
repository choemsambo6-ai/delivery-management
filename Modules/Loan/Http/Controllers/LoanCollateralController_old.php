<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Laracasts\Flash\Flash;
use Modules\CustomField\Entities\CustomField;
use Modules\Loan\Entities\LoanCollateral;
use Modules\Loan\Entities\LoanCollateralType;
use Modules\Loan\Entities\Loan;
use Modules\Client\Entities\Client;
use Illuminate\Database\Eloquent\Builder;
class LoanCollateralController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:loan.loans.collateral.index'])->only(['index','show']);
        $this->middleware(['permission:loan.loans.collateral.create'])->only(['create','store']);
        $this->middleware(['permission:loan.loans.collateral.edit'])->only(['edit','update']);
        $this->middleware(['permission:loan.loans.collateral.destroy'])->only(['destroy']);

    }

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
        $data = LoanCollateral::
        join("loan_collateral_types","loan_collateral_types.id","loan_collateral.loan_collateral_type_id")
        ->join("clients","clients.id","loan_collateral.client_id")
        ->join("loans","loans.id","loan_collateral.loan_id")
        ->select("loan_collateral.*","loan_collateral_types.name","clients.first_name","clients.last_name")
        // ->where('loan_collateral.status',"active")
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('name', 'like', "%$search%");
                $query->orWhere("clients.first_name", 'like', "%$search%");
                $query->orWhere("clients.last_name", 'like', "%$search%");
                $query->orWhere('collateral_owe', 'like', "%$search%");
            })
            ->paginate($perPage)
            ->appends($request->input());
        return theme_view('loan::loan_collateral.index',compact('data'));
    }
    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create($id)
    {
        $loan_collateral_types = LoanCollateralType::selectRaw("concat(id,'-',name) as name,types,id")->get();
        $loan =loan::find($id);
        $client = client::find($loan->client_id);
        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();
        return theme_view('loan::loan_collateral.create', compact('loan_collateral_types','id','custom_fields','client'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'loan_collateral_type_id' => ['required'],
            'file' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,ods,csv'],
        ]);
        $loan_collateral = new LoanCollateral();
        $loan_collateral->created_by_id = Auth::id();
        $loan_collateral->loan_id = $id;
        $loan_collateral->collateral_owe = $request->collateral_owe;
        $loan_collateral->loan_collateral_type_id = $request->loan_collateral_type_id;
        $loan_collateral->value = $request->value;
        $loan_collateral->collateral_number = $request->collateral_number;
        $loan_collateral->description = $request->description;
        $loan_collateral->collateral_date_create = $request->collateral_date_create;
        $loan_collateral->collateral_expiry_date = $request->collateral_expiry_date;
        $loan_collateral->client_id = $request->client_id;
        $loan_collateral->gis_code = $request->gis_code;

        if ($request->hasFile('file')) {
            $file_name = $request->file('file')->store('public/uploads/loans');
            $loan_collateral->link = basename($file_name);
        }
        $loan_collateral->save();
        activity()->on($loan_collateral)
            ->withProperties(['id' => $loan_collateral->id])
            ->log('Create Loan Collateral');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('loan/' . $id . '/show');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $loan_collateral = LoanCollateral::find($id);
        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();
        return theme_view('loan::loan_collateral.show', compact('loan_collateral','custom_fields'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $loan_collateral_types = LoanCollateralType::get();
        $loan_collateral = LoanCollateral::find($id);
        $loan =loan::find($loan_collateral->loan_id);
        $client = client::find($loan->client_id);
       
        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();
        return theme_view('loan::loan_collateral.edit', compact('loan_collateral_types', 'loan_collateral','custom_fields','client'));
    }

    
    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function withdrawal($id)
    {
        $loan_collateral_types = LoanCollateralType::get();
        $loan_collateral = LoanCollateral::find($id);
        $loan =loan::find($loan_collateral->loan_id);
        $client = client::find($loan->client_id);
       
        $custom_fields = CustomField::where('category', 'add_collateral')->where('active', 1)->get();
        return theme_view('loan::loan_collateral.widthdrawal', compact('loan_collateral_types', 'loan_collateral','custom_fields','client'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'loan_collateral_type_id' => ['required'],
            'file' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,ods,csv'],
        ]);
        $loan_collateral = LoanCollateral::find($id);
        $loan_collateral->loan_collateral_type_id = $request->loan_collateral_type_id;
        $loan_collateral->value = $request->value;
        $loan_collateral->collateral_number = $request->collateral_number;
        $loan_collateral->description = $request->description;
        $loan_collateral->client_id = $request->client_id;
        $loan_collateral->gis_code = $request->gis_code;
        if ($request->hasFile('file')) {
            $file_name = $request->file('file')->store('public/uploads/loans');
            $loan_collateral->link = basename($file_name);
        }
        $loan_collateral->save();
        activity()->on($loan_collateral)
            ->withProperties(['id' => $loan_collateral->id])
            ->log('Update Loan Collateral');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('loan/' . $loan_collateral->loan_id . '/show');
    }
     /**
     * withdrawal the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    
    public function withdrawalStore(Request $request, $id)
    {
        $request->validate([
            'withdrawal_by' => ['required'],
            'provide_by' => ['required'],
            'received_by' => ['required'],
        ]);

        $loan_collateral = LoanCollateral::find($id);
        
        $loan_collateral->withdrawal_by = $request->withdrawal_by;
        $loan_collateral->provide_by = $request->provide_by;
        $loan_collateral->received_by = $request->received_by;
        $loan_collateral->status = 'closed';
        $loan_collateral->save();
        
        activity()->on($loan_collateral)
            ->withProperties(['id' => $loan_collateral->id])
            ->log('Update Loan Collateral');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('loan/' . $loan_collateral->loan_id . '/show');
    }
    
    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $loan_collateral = LoanCollateral::find($id);
        if ($loan_collateral->link) {
            Storage::delete('public/uploads/loans/' . $loan_collateral->link);
        }
        $loan_collateral->delete();
        activity()->on($loan_collateral)
            ->withProperties(['id' => $loan_collateral->id])
            ->log('Delete Loan Collateral');
        \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
        return redirect()->back();
    }
}
