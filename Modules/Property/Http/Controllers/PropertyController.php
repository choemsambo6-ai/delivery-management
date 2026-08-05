<?php

namespace Modules\Property\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Branch\Entities\Branch;
use Modules\Property\Entities\PropertyStock;
use Validator;
use Modules\Accounting\Entities\ChartOfAccount;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Modules\Accounting\Entities\JournalEntry;
use DB;
use Carbon\Carbon;
use Auth;
use Yajra\DataTables\Facades\DataTables;
class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return theme_view('property::stock.index');       
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getPropertyList(request $request){
        $length            = $request->get("pageLength");
        $property_list     = PropertyStock::where('status',1)->orderBy('id','desc')->take($length);
        return DataTables::of($property_list)
            ->addIndexColumn()
            ->addColumn('action',function ($property_list){
                $action = '';
                $action .= '<div class="btn-group">
                    <button href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                        <i class="fas fa-ellipsis-h"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                      
                        <a href="'.route('property.edit',$property_list->id).'" class="dropdown-item">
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
        return theme_view('property::stock.create',compact('branches'));   
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        
        Validator::make($request->all(), [
            'property_title'  => 'required',
            'land_size'       => 'required',
            'land_qty'        => 'required',
            'price_per_unit'  => 'required',
            'property_code'   => 'required',
            'total_price'     => 'required',
        ])->validate();

        try{

            $revenue_from_sale_chart_of_account_id = ChartOfAccount::where('active','1')->where('gl_code','5017')->first();
            $cogs_from_sale_chart_of_account_id = ChartOfAccount::where('active','1')->where('gl_code','6025')->first();
            
            $inventory_from_sale_chart_of_account_id = ChartOfAccount::where('active','1')->where('gl_code','1012')->first();
            $fund_source_chart_of_account_id = ChartOfAccount::where('gl_code','1002')->first();

            $property = new PropertyStock();

            // $property->revenue_from_sale_chart_of_account_id = 
            // $property->cogs_from_sale_chart_of_account_id = 

            $property->inventory_from_sale_chart_of_account_id = $inventory_from_sale_chart_of_account_id->id;
            $property->fund_source_chart_of_account_id = $fund_source_chart_of_account_id->id;

            $property->property_title = $request->property_title;
            $property->land_size      = $request->land_size;
            $property->land_qty       = $request->land_qty;
            $property->price_per_unit = $request->price_per_unit;
            $property->branch_id      = $request->branch_id;
            $property->property_code  = $request->property_code;
            $property->total_price    = $request->total_price;
            $property->active         = $request->active;
            $property->notes          = $request->notes;
            $property->status         = 1;
            $property->save();

            //debit account
            $transaction_number = uniqid();
            $journal_entry = new JournalEntry();
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->payment_detail_id = 2;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = 1;
            $journal_entry->chart_of_account_id =  $inventory_from_sale_chart_of_account_id->id;
            $debit_ccytype = ChartOfAccount::where('id', $inventory_from_sale_chart_of_account_id->id)->first();

            $journal_entry->transaction_type = 'manual_entry';
            $journal_entry->date = Date("Y-m-d");
            $date = explode('-', Date("Y-m-d"));
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            if($debit_ccytype->ccy_type==2){
            $journal_entry->debit = $request->total_price;
            }else{
            $journal_entry->debit = $request->total_price/4000;
            }
            $journal_entry->manual_entry = 1;
            $journal_entry->save();
            //credit account
            $journal_entry = new JournalEntry();
            $journal_entry->created_by_id = Auth::id();
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->payment_detail_id = 1;
            $journal_entry->branch_id = $request->branch_id;
            $journal_entry->currency_id = 1;
            $journal_entry->chart_of_account_id = $fund_source_chart_of_account_id->id;
            $credit_ccytype = ChartOfAccount::where('id',$fund_source_chart_of_account_id->id)->first();        
            
            $journal_entry->transaction_type = 'manual_entry';
            $journal_entry->date = Date("Y-m-d");
            $date = explode('-', Date("Y-m-d"));
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            if($credit_ccytype->ccy_type==2){
            $journal_entry->credit = $request->total_price;
            }else{
            $journal_entry->credit = $request->total_price/4000;
            }
            $journal_entry->reference = $request->reference;
            $journal_entry->manual_entry = 1;
            $journal_entry->save();

            activity()->log('Create Property');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            DB::commit();
            return back()->with('success',trans('message.updated_successfully'));
           // return redirect('property/create/');
        }catch(\Exception $e){
            dd($e);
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
        
        $property_list = PropertyStock::where('id',$id)->first();
        //dd($property_list->notes);
        $branches = Branch::all();
        return theme_view('property::stock.show',compact('branches','property_list'));  
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $property_list = PropertyStock::where('id',$id)->first();
        //dd($property_list->notes);
        $branches = Branch::all();
        return theme_view('property::stock.edit',compact('branches','property_list'));   
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //|numeric|between:0,99.99

        Validator::make($request->all(), [
            'property_title'  => 'required',
            'land_size'       => 'required',
            'land_qty'        => 'required',
            'price_per_unit'  => 'required',
            'property_code'   => 'required',
            'total_price'     => 'required|numeric',
        ])->validate();

        try{
            $property =  PropertyStock::where('id',$id)->first();
            $property->property_title = $request->property_title;
            $property->land_size      = $request->land_size;
            $property->land_qty       = $request->land_qty;
            $property->price_per_unit = $request->price_per_unit;
            $property->branch_id      = $request->branch_id;
            $property->property_code  = $request->property_code;
            $property->total_price    = $request->total_price;
            $property->active         = $request->active;
            $property->notes         = $request->notes;
            $property->save();

            activity()->log('Create Property');
            \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
            DB::commit();
            return back()->with('success',trans('message.updated_successfully'));
           // return redirect('property/create/');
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
        
            $property =  PropertyStock::where('id',$id)->first();
            $property->status             = 0;
            $property->save();
            activity()->log('delete Property stock');
            \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
            DB::commit();
          
            return back()->with('success',trans('message.save_successfully'));

        }catch(\Exception $e){
            DB::rollback();
            return back()->with('warning','Something Went Wrong!');
        }
    }
}