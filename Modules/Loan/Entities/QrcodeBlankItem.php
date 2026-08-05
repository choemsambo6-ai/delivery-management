<?php

namespace Modules\Loan\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class QrcodeBlankItem extends Model
{
    protected $fillable = [];
    public $table = "qrcode_blankitem";
}