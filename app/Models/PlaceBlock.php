<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlaceBlock extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'place_key',
        'place_name',
        'created_by',
    ];
}
