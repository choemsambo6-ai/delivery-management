<?php

namespace Modules\Client\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use JavaScript;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\Client;
use Modules\Client\Entities\ClientCollateral;
use Modules\Client\Entities\ClientIdentificationType;
use Modules\Client\Entities\ClientRelationship;
use Modules\Client\Entities\ClientType;
use Modules\Client\Entities\ClientUser;
use Modules\Client\Entities\Commune;
use Modules\Client\Entities\District;
use Modules\Client\Entities\Profession;
use Modules\Client\Entities\Province;
use Modules\Client\Entities\Title;
use Modules\Client\Entities\Villages;
use Modules\Core\Entities\Country;
use Modules\CustomField\Entities\CustomField;
use Modules\Loan\Entities\LoanGuarantor;
use Modules\Loan\Exports\LoanExport;
use Modules\User\Entities\User;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:client.clients.index'])->only(['index', 'show', 'get_clients']);
        $this->middleware(['permission:client.clients.create'])->only(['create', 'store', 'get_district']);
        $this->middleware(['permission:client.clients.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:client.clients.destroy'])->only(['destroy']);
        $this->middleware(['permission:client.clients.user.create'])->only(['store_user', 'create_user']);
        $this->middleware(['permission:client.clients.user.destroy'])->only(['destroy_user']);
        $this->middleware(['permission:client.clients.activate'])->only(['change_status']);
    }

    /**
     * Export
     */
    public function export(request $request)
    {

        $data = DB::table('client_list_view')->selectRaw('
        `branch_code`,
        `branch_id`,
        `branch_name`,
      
        `CoId`,
        `CoName`,
        `id_Client`,
       `Client_Name`,
        `Latam`,
        `NickName`,
        `Gender`,
        `Profession`,
        `MaritalStatus`,
        `client_identification_type`,
        `IDTypeNumber`,
        `DateofBirth`,
        `Mobile`,
        `LocationCode`,
        `Village`,
        `Commune`,
        `District`,
        `Province`,       
         `reference`
        ')->where('branch_id', Auth::user()->branch_id)->get();
        $view = theme_view('client::client.client_excel', compact('data'));

        return Excel::download(new LoanExport($view), 'Client detail -'.Carbon::now().'.xlsx');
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
        $status = $request->status;
        $loan_officer_id = $request->loan_officer_id;
        if (! empty($request->branch_id)) {
            $branch_id = $request->branch_id;
        } else {
            $branch_id = auth::user()->branch_id;
        }
       
        $query = Client::Join('branches', 'branches.id', 'clients.branch_id')
            ->leftJoin('users', 'users.id', 'clients.loan_officer_id')
        
            ->where('clients.branch_id', $branch_id)
            ->where('clients.flag', 1);
        if (! empty($loan_officer_id)) {
            $query->where('loans.branch_id', $loan_officer_id);
        }
        if (! empty($branch_id)) {
            $query->where('clients.branch_id', $branch_id);
        }
        if (! empty($status)) {
            $query->where('clients.status', $status);
        }
        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('clients.first_name', 'like', "%$search%")
                    ->orWhere('clients.last_name', 'like', "%$search%")
                    ->orWhere('clients.account_number', 'like', "%$search%")
                    ->orWhere('clients.mobile', 'like', "%$search%")
                    ->orWhere('clients.external_id', 'like', "%$search%")
                    ->orWhere('clients.id', 'like', "%$search")
                    ->orWhere('clients.email', 'like', "%$search%");
            });
        }
        $query->selectRaw("branches.name branch,
                clients.address,
                clients.auto_num,clients.gis_code,clients.photo,clients.facebook,clients.service_fee,clients.client_code,concat(users.first_name,' ',users.last_name) staff,clients.id,clients.loan_officer_id,clients.first_name,clients.last_name,clients.gender,clients.mobile,clients.email,clients.external_id,clients.status")
            ->orderBy('clients.auto_num', 'ASC');
        $data = $query->paginate($perPage)->appends($request->input());

        return theme_view('client::client.index', compact('data'));
    }

    public function get_clients(Request $request)
    {

        $status = $request->status;
        $query = DB::table('clients')
            ->leftJoin('branches', 'branches.id', 'clients.branch_id')
            ->leftJoin('users', 'users.id', 'clients.loan_officer_id')
            ->selectRaw("branches.name branch,concat(users.first_name,' ',users.last_name) staff,clients.id,clients.loan_officer_id,concat(clients.first_name,' ',clients.last_name) name,clients.gender,clients.mobile,clients.email,clients.external_id,clients.status")
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            });

        return DataTables::of($query)->editColumn('staff', function ($data) {
            return $data->staff;
        })->editColumn('action', function ($data) {
            $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
            $action .= '<li><a href="'.url('client/'.$data->id.'/show').'" class="">'.trans_choice('user::general.detail', 2).'</a></li>';
            if (Auth::user()->can('client.clients.edit')) {
                $action .= '<li><a href="'.url('client/'.$data->id.'/edit').'" class="">'.trans_choice('user::general.edit', 2).'</a></li>';
            }
            if (Auth::user()->can('client.clients.destroy')) {
                $action .= '<li><a href="'.url('client/'.$data->id.'/destroy').'" class="confirm">'.trans_choice('user::general.delete', 2).'</a></li>';
            }
            $action .= '</ul></li></div>';

            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="'.url('client/'.$data->id.'/show').'">'.$data->id.'</a>';
        })->editColumn('name', function ($data) {
            return '<a href="'.url('client/'.$data->id.'/show').'">'.$data->name.'</a>';
        })->editColumn('gender', function ($data) {
            if ($data->gender == 'male') {
                return trans_choice('core::general.male', 1);
            }
            if ($data->gender == 'female') {
                return trans_choice('core::general.female', 1);
            }
            if ($data->gender == 'other') {
                return trans_choice('core::general.other', 1);
            }
            if ($data->gender == 'unspecified') {
                return trans_choice('core::general.unspecified', 1);
            }
        })->editColumn('status', function ($data) {
            if ($data->status == 'pending') {
                return trans_choice('core::general.pending', 1);
            }
            if ($data->status == 'active') {
                return trans_choice('core::general.active', 1);
            }
            if ($data->status == 'inactive') {
                return trans_choice('core::general.inactive', 1);
            }
            if ($data->gender == 'deceased') {
                return trans_choice('client::general.deceased', 1);
            }
            if ($data->gender == 'unspecified') {
                return trans_choice('core::general.unspecified', 1);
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
        // $titles = Title::all();
        // $professions = Profession::all();
        // $client_types = ClientType::all();
        // $client_identification_types = ClientIdentificationType::all();
        // $client_relationships = ClientRelationship::all();
        // $users = User::where('branch_id', Auth::user()->branch_id)->get();
        // $branches = Branch::where('id', Auth::user()->branch_id)->get();
        // $countries = Country::all();
        // $custom_fields = CustomField::where('category', 'add_client')->where('active', 1)->get();
        // $province = Province::get();
        // $co_province = Province::get();

    
        $titles = [];
        $professions =  [];
        $client_types =  [];
        $client_identification_types =  [];
        $client_relationships =  [];
        $users =  [];
        $branches =  [];
        $countries =  [];
        $custom_fields =  [];
        $province =  [];
        $co_province =  [];

            JavaScript::put([
            'province' => $province,
            'co_province' => $co_province,
        ]);

        return theme_view('client::client.create', compact('titles', 'professions', 'client_relationships', 'client_identification_types', 'client_types', 'users', 'branches', 'countries', 'custom_fields', 'province', 'co_province'));
        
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

        $client = client::where('external_id', $request->external_id)->where('mobile', $request->mobile)->count();

        if ($client > 0) {
            $request->validate([
                'external_id' => [
                    'required',
                    Rule::unique('clients')->where(function ($query) use ($request) {
                        return $query->where('external_id', $request->external_id)
                            ->where('mobile', $request->mobile);
                    }),
                ],
                'mobile' => [
                    'required',
                    Rule::unique('clients')->where(function ($query) use ($request) {
                        return $query->where('mobile', $request->mobile)
                            ->where('mobile', $request->mobile);
                    }),
                ],
            ]);
        }
        $request->validate([
            'first_name' => ['required'],
            // 'gender' => ['required'],
            // 'village_id' => ['required'],
            // 'province_id' => ['required'],
            // 'district_id' => ['required'],
            // 'commune_id' => ['required'],
            // 'branch_id' => ['required'],

        ]);

        $request->validate([
            'khqr' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
            'usdqr' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        ]);

        $client = new Client;
        $client->first_name = $request->first_name;
        $client->last_name = '';

        $client->telegram = $request->telegram;

        $client->service_fee = $request->service_fee;
        $client->client_exchange = $request->client_exchange;
        $client->created_by_id = Auth::id();
        $client->auto_num = get_client_num(Auth::user()->branch_id);
        $client->client_code = sprintf("%'.06d", get_client_num(Auth::user()->branch_id));
        $client->gender = 1;

        // $client->loan_officer_id        = $request->loan_officer_id;
        // $client->title_id               = $request->title_id;
        $client->branch_id = Auth::user()->branch_id;
        $client->client_type_id = $request->client_type_id;
        // $client->profession_id          = $request->profession_id;
        $client->province_id = $request->province_id;
        $client->district_id = $request->district_id;
        $client->commune_id = $request->commune_id;
        $client->village_id = $request->village_id;
        $client->mobile = $request->mobile;
        $client->notes = $request->notes;
        $client->address = $request->address;
        $client->name_eng = $request->name_eng ?? $request->first_name;
        $client->client_identification_type_id = $request->client_identification_type_id;
        $client->link_qrcode_khr = $request->link_qrcode_khr;
        $client->link_qrcode_usd = $request->link_qrcode_usd;
        $client->created_date = date('Y-m-d');

        if ($request->hasFile('khqr')) {
            $khqrFile = $request->file('khqr')->storeAs('public/uploads/clients');
            $client->khqr = basename($khqrFile);
        }

        if ($request->hasFile('usdqr')) {
            $usdqrFile = $request->file('usdqr')->storeAs('public/uploads/clients');
            $client->usdqr = basename($usdqrFile); // Save into `enqr` column
        }

        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->storeAs('public/uploads/clients');
            // check if we had a file before
            if ($client->photo) {
                Storage::delete('public/uploads/clients/'.$client->photo);
            }
            $client->photo = basename($file_name);
        } else {
            $client->photo = 'no_img.png';
        }

        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->storeAs('public/uploads/clients');
            $client->photo = basename($file_name);
        }

        $client->save();

        custom_fields_save_form('add_client', $request, $client->id);
        activity()->on($client)
            ->withProperties(['id' => $client->id])
            ->log('Create Client');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('client');
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show(Request $request, $id)
    {
        $start_date = $request->input('start_date');  // e.g. '2025-07-01'
        $end_date = $request->input('end_date');      // e.g. '2025-08-04'

        $start_date = $start_date ?: date('Y-m-d');
        $end_date = $end_date ?: date('Y-m-d');
        $client = Client::with('loan_officer')->with('collateral.collateral_type')->where('id', $id)->first();
        $client_collateral = ClientCollateral::where('client_id', $id)->get();
        $client_gurantor = LoanGuarantor::with('client_relationship')->where('borrower_id', $id)->get();
        $custom_fields = CustomField::where('category', 'add_client')->where('active', 1)->get();
        $users = User::where('client_id', $id)->get();
        // $dataPayment = DB::table('payment_details')->where('client_id', $id)->orderBy('id', 'desc')->get();
        $dataPayment = Client::select(
            DB::raw("CONCAT(clients.auto_num,'-',clients.first_name,' ',clients.last_name) as names"),
            'clients.id',
            'clients.mobile',
            'clients.telegram',
            'clients.link_qrcode_khr',
            'clients.link_qrcode_usd',
            DB::raw("(SELECT MAX(d.submitted_on_date) 
                    FROM delivery d 
                    WHERE d.client_id = clients.id 
                    AND d.status NOT IN ('inactive','Deleted','CloseReturn')
                    ) as submitted_on_date")
        )
            ->where('clients.status', 'active')
        // ✅ IMPORTANT: filter client must have valid delivery
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('delivery as d')
                    ->whereColumn('d.client_id', 'clients.id')
                    ->whereNotIn('d.status', ['inactive', 'Deleted', 'CloseReturn']);
            })
            ->when($id, function ($query) use ($id) {
                $query->where('clients.id', $id);
            })
            ->where('clients.branch_id', Auth::user()->branch_id)
            ->orderBy('clients.id', 'desc')
            ->get();

        return theme_view('client::client.show', compact('users', 'end_date', 'dataPayment', 'start_date', 'client', 'custom_fields', 'client_collateral', 'client_gurantor'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    // public function edit($id)
    // {
    //     $client = Client::find($id);
    //     $titles = Title::all();
    //     $professions = Profession::all();
    //     $client_types = ClientType::all();
    //     $users = User::
    //     where('branch_id',Auth::user()->branch_id)
    //     ->get();
    //     $branches = Branch::get();
    //     $countries = Country::all();
    //     $custom_fields = CustomField::where('category', 'add_client')->where('active', 1)->get();
    //     $province = Province::get();
    //     $district = District::where('province_code',$client->province_id)->get();
    //     $commune = Commune::where('district_code',$client->district_id)->get();
    //     $village = Villages::where('commune_code',$client->commune_id)->get();
    //     $client_identification_types = ClientIdentificationType::all();
    //     JavaScript::put([
    //         'province' => $province,
    //         'district' => $district,
    //         'commune'  => $commune,
    //         'village' => $village,
    //     ]);
    //     return theme_view('client::client.edit', compact('district','commune','client_identification_types','village','province','client', 'titles', 'professions', 'client_types', 'users', 'branches', 'countries', 'custom_fields'));
    // }

    public function edit($id)
    {
        $client = Client::find($id);
        $client = Client::findOrFail($id);
        $titles = Title::all();
        $professions = Profession::all();
        $client_types = ClientType::all();
        $users = User::where('branch_id', Auth::user()->branch_id)->get();
        $branches = Branch::where('id', Auth::user()->branch_id)->get();
        $countries = Country::all();
        $custom_fields = CustomField::where('category', 'add_client')->where('active', 1)->get();
        $province = Province::get();
        $district = District::where('province_code', $client->province_id)->get();
        $commune = Commune::where('district_code', $client->district_id)->get();
        $village = Villages::where('commune_code', $client->commune_id)->get();
        $client_identification_types = ClientIdentificationType::all();
        JavaScript::put([
            'province' => $province,
            'district' => $district,
            'commune' => $commune,
            'village' => $village,
        ]);

        return theme_view('client::client.edit', compact('district', 'commune', 'client_identification_types', 'village', 'province', 'client', 'titles', 'professions', 'client_types', 'users', 'branches', 'countries', 'custom_fields'));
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

            'service_fee' => ['nullable', 'string'],
            'telegram' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            // 'bank' => ['nullable', 'string'],
            // 'bank_name' => ['nullable', 'string'],
            // 'bank_number' => ['nullable', 'string'],
            // 'khqr' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
            // 'usdqr' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        ]);
        $client = Client::find($id);
        $client->first_name = $request->first_name;
        $client->last_name = '';
        $client->gis_code = $request->gis_code;
        $client->facebook = $request->facebook;
        $client->external_id = $request->external_id;
        $client->gender = $request->gender;
        $client->branch_id = $request->branch_id;
        $client->country_id = $request->country_id;
        $client->loan_officer_id = $request->loan_officer_id;
        $client->title_id = $request->title_id;
        $client->client_type_id = $request->client_type_id;
        $client->profession_id = $request->profession_id;
        $client->mobile = $request->mobile;
        $client->notes = $request->notes;
        $client->email = $request->email;

        $client->name_eng = '';
        $client->middle_name = $request->middle_name;
        $client->member = $request->member;
        $client->monthly_income = $request->monthly_income;
        $client->duration = $request->duration;
        $client->client_identification_type_id = $request->client_identification_type_id;

        $client->province_id = $request->province_id;
        $client->district_id = $request->district_id;
        $client->commune_id = $request->commune_id;
        $client->village_id = $request->village_id;
        $client->service_fee = $request->service_fee;
        $client->client_exchange = $request->client_exchange;
        $client->link_qrcode_khr = $request->link_qrcode_khr;
        $client->link_qrcode_usd = $request->link_qrcode_usd;
        $client->telegram = $request->telegram;
        $client->notes = $request->notes;
        $client->bank = $request->bank;
        $client->bank_name = $request->bank_name;
        $client->bank_number = $request->bank_number;

        // $client->khqr = $request->khqr;  // For KHR
        // $client->usdqr = $request->usdqr; // For USD

        $client->address = $request->address;
        $client->marital_status = $request->marital_status;
        $request->dob ? $client->dob = $request->dob : '';

        if ($request->hasFile('khqr')) {
            if ($client->khqr && $client->khqr !== 'no_img.png') {
                Storage::delete('public/uploads/clients/'.$client->khqr);
            }
            $fileName = $request->file('khqr')->store('public/uploads/clients');
            $client->khqr = basename($fileName);
        }

        if ($request->hasFile('usdqr')) {
            if ($client->usdqr && $client->usdqr !== 'no_img.png') {
                Storage::delete('public/uploads/clients/'.$client->usdqr);
            }
            $fileName = $request->file('usdqr')->store('public/uploads/clients');
            $client->usdqr = basename($fileName);
        }

        // if ($request->hasFile('photo')) {
        //     $file_name = $request->file('photo')->store('public/uploads/clients');
        //     //check if we had a file before
        //     if ($client->photo) {
        //         Storage::delete('public/uploads/clients/' . $client->photo);
        //     }
        //     $client->photo = basename($file_name);
        // } else {
        //     $client->photo = 'no_img.png';
        // }
        $client->save();
        custom_fields_save_form('add_client', $request, $client->id);
        activity()->on($client)
            ->withProperties(['id' => $client->id])
            ->log('Update Client');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect('client');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $client = Client::find($id);
        $client->flag = 0;
        $client->save();
        activity()->on($client)
            ->withProperties(['id' => $client->id])
            ->log('Delete Client');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }

    public function create_user($id)
    {

        $client = Client::find($id);

        return theme_view('client::client.create_user', compact('client'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
     public function store_user(Request $request, $id)
    {
      
       $franch = Branch::where('id',auth::user()->branch_id)->first();
        $request->validate([
            'first_name'    => ['required'],
            'gender'        => ['required'],
            'password'      => ['required', 'string', 'min:6', 'confirmed'],

        ]);
        if($request->email!=""){
            $credentials = [
                'first_name'            => $request->first_name,
                'last_name'             => "_",
                'client_id'             => $request->client_id,
                'staff_code'            => getAutoStaffCode(),
                'gender'                => $request->gender,
                'phone'                 => $request->phone,
                'email'                 => $request->email,
                //'notes'                 => $request->notes,
                'address'               => $request->address,
                'branch_id'             => auth::user()->branch_id,
                'auto_num'              => getAutoUser(),
                // 'id_code'               => $request->id_code,
                //'dob'                   => $request->date,
                // 'bank_name'             => $request->bank_name,
                // 'bank_acc_number'       => $request->bank_acc_number,
                // 'bank_acc_name'         => $request->bank_acc_name,
                // 'province_id'           => $request->province_id,
                // 'district_id'           => $request->district_id,
                // 'commune_id'            => $request->commune_id,
                // 'village_id'            => $request->village_id,
                // 'photo'                 => $request->photo,
               // 'franchises_id'         => $franch->franchises_id,
                'password'              => Hash::make($request->password),
                'email_verified_at'     => date("Y-m-d H:i:s")
            ];
        }else{
            $credentials = [
                'first_name'            => $request->first_name,
                'last_name'             => "_",
                 'client_id'             => $request->client_id,
                'staff_code'            => getAutoStaffCode(),
                'gender'                => $request->gender,
                'phone'                 => $request->phone,
                'email'                 => $request->email,
                'notes'                 => $request->notes,
                'address'               => $request->address,
                'franchises_id'         => $franch->franchises_id,
                'created_by_id'         => auth::user()->id,
                'branch_id'             => auth::user()->branch_id,
                'auto_num'              => getAutoUser(),
                // 'id_code'            => $request->id_code,
                // 'bank_name'          => $request->bank_name,
                // 'bank_acc_number'    => $request->bank_acc_number,
                // 'bank_acc_name'      => $request->bank_acc_name,
                'province_id'           => $request->province_id,
                'district_id'           => $request->district_id,
                'commune_id'            => $request->commune_id,
                'village_id'            => $request->village_id,
                'photo'                 => $request->photo,
                'franchises_id'         => $franch->franchises_id,
                'password'              => Hash::make($request->password),
                'email_verified_at'     => date("Y-m-d H:i:s")
            ];
        }
        if ($request->hasFile('photo')) {
            $file_name = $request->file('photo')->store('public/uploads');
            $credentials['photo'] = basename($file_name);
           
        }
        
        $user = User::create($credentials);
        $roles = Role::whereIn('id', $request->roles)
                    ->pluck('name')
                    ->toArray();
        $user->syncRoles($roles);

        custom_fields_save_form('add_user', $request, $user->id);
        activity()->on($user)
            ->withProperties(['id' => $user->id])
            ->log('Create User');
        //if client, add client to database
        \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
         return redirect()->back();
    }

    public function destroy_user($id)
    {
        ClientUser::destroy($id);
        activity()->log('Delete Client User');
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }

    public function change_status(Request $request, $id)
    {
        $request->validate([
            'status' => ['required'],
            'date' => ['required', 'date'],
        ]);
        $client = Client::find($id);
        $client->status = $request->status;
        $client->save();
        activity()->on($client)
            ->withProperties(['id' => $client->id])
            ->log('Update Client Status');
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }
}
