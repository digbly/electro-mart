<?php

namespace Modules\Ecommerce\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Ecommerce\Enums\OrderStatus;
use Modules\Ecommerce\Enums\PaymentStatus;
use Modules\Ecommerce\Models\Order;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = 1000;

        return [
            'number' => 'ORD-'.now()->format('ymd').'-'.Str::upper(Str::random(8)),
            'user_id' => null,
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
            'payment_method_id' => null,
            'payment_method' => 'cod',
            'payment_method_name' => 'Cash on delivery',
            'currency' => config('ecommerce.currency', 'USD'),
            'subtotal' => $subtotal,
            'discount' => 0,
            'total' => $subtotal,
            'coupon_id' => null,
            'coupon_code' => null,
            'customer_name' => 'Demo Customer',
            'customer_email' => 'customer@example.com',
            'customer_phone' => null,
            'customer_address' => null,
            'note' => null,
            'paid_at' => null,
            'cancelled_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => PaymentStatus::Paid,
            'paid_at' => now(),
        ]);
    }

    public function confirmed(): static
    {
        return $this->state(fn () => ['status' => OrderStatus::Confirmed]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => OrderStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }
}
