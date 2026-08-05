<?php

namespace Modules\Property\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\TaxRate;
use Modules\Property\Entities\PropertyStock;
use Modules\User\Entities\User;
use Modules\Client\Entities\Client;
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
class PropertySaleController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return theme_view('property::sale.index');       
    }

    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getPropertySaleList(request $request){
        $length            = $request->get("pageLength");
        $property_list     = PropertySaleModel::with('get_branch','get_biller','get_customer','get_sale_status','get_payment_status')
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
                        <a href="'.route('sale.show',$property_list->id).'" class="dropdown-item">
                            <i class="far fa-eye"></i>
                            <span>'.trans_choice('core::general.detail',2).'</span>
                        </a>
                        <a href="'.route('sale.edit',$property_list->id).'" class="dropdown-item">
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
        return theme_view('property::sale.create',compact('tmp','branches','tax','biller','customer','sale_status','payment_status')); 
    }

    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Validator::make($request->all(), [
            'branch'                   => 'required',
            'biller'                   => 'required',
            'customer'                 => 'required',
            'order_tax'                => 'required',
            'sale_status'              => 'required',
            'payment_status'           => 'required',
            'sale_discount'            => 'required',
            'shipping_cost'            => 'required',
            'quantity'                 => 'required',
        ])->validate();



        DB::beginTransaction();
        try{
            $invoice     =  PropertySaleModel::count()+1;
            $reference   = sprintf('%06d', $invoice);

            $sale = new PropertySaleModel();
            $sale->invoice               = $reference;
            $sale->branch_id             = $request->branch;
            $sale->customer_id           = $request->customer;
            $sale->biller_id             = $request->biller;
            $sale->sale_status_id        = $request->sale_status;
            $sale->payment_status_id     = $request->payment_status;
            //check calculate order tax
            $tax = TaxRate::where('id',$request->order_tax)->first();
            $sale->order_tax_id                   = $tax->id;
            if($tax->type == 'percentage'){
                $order_tax                        = number_format(($tax->amount/100),2);
            }else{
                $order_tax                        = number_format(($tax->amount),2);
            }
            $sale->order_tax             = $order_tax;
            $sale->shipping_cost         = $request->shipping_cost;
            $sale->order_discount        = $request->sale_discount;
          
            $sale->note                  = $request->note;
            $sale->created_by            = Auth::user()->id;
            $sale->save();
            

            //detail
            $total = 0;
            foreach($request->property_id as $k => $p){
                $qn_detail = new PropertySaleDetailModel();
                $qn_detail->invoice       = $reference;
                $qn_detail->property_sale_id = $sale->id;
                $qn_detail->branch_id     = $request->branch;
                $qn_detail->property_id   = $p;
                $qn_detail->land_qty      = $request->quantity[$k];
                $qn_detail->price_per_unit= $request->price[$k];
                $qn_detail->sale_price    = $request->quantity[$k] * $request->price[$k];
                $qn_detail->discount      = $request->discount[$k];
                $qn_detail->tax           = $request->quantity[$k] * $request->tax[$k];
                $qn_detail->total_price   = $request->quantity[$k] * $request->subtotal[$k];
                $qn_detail->created_by    = Auth::user()->id;
                //check property stock
                $stock = PropertyStock::where('id',$p)->first();
                $update_stock = ($stock->land_qty-$request->quantity[$k]);
                $stock->land_qty = $update_stock;
                $stock->save();
                $qn_detail->save();
                $total += $request->quantity[$k] * $request->subtotal[$k];
            }
            //updated total
            $sale_update =  PropertySaleModel::where('id',$sale->id)->first();
            $sale_update->total                 = $total;
            $sale_update->grand_total           = (($order_tax * $total) + $total) + $request->shipping_cost - $request->sale_discount;
            $sale_update->save();
           
            
            //after save remove all
            PropertyStockTmpModel::where('created_by',Auth::user()->id)->delete();

            activity()->log('Create Property Sale');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            DB::commit();
          
            return back()->with('success',trans('message.save_successfully'));

        }catch(\Exception $e){
            DB::rollback();
            return back()->with('warning','Something Went Wrong!');
        }
    }

    /**
     * Search Adjustment
     */
    public function search(request $request){
        $query = $request->get('product');
        $data = array();

        $results = PropertyStock::LeftJoin('branches','branches.id','property_stock.branch_id')
            ->select('property_stock.id','property_stock.property_title','property_stock.property_code','branches.name as branch')
            ->where('property_stock.property_title', 'LIKE',  '%' . $query . '%')
            ->orWhere('property_stock.property_code', 'LIKE',  '%' . $query . '%')
            ->where('property_stock.active',1);
        if(Auth::user()->branch_id != null){
            $results = $results->where('property_stock.branch_id',Auth::user()->branch_id);
        }
        $results = $results->get();
        foreach ($results as $result ):
            $data[] = array(
                'url'       => route('save.saveTmp',$result->id),
                'id'        => $result->id,
                'name'      => $result->property_title,
                'barcode'   => $result->property_code,
                'branch'    => $result->branch
            );
        endforeach;
        echo \GuzzleHttp\json_encode($data);
    }

    public function saveTmp($id){
        $product = PropertyStock::where('id',$id)->first();
        $check = PropertyStockTmpModel::where('created_by',Auth::user()->id)
        ->where('property_id',$id)->count();
        if($check > 0){
            return back()->with('warning','This Product ready add!');
        }else{
            $tmp = new PropertyStockTmpModel();
            $tmp->property_id  = $id;
            $tmp->branch_id      = $product->branch_id;
            $tmp->property_title = $product->property_title;
            $tmp->land_qty       = 1;
            $tmp->property_code  = $product->property_code;
            $tmp->price_per_unit = $product->price_per_unit;
            $tmp->discount       = 0.00;
            $tmp->tax            = 0.00;
            $tmp->total_price     = $product->price_per_unit;
            $tmp->created_by     = Auth::user()->id;
            $tmp->save();
        }
        return back();
    }

       /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroyTmp($id)
    {
        try{
            $property = PropertyStockTmpModel::where('id',$id)->delete();
            \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
            DB::commit();
            return back();//->with('success',trans('message.delete_successfully'));
        }catch(\Exception $e){
            DB::rollback();
            return back()->with('warning','Something Went Wrong!');
        }
    }
    
 
    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return theme_view('property::sale.show'); 
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $branches = Branch::all();
        $tax      = TaxRate::all();
        $biller   = User::all();
        $customer = Client::all();
        $sale_status    = SaleStatusModel::where('status','active')->get();
        $payment_status = PaymentStatusModel::where('status','active')->get();
        $tmp = PropertySaleDetailModel::with('get_branch','get_property')->where('property_sale_id',$id)->get();
        $sale = PropertySaleModel::where('id',$id)->first();
        return theme_view('property::sale.edit',compact('tmp','branches','tax','biller','customer','sale_status','payment_status','sale')); 
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        dd($id);
    }
  
      /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroyTmpUpdate($id)
    {
        DB::beginTransaction();
        try{
        
          dd($id);

        }catch(\Exception $e){
            DB::rollback();
            return back()->with('warning','Something Went Wrong!');
        }
    }
    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try{
        
            $sale =  PropertySaleModel::where('id',$id)->first();
            $sale->status             = 0;
            $sale->save();
            //detail
           
                $qn_detail =  PropertySaleDetailModel::where('property_id',$id)->get();
                foreach($qn_detail as $k => $v){
                //check property stock
                    $sale_detail =  PropertySaleDetailModel::where('property_sale_id',$id)->first();
                    $stock = PropertyStock::where('id',$v->property_id)->first();
                    $update_stock = ($stock->land_qty+$sale_detail->land_qty);
                    $stock->land_qty = $update_stock;
                    $stock->save();
                    $sale_detail->status = 0;
                    $sale_detail->save();
                }
              
            activity()->log('delete Property Sale');
            \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
            DB::commit();
          
            return back()->with('success',trans('message.save_successfully'));

        }catch(\Exception $e){
            DB::rollback();
            return back()->with('warning','Something Went Wrong!');
        }
    }
    
}