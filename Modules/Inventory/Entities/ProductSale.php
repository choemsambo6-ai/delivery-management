<?php

namespace Modules\Inventory\Entities;

use Illuminate\Database\Eloquent\Model;

class ProductSale extends Model
{
    protected $fillable = [];

    public $table = 'product_sales';
}
