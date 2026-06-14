<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourcePrice extends Model
{
    protected $fillable = [
        'resource',
        'kingdom_id',
        'price_per_million',
    ];

    protected $casts = [
        'price_per_million' => 'decimal:2',
    ];

    public function kingdom(): BelongsTo
    {
        return $this->belongsTo(Kingdom::class);
    }

    /**
     * Get price for a resource, optionally scoped to a kingdom.
     * Falls back to global price (kingdom_id = null) if no kingdom-specific price exists.
     */
    public static function getPrice(string $resource, ?int $kingdomId = null): float
    {
        // Try kingdom-specific price first
        if ($kingdomId) {
            $price = self::where('resource', strtolower($resource))
                ->where('kingdom_id', $kingdomId)
                ->first();
            if ($price) {
                return (float) $price->price_per_million;
            }
        }

        // Fall back to global price (kingdom_id IS NULL)
        $global = self::where('resource', strtolower($resource))
            ->whereNull('kingdom_id')
            ->first();
        return $global ? (float) $global->price_per_million : 0.0;
    }

    /**
     * Get all 4 prices as array, for a given kingdom (with global fallback).
     */
    public static function getPricesForKingdom(?int $kingdomId = null): array
    {
        return [
            'food'  => self::getPrice('food',  $kingdomId),
            'wood'  => self::getPrice('wood',  $kingdomId),
            'stone' => self::getPrice('stone', $kingdomId),
            'gold'  => self::getPrice('gold',  $kingdomId),
        ];
    }
}
