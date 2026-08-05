<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;

class PayRollEmployeeContract extends Model
{
    protected $fillable = [];

    public $table = 'employee_contract';
}
