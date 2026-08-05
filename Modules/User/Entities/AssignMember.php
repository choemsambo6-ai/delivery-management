<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;

class AssignMember extends Model
{
    protected $table = 'assign_member';

    public $timestamps = false;

    protected $fillable = [];
}
