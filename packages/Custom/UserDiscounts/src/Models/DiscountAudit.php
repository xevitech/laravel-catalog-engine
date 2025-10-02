<?php

namespace Custom\UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountAudit extends Model
{
    protected $fillable = ['user_id', 'discount_id', 'action', 'applied_percentage'];
}
