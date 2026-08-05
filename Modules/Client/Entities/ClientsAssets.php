<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Model;

class ClientsAssets extends Model
{
    protected $table = 'clients_assets';

    public $timestamps = false;

    protected $fillable = [];
}
