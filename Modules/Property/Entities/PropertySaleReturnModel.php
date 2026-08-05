<?php

namespace Modules\Property\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Branch\Entities\Branch;
use Modules\User\Entities\User;
use Modules\Client\Entities\Client;
class PropertySaleReturnModel extends Model
{
    protected $table="property_sale_return";
    protected $fillable = [];

    public function get_branch(){
        return $this->hasOne(Branch::class,'id','branch_id')->select(['id','name as branch']);
    }
    public function get_biller(){
        return $this->hasOne(User::class,'id','biller_id')->select(['id','first_name','last_name']);
    }
    public function get_customer(){
        return $this->hasOne(Client::class,'id','customer_id')->select(['id','first_name','last_name']);
    }
    
    public function get_sale_status(){
        return $this->hasOne(SaleStatusModel::class,'id','sale_status_id');
    }
    public function get_payment_status(){
        return $this->hasOne(PaymentStatusModel::class,'id','payment_status_id');
    }
    
}