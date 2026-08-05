<?php

namespace Modules\Property\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Branch\Entities\Branch;
class PropertyStockTmpModel extends Model
{
    protected $table="property_stock_tmp";
    protected $fillable = [];

    public function get_branch(){
        return $this->hasOne(Branch::class,'id','branch_id')->select(['id','name as branch']);
    }
    
}