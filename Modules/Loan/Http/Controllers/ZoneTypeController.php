<?php

namespace Modules\Loan\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Laracasts\Flash\Flash;
use Modules\User\Entities\AssignMember;
use Modules\User\Entities\User;
use JavaScript;
// Model Zone
use Modules\Loan\Entities\ZoneType;
use Modules\Branch\Entities\Branch;


class ZoneTypeController extends Controller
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
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
       
        if(!empty($request->branch_id)){
            $branch_id = $request->branch_id;
        }else{
            $branch_id = auth::user()->branch_id;
        }
        if(Auth::user()->is_allow_full==1){
            $branches = Branch::get();
        }else{
            $branches = Branch::where('id',auth::user()->branch_id)->get();
        }
        $query = ZoneType::Join("branches", "branches.id", "zone_type.branch_id")
                ->leftJoin("users as driver","driver.id","zone_type.driver_id")
                ->leftJoin("users", "users.id", "zone_type.created_by")
                ->where('zone_type.branch_id',$branch_id)
                ->where('zone_type.status', 1);
                if (!empty($branch_id)) {
                    $query->where("zone_type.branch_id", $branch_id);
                }
               
                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q->where('zone_type.zone_type_en', 'like', "%$search%")
                        ->orWhere('zone_type.zone_type_kh', 'like', "%$search%")
                        ->orWhere('zone_type.id', 'like', "%$search");
                    
                    });
                }
                $query->selectRaw("branches.name branch,
                concat(users.first_name,' ',users.last_name) staff,concat(driver.first_name,' ',driver.last_name) as driver_name,zone_type.id,zone_type.service_fee,zone_type.id,zone_type.zone_type_en,zone_type.zone_type_kh,zone_type.created_at")
                ->orderBy('zone_type.id','desc');
                $data = $query->paginate($perPage)->appends($request->input());
              
        return theme_view('loan::delivery.zonetype.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
      
        $branches = Branch::where('id',Auth::user()->branch_id)->get();
        $user = User::with('roles')
        ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
        ->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }
         JavaScript::put([
            'users'=> $users,
        ]);
        return theme_view('loan::delivery.zonetype.create',compact('branches','users'));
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
        $zonetype = new ZoneType();
        $zonetype->created_by                = Auth::id();
        $zonetype->branch_id                = $request->branch_id;
        $zonetype->zone_type_en             = $request->zone_type_en;
        $zonetype->zone_type_kh             = $request->zone_type_kh ?? $request->zone_type_en;
        $zonetype->driver_id                = $request->menager_id;
        $zonetype->service_fee              = $request->service_fee ?? 0;
        $zonetype->save();
        custom_fields_save_form('add_zonetype', $request, $zonetype->id);
        activity()->on($zonetype)
            ->withProperties(['id' => $zonetype->id])
            ->log('Create Zonetype');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('setting/zone_type/');
        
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

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $user = User::with('roles')
        ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
        ->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
            fn($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
        )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->name,
                'id'  => $row->id
            ];
            array_push($users, $d);
        }
         JavaScript::put([
            'users'=> $users,
        ]);
        $zonetype = ZoneType::find($id);
        $branches = Branch::where('id',Auth::user()->branch_id)->get();
        return theme_view('loan::delivery.zonetype.edit',compact('zonetype','branches','users'));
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
        $zonetype = ZoneType::find($id);
        $zonetype->updated_by                = Auth::id();
        $zonetype->branch_id                = $request->branch_id;
        $zonetype->zone_type_en             = $request->zone_type_en;
        $zonetype->zone_type_kh             = $request->zone_type_kh;
        $zonetype->service_fee              = $request->service_fee;
        $zonetype->driver_id                = $request->menager_id;
        $zonetype->save();
       
        
        custom_fields_save_form('update_zonetype', $request, $zonetype->id);
        activity()->on($zonetype)
            ->withProperties(['id' => $zonetype->id])
            ->log('Create Zonetype');
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
        return redirect('setting/zone_type/');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $zonetype = ZoneType::find($id);
        $zonetype->status       = 0;
        $zonetype->save();
        activity()->on($zonetype)
            ->withProperties(['id' => $zonetype->id])
            ->log('Delete Zone Type');
        \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
        return redirect('setting/zone_type/');
    }
}
