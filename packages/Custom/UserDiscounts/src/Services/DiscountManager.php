<?php

namespace Custom\UserDiscounts\Services;

use Custom\UserDiscounts\Models\Discount;
use Custom\UserDiscounts\Models\UserDiscount;
use Custom\UserDiscounts\Models\DiscountAudit;
use Illuminate\Support\Facades\DB;

class DiscountManager
{
    // Assign a discount to a user
    public function assign($user, Discount $discount)
    {
        $userDiscount = UserDiscount::firstOrCreate([
            'user_id' => $user->id,
            'discount_id' => $discount->id,
        ]);

        // Log the action
        DiscountAudit::create([
            'user_id' => $user->id,
            'discount_id' => $discount->id,
            'action' => 'assigned',
        ]);

        return $userDiscount;
    }

    // Revoke a discount from a user
    public function revoke($user, Discount $discount)
    {
        $userDiscount = UserDiscount::where('user_id', $user->id)
                                     ->where('discount_id', $discount->id)
                                     ->first();

        if ($userDiscount) {
            $userDiscount->delete();

            // Log the action
            DiscountAudit::create([
                'user_id' => $user->id,
                'discount_id' => $discount->id,
                'action' => 'revoked',
            ]);
        }
    }

    // Get all eligible discounts for a user
    public function eligibleFor($user)
    {
        $eligible = UserDiscount::with('discount')
            ->where('user_id', $user->id)
            ->get()
            ->filter(fn($ud) => $ud->canUse());

        if (config('user_discounts.stacking_order') === 'highest_first') {
            return $eligible->sortByDesc(fn($ud) => $ud->discount->percentage);
        }

        return $eligible->sortBy(fn($ud) => $ud->discount->percentage);
    }

    // Apply eligible discounts to an amount
    public function apply($user, $amount)
    {
        $totalDiscount = 0;

        DB::transaction(function () use ($user, &$amount, &$totalDiscount) {
            $eligible = $this->eligibleFor($user);

            foreach ($eligible as $ud) {
                $discountValue = $amount * ($ud->discount->percentage / 100);

                // Apply rounding
                $rounding = config('user_discounts.rounding', 'ceil');
                $discountValue = match($rounding) {
                    'floor' => floor($discountValue),
                    'round' => round($discountValue),
                    default => ceil($discountValue),
                };

                // Reduce amount
                $amount -= $discountValue;
                $totalDiscount += $discountValue;

                // Increment usage safely
                $ud->increment('used_count');

                // Log the applied discount
                DiscountAudit::create([
                    'user_id' => $user->id,
                    'discount_id' => $ud->discount->id,
                    'action' => 'applied',
                    'applied_percentage' => $discountValue,
                ]);

                // Stop if max percentage cap reached
                $maxCap = config('user_discounts.max_percentage_cap');
                if ($totalDiscount >= $amount * $maxCap / 100) {
                    break;
                }
            }
        });

        return $totalDiscount;
    }
}
