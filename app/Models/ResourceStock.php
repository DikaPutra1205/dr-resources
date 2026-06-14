<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourceStock extends Model
{
    protected $fillable = [
        'game_account_id',
        'food',
        'wood',
        'stone',
        'gold',
    ];

    protected $casts = [
        'food' => 'integer',
        'wood' => 'integer',
        'stone' => 'integer',
        'gold' => 'integer',
    ];

    public function gameAccount(): BelongsTo
    {
        return $this->belongsTo(GameAccount::class);
    }
}
