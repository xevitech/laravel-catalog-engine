<?php

namespace Custom\UserDiscounts\Tests\Unit;

use Custom\UserDiscounts\Tests\TestCase;
use Custom\UserDiscounts\Models\Discount;

class DiscountManagerTest extends TestCase
{
    public function test_discount_assignment_and_application()
    {
        // Create a test user
        $user = \App\Models\User::factory()->create();

        // Create a discount
        $discount = Discount::create([
            'name' => '10% OFF',
            'percentage' => 10,
            'active' => true
        ]);

        // Assign discount to user
        $manager = app('discounts');
        $manager->assign($user, $discount);

        // Apply discount to amount
        $amount = 100;
        $applied = $manager->apply($user, $amount);

        // Check discount applied
        $this->assertEquals(10, $applied);

        // Check database used_count incremented
        $this->assertDatabaseHas('user_discounts', [
            'user_id' => $user->id,
            'discount_id' => $discount->id,
            'used_count' => 1
        ]);
    }
}
