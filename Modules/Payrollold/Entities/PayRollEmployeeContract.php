<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PayRollEmployeeContract extends Model
{
    protected $fillable = [];
    public $table = "employee_contract";
}

