<?php

namespace Modules\Inventory\Entities;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [];

    public $table = 'purchases';
}
