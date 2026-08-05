<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;

class UserToken extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['user_id', 'token', 'device_name'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
