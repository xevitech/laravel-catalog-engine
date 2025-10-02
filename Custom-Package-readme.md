# User Discounts Laravel Package

## Overview

`User Discounts` is a Laravel 11 package for managing **user-level discounts** with deterministic stacking, usage caps, and audit logging. It provides an easy-to-use interface to assign, revoke, check eligibility, and apply discounts in your Laravel projects.

---

## Installation

### Step 1: Add Package Repository

In your Laravel project's `composer.json`:

```json
"repositories": [
    {
        "type": "path",
        "url": "./packages/Custom/UserDiscounts"
    }
]
```

### Step 2: Require the Package

```bash
composer require custom/user-discounts:@dev
```

### Step 3: Publish Configuration (Optional)

```bash
php artisan vendor:publish --tag=config
```

### Step 4: Run Migrations

```bash
php artisan migrate
```

---

## Configuration

The config file `config/user_discounts.php` contains:

```php
return [
    'stacking_order' => 'highest_first', // highest_first or lowest_first
    'max_percentage_cap' => 50,          // maximum discount % allowed
    'rounding' => 'ceil'                 // ceil, floor, round
];
```

---

## Usage

### Assign a Discount to a User

```php
use Custom\UserDiscounts\Models\Discount;

$discount = Discount::find(1); // Get discount
$user = \App\Models\User::find(1); // Get user

$manager = app('discounts');
$manager->assign($user, $discount);
```

### Revoke a Discount from a User

```php
$manager->revoke($user, $discount);
```

### Get Eligible Discounts

```php
$eligible = $manager->eligibleFor($user);
foreach ($eligible as $ud) {
    echo $ud->discount->name . ' - ' . $ud->discount->percentage . "%
";
}
```

### Apply Discounts to an Amount

```php
$amount = 100;
$totalDiscount = $manager->apply($user, $amount);

echo "Total Discount Applied: $totalDiscount";
```

---

## Database Tables

1. **discounts**

   * `id`, `name`, `percentage`, `active`, `usage_limit`, `expires_at`, `timestamps`

2. **user_discounts**

   * `id`, `user_id`, `discount_id`, `used_count`, `timestamps`

3. **discount_audits**

   * `id`, `user_id`, `discount_id`, `action`, `applied_percentage`, `timestamps`

---

## Models

* `Discount` – stores discount details and validation logic
* `UserDiscount` – links discounts to users, tracks usage
* `DiscountAudit` – logs assigned, revoked, and applied actions

---

## Service: DiscountManager

Provides main functions:

| Method                     | Description                                   |
| -------------------------- | --------------------------------------------- |
| `assign($user, $discount)` | Assign discount to a user                     |
| `revoke($user, $discount)` | Revoke a discount from a user                 |
| `eligibleFor($user)`       | Return list of discounts user is eligible for |
| `apply($user, $amount)`    | Apply eligible discounts to a given amount    |

---

## Events

* `DiscountAssigned` – fired when a discount is assigned
* `DiscountRevoked` – fired when a discount is revoked
* `DiscountApplied` – fired when a discount is applied

*(Events can be hooked into for custom logic.)*

---

## Unit Testing

The package includes unit tests using **Orchestra Testbench**:

```bash
composer require --dev orchestra/testbench
vendor/bin/phpunit
```

Test coverage includes:

* Assigning discounts
* Applying discounts with stacking & rounding
* Usage limit enforcement

---

## Example Flow

```php
$manager = app('discounts');

// Assign discounts
$manager->assign($user, $discount1);
$manager->assign($user, $discount2);

// Check eligible discounts
$eligible = $manager->eligibleFor($user);

// Apply discounts
$totalDiscount = $manager->apply($user, 100);

// Revoke discount
$manager->revoke($user, $discount1);
```

---

## License

MIT License
