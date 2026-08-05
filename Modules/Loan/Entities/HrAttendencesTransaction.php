<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;

class HrAttendencesTransaction extends Model
{
    protected $fillable = [];

    public $table = 'hr_attendences_transaction';

    public $timestamps = false;
}
