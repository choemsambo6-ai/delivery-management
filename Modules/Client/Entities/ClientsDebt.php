<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Model;

class ClientsDebt extends Model
{
    protected $table = 'clients_debt';

    public $timestamps = false;

    protected $fillable = [];
}
