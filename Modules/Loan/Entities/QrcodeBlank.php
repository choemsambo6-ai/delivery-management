<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class QrcodeBlank extends Model
{
    protected $fillable = [];
    public $table = "qrcode_blank";
    
}