<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class ShopClearPaymentDetail extends Model
{
    protected $fillable = [];

    public $table = 'shop_clear_payment_detail';

    public function charges()
    {
        return $this->hasMany(LoanProductLinkedCharge::class, 'loan_product_id', 'id');
    }
}
