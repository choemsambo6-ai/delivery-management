<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;

class HrSetup extends Model
{
    protected $fillable = [];

    public $table = 'hr_setting';

    public $timestamps = false;
}
