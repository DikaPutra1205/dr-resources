<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TradingPostConfig extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'level',
        'tax_rate',
        'capacity_per_trip',
    ];

    protected $casts = [
        'level' => 'integer',
        'tax_rate' => 'decimal:4',
        'capacity_per_trip' => 'integer',
    ];
}
