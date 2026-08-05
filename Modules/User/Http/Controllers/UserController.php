<?php

namespace Modules\User\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use JavaScript;
use Laravel\Passport\ClientRepository;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Commune;
use Modules\Client\Entities\District;
use Modules\Client\Entities\Province;
use Modules\Client\Entities\Villages;
use Modules\CustomField\Entities\CustomField;
use Modules\Franchises\Entities\Franchises;
use Modules\Loan\Entities\Zone;
use Modules\Loan\Exports\LoanExport;
use Modules\Setting\Entities\Setting;
use Modules\User\Entities\AssignBranch;
use Modules\User\Entities\AssignMember;
use Modules\User\Entities\User;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * UserController constructor.
     */
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:user.users.index'])->only(['index', 'show', 'get_users']);
        $this->middleware(['permission:user.users.create'])->only(['create', 'store']);
        $this->middleware(['permission:user.users.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:user.users.destroy'])->only(['destroy']);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $roles = Role::all();
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $filter = $request->filter;
        $is_allow = Auth::user()->is_allow_full ? '' : Auth::user()->branch_id;

        $data = User::with('branch')->with('roles')
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('first_name', 'like', "%$search%");
                $query->orWhere('last_name', 'like', "%$search%");
                $query->orWhere('email', 'like', "%$search%");
                $query->orWhere('phone', 'like', "%$search%");
            })->when($is_allow, function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })
            ->where('franchises_id', Auth::user()->franchises_id)
            // ->where('status',0)
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('user::user.index', compact('data', 'roles'));
    }
    public function menu_user(Request $request){

        return theme_view('user::user.menu_user');
    }
    public function ListDriver(Request $request){

        $roles= Role::where('name', 'Delivery Officer')->first();
       
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $filter = $request->filter;
        $is_allow = Auth::user()->is_allow_full ? '' : Auth::user()->branch_id;

        $data = User::with('branch')->with('roles')
            ->whereHas('roles', function ($q) use ($roles) {
                $q->where('id', $roles->id);
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('first_name', 'like', "%$search%");
                $query->orWhere('last_name', 'like', "%$search%");
                $query->orWhere('email', 'like', "%$search%");
                $query->orWhere('phone', 'like', "%$search%");
            })->when($is_allow, function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })
            ->where('franchises_id', Auth::user()->franchises_id)
            // ->where('status',0)
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('user::user.list_driver', compact('data', 'roles'));
    }
    public function ListClient(Request $request){

        $roles= Role::where('name', 'client')->first();
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $filter = $request->filter;
        $is_allow = Auth::user()->is_allow_full ? '' : Auth::user()->branch_id;

        $data = User::with('branch')->with('roles')
            ->whereHas('roles', function ($q) use ($roles) {
                $q->where('id', $roles->id);
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('first_name', 'like', "%$search%");
                $query->orWhere('last_name', 'like', "%$search%");
                $query->orWhere('email', 'like', "%$search%");
                $query->orWhere('phone', 'like', "%$search%");
            })->when($is_allow, function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })
            ->where('franchises_id', Auth::user()->franchises_id)
            // ->where('status',0)
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('user::user.list_client', compact('data', 'roles'));
    }
    public function OtherList(Request $request){

         $roles= Role::whereNotIn('name', ['client','Delivery Officer'])->first();
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $filter = $request->filter;
        $is_allow = Auth::user()->is_allow_full ? '' : Auth::user()->branch_id;

        $data = User::with('branch')->with('roles')
            ->whereHas('roles', function ($q) use ($roles) {
                $q->where('id', $roles->id);
            })
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('first_name', 'like', "%$search%");
                $query->orWhere('last_name', 'like', "%$search%");
                $query->orWhere('email', 'like', "%$search%");
                $query->orWhere('phone', 'like', "%$search%");
            })->when($is_allow, function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })
            ->where('franchises_id', Auth::user()->franchises_id)
            // ->where('status',0)
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends($request->input());
        return theme_view('user::user.other_list', compact('data', 'roles'));
    }
    public function assign_member(Request $request)
    {
        $roles = Role::all();
        $is_allow = Auth::user()->is_allow_full ? '' : Auth::user()->branch_id;

        $users = User::where('users.branch_id', auth::user()->branch_id)
            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
            ->get();
        $zone = Zone::where('zone.branch_id', auth::user()->branch_id)
            ->whereNotIn('zone.id', function ($query) {
                $query->select('zone_id')
                    ->from('assign_member');
            })
            ->selectRaw('zone.zone_name_kh,zone.id')
            ->get();

        $data = User::Join('assign_member', 'assign_member.menager_id', 'users.id')
            ->with('branch')
            ->selectRaw("concat(users.first_name,' ',users.last_name) as name,assign_member.menager_id as id,users.staff_code")
            ->distinct('menager_id')
            ->where('users.branch_id', Auth::user()->branch_id)
            ->get();

        JavaScript::put([
            'users' => $users,
            'zone' => $zone,
        ]);

        return theme_view('user::user.assign_member', compact('data', 'roles', 'users'));
    }

    public function assignmemberedit($id)
    {
        $assign_member = AssignMember::where('menager_id', $id)->distinct('menager_id')->first();
        $users = zone::Join('assign_member', 'assign_member.zone_id', 'zone.id')
            ->where('zone.branch_id', auth::user()->branch_id)
            ->where('assign_member.menager_id', $id)
            ->selectRaw('zone.zone_name_kh as name,zone.id')
            ->get();

        $users_list = zone::where('zone.branch_id', auth::user()->branch_id)
            ->selectRaw('zone.zone_name_kh as name,zone.id')
            ->get();
        JavaScript::put([
            'users' => $users,
            'users_list' => $users_list,
        ]);

        return theme_view('user::user.assign_member_edit', compact('assign_member', 'users', 'id', 'users_list'));
    }

    public function assignmemberEditStore(Request $request)
    {

        $user = AssignMember::where('menager_id', $request->manager_id);
        $user->delete();

        $users_array = [];
        $users_array = explode(',', $request->zone_id);
        $users_list = Zone::whereIn('id', $users_array)->get();

        foreach ($users_list as $key => $row) {
            $AssignMember = new AssignMember;
            $AssignMember->zone_id = $row->id;
            $AssignMember->menager_id = $request->menager_id;
            $AssignMember->save();
        }
        \flash(trans_choice('core::general.successfully', 1))->success()->important();

        return redirect('user/assign_member');

    }

    public function assignmemberStore(Request $request)
    {

        $users_array = [];
        $users_array = explode(',', $request->zone_id);
        $users_list = Zone::whereIn('id', $users_array)->get();

        foreach ($users_list as $key => $row) {
            $AssignMember = new AssignMember;
            $AssignMember->zone_id = $row->id;
            $AssignMember->menager_id = $request->menager_id;
            $AssignMember->save();
        }
        \flash(trans_choice('core::general.successfully', 1))->success()->important();

        return redirect()->back();
    }

    public function assignmemberdestroy($id)
    {
        $user = AssignMember::where('menager_id', $id);
        $user->delete();

        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }

    public function assign_branch(Request $request)
    {
        $roles = Role::all();
        $is_allow = Auth::user()->is_allow_full ? '' : Auth::user()->branch_id;
        $users = User::selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
            ->get();

        $data = User::join('assign_branch', 'assign_branch.user_id', '=', 'users.id')
            ->selectRaw("concat(users.first_name, ' ', users.last_name) as name")
            ->addSelect('assign_branch.id as id', 'users.staff_code', 'users.id as user_id', 'assign_branch.branch_id')
            ->groupBy('users.id')
            ->get();

        $branche = Branch::get();

        JavaScript::put([
            'branche' => $branche,
            'users' => $users,
        ]);

        return theme_view('user::user.assign_branch', compact('data', 'roles', 'users', 'branche'));
    }

    public function assignbranchedit($id)
    {

        $users = AssignBranch::Join('branches', 'assign_branch.branch_id', 'branches.id')
            ->where('assign_branch.user_id', $id)
            ->selectRaw('name_kh as name,branches.id,assign_branch.user_id')
            ->get();

        $user_id = $id;

        $users_list = User::selectRaw("concat(users.first_name,' ',users.last_name) as name,users.id")
            ->get();

        $branche = Branch::get();

        JavaScript::put([
            'users' => $users,
            'branche' => $branche,
            'users_list' => $users_list,
        ]);

        return theme_view('user::user.assign_branch_edit', compact('branche', 'users', 'id', 'user_id', 'users_list', 'branche'));
    }

    public function assignbranchEditStore(Request $request)
    {

        $user = AssignBranch::where('user_id', $request->manager_id);
        $user->delete();

        $users_array = [];
        $users_array = explode(',', $request->loan_officer_id);
        $users_list = Branch::whereIn('id', $users_array)->get();

        foreach ($users_list as $key => $row) {
            $AssignMember = new AssignBranch;
            $AssignMember->branch_id = $row->id;
            $AssignMember->user_id = $request->menager_id;
            $AssignMember->save();
        }
        \flash(trans_choice('core::general.successfully', 1))->success()->important();

        return redirect('user/assign_branch');

    }

    public function assignbranchStore(Request $request)
    {

        $users_array = [];
        $users_array = explode(',', $request->loan_officer_id);
        $users_list = Branch::whereIn('id', $users_array)->get();

        foreach ($users_list as $key => $row) {
            $AssignMember = new AssignBranch;
            $AssignMember->branch_id = $row->id;
            $AssignMember->user_id = $request->menager_id;
            $AssignMember->save();
        }
        \flash(trans_choice('core::general.successfully', 1))->success()->important();

        return redirect()->back();
    }

    public function assignbranchdestroy($id)
    {
        $user = AssignBranch::where('user_id', $id);
        $user->delete();

        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }

    public function get_users(Request $request)
    {

        $query = User::query();
        if (Auth::user()->is_allow_full != 1) {
            $query->where('branch_id', Auth::user()->branch_id);
        }

        return DataTables::of($query)->editColumn('user', function ($data) {
            return $data->first_name.' '.$data->last_name;
        })->editColumn('action', function ($data) {
            $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
            $action .= '<li><a href="'.url('user/'.$data->id.'/show').'" class="">'.trans_choice('user::general.detail', 2).'</a></li>';
            if (Auth::user()->can('user.users.edit')) {
                $action .= '<li><a href="'.url('user/'.$data->id.'/edit').'" class="">'.trans_choice('user::general.edit', 2).'</a></li>';
            }
            if (Auth::user()->can('user.users.destroy')) {
                $action .= '<li><a href="'.url('user/'.$data->id.'/destroy').'" class="confirm">'.trans_choice('user::general.delete', 2).'</a></li>';
            }
            $action .= '</ul></li></div>';

            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="'.url('user/'.$data->id.'/show').'">'.$data->id.'</a>';

        })->editColumn('created_at', function ($data) {
            return $data->created_at->format('Y-m-d');

        })->editColumn('name', function ($data) {
            return '<a href="'.url('user/'.$data->id.'/show').'">'.$data->first_name.' '.$data->last_name.'</a>';

        })->editColumn('gender', function ($data) {
            if ($data->gender == 'male') {
                return trans_choice('core::general.male', 1);
            }
            if ($data->gender == 'female') {
                return trans_choice('core::general.female', 1);
            }

        })->rawColumns(['id', 'name', 'action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $custom_fields = CustomField::where('category', 'add_user')->where('active', 1)->get();
        $roles = Role::all();
        $is_allow = Auth::user()->is_allow_full;

        if ($is_allow == 1) {
            $branches = Branch::where('franchises_id', Auth::user()->franchises_id)->get();
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->where('franchises_id', Auth::user()->franchises_id)->get();
        }
        $province = Province::get();
        $co_province = Province::get();
        $franchises = Franchises::get();

        $staff_code = sprintf('%.04d', getStaffCode());
        JavaScript::put([
            'branches' => $branches,
            'province' => $province,
            'co_province' => $co_province,
        ]);

        return theme_view('user::user.create', compact('staff_code', 'province', 'co_province', 'branches', 'franchises', 'custom_fields', 'roles'));
    }

    public function get_branchs($franchises_id)
    {
        $data = Branch::where('franchises_id', $franchises_id)->get();

        return $data;
    }

    public function get_district($id)
    {
        $district = District::where('province_code', $id)->get();

        return $district;
    }

    public function get_commune($id)
    {
        $commune = Commune::where('district_code', $id)->get();

        return $commune;
    }

    public function get_village($id)
    {
        $Villages = Villages::where('commune_code', $id)->get();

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
    public function store(Request $request)
    {

        $franch = Branch::where('id', $request->branch_id)->first();
        $request->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            // 'id_code'       => ['required'],
            'percentage' => ['nullable', 'numeric'],
            'staff_code' => ['required', 'unique:users,staff_code'],
            'gender' => ['required'],
            'phone' => ['nullable', 'numeric'],
            'branch_id' => ['required'],
            'roles.*' => ['required'],
            // 'date'          => ['required'],
            // 'email'      => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            // 'photo'      => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
            // 'province_id'   => ['required'],
            // 'district_id'   => ['required'],
            // 'commune_id'    => ['required'],
            // 'village_id'    => ['required'],

        ]);
        if ($request->email != '') {
            $credentials = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'staff_code' => $request->staff_code,
                'gender' => $request->gender,
                'percentage' => $request->percentage,
                'phone' => $request->phone,
                'email' => $request->phone.'@gmail.com',
                // 'notes'                 => $request->notes,
                'address' => $request->address,
                'branch_id' => $request->branch_id,
                'auto_num' => getAutoUser(),
                // 'id_code'               => $request->id_code,
                // 'dob'                   => $request->date,
                // 'bank_name'             => $request->bank_name,
                // 'bank_acc_number'       => $request->bank_acc_number,
                // 'bank_acc_name'         => $request->bank_acc_name,
                // 'province_id'           => $request->province_id,
                // 'district_id'           => $request->district_id,
                // 'commune_id'            => $request->commune_id,
                // 'village_id'            => $request->village_id,
                // 'photo'                 => $request->photo,
                // 'franchises_id'         => $franch->franchises_id,
                'password' => Hash::make($request->password),
                'email_verified_at' => date('Y-m-d H:i:s'),
            ];
        } else {
            $credentials = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'staff_code' => $request->staff_code,
                'gender' => $request->gender,
                'percentage' => $request->percentage,
                'phone' => $request->phone,
                'email' => $request->first_name.$request->last_name.'@gmail.com',
                'notes' => $request->notes,
                'address' => $request->address,
                'franchises_id' => $request->franchises_id,
                'created_by_id' => auth::user()->id,
                'branch_id' => $request->branch_id,
                'auto_num' => getAutoUser(),
                // 'id_code'            => $request->id_code,
                'dob' => $request->date,
                // 'bank_name'          => $request->bank_name,
                // 'bank_acc_number'    => $request->bank_acc_number,
                // 'bank_acc_name'      => $request->bank_acc_name,
                'province_id' => $request->province_id,
                'district_id' => $request->district_id,
                'commune_id' => $request->commune_id,
                'village_id' => $request->village_id,
                'franchises_id' => $franch->franchises_id,
                'password' => Hash::make($request->password),
                'email_verified_at' => date('Y-m-d H:i:s'),
            ];
        }

        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->store('public/uploads');
            $credentials['photo'] = basename($file_name);
        }
        if ($request->is_allow_full == 'on') {
            $credentials['is_allow_full'] = 0;
        } else {
            $credentials['is_allow_full'] = 0;
        }

        $user = User::create($credentials);

        // $role = Role::find($request->roles);

        // dd($role);
        // attach client role
        // $user->syncRoles($request->roles);

        // $user->assignRole($role->name);

        // $roles = $request->roles;
        // foreach ($roles as $roleId) {
        //     $role = Role::find($roleId);

        //     if ($role) {
        //         $user->assignRole($role->name);
        //     }
        // }
        
        $roleNames = Role::whereIn('id', $request->roles)->pluck('name');
        $user->syncRoles($roleNames);

        custom_fields_save_form('add_user', $request, $user->id);
        activity()->on($user)
            ->withProperties(['id' => $user->id])
            ->log('Create User');
        // if client, add client to database
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('setting/user');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
   
    public function show($id)
    {
        $user = User::find($id);
        $custom_fields = CustomField::where('category', 'add_user')->where('active', 1)->get();

        return theme_view('user::user.show', compact('user', 'custom_fields'));
    }

    public function postbackdate($id, $sid)
    {

        $user = User::find($id);
        $user->allow_backdate = $sid;
        $user->save();
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('user');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $user = User::find($id);

        $roles = Role::all();
        $selected_roles = $user->roles->map(function ($item) {
            return $item->id;
        })->toArray();
        $is_allow = Auth::user()->is_allow_full;
        if ($is_allow == 1) {
            $branches = Branch::where('franchises_id', Auth::user()->franchises_id)->get();
        } else {
            $branches = Branch::where('id', Auth::user()->branch_id)->where('franchises_id', Auth::user()->franchises_id)->get();
        }
        $custom_fields = CustomField::where('category', 'add_user')->where('active', 1)->get();

        return theme_view('user::user.edit', compact('branches', 'user', 'selected_roles', 'custom_fields', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {

        $user = User::find($id);
        $request->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'staff_code' => ['required', 'unique:users,staff_code,'.$user->id],
            'gender' => ['required'],
            'phone' => ['nullable', 'numeric'],
            // 'roles.*' => ['required'],
            'roles' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['confirmed'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        ]);
        $credentials = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'staff_code' => $request->staff_code,
            'gender' => $request->gender,
            'percentage' => $request->percentage,
            'phone' => $request->phone,
            'email' => $request->email,
            'notes' => $request->notes,
            'branch_id' => $request->branch_id,
            'address' => $request->address,
        ];
        if (! empty($request->password)) {
            $credentials['password'] = Hash::make($request->password);
        }
        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->store('public/uploads');
            if ($user->photo) {
                Storage::delete('public/uploads/'.$user->photo);
            }
            $credentials['photo'] = basename($file_name);
        }
        if ($request->is_allow_full == 'on') {
            $credentials['is_allow_full'] = 1;
        } else {
            $credentials['is_allow_full'] = 0;
        }
        $role = Role::whereIn('id', $request->roles)->first();
        $user->update($credentials);
        // sync roles, $request->roles is expected to be an array of role IDs or names
        $user->syncRoles($role->name);

        custom_fields_save_form('add_user', $request, $user->id);
        activity()->on($user)
            ->withProperties(['id' => $user->id])
            ->log('Update User');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('setting/user');
    }

    public function edit_profile()
    {

        $user = Auth::user();

        return theme_view('user::user.edit_profile', compact('user'));
    }

    public function profile()
    {

        $user = Auth::user();

        return theme_view('user::user.profile.account', compact('user'));
    }

    public function update_profile(Request $request)
    {
        if (App::environment('demo')) {
            return redirect()->back()->with('error', 'Action not allowed in demo.');
        }
        $user = Auth::user();
        $request->validate([
            'email' => 'required|unique:users,email,'.$user->id,
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required',
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        ]);
        $credentials = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'gender' => $request->gender,

        ];
        if ($request->hasFile('photo')) {
            // Validate that the file is an image and has a maximum size (for example, 2MB)
            $request->validate([
                'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            // Get the file from the request
            $file = $request->file('photo');
            
            // Generate a unique name for the file to avoid overwriting files with the same name
            $file_name = time() . '.' . $file->getClientOriginalExtension();

            // Store the file in the public/uploads directory directly
            $file->move(public_path('uploads'), $file_name);

            // If the user already has a photo, delete the old one
            if ($user->photo) {
                $old_file_path = public_path('uploads/'.$user->photo);
                
                // Check if the file exists before trying to delete it
                if (file_exists($old_file_path)) {
                    unlink($old_file_path); // Delete the old photo
                }
            }

            // Update the credentials array with the new photo name
            $credentials['photo'] = $file_name;
        }

        // Update the user information (including the photo)
        $user->update($credentials);

        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function change_password()
    {
        $user = Auth::user();

        return theme_view('user::user.profile.change_password', compact('user'));
    }

    public function update_password(Request $request)
    {
        if (App::environment('demo')) {
            return redirect()->back()->with('error', 'Action not allowed in demo.');
        }
        $user = Auth::user();
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed',
        ]);
        if (! Hash::check($request->password, $user->password)) {
            \flash(trans_choice('core::general.Invalid Password', 1))->error()->important();

            return redirect()->back();
        }
        $credentials = [
            'password' => Hash::make($request->password),
        ];
        $user->update($credentials);
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function note()
    {
        $user = Auth::user();

        return theme_view('user::user.profile.note', compact('user'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $user = User::find($id);
        $userCheck = User::find($id);
        if ($user->id == Auth::id()) {
            \flash(trans_choice('core::general.You cannot delete your account', 1))->error()->important();

            return redirect()->back();
        }
        if ($userCheck->status == 'inactive') {
            $user->status = 'active';
            $user->save();
        } else {
            $user->status = 'inactive';
            $user->save();
        }
        $user->save();
        activity()->on($user)
            ->withProperties(['id' => $user->id])
            ->log('Delete User');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect('setting/user');
    }

    public function notification()
    {
        $user = Auth::user();
        $data = $user->notifications()->paginate(20);

        return theme_view('user::user.profile.notification', compact('user', 'data'));
    }

    public function show_notification($id)
    {
        $user = Auth::user();
        $notification = Auth::user()->notifications()->where('id', $id)->first();
        $notification->update(['read_at' => now()]);

        return theme_view('user::user.profile.show_notification', compact('notification', 'user'));
    }

    public function mark_all_notifications_as_read()
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function mark_notification_as_read($id)
    {
        DB::table('notifications')->where('id', $id)->update(['read_at' => now()]);
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function destroy_notification($id)
    {
        DB::table('notifications')->where('id', $id)->delete();
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect('user/profile/notification');
    }

    public function activity_log()
    {
        $user = Auth::user();
        $data = Activity::where('causer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return theme_view('user::user.profile.activity_log', compact('user', 'data'));
    }

    public function get_activity_logs(Request $request)
    {
        $query = Activity::where('causer_id', Auth::id());

        return DataTables::of($query)->editColumn('action', function ($data) {
            $action = '';
            $action .= '<a href="'.url('user/profile/activity_log/'.$data->id.'/show').'" class=""><i class="fa fa-eye"></i></a>';

            return $action;
        })->editColumn('created_at', function ($data) {
            return $data->created_at->format('Y-m-d H:i:s');

        })->editColumn('id', function ($data) {
            return '<a href="'.url('user/profile/activity_log/'.$data->id.'/show').'">'.$data->id.'</a>';

        })->rawColumns(['id', 'action', 'user'])->make(true);
    }

    public function show_activity_log($id)
    {
        $user = Auth::user();
        $activity_log = Activity::find($id);

        return theme_view('user::user.profile.show_activity_log', compact('activity_log', 'user'));
    }

    public function api()
    {
        $user = Auth::user();
        $tokens = $user->tokens()->paginate(20);

        return theme_view('user::user.profile.api', compact('tokens', 'user'));
    }

    public function store_personal_access_token(Request $request)
    {

        $token = Auth::user()->createToken($request->name ?: 'Personal Access Token');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function update_personal_access_token(Request $request)
    {

        $token = Auth::user()->tokens()->where('id', $request->personal_token_id)->update(['name' => $request->name]);
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function destroy_personal_access_token($id)
    {
        Auth::user()->tokens()->where('id', $id)->delete();
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function store_oauth_client(Request $request)
    {

        $personal_client = new ClientRepository;
        $personal_client->createPersonalAccessClient(Auth::id(), $request->name, $request->redirect);

        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function update_oauth_client(Request $request)
    {
        Auth::user()->clients()->where('id', $request->oauth_client_id)->update(['name' => $request->name, 'redirect' => $request->redirect]);
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function destroy_oauth_client($id)
    {
        Auth::user()->clients()->where('id', $id)->delete();
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function two_factor()
    {
        $user = Auth::user();
        $google2fa = app('pragmarx.google2fa');
        if (empty(Auth::user()->google2fa_secret)) {
            $secret = $google2fa->generateSecretKey();
            $user->google2fa_secret = $secret;
            $user->save();
        } else {
            $secret = Auth::user()->google2fa_secret;
        }
        $qr_image = $google2fa->getQRCodeInline(
            Setting::where('setting_key', 'core.company_name')->first()->setting_value,
            $user->email,
            $secret
        );

        return theme_view('user::user.profile.two_factor', compact('user', 'qr_image', 'secret'));
    }

    public function two_factor_enable(Request $request)
    {
        if (App::environment('demo')) {
            return redirect()->back()->with('error', 'Action not allowed in demo.');
        }
        $google2fa = app('pragmarx.google2fa');
        $secret = $request->google_app_code;
        $valid = $google2fa->verifyKey(Auth::user()->google2fa_secret, $secret);
        if ($valid) {
            Auth::user()->enable_google2fa = 1;
            Auth::user()->save();
            \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

            return redirect()->back();
        } else {
            \flash(trans_choice('user::general.Invalid OTP', 1))->error()->important();

            return redirect()->back();
        }

    }

    public function two_factor_disable(Request $request)
    {
        if (App::environment('demo')) {
            return redirect()->back()->with('error', 'Action not allowed in demo.');
        }
        if (! (Hash::check($request->password, Auth::user()->password))) {
            \flash(trans_choice('user::general.Invalid Password', 1))->error()->important();

            return redirect()->back();
        }
        Auth::user()->enable_google2fa = 0;
        Auth::user()->save();
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    // ========================== <<<< print >>>> ==========================

    public function print($id)
    {
        $contract = DB::table('users as us')
            ->join('branches as b', 'b.id', '=', 'us.branch_id')
            ->leftjoin('villages as v', 'v.village_id', '=', 'us.village_id')
            ->leftjoin('communes as c', 'c.commune_id', '=', 'us.commune_id')
            ->leftjoin('districts as d', 'd.district_id', '=', 'us.district_id')
            ->leftjoin('provinces as pr', 'pr.province_id', '=', 'us.province_id')
            ->where('us.id', $id)
            ->select(
                DB::raw('concat(us.first_name," ", us.last_name) as employee_name'), 'us.gender', 'us.dob', 'us.staff_code as id_card',
                'us.created_at as contract_start_date',
                'b.name_kh as branch', 'v.name_kh as villages_name',
                'c.name_kh as communes_name', 'd.name_kh as district_name', 'pr.name_kh as provinces_name')
            ->first();

        return theme_view('user::user.print-contract', compact('contract'));
    }

    // 02 print lastday
    public function printlastday($id)
    {

        $contract = DB::table('users as us')
            ->join('branches as b', 'b.id', '=', 'us.branch_id')
            ->leftjoin('villages as v', 'v.village_id', '=', 'us.village_id')
            ->leftjoin('communes as c', 'c.commune_id', '=', 'us.commune_id')
            ->leftjoin('districts as d', 'd.district_id', '=', 'us.district_id')
            ->leftjoin('provinces as pr', 'pr.province_id', '=', 'us.province_id')
            ->where('us.id', $id)
            ->select(
                DB::raw('concat(us.first_name," ", us.last_name) as employee_name'), 'us.gender', 'us.dob', 'us.staff_code as staff_id',
                'us.created_at as contract_start_date',
                'b.name_kh as branch', 'v.name_kh as villages_name',
                'c.name_kh as communes_name', 'd.name_kh as district_name', 'pr.name_kh as provinces_name')
            ->first();

        return theme_view('user::user.print_last_day', compact('contract'));
    }

    // 03 print provision
    public function printprovision($id)
    {
        $contract = DB::table('users as us')
            ->join('branches as b', 'b.id', '=', 'us.branch_id')
            ->leftjoin('villages as v', 'v.village_id', '=', 'us.village_id')
            ->leftjoin('communes as c', 'c.commune_id', '=', 'us.commune_id')
            ->leftjoin('districts as d', 'd.district_id', '=', 'us.district_id')
            ->leftjoin('provinces as pr', 'pr.province_id', '=', 'us.province_id')
            ->where('us.id', $id)
            ->select(
                DB::raw('concat(us.first_name," ", us.last_name) as employee_name'), 'us.gender', 'us.dob', 'us.staff_code as staff_id',
                'us.created_at as contract_start_date',
                'b.name_kh as branch', 'v.name_kh as villages_name',
                'c.name_kh as communes_name', 'd.name_kh as district_name', 'pr.name_kh as provinces_name')
            ->first();

        return theme_view('user::user.print_provision', compact('contract'));
    }

    // 04 print leave
    public function printleave($id)
    {
        $contract = DB::table('users as us')
            ->join('branches as b', 'b.id', '=', 'us.branch_id')
            ->leftjoin('villages as v', 'v.village_id', '=', 'us.village_id')
            ->leftjoin('communes as c', 'c.commune_id', '=', 'us.commune_id')
            ->leftjoin('districts as d', 'd.district_id', '=', 'us.district_id')
            ->leftjoin('provinces as pr', 'pr.province_id', '=', 'us.province_id')
            ->where('us.id', $id)
            ->select(
                DB::raw('concat(us.first_name," ", us.last_name) as employee_name'), 'us.gender', 'us.dob', 'us.staff_code as staff_id',
                'us.created_at as contract_start_date',
                'b.name_kh as branch', 'v.name_kh as villages_name',
                'c.name_kh as communes_name', 'd.name_kh as district_name', 'pr.name_kh as provinces_name')
            ->first();

        return theme_view('user::user.print_leave', compact('contract'));
    }

    // 05 print resignation
    public function printresignation($id)
    {
        $contract = DB::table('users as us')
            ->join('branches as b', 'b.id', '=', 'us.branch_id')
            ->leftjoin('villages as v', 'v.village_id', '=', 'us.village_id')
            ->leftjoin('communes as c', 'c.commune_id', '=', 'us.commune_id')
            ->leftjoin('districts as d', 'd.district_id', '=', 'us.district_id')
            ->leftjoin('provinces as pr', 'pr.province_id', '=', 'us.province_id')
            ->where('us.id', $id)
            ->select(
                DB::raw('concat(us.first_name," ", us.last_name) as employee_name'), 'us.gender', 'us.dob', 'us.staff_code as staff_id',
                'us.created_at as contract_start_date',
                'b.name_kh as branch', 'v.name_kh as villages_name',
                'c.name_kh as communes_name', 'd.name_kh as district_name', 'pr.name_kh as provinces_name')
            ->first();

        return theme_view('user::user.print_resignation', compact('contract'));
    }

    // 06 print motorcycle
    public function printmotorcycle($id)
    {
        $contract = DB::table('users as us')
            ->join('branches as b', 'b.id', '=', 'us.branch_id')
            ->leftjoin('villages as v', 'v.village_id', '=', 'us.village_id')
            ->leftjoin('communes as c', 'c.commune_id', '=', 'us.commune_id')
            ->leftjoin('districts as d', 'd.district_id', '=', 'us.district_id')
            ->leftjoin('provinces as pr', 'pr.province_id', '=', 'us.province_id')
            ->where('us.id', $id)
            ->select(
                DB::raw('concat(us.first_name," ", us.last_name) as employee_name'), 'us.gender', 'us.dob', 'us.staff_code as staff_id',
                'us.created_at as contract_start_date',
                'b.name_kh as branch', 'v.name_kh as villages_name',
                'c.name_kh as communes_name', 'd.name_kh as district_name', 'pr.name_kh as provinces_name')
            ->first();

        return theme_view('user::user.print_motorcycle', compact('contract'));
    }

    // 07 print appointment
    public function printappointment($id)
    {

        $contract = DB::table('users as us')
            ->join('branches as b', 'b.id', '=', 'us.branch_id')
            ->leftjoin('villages as v', 'v.village_id', '=', 'us.village_id')
            ->leftjoin('communes as c', 'c.commune_id', '=', 'us.commune_id')
            ->leftjoin('districts as d', 'd.district_id', '=', 'us.district_id')
            ->leftjoin('provinces as pr', 'pr.province_id', '=', 'us.province_id')
            ->where('us.id', $id)
            ->select(
                DB::raw('concat(us.first_name," ", us.last_name) as employee_name'), 'us.gender', 'us.dob', 'us.staff_code as staff_id',
                'us.created_at as contract_start_date',
                'b.name_kh as branch', 'v.name_kh as villages_name',
                'c.name_kh as communes_name', 'd.name_kh as district_name', 'pr.name_kh as provinces_name')
            ->first();

        return theme_view('user::user.print_appointment', compact('contract'));
    }

    // 08 print credit officer
    public function printcreditofficer(Request $request)
    {
        return theme_view('user::user.print_credit_officer');
    }

    // 09 print servejob
    public function printservejob(Request $request)
    {
        return theme_view('user::user.print_servejob');
    }

    // 10 print warranty letter
    public function printwarrantyletter($id)
    {
        $contract = DB::table('users as us')
            ->join('branches as b', 'b.id', '=', 'us.branch_id')
            ->leftjoin('villages as v', 'v.village_id', '=', 'us.village_id')
            ->leftjoin('communes as c', 'c.commune_id', '=', 'us.commune_id')
            ->leftjoin('districts as d', 'd.district_id', '=', 'us.district_id')
            ->leftjoin('provinces as pr', 'pr.province_id', '=', 'us.province_id')
            ->where('us.id', $id)
            ->select(
                DB::raw('concat(us.first_name," ", us.last_name) as employee_name'), 'us.gender', 'us.dob', 'us.staff_code as staff_id',
                'us.created_at as contract_start_date',
                'b.name_kh as branch', 'v.name_kh as villages_name',
                'c.name_kh as communes_name', 'd.name_kh as district_name', 'pr.name_kh as provinces_name')
            ->get();

        return theme_view('user::user.print_warranty_letter', compact('contract'));
    }

    public function exportusers_excel(request $request)
    {
        // dd($request);

        $data = DB::select("
        SELECT 
        u.*,
        CONCAT(u.`first_name`,'',u.`last_name`) AS username,
        b.`name_kh` as branch
        FROM users u
        INNER JOIN `branches` b ON b.`id` = u.`branch_id`
        LEFT JOIN `roles` r ON r.`id` = u.`role_id`");
        $view = theme_view('user::user.users_excel', compact('data'));

        return Excel::download(new LoanExport($view), 'List of collateral -'.Carbon::now().'.xlsx');
    }
}
