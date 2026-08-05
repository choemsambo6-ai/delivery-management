<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class Returns extends Model
{
    protected $fillable = [];
    public $table = "return";

    
}