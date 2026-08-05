<?php

namespace Modules\Payroll\Http\Controllers;

use App;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JavaScript;
use Livewire\Features\SupportFormObjects\Form;
use Modules\Branch\Entities\Branch;
use Modules\Client\Entities\ClientRelationship;
use Modules\Client\Entities\Commune;
use Modules\Client\Entities\District;
use Modules\Client\Entities\Province;
use Modules\Client\Entities\Villages;
use Modules\Payroll\Entities\ContractModel;
use Modules\Payroll\Entities\EmployeeGurantorsModel;
use Modules\Payroll\Entities\EmployeeModel;
use Modules\Payroll\Entities\Payroll;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', '2fa']);
        $this->middleware(['permission:payroll.payroll.index'])->only(['index', 'show', 'get_payroll']);
        $this->middleware(['permission:payroll.payroll.create'])->only(['create', 'store']);
        $this->middleware(['permission:payroll.payroll.edit'])->only(['edit', 'update']);
        $this->middleware(['permission:payroll.payroll.destroy'])->only(['destroy']);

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
        $data = EmployeeModel::Join('branches', 'branches.id', 'employee.branch_id')
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('branches.name', 'like', "%$search%")
                    ->orWhere('employee.phone_number', 'like', "%$search%")
                    ->orWhere('employee.first_name_en', 'like', "%$search%")
                    ->orWhere('employee.last_name_en', 'like', "%$search%")
                    ->orWhere('employee.first_name_kh', 'like', "%$search%")
                    ->orWhere('employee.last_name_kh', 'like', "%$search%")
                    ->orWhere('employee.staff_id', 'like', "%$search%");
            })
            ->selectRaw("employee.id,branches.name branch,employee.profile,
            concat(employee.first_name_en,' ',employee.last_name_en) full_name_en,
            concat(employee.first_name_kh,' ',employee.last_name_kh) full_name_kh,
            employee.staff_id,
            employee.phone_number,
            (CASE WHEN employee.contract_type_id = 1 THEN '	មិនទាន់ចុះកុងត្រារួចរាល់' ELSE 'ចុះកុងត្រារួចរាល់' END) AS contract")
            ->groupBy('employee.id')
            ->where('employee.status', 1)
            ->where('employee.branch_id', Auth::user()->branch_id)
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('payroll::employee.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $marital_status = DB::table('sys_lookup_code')->select(['look_id as id', 'full_name_'.App::getLocale().' as full_name'])->where('look_code', 'Marital Status')->where('flag', 1)->groupBy('look_id')->get();

        $gender = DB::table('sys_lookup_code')->select(['look_id as id', 'full_name_'.App::getLocale().' as full_name'])->where('look_code', 'Gender')->where('flag', 1)->get();
        $bank_name = DB::table('sys_lookup_code')->select(['look_id as id', 'full_name_'.App::getLocale().' as full_name'])->where('look_code', 'Bank Name')->where('flag', 1)->get();
        $branch = Branch::where('active', 1)->get();
        $province = Province::select(['province_id', 'name_'.App::getLocale().' as name'])->get();
        $client_relationships = ClientRelationship::all();
        $province = Province::get();
        $co_province = Province::get();
        JavaScript::put([
            'province' => $province,
            'co_province' => $co_province,
        ]);

        return theme_view('payroll::employee.create', compact('marital_status', 'gender', 'bank_name', 'branch', 'province', 'co_province', 'client_relationships'));

    }

    public function guarantor_create($id)
    {
        $staffId = EmployeeModel::where('id', $id)->first();
        $client_relationships = ClientRelationship::all();
        $co_province = Province::get();
        JavaScript::put([
            'co_province' => $co_province,
        ]);

        return theme_view('payroll::gurantors.create', compact('co_province', 'client_relationships', 'staffId'));

    }

    public function guarantor_store(Request $request)
    {

        $request->validate([
            'co_first_name' => 'required',
            'co_last_name' => 'required',

        ]);

        // employee_gurantor
        if (! empty($request->co_client_relationship_id) && ! empty($request->co_first_name) && ! empty($request->co_last_name)) {
            $gurantor = new EmployeeGurantorsModel;
            $gurantor->staff_id = $request->staff_id;
            $gurantor->client_relationship_id = $request->co_client_relationship_id;
            $gurantor->first_name = $request->co_first_name;
            $gurantor->last_name = $request->co_last_name;
            $gurantor->name_en = $request->co_name_eng;
            $gurantor->middle_name = $request->co_middle_name;
            $gurantor->marital_status_id = $request->co_marital_status;
            $gurantor->gender_id = $request->co_gender;
            $gurantor->phone_number = $request->co_mobile;
            $gurantor->province_id = $request->co_province_id;
            $gurantor->district_id = $request->co_district_id;
            $gurantor->commune_id = $request->co_commune_id;
            $gurantor->village_id = $request->co_village_id;
            $gurantor->address = $request->co_address;
            $gurantor->noted = $request->co_notes;
            $gurantor->save();
        }
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    public function guarantor_edit($id)
    {
        $gurantor = EmployeeGurantorsModel::where('id', $id)->first();
        $client_relationships = ClientRelationship::all();
        $co_province = Province::get();
        JavaScript::put([
            'co_province' => $co_province,
        ]);

        return theme_view('payroll::gurantors.edit', compact('co_province', 'gurantor', 'client_relationships'));
    }

    public function guarantor_update(Request $request, $id)
    {
        // employee_gurantor
        if (! empty($request->co_client_relationship_id) && ! empty($request->co_first_name) && ! empty($request->co_last_name)) {
            $gurantor = EmployeeGurantorsModel::where('id', $id)->first();
            $gurantor->staff_id = $gurantor->staff_id;
            $gurantor->client_relationship_id = $request->co_client_relationship_id;
            $gurantor->first_name = $request->co_first_name;
            $gurantor->last_name = $request->co_last_name;
            $gurantor->name_en = $request->co_name_eng;
            $gurantor->middle_name = $request->co_middle_name;
            $gurantor->marital_status_id = $request->co_marital_status;
            $gurantor->gender_id = $request->co_gender;
            $gurantor->phone_number = $request->co_mobile;
            $gurantor->province_id = $request->co_province_id;
            $gurantor->district_id = $request->co_district_id;
            $gurantor->commune_id = $request->co_commune_id;
            $gurantor->village_id = $request->co_village_id;
            $gurantor->address = $request->co_address;
            $gurantor->noted = $request->co_notes;
            $gurantor->save();
        }
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return back();
    }

    /**
     * Filter Province Get District
     */
    public function getDistrict(request $request)
    {
        $dis = District::select([
            'district_id',
            'name_'.App::getLocale().' as name',
        ])
            ->where('province_code', $request->province)
            ->where('status', 1)->get();

        return $dis;
    }

    /**
     * Filter District Get Commune
     */
    public function getCommune(request $request)
    {
        $dis = Commune::select([
            'commune_id',
            'name_'.App::getLocale().' as name',
        ])
            ->where('district_code', $request->district)
            ->where('status', 1)->get();

        return $dis;
    }

    /**
     * Filter Commune Get Village
     */
    public function getVillage(request $request)
    {
        $dis = Villages::select([
            'village_id',
            'name_'.App::getLocale().' as name',
        ])
            ->where('commune_code', $request->commune)
            ->where('status', 1)->get();

        return $dis;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'first_name_kh' => 'required',
            'last_name_kh' => 'required',
            'first_name_en' => 'required',
            'last_name_en' => 'required',
            'gender' => 'required',
            'phone_number' => 'required|unique:employee,phone_number',
            'province_id' => 'required',
            'district_id' => 'required',
            'commune_id' => 'required',
            'village_id' => 'required',
            'branch' => 'required',
        ]);
        $code = sprintf('%06d', (EmployeeModel::count() + 1));
        $employee = new EmployeeModel;
        $employee->staff_id = $code;
        $employee->first_name_en = $request->first_name_en;
        $employee->last_name_en = $request->last_name_en;
        $employee->first_name_kh = $request->first_name_kh;
        $employee->last_name_kh = $request->last_name_kh;
        $employee->wife_husband_name = $request->wife_husband_name;
        $employee->daughter_value = $request->daughter_value;
        $employee->son_value = $request->son_value;

        $employee->marital_status_id = $request->marital_status;
        $employee->gender_id = $request->gender;
        $employee->id_card = $request->id_card;
        $employee->dob = $request->dob;

        $employee->bank_id = $request->bank_name;
        $employee->account_number = $request->account_number;
        $employee->account_name = $request->account_name;

        $employee->driver_license = $request->driver_license;
        $employee->branch_id = $request->branch;
        $employee->phone_number = $request->phone_number;
        $employee->email = $request->email;
        $employee->address = $request->address;
        $employee->height = $request->height;
        $employee->pob = $request->pob;

        $employee->province_id = $request->province_id;
        $employee->district_id = $request->district_id;
        $employee->commune_id = $request->commune_id;
        $employee->village_id = $request->village_id;

        $employee->location = $request->location;
        $employee->emergency_contact = $request->emergency_contact;
        $employee->noted = $request->noted;

        $employee->status = 1;
        $employee->created_by_id = Auth::user()->id;
        if ($request->hasFile('profile')) {
            $file = $request->profile;
            $timestamp = str_replace([' ', ':'], '-', Carbon::now()->toDateTimeString());
            $name = $timestamp.'-'.$file->getClientOriginalName();
            $employee->profile = $name;
            $file->move(public_path('/upload'), $name);
        } else {
            $employee->profile = 'no_img.png';
        }
        $employee->save();

        // employee_gurantor
        if (! empty($request->co_client_relationship_id) && ! empty($request->co_first_name) && ! empty($request->co_last_name)) {
            $gurantor = new EmployeeGurantorsModel;
            $gurantor->staff_id = $employee->id;
            $gurantor->client_relationship_id = $request->co_client_relationship_id;
            $gurantor->first_name = $request->co_first_name;
            $gurantor->last_name = $request->co_last_name;
            $gurantor->name_en = $request->co_name_eng;
            $gurantor->middle_name = $request->co_middle_name;
            $gurantor->marital_status_id = $request->co_marital_status;
            $gurantor->gender_id = $request->co_gender;
            $gurantor->phone_number = $request->co_mobile;
            $gurantor->province_id = $request->co_province_id;
            $gurantor->district_id = $request->co_district_id;
            $gurantor->commune_id = $request->co_commune_id;
            $gurantor->village_id = $request->co_village_id;
            $gurantor->address = $request->co_address;
            $gurantor->noted = $request->co_notes;
            $gurantor->save();
        }
        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return redirect()->back();
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $employee = DB::table('employee')
            ->select(
                'employee.id',
                'employee.first_name_kh',
                'employee.last_name_kh',
                'employee.first_name_en',
                'employee.last_name_en',
                'employee.dob',
                'employee.profile as em_profile',
                'employee.pob',
                'employee.noted',
                'employee.id_card',
                'employee.account_number',
                'employee.account_name',

                'provinces.name_kh as provinces_name',
                'districts.name_kh as districts_name',
                'communes.name_kh as communes_name',
                'villages.name_kh as villages_name',
                'sys_lookup_code.full_name_kh as gender',
                'marry.full_name_kh as married',
                'bank.full_name_kh as bank_name',
                'branches.name_kh as branches_name'

            )
            ->leftJoin('sys_lookup_code', 'sys_lookup_code.look_id', '=', 'employee.gender_id')
            ->leftJoin('sys_lookup_code as marry', 'marry.look_id', '=', 'employee.marital_status_id')
            ->leftJoin('sys_lookup_code as bank', 'bank.look_id', '=', 'employee.bank_id')
            ->join('branches', 'branches.id', '=', 'employee.branch_id')
            ->join('provinces', 'provinces.province_id', '=', 'employee.province_id')
            ->join('districts', 'districts.district_id', '=', 'employee.district_id')
            ->join('communes', 'communes.commune_id', '=', 'employee.commune_id')
            ->join('villages', 'villages.village_id', '=', 'employee.village_id')
            ->where('employee.id', $id)
            ->first();
        $employee_concat = DB::table('employee_contract')
            ->select(
                'employee_contract.currency_id',
                'employee_contract.experience',
                'employee_contract.education',
                'employee_contract.skills',
                'employee_contract.salary',
                'employee_contract.gasoline',
                'employee_contract.card',
                'employee_contract.tax',
                'employee_contract.contract_start_date',
                'employee_contract.contract_end_date',
                'employee_contract.probation_end_date',
                'employee_contract.file',
                'contractType.full_name_kh as contract_type',
                'position.name_kh as position_name',
                'department.name_kh as department_name'

            )
            ->leftJoin('position', 'position.id', '=', 'employee_contract.position_id')
            ->leftJoin('department', 'department.id', '=', 'employee_contract.department_id')
            ->leftJoin('sys_lookup_code as contractType', 'contractType.look_id', '=', 'employee_contract.contract_type_id')
            ->where('employee_contract.status', 1)
            ->where('employee_contract.contract_status', 'active')
            ->where('employee_contract.employee_id', $id)->first();

        // contract
        $contract = DB::table('employee_contract')
            ->select(
                'employee_contract.id',
                'employee_contract.contract_on',
                'employee_contract.contract_status',
                'employee_contract.currency_id',
                'employee_contract.experience',
                'employee_contract.education',
                'employee_contract.skills',
                'employee_contract.salary',
                'employee_contract.gasoline',
                'employee_contract.card',
                'employee_contract.tax',
                'employee_contract.contract_start_date',
                'employee_contract.contract_end_date',
                'employee_contract.probation_end_date',
                'employee_contract.file',
                'contractType.full_name_kh as contract_type',
                'position.name_kh as position_name',
                'department.name_kh as department_name'

            )
            ->leftJoin('position', 'position.id', '=', 'employee_contract.position_id')
            ->leftJoin('department', 'department.id', '=', 'employee_contract.department_id')
            ->leftJoin('sys_lookup_code as contractType', 'contractType.look_id', '=', 'employee_contract.contract_type_id')
            ->where('employee_contract.status', 1)
            ->where('employee_contract.employee_id', $id)->orderBy('employee_contract.id', 'desc')
            ->groupBy('employee_contract.id')->get();

        $employee_gurantor = EmployeeGurantorsModel::join('client_relationships', 'client_relationships.id', '=', 'employee_gurantors.client_relationship_id')
            ->select('employee_gurantors.*', 'client_relationships.name as Relationship')
            ->where('employee_gurantors.staff_id', $id)->get();

        $payroll = Payroll::leftJoin('payroll_payments', 'payroll_payments.payroll_id', 'payroll.id')
            ->Join('employee', 'employee.id', 'payroll.user_id')
            ->where('employee.id', $id)
            ->where('payroll.flag', 1)
            ->selectRaw('payroll_payments.id as payment_id,
            payroll_payments.date as date_paid,
            payroll.*')
            ->groupBy('payroll.id')
            ->get();

        return theme_view('payroll::employee.show', compact('employee', 'employee_gurantor', 'payroll', 'employee_concat', 'contract'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function edit($id)
    {
        $marital_status = DB::table('sys_lookup_code')->select(['look_id as id', 'full_name_'.App::getLocale().' as full_name'])->where('look_code', 'Marital Status')->where('flag', 1)->groupBy('look_id')->get();
        $gender = DB::table('sys_lookup_code')->select(['look_id as id', 'full_name_'.App::getLocale().' as full_name'])->where('look_code', 'Gender')->where('flag', 1)->get();
        $bank_name = DB::table('sys_lookup_code')->select(['look_id as id', 'full_name_'.App::getLocale().' as full_name'])->where('look_code', 'Bank Name')->where('flag', 1)->get();
        $branch = Branch::all();
        $province = Province::select(['province_id', 'name_'.App::getLocale().' as name'])->get();
        $co_province = Province::get();
        $employee = EmployeeModel::where('id', $id)->first();
        $employee_gurantor = EmployeeGurantorsModel::where('staff_id', $id)->get();

        $district = District::select([
            'district_id',
            'name_'.App::getLocale().' as name',
        ])->where('status', 1)
            ->where('province_code', $employee->province_id)
            ->get();

        $commune = Commune::select([
            'commune_id',
            'name_'.App::getLocale().' as name',
        ])
            ->where('district_code', $employee->district_id)
            ->where('status', 1)->get();

        $village = Villages::select([
            'village_id',
            'name_'.App::getLocale().' as name',
        ])
            ->where('commune_code', $employee->commune_id)
            ->where('status', 1)->get();
        JavaScript::put([
            'co_province' => $province,
            'co_district' => $district,
            'co_commune' => $commune,
            'co_village' => $village,
        ]);

        return theme_view('payroll::employee.edit', compact('marital_status', 'gender', 'bank_name', 'branch', 'province', 'employee', 'employee_gurantor', 'district', 'commune', 'village'));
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
            'first_name_kh' => 'required',
            'last_name_kh' => 'required',
            'first_name_en' => 'required',
            'last_name_en' => 'required',
            'gender' => 'required',
            'phone_number' => 'required',
            'province' => 'required',
            'district' => 'required',
            'commune' => 'required',
            'village' => 'required',
            'branch' => 'required',
        ]);

        $employee = EmployeeModel::where('id', $id)->first();
        $employee->first_name_en = $request->first_name_en;
        $employee->last_name_en = $request->last_name_en;
        $employee->first_name_kh = $request->first_name_kh;
        $employee->last_name_kh = $request->last_name_kh;
        $employee->wife_husband_name = $request->wife_husband_name;
        $employee->daughter_value = $request->daughter_value;
        $employee->son_value = $request->son_value;

        $employee->marital_status_id = $request->marital_status;
        $employee->gender_id = $request->gender;
        $employee->id_card = $request->id_card;
        $employee->dob = $request->dob;

        $employee->bank_id = $request->bank_name;
        $employee->account_number = $request->account_number;
        $employee->account_name = $request->account_name;

        $employee->driver_license = $request->driver_license;
        $employee->branch_id = $request->branch;
        $employee->phone_number = $request->phone_number;
        $employee->email = $request->email;
        $employee->address = $request->address;
        $employee->height = $request->height;
        $employee->pob = $request->pob;

        $employee->province_id = $request->province;
        $employee->district_id = $request->district;
        $employee->commune_id = $request->commune;
        $employee->village_id = $request->village;

        $employee->location = $request->location;
        $employee->emergency_contact = $request->emergency_contact;
        $employee->noted = $request->noted;

        $employee->status = 1;
        $employee->updated_by_id = Auth::user()->id;

        if ($request->hasFile('profile')) {
            $file = $request->profile;
            $timestamp = str_replace([' ', ':'], '-', Carbon::now()->toDateTimeString());
            $name = $timestamp.'-'.$file->getClientOriginalName();
            $employee->profile = $name;
            $file->move(public_path('/upload'), $name);
        }

        $employee->save();

        \flash(trans_choice('core::general.successfully_saved', 1))->success()->important();

        return back();

    }

    public function getAllowance($id)
    {

        $contract = ContractModel::where('id', $id)->first();

        return $contract;
    }

    public function download($file)
    {
        $file_path = public_path('upload/'.$file);

        return response()->download($file_path);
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

    public function get_gu_district($sid, $id)
    {

        $co_district = District::where('province_code', $id)->get();

        return $co_district;
    }

    public function get_gu_commune($sid, $id)
    {

        $co_commune = Commune::where('district_code', $id)->get();

        return $co_commune;
    }

    public function get_gu_village($sid, $id)
    {
        $co_Villages = Villages::where('commune_code', $id)->get();

        return $co_Villages;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $em = EmployeeModel::where('id', $id)->first();
        $em->delete_date = date('Y-m-d');
        $em->delete_by = Auth::user()->id;
        $em->status = 0;
        $em->save();
        \flash(trans_choice('core::general.successfully_deleted', 1))->success()->important();

        return redirect()->back();
    }
}
