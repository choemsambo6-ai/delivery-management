<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;
use Illuminate\Support\Facades\DB;

class Payroll extends Model
{
    protected $fillable = [];
    public $table = "payroll";

    public function payroll_items()
    {
        return $this->hasMany(PayrollItemMeta::class, 'payroll_id', 'id');
    }
    public function payroll_payments()
    {
        return $this->hasMany(PayrollPayment::class, 'payroll_id', 'id');
    }
    public function get_employee_contract(){
        return $this->hasOne(ContractModel::class,'employee_id','id')->select('employee_id','education','experience','skills','position_id');
    }
    public function payroll_template()
    {
        return $this->hasOne(PayrollTemplate::class, 'id', 'payroll_template_id');
    }
    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user');
    }
    public function employee()
    {
        return $this->hasOne(User::class, 'first_name_kh', 'last_name_kh','marital_status');
    }
    
}
