<?php

namespace Modules\User\Entities;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Modules\Branch\Entities\Branch;
use Modules\Loan\Entities\Loan;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guard_name = 'web';

    protected $fillable = [
        'email', 'password', 'first_name',
        'last_name', 'staff_code', 'username', 'enable_google2fa',
        'google2fa_secret', 'phone', 'address', 'city', 'gender',
        'api_token', 'notes', 'branch_id', 'franchises_id', 'email_verified_at',
        'last_login', 'is_allow_full', 'photo', 'id_code', 'dob', 'bank_name', 'bank_acc_number',
        'bank_acc_name', 'province_id', 'district_id', 'commune_id', 'village_id', 'auto_num', 'amount_commission', 'client_id','percentage',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token', 'google2fa_secret', 'api_token',
    ];

    protected $appends = [
        'full_name',
    ];

    public function tokens()
    {
        return $this->hasMany(UserToken::class);
    }

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class, 'loan_officer_id');
    }

    public function getFullNameAttribute()
    {
        return $this->first_name.' '.$this->last_name;
    }

    public function branch()
    {
        return $this->hasOne(Branch::class, 'id', 'branch_id');
    }
}
