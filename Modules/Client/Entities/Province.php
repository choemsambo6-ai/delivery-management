<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $table = 'provinces';

    public $timestamps = false;

    protected $fillable = [];

    public static function getName($id)
    {
        $P = Province::where('province_id', $id)->first();
        if ($P) {
            return $P;

        }

        return '';
    }
}
