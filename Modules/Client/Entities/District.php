<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $table = 'districts';

    public $timestamps = false;

    protected $fillable = [];

    public static function getName($id)
    {
        $D = District::where('district_id', $id)->first();
        if ($D) {
            return $D;
        }

        return '';
    }
}
