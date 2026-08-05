<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;
use Illuminate\Support\Facades\DB;
use App;
class EmployeeGurantorsModel extends Model
{
    protected $fillable = [];
    public $table = "employee_gurantors";

   
}