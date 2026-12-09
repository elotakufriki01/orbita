<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlaceFavorite extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'place_key',
        'place_name',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
