<?php

namespace Modules\Delivery\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
// Model Zone
use JavaScript;
use Modules\Branch\Entities\Branch;
use Modules\Delivery\Entities\Zone;
use Modules\Delivery\Entities\ZoneType;
use Modules\User\Entities\AssignMember;
use Modules\User\Entities\User;

class ZoneController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;

        if (! empty($request->branch_id)) {
            $branch_id = $request->branch_id;
        } else {
            $branch_id = auth::user()->branch_id;
        }
        if (Auth::user()->is_allow_full == 1) {
            $branches = Branch::get();
        } else {
            $branches = Branch::where('id', auth::user()->branch_id)->get();
        }

        $query = Zone::Join('branches', 'branches.id', 'zone.branch_id')
            ->leftJoin('users', 'users.id', 'zone.created_by')
            ->where('zone.branch_id', $branch_id)
            ->where('zone.status', 1);
        if (! empty($branch_id)) {
            $query->where('zone.branch_id', $branch_id);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('zone.zone_name_en', 'like', "%$search%")
                    ->orWhere('zone.zone_name_en', 'like', "%$search%")
                    ->orWhere('zone.id', 'like', "%$search");

            });
        }
        $query->selectRaw("branches.name branch,
                concat(users.first_name,' ',users.last_name) staff,zone.id,zone.service_fee,zone.zone_name_en,zone.zone_name_kh,zone.created_at")
            ->orderBy('zone.id', 'desc');
        $data = $query->paginate($perPage)->appends($request->input());

        return theme_view('delivery::delivery.zone.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {

        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $zonetype = ZoneType::selectRaw('zone_type_en as name,id')->where('status', 1)->get();
        $zone_list = Zone::where('branch_id', auth::user()->branch_id)->get();

        $user = User::with('roles')
            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
            ->where('users.branch_id', Auth::user()->branch_id)->get()->filter(
                fn ($user) => $user->roles->whereIn('name', ['Delivery Officer', 'Deputy Branch Manager'])->toArray()
            )->all();
        $users = [];
        foreach ($user as $row) {
            $d = [
                'name' => $row->name,
                'id' => $row->id,
            ];
            array_push($users, $d);
        }

        JavaScript::put([
            'zone_list' => $zone_list,
            'users' => $users,
            'zonetype' => $zonetype,
        ]);

        return theme_view('delivery::delivery.zone.create', compact('branches', 'zonetype', 'zone_list', 'users', 'zonetype'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {

        // $request->validate([

        // ]);

        $items = explode(',', $request->zone_id);
        if (is_array($items)) {
            $filtered = array_filter($items, function ($value) {
                return strpos($value, 'new-') !== 0; // keep only values NOT starting with "new-"
            });

            $filtered = array_values($filtered);
            foreach ($filtered as $row) {
                $zone = Zone::where('id', $row)->where('status', 0)->first();
                if ($zone->status == 0) {
                    $ZoneType = ZoneType::where('id', $request->zone_type_id)->first();
                    $zone->status = 1;
                    $zone->zone_type_id = $request->zone_type_id;
                    $zone->save();
                    $AssignMember = new AssignMember;
                    $AssignMember->zone_id = $zone->id;
                    $AssignMember->menager_id = $ZoneType->driver_id;
                    $AssignMember->save();
                }
            }
        }
        $filtered = array_filter($items, function ($item) {
            return str_starts_with($item, 'new-');
        });

        // Optional: Reindex array (if needed)
        $filtered = array_values($filtered);

        foreach ($filtered as $item) {
            // Optional: Extract name (remove "new-" prefix)
            $name = str_replace('new-', '', $item);
            $zone = new Zone;
            $zone->created_by = Auth::id();
            $zone->branch_id = $request->branch_id;
            $zone->zone_name_en = $name;
            $zone->zone_name_kh = $name;
            $zone->service_fee = $request->service_fee ?? 0;
            $zone->zone_type_id = $request->zone_type_id;
            $zone->save();

            $ZoneType = ZoneType::where('id', $request->zone_type_id)->first();
            $AssignMember = new AssignMember;
            $AssignMember->zone_id = $zone->id;
            $AssignMember->menager_id = $ZoneType->driver_id;
            $AssignMember->save();
        }

        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('setting/zone_type');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $loan_note = LoanNote::find($id);

        return theme_view('delivery::loan_note.show', compact('loan_note'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $zone = Zone::find($id);
        $zonetype = ZoneType::where('status', 1)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();

        return theme_view('delivery::delivery.zone.edite', compact('zone', 'zonetype', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            // 'description' => ['required'],
        ]);
        $zone = Zone::find($id);
        $zone->updated_by = Auth::id();
        $zone->branch_id = $request->branch_id;
        $zone->zone_name_en = $request->zone_name_en;
        $zone->zone_name_kh = $request->zone_name_kh;
        $zone->service_fee = $request->service_fee;
        $zone->zone_type_id = $request->zone_type_id;
        $zone->save();

        custom_fields_save_form('update_zonetype', $request, $zone->id);
        activity()->on($zone)
            ->withProperties(['id' => $zone->id])
            ->log('Create zone');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('setting/zone/');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $zone = Zone::find($id);
        $zone->status = 0;
        $zone->save();
        AssignMember::where('zone_id', $id)->delete();
        activity()->on($zone)
            ->withProperties(['id' => $zone->id])
            ->log('Delete Zone ');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }
}
