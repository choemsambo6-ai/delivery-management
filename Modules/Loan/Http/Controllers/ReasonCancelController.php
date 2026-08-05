<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Laracasts\Flash\Flash;
// Model Zone
use Modules\Loan\Entities\Reason;
use Modules\Loan\Entities\Remark;
use Modules\Loan\Entities\ZoneType;
use Modules\Branch\Entities\Branch;


class ReasonCancelController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']); 

    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {
            $perPage = $request->per_page ?: 20;
            $orderBy = $request->order_by ?: 'id'; 
            $orderByDir = $request->order_by_dir ?: 'DESC';

            $search = $request->s;

            $query = Reason::select('id', 'name_en', 'name_kh','created_at')
                ->where('status', 1);

           
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name_en', 'like', "%$search%")
                    ->orWhere('name_kh', 'like', "%$search%");
                });
            }

            $query->orderBy($orderBy, $orderByDir);
            $data = $query->paginate($perPage)->appends($request->input());


        return theme_view('loan::delivery.reason_cancel.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
      
        
        return theme_view('loan::delivery.reason_cancel.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
      
        $request->validate([
          
        ]);
        $reason = new Reason();
        $reason->created_by                = Auth::id();
        $reason->name_en                   = $request->name_en;
        $reason->name_kh                   = $request->name_kh;
       
        $reason->save();
        custom_fields_save_form('add reason', $request, $reason->id);
        activity()->on($reason)
            ->withProperties(['id' => $reason->id])
            ->log('Create reason');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('delivery/reason_cancel/');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $loan_note = LoanNote::find($id);
        return theme_view('loan::loan_note.show',compact('loan_note'));
    }
    //reamrk more
    public function remark(Request $request)
    {
            $perPage = $request->per_page ?: 20;
            $orderBy = $request->order_by ?: 'id'; 
            $orderByDir = $request->order_by_dir ?: 'DESC';

            $search = $request->s;

            $query = Remark::select('id', 'name_en', 'name_kh','created_at')
                ->where('status', 1);

           
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name_en', 'like', "%$search%")
                    ->orWhere('name_kh', 'like', "%$search%");
                });
            }

            $query->orderBy($orderBy, $orderByDir);
            $data = $query->paginate($perPage)->appends($request->input());


        return theme_view('loan::delivery.reason_cancel.remark',compact('data'));
    }
    public function CreateRemark(Request $request){

    return theme_view('loan::delivery.reason_cancel.create_remark');
    }

    public function storeRemark(Request $request)
    {
       
        $request->validate([
          
        ]);
        $remark = new Remark();
        $remark->created_by                = Auth::id();
        $remark->name_en                   = $request->name_en;
        $remark->name_kh                   = $request->name_kh;
       
        $remark->save();
        custom_fields_save_form('add remark', $request, $remark->id);
        activity()->on($remark)
            ->withProperties(['id' => $remark->id])
            ->log('Create remark');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('delivery/reason_cancel/remark');
    }
      public function editRemark($id)
    {
        $remark = Remark::find($id);
        $branches = Branch::where('id',Auth::user()->branch_id)->get();
        return theme_view('loan::delivery.reason_cancel.remark_edit',compact('remark','branches'));
    }
     public function updateRemark(Request $request, $id)
    {
        $request->validate([
            // 'description' => ['required'],
        ]);
        $reason = Remark::find($id);
        $reason->updated_by                = Auth::id();
        $reason->name_en                   = $request->name_en;
        $reason->name_kh                   = $request->name_kh;
        $reason->save();
       
        custom_fields_save_form('update_zonetype', $request, $reason->id);
        activity()->on($reason)
            ->withProperties(['id' => $reason->id])
            ->log('Create reason');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('delivery/reason_cancel/remark');
    }

    
     public function destroyRemark($id)
    {
        $remark = Remark::find($id);
        $remark->status       = 0;
        $remark->save();
        activity()->on($remark)
            ->withProperties(['id' => $remark->id])
            ->log('Delete Remark ');
        \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
        return redirect('delivery/reason_cancel/remark');
    }
    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    // public function edit($id)
    // {
    //     $zone = Zone::find($id);
    //     $zonetype = ZoneType::where('status',1)->get();
    //     $branches = Branch::where('id',Auth::user()->branch_id)->get();
    //     return theme_view('loan::delivery.zone.edite',compact('zone','zonetype','branches'));
    // }

    public function edit($id)
    {
        $reason = Reason::find($id);
        $branches = Branch::where('id',Auth::user()->branch_id)->get();
        return theme_view('loan::delivery.reason_cancel.edite',compact('reason','branches'));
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
            // 'description' => ['required'],
        ]);
        $reason = Reason::find($id);
        $reason->updated_by                = Auth::id();
        $reason->name_en                   = $request->name_en;
        $reason->name_kh                   = $request->name_kh;
        $reason->save();
       
        custom_fields_save_form('update_zonetype', $request, $reason->id);
        activity()->on($reason)
            ->withProperties(['id' => $reason->id])
            ->log('Create reason');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('delivery/reason_cancel/');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
     
     public function destroy($id)
    {
        $reason = Reason::find($id);
        $reason->status       = 0;
        $reason->save();
        activity()->on($reason)
            ->withProperties(['id' => $reason->id])
            ->log('Delete Reason ');
        \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
        return redirect('delivery/reason_cancel/');
    }
    
    // public function destroy($id)
    // {
    //     $zone = Zone::find($id);
    //     $zone->status       = 0;
    //     $zone->save();
    //     activity()->on($zone)
    //         ->withProperties(['id' => $zone->id])
    //         ->log('Delete Zone ');
    //     \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
    //     return redirect('delivery/reason_cancel/');
    // }
}
