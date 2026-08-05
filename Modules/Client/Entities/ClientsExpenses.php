<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Model;

class ClientsExpenses extends Model
{
    protected $table = 'clients_expenses';

    public $timestamps = false;

    protected $fillable = [];
}
