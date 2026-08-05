<?php

namespace Modules\Branch\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Franchises\Entities\Franchises;

class Branch extends Model
{
    protected $table = 'branches';

    public function users()
    {
        return $this->hasMany(BranchUser::class, 'branch_id', 'id');
    }

    public function franchise()
    {
        return $this->hasOne(Franchises::class, 'id', 'franchises_id');

    }
}
