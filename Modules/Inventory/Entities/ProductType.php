<?php

namespace Modules\Inventory\Entities;

use Illuminate\Database\Eloquent\Model;

class ProductType extends Model
{
    protected $fillable = [];

    public $table = 'product_type';
}
