<?php

namespace Modules\Franchises\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class Franchises extends Model
{
    protected $table = 'franchises';

    public function users()
    {
        return $this->hasMany(User::class, 'franchises_id', 'id');
    }
}
