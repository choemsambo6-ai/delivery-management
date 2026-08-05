<?php

namespace Modules\Inventory\Entities;

use Illuminate\Database\Eloquent\Model;

class ProductPurchase extends Model
{
    protected $fillable = [];

    public $table = 'product_purchases';
}
