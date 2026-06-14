<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'created_by',
        'to_name',
        'notes',
        'sent_at',
        'total_food_sent',
        'total_wood_sent',
        'total_stone_sent',
        'total_gold_sent',
        'total_food_received',
        'total_wood_received',
        'total_stone_received',
        'total_gold_received',
        'total_estimated_value',
    ];

    protected $casts = [
        'total_food_sent' => 'integer',
        'total_wood_sent' => 'integer',
        'total_stone_sent' => 'integer',
        'total_gold_sent' => 'integer',
        'total_food_received' => 'integer',
        'total_wood_received' => 'integer',
        'total_stone_received' => 'integer',
        'total_gold_received' => 'integer',
        'total_estimated_value' => 'decimal:2',
        'sent_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Fallback relationship for compatibility
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(TransactionContribution::class);
    }
}
