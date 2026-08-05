<?php

namespace Modules\Property\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Property\Entities\PropertySaleReturnModel;
use Modules\User\Entities\User;
use Modules\Client\Entities\Client;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\TaxRate;
use Modules\Property\Entities\PropertyStock;
use Modules\Property\Entities\SaleStatusModel;
use Modules\Property\Entities\PaymentStatusModel;
use Modules\Property\Entities\PropertyStockTmpModel;
use Modules\Property\Entities\PropertySaleModel;
use Modules\Property\Entities\PropertySaleDetailModel;
use Auth;
use DB;
use Validator;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
class PropertySaleReturnController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return theme_view('property::sale_return.index');       
    }

    
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getPropertySaleReturnList(request $request){
        $length            = $request->get("pageLength");
        $property_list     = PropertySaleReturnModel::with('get_branch','get_biller','get_customer','get_sale_status','get_payment_status')
        ->orderBy('id','desc')
        ->where('status',1)
        ->take($length);
        return DataTables::of($property_list)
            ->addIndexColumn()
            ->addColumn('action',function ($property_list){
                $action = '';
                $action .= '<div class="btn-group">
                    <button href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                        <i class="fas fa-ellipsis-h"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="#" class="dropdown-item">
                            <i class="far fa-eye"></i>
                            <span>'.trans_choice('core::general.detail',2).'</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="far fa-edit"></i>
                            <span>'.trans_choice('core::general.edit',1).'</span>
                        </a>
                       
                        <div class="dropdown-divider"></div>
                        <a href="#" data-toggle="modal" data-target="#DeleteModal" class="dropdown-item"  onclick="deleteData('.$property_list->id.')">
                            <i class="fas fa-trash"></i>
                            <span>'.trans_choice('core::general.delete',1).'</span>
                        </a>
                    </div>
                </div>';
                return $action;
            })
            ->addColumn('date',function ($property_list){
                return Carbon::parse($property_list->created_at)->format('F d, Y');
            })
            ->rawColumns(['action','date'])
            ->make(true);
    }
    
    
    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $branches = Branch::all();
        $tax      = TaxRate::all();
        $biller   = User::all();
        $customer = Client::all();
        $sale_status    = SaleStatusModel::where('status','active')->get();
        $payment_status = PaymentStatusModel::where('status','active')->get();
        $tmp = PropertyStockTmpModel::with('get_branch')->where('created_by',Auth::user()->id)->get();
        return theme_view('property::sale_return.create',compact('tmp','branches','tax','biller','customer','sale_status','payment_status'));    
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('property::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('property::edit');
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