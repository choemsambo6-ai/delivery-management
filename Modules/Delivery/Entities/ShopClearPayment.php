<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class ShopClearPayment extends Model
{
    protected $fillable = [];

    public $table = 'shop_clear_payment';

    public function charges()
    {
        return $this->hasMany(LoanProductLinkedCharge::class, 'loan_product_id', 'id');
    }
}
