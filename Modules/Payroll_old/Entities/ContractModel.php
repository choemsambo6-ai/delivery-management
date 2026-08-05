<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class ContractModel extends Model
{
    protected $fillable = [];
    public $table = "employee_contract";

}