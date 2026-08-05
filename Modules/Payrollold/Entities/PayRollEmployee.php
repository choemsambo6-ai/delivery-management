<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PayRollEmployee extends Model
{
    protected $fillable = [];
    public $table = "employee";
}

