<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class StaffClearPaymentDetail extends Model
{
    protected $fillable = [];

    public $table = 'staff_clear_payment_detail';

    public function charges()
    {
        return $this->hasMany(LoanProductLinkedCharge::class, 'loan_product_id', 'id');
    }
}
