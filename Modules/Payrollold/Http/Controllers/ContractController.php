<?php

namespace Modules\Payroll\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laracasts\Flash\Flash;
use Modules\Branch\Entities\Branch;
use Modules\Core\Entities\Currency;
use Modules\User\Entities\User;
use Yajra\DataTables\Facades\DataTables;
use App;
use PDF;
use Carbon\Carbon;
use Modules\Client\Entities\Province;
use Modules\Client\Entities\District;
use Modules\Client\Entities\Commune;
use Modules\Client\Entities\Villages;
use Modules\Payroll\Entities\EmployeeModel;
use Modules\Payroll\Entities\DepartmentModel;
use Modules\Payroll\Entities\PositionModel;
use Modules\Payroll\Entities\ContractModel;
use Modules\Client\Entities\ClientRelationship;
use Modules\Client\Entities\EmployeeGuarantorsModel;
use JavaScript;
class ContractController extends Controller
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
     * @return Response
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?: 20;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;
        $data = ContractModel::Join("employee", "employee.id", "employee_contract.employee_id")
            ->Join('sys_lookup_code','sys_lookup_code.look_id','employee_contract.contract_type_id')
            ->Join('branches','branches.id','employee.branch_id')
            ->Join('department','department.id','employee_contract.department_id')
            ->Join('position','position.id','employee_contract.position_id')
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where('branches.name', 'like', "%$search%")
                        ->orWhere('employee.staff_id', 'like', "%$search%")
                        ->orWhere('position.name_en', 'like', "%$search%")
                        ->orWhere('position.name_kh', 'like', "%$search%")
                        ->orWhere('department.name_en', 'like', "%$search%")
                        ->orWhere('department.name_kh', 'like', "%$search%")
                        ->orWhere('sys_lookup_code.full_name_en', 'like', "%$search%")
                        ->orWhere('sys_lookup_code.full_name_kh', 'like', "%$search%");
            })
            ->selectRaw("employee_contract.id,
            concat(employee.first_name_en,' ',employee.last_name_en) full_name_en,
            concat(employee.first_name_kh,' ',employee.last_name_kh) full_name_kh,
            employee.staff_id,branches.name as branch,
            sys_lookup_code.full_name_".App::getLocale()." as contract_type,
            department.name_".App::getLocale()." as department,
            position.name_".App::getLocale()." as position,
            employee_contract.contract_start_date,
            employee_contract.contract_end_date,
            employee_contract.probation_end_date")
            ->groupBy('employee_contract.id')
            ->where('employee_contract.status',1)
            ->where('employee.branch_id',Auth::user()->branch_id)
            ->paginate($perPage)
            ->appends($request->input());

        return theme_view('payroll::contract.index', compact('data'));
    }

  
    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
       
        $contract_type = DB::table('sys_lookup_code')
                        ->select(['look_id as id','full_name_'.App::getLocale().' as full_name'])
                        ->where('look_code','Contract')
                        ->where('flag',1)
                        ->groupBy('look_id')
                        ->get();

        $currency   = DB::table('currencies')
                        ->select(['id','code as full_name'])
                        ->where('code','KHR')
                        ->get();           
        $employee      = EmployeeModel::select(['id',
                            'first_name_'.App::getLocale().' as first_name',
                            'last_name_'.App::getLocale().' as last_name'])
                        ->where('status',1)->get();

        $department      = DepartmentModel::select(['id',
                            'name_'.App::getLocale().' as name'])
                        ->where('active',1)->get();

        $position      = PositionModel::select(['id',
                            'name_'.App::getLocale().' as name'])
                        ->where('active',1)->get();
     
        $client_relationships = ClientRelationship::all();
        $co_province = Province::get();
        JavaScript::put([
            
            'co_province' => $co_province,           
        ]);
        return theme_view('payroll::contract.create',compact('contract_type','co_province','client_relationships','employee','department','position','currency'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if($request->contract_type == 19){
            $request->validate([
                'employee'               => 'required',
                'currency_id'               => 'currency_id',
                'contract_type'          => 'required',
                'department'             => 'required',
                'position'               => 'required',
                'salary'                 => 'required',
                'currency'               => 'required',
                'contract_start_date'    => 'required',
            
            ]);
            
        }elseif($request->contract_type == 20 || $request->contract_type == 21){
            $request->validate([
                'employee'               => 'required',
                'contract_type'          => 'required',
                'department'             => 'required',
                'position'               => 'required',
                'transfer_work_to'       => 'required',
            ]);
        }elseif($request->contract_type == 22 || $request->contract_type == 23){
            $request->validate([
                'employee'               => 'required',
                'contract_type'          => 'required',
                'department'             => 'required',
                'position'               => 'required',
                'salary'                 => 'required',
                'currency_id'               => 'currency_id',
                'transfer_work_to'       => 'required',
                'currency'               => 'required',
            ]);
        }else{
            $request->validate([
                'employee'               => 'required',
                'contract_type'          => 'required',
                'department'             => 'required',
                'position'               => 'required',
                'transfer_work_to'       => 'required',
            ]);
        }

        $check = ContractModel::where('employee_id',$request->employee)
                ->where('contract_type_id',$request->contract_type)
                ->where('status',1)
                ->count();
            if($check > 0){
                \flash(trans("This Contract already add."))->warning()->important();
                return back();
            }else{

                $contract = new ContractModel();
                $contract->employee_id              = $request->employee;
                $contract->contract_type_id         = $request->contract_type;
                $contract->department_id            = $request->department;
                $contract->position_id              = $request->position;
                if($request->contract_type == 19){
                    $contract->salary                   = $request->salary;
                    $contract->gasoline                 = $request->gasoline;
                    $contract->card                     = $request->card;
                    $contract->currency_id              = $request->currency;
                    $contract->contract_start_date      = $request->contract_start_date;
                    $contract->contract_end_date        = $request->contract_end_date;
                    $contract->probation_end_date       = $request->probation_end_date;
                    $contract->tax                      = $request->tax;
                    $contract->education                = $request->education;
                    $contract->experience               = $request->experience;
                    $contract->skills                   = $request->skills;
                }elseif($request->contract_type == 20 || $request->contract_type == 21){
                    $contract->transfer_work_to         = $request->transfer_work_to;
                    $contract->reason                   = $request->reason;
                }elseif($request->contract_type == 22 || $request->contract_type == 23){
                    $contract->salary                   = $request->salary;
                    $contract->gasoline                 = $request->gasoline;
                    $contract->card                     = $request->card;
                    $contract->currency_id              = $request->currency;
                    $contract->transfer_work_to         = $request->transfer_work_to;
                    $contract->reason                   = $request->reason;
                }else{
                    $contract->transfer_work_to         = $request->transfer_work_to;
                    $contract->reason                   = $request->reason;
                }   
                if($request->hasFile('file')) {
                    $file               = $request->file;
                    $timestamp          = str_replace([' ', ':'], '-', Carbon::now()->toDateTimeString());
                    $name               = $timestamp. '-' .$file->getClientOriginalName();
                    $contract->file    = $name;
                    $file->move(public_path('/upload'), $timestamp );
                }else{
                    $contract->profile = 'no_file';
                }
            $contract->status                  = 1;
            $contract->created_by_id           = Auth::user()->id;
            $contract->save();

            // employee_gurantor
        //     $gurantor = new  EmployeeGuarantorsModel();
        //     $gurantor->employee_id              = $request->employee;
        //     $gurantor->contract_type_id         = $request->contract_type;
        //     $gurantor->department_id            = $request->department;
        //     $gurantor->position_id              = $request->position;


        //     $gurantor->co_mobile              = $request->co_mobile;
        //     $gurantor->contexperienceract_type_id         = $request->contexperienceract_type_id;

        //     $gurantor->co_province_id            = $request->co_province_id;

        // $gurantor->co_district_id               = $request->co_district_id;
        //     $gurantor->employee_id              = $request->employee;
        //     $gurantor->co_commune_id            = $request->co_commune_id;

        //     $gurantor->co_village_id            = $request->co_village_id;

        //     $gurantor->co_address               = $request->co_address;
        //     $gurantor->employee_id              = $request->employee;
        //     $gurantor->co_notes                 = $request->co_notes;
        //     $gurantor->co_gender            = $request->co_gender;
        //     $gurantor->co_marital_status              = $request->co_marital_status;

            if($contract->contract_type_id == 19){
                $employee = EmployeeModel::where('id',$contract->employee_id)->first();
                $employee->contract_type_id = 0;//sign contract ready;
                $employee->save();
            }
          
        }
        
         \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
         return back();
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
     /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function edit($id)
    {
       
        $contract_type = DB::table('sys_lookup_code')
                        ->select(['look_id as id','full_name_'.App::getLocale().' as full_name'])
                        ->where('look_code','Contract')
                        ->where('flag',1)
                        ->get();

       
        $currency   = DB::table('currencies')
                    ->select(['id','code as full_name'])
                    ->where('code','KHR')
                    ->get();               
                        
        $employee      = EmployeeModel::select(['id',
                            'first_name_'.App::getLocale().' as first_name',
                            'last_name_'.App::getLocale().' as last_name'])
                        ->where('status',1)->get();

        $department      = DepartmentModel::select(['id',
                            'name_'.App::getLocale().' as name'])
                        ->where('active',1)->get();

        $position      = PositionModel::select(['id',
                            'name_'.App::getLocale().' as name'])
                        ->where('active',1)->get();
      
        $contract = ContractModel::where('id',$id)->first();
    
        return theme_view('payroll::contract.edit',compact('contract_type','employee','department','position','currency','contract'));
    }
    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        if($request->contract_type == 19){
            $request->validate([
                'employee'               => 'required',
                'contract_type'          => 'required',
                'department'             => 'required',
                'position'               => 'required',
                'salary'                 => 'required',
                'currency'               => 'required',
                'contract_start_date'    => 'required',
            
            ]);
        }elseif($request->contract_type == 20 || $request->contract_type == 21){
            $request->validate([
                'employee'               => 'required',
                'contract_type'          => 'required',
                'department'             => 'required',
                'position'               => 'required',
                'transfer_work_to'       => 'required',
            ]);
        }elseif($request->contract_type == 22 || $request->contract_type == 23){
            $request->validate([
                'employee'               => 'required',
                'contract_type'          => 'required',
                'department'             => 'required',
                'position'               => 'required',
                'salary'                 => 'required',
                'transfer_work_to'       => 'required',
                'currency'               => 'required',
            ]);
        }else{
            $request->validate([
                'employee'               => 'required',
                'contract_type'          => 'required',
                'department'             => 'required',
                'position'               => 'required',
                'transfer_work_to'       => 'required',
            ]);
        }

                $contract =  ContractModel::where('id',$id)->first();
                $contract->employee_id              = $request->employee;
                $contract->contract_type_id         = $request->contract_type;
                $contract->department_id            = $request->department;
                $contract->position_id              = $request->position;
                if($request->contract_type == 19){
                    $contract->salary                   = $request->salary;
                    $contract->gasoline                 = $request->gasoline;
                    $contract->card                     = $request->card;
                    $contract->currency_id              = $request->currency;
                    $contract->contract_start_date      = $request->contract_start_date;
                    $contract->contract_end_date        = $request->contract_end_date;
                    $contract->probation_end_date       = $request->probation_end_date;
                    $contract->tax                      = $request->tax;
                    $contract->education                = $request->education;
                    $contract->experience               = $request->experience;
                    $contract->skills                   = $request->skills;
                }elseif($request->contract_type == 20 || $request->contract_type == 21){
                    $contract->transfer_work_to         = $request->transfer_work_to;
                    $contract->reason                   = $request->reason;

                    $contract->contract_start_date      = null;
                    $contract->contract_end_date        = null;
                    $contract->probation_end_date       = null;
                    $contract->education                = null;
                    $contract->experience               = null;
                    $contract->skills                   = null;

                }elseif($request->contract_type == 22 || $request->contract_type == 23){
                    $contract->salary                   = $request->salary;
                    $contract->gasoline                 = $request->gasoline;
                    $contract->card                     = $request->card;
                    $contract->currency_id              = $request->currency;
                    $contract->transfer_work_to         = $request->transfer_work_to;
                    $contract->reason                   = $request->reason;

                    $contract->contract_start_date      = null;
                    $contract->contract_end_date        = null;
                    $contract->probation_end_date       = null;
                    $contract->education                = null;
                    $contract->experience               = null;
                    $contract->skills                   = null;

                }else{
                    $contract->transfer_work_to         = $request->transfer_work_to;
                    $contract->reason                   = $request->reason;

                    $contract->contract_start_date      = null;
                    $contract->contract_end_date        = null;
                    $contract->probation_end_date       = null;
                    $contract->education                = null;
                    $contract->experience               = null;
                    $contract->skills                   = null;


                   


                }        
                if($request->hasFile('file')) {
                    $file               = $request->file;
                    $timestamp          = str_replace([' ', ':'], '-', Carbon::now()->toDateTimeString());
                    $name               = $timestamp. '-' .$file->getClientOriginalName();
                    $contract->file    = $name;
                    $file->move(public_path('/upload'), $name);
                }else{
                    $contract->profile = 'no_file';
                }
            $contract->status                  = 1;
            $contract->updated_by_id           = Auth::user()->id;
            $contract->save();
         \flash(trans_choice("core::general.successfully_saved", 1))->success()->important();
         return back();

    }
    public function getcontract($id){
       dd($id);
       $contract= ContractModel::where('id',$id)->first();
       return $contract;
    }

    public function download($file){
        $file_path = public_path('upload/'.$file);
        return response()->download($file_path);
    }    
    public function get_co_district($id){

        $co_district = District::where("province_code",$id)->get();  
 
        return $co_district;
    }
    public function get_co_commune($id){

        $co_commune = Commune::where("district_code",$id)->get();       
        return $co_commune;
    }
    public function get_co_village($id){
        $co_Villages = Villages::where("commune_code",$id)->get();       
        return $co_Villages;
    }
    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $contract = ContractModel::where('id',$id)->first();
        $contract->status = 0;
        $contract->save();
        \flash(trans_choice("core::general.successfully_deleted", 1))->success()->important();
        return redirect()->back();
    }

}