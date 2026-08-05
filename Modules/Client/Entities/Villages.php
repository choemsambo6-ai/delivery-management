<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Villages extends Model
{
    use HasFactory;

    protected $table = 'villages';

    public $timestamps = false;

    protected $fillable = [];

    public static function getName($id)
    {

        $V = Villages::where('village_id', $id)->first();
        if ($V) {
            return $V;
        }

        return '';
    }
}
