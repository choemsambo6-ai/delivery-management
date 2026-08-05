<?php

namespace Modules\Delivery\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class Reason extends Model
{
    protected $fillable = [];

    public $table = 'reason';

    public function created_by()
    {
        return $this->hasOne(User::class, 'id', 'created_by_id');
    }
}
