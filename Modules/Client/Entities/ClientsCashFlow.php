<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Model;

class ClientsCashFlow extends Model
{
    protected $table = 'clients_cash_flow';

    public $timestamps = false;

    protected $fillable = [];
}
