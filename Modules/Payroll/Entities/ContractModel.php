<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;

class ContractModel extends Model
{
    protected $fillable = [];

    public $table = 'employee_contract';
}
