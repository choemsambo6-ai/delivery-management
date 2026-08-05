<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [];

    public $table = 'locationmap';

    public $timestamps = false;
}
