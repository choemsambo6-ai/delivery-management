<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class LocationHistroy extends Model
{
    protected $fillable = [];

    public $table = 'locationmap_history';

    public $timestamps = false;
}
