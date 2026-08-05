<?php

namespace Modules\Payroll\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class PositionModel extends Model
{
    protected $fillable = [];
    public $table = "position";

}