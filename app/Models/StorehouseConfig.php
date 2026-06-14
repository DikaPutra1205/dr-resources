<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorehouseConfig extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'level',
        'food_protection',
        'wood_protection',
        'stone_protection',
        'gold_protection',
    ];

    protected $casts = [
        'level' => 'integer',
        'food_protection' => 'integer',
        'wood_protection' => 'integer',
        'stone_protection' => 'integer',
        'gold_protection' => 'integer',
    ];

    public function getProtection(string $resource): int
    {
        $resource = strtolower($resource);
        return match ($resource) {
            'food' => $this->food_protection,
            'wood' => $this->wood_protection,
            'stone' => $this->stone_protection,
            'gold' => $this->gold_protection,
            default => 0,
        };
    }
}
