<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kingdom extends Model
{
    protected $fillable = [
        'name',
        'color_hex',
        'description',
    ];

    public function gameAccounts(): HasMany
    {
        return $this->hasMany(GameAccount::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
