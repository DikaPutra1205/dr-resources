<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameAccount extends Model
{
    protected $fillable = [
        'user_id',
        'kingdom_id',
        'kingdom',
        'name',
        'type',
        'trading_post_level',
        'storehouse_level',
        'notes',
    ];

    public function kingdom(): BelongsTo
    {
        return $this->belongsTo(Kingdom::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resourceStock(): HasOne
    {
        return $this->hasOne(ResourceStock::class);
    }



    public function getTradingPostConfig()
    {
        return TradingPostConfig::where('level', $this->trading_post_level)->first();
    }

    public function getStorehouseConfig()
    {
        return StorehouseConfig::where('level', $this->storehouse_level)->first();
    }

    /**
     * Scope query to accounts visible to user (all accounts are visible to all users)
     */
    public function scopeVisibleTo($query, $user)
    {
        return $query;
    }
}
