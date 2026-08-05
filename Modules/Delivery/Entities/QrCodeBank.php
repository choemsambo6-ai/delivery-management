<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;

class QrCodeBank extends Model
{
    protected $fillable = [];

    public $table = 'qr_code_bank';
}
