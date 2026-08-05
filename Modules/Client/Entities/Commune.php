<?php

namespace Modules\Client\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    use HasFactory;

    protected $table = 'communes';

    public $timestamps = false;

    protected $fillable = [];

    public static function getName($id)
    {
        $C = Commune::where('commune_id', $id)->first();
        if ($C) {
            return $C;
        }

        return '';
    }
}
