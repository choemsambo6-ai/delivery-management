<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;

class DeliveryProduct extends Model
{
    protected $fillable = [];
    public $table = "delivery_products";
    public function charges()
    {
        return $this->hasMany(LoanProductLinkedCharge::class, 'loan_product_id', 'id');
    }
}
