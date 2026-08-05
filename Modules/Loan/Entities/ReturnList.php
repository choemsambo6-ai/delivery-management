<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class ReturnList extends Model
{
    protected $fillable = [];
    public $table = "return_list";

    
}
