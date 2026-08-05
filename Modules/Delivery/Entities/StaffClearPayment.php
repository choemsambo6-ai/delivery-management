<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class StaffClearPayment extends Model
{
    protected $fillable = [];

    public $table = 'staff_clear_payment';

    public function charges()
    {
        return $this->hasMany(LoanProductLinkedCharge::class, 'loan_product_id', 'id');
    }
}
