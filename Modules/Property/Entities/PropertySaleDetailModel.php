<?php

namespace Modules\Property\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Branch\Entities\Branch;

class PropertySaleDetailModel extends Model
{
    protected $table="property_sale_detail";
    protected $fillable = [];

    public function get_branch(){
        return $this->hasOne(Branch::class,'id','branch_id')->select(['id','name as branch']);
    }

    public function get_property(){
        return $this->hasOne(PropertyStock::class,'id','property_id');
    }
    
}