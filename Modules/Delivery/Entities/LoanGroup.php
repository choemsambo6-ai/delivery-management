<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoanGroup extends Model
{
    protected $fillable = [];
    public $table = "loan_group";
}
