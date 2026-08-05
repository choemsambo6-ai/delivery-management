<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class DepartmentModel extends Model
{
    protected $fillable = [];
    public $table = "department";

}