<?php

namespace Custom\UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Discount extends Model
{
    protected $fillable = ['name', 'percentage', 'active', 'usage_limit', 'expires_at'];

    protected $casts = [
        'active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    // Relation to user discounts
    public function userDiscounts(): HasMany
    {
        return $this->hasMany(UserDiscount::class);
    }

    // Check if discount is valid (active and not expired)
    public function isValid(): bool
    {
        return $this->active && (is_null($this->expires_at) || $this->expires_at->isFuture());
    }
}
