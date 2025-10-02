<?php

namespace Custom\UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDiscount extends Model
{
    protected $fillable = ['user_id', 'discount_id', 'used_count'];

    // Relation to user
    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model'));
    }

    // Relation to discount
    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class);
    }

    // Check if discount can still be used
    public function canUse(): bool
    {
        return $this->discount->isValid() &&
               (is_null($this->discount->usage_limit) || $this->used_count < $this->discount->usage_limit);
    }
}
