<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;

class PayRollEmployee extends Model
{
    protected $fillable = [];

    public $table = 'employee';
}
