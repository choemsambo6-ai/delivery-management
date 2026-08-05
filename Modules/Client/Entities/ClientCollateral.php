<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Loan\Entities\LoanCollateralType;

class ClientCollateral extends Model
{
    protected $fillable = [];

    public $table = 'loan_collateral';

    public function collateral_type()
    {
        return $this->hasOne(LoanCollateralType::class, 'id', 'loan_collateral_type_id');
    }
}
