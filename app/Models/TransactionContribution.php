<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionContribution extends Model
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
        'tax_rate',
        'total_trips',
        'trip_details',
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
        'tax_rate' => 'decimal:2',
        'total_trips' => 'integer',
        'trip_details' => 'array',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function gameAccount(): BelongsTo
    {
        return $this->belongsTo(GameAccount::class);
    }

    /**
     * Calculate trip breakdown combining all resources.
     */
    public static function calculateTripBreakdown(int $capacity, float $taxRate, int $foodSent, int $woodSent, int $stoneSent, int $goldSent): array
    {
        if ($capacity <= 0) {
            // Fallback: if capacity is 0, put everything in 1 trip
            $resources = [];
            foreach (['food' => $foodSent, 'wood' => $woodSent, 'stone' => $stoneSent, 'gold' => $goldSent] as $res => $sent) {
                if ($sent > 0) {
                    $resources[$res] = [
                        'sent' => $sent,
                        'received' => (int) floor($sent / (1 + $taxRate))
                    ];
                }
            }
            return [
                [
                    'trip' => 1,
                    'resources' => $resources
                ]
            ];
        }

        $netFood = $foodSent / (1 + $taxRate);
        $netWood = $woodSent / (1 + $taxRate);
        $netStone = $stoneSent / (1 + $taxRate);
        $netGold = $goldSent / (1 + $taxRate);

        $tripsFood = (int) ceil($netFood / $capacity);
        $tripsWood = (int) ceil($netWood / $capacity);
        $tripsStone = (int) ceil($netStone / $capacity);
        $tripsGold = (int) ceil($netGold / $capacity);

        $totalTrips = max($tripsFood, $tripsWood, $tripsStone, $tripsGold);
        $tripDetails = [];
        $grossCapacity = (int) round($capacity * (1 + $taxRate));

        for ($t = 1; $t <= $totalTrips; $t++) {
            $resources = [];
            foreach (['food' => $foodSent, 'wood' => $woodSent, 'stone' => $stoneSent, 'gold' => $goldSent] as $res => $totalSent) {
                $sent = min($grossCapacity, max(0, $totalSent - ($t - 1) * $grossCapacity));
                if ($sent > 0) {
                    $received = (int) floor($sent / (1 + $taxRate));
                    $resources[$res] = [
                        'sent' => $sent,
                        'received' => $received
                    ];
                }
            }
            if (!empty($resources)) {
                $tripDetails[] = [
                    'trip' => $t,
                    'resources' => $resources
                ];
            }
        }

        return $tripDetails;
    }
}
