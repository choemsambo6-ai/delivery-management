<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;

class HrAttendences extends Model
{
    protected $fillable = [];

    public $table = 'hr_attendences';

    public $timestamps = false;
}
