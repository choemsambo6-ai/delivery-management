<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;

class LoanContract extends Model
{
    protected $fillable = [];

    public $table = 'loan_contract';
}
