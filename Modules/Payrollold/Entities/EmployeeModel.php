<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;
use Illuminate\Support\Facades\DB;
use App;

class EmployeeModel extends Model
{
    protected $fillable = [];
    public $table = "employee";

    
    public function get_user()
    {
        return $this->hasOne(User::class, 'id', 'created_by_id');
    }

    // /**
    //  * Function get province
    //  */

    public function get_employee_contract(){
        return $this->hasOne(ContractModel::class,'employee_id','id')->select('employee_id','education','experience','skills','position_id');
    }

    
    // /**
    //  * Function get districts
    //  */
    // public function get_district(){
    //     return $this->hasOne(DistrictModel::class,'code','district')->select(['code','name_'.App::getLocale().' as district']);
    // }
    // /**
    //  * Function get Commune
    //  */
    // public function get_commune(){
    //     return $this->hasOne(CommuneModel::class,'code','commune')->select(['code','name_'.App::getLocale().' as commune']);
    // }
    // /**
    //  * Function get village
    //  */
    // public function get_village(){
    //     return $this->hasOne(VillageModel::class,'code','village')->select(['code','name_'.App::getLocale().' as village']);
    // }
}