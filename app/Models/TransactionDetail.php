<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'game_account_id',
        'food_sent',
        'wood_sent',
        'stone_sent',
        'gold_sent',
        'food_received',
        'wood_received',
        'stone_received',
        'gold_received',
        'total_trips',
    ];

    protected $casts = [
        'food_sent' => 'integer',
        'wood_sent' => 'integer',
        'stone_sent' => 'integer',
        'gold_sent' => 'integer',
        'food_received' => 'integer',
        'wood_received' => 'integer',
        'stone_received' => 'integer',
        'gold_received' => 'integer',
        'total_trips' => 'integer',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function gameAccount(): BelongsTo
    {
        return $this->belongsTo(GameAccount::class);
    }
}
