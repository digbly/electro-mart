<?php

namespace Modules\Ecommerce\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Ecommerce\Enums\OrderStatus;
use Modules\Ecommerce\Enums\PaymentStatus;
use Modules\Ecommerce\Models\Order;
use Modules\Ecommerce\Models\Variant;
use Modules\Ecommerce\Payments\PaymentManager;
use Modules\Ecommerce\Services\CouponService;
use Modules\Ecommerce\Services\InventoryService;
use Modules\Ecommerce\Services\OrderNotifier;
use Modules\Ecommerce\Services\ShippingService;
use Modules\Ecommerce\Services\TaxService;
use Modules\Ecommerce\Support\CommerceException;

class PlaceOrder
{
    public function __construct(
        protected CouponService $coupons,
        protected PaymentManager $payments,
        protected InventoryService $inventory,
        protected ShippingService $shipping,
        protected TaxService $tax,
        protected OrderNotifier $notifier
    ) {}

    /**
     * Reserve stock and coupon usage and snapshot the order in one transaction.
     * Prices always come from the database, never from the caller.
     *
     * @param  array<string, int>  $lines  quantity keyed by variant id
     * @param  array<string, mixed>  $customer
     */
    public function handle(
        ?string $userId,
        array $lines,
        string $paymentMethodId,
        array $customer,
        ?string $couponCode = null,
        ?string $guestToken = null
    ): Order {
        if ($lines === []) {
            throw CommerceException::make('cart_empty');
        }

        $method = $this->payments->findAvailable($paymentMethodId);

        return DB::transaction(function () use ($userId, $lines, $method, $customer, $couponCode, $guestToken): Order {
            // A stable lock order keeps two concurrent orders from deadlocking.
            ksort($lines);

            $variants = Variant::query()
                ->with(['product.translations', 'product.categories'])
                ->whereIn('id', array_keys($lines))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $items = [];
            $sold = [];
            $couponLines = [];
            $subtotal = 0;
            $quantity = 0;

            foreach ($lines as $variantId => $quantityLine) {
                $variant = $variants->get($variantId);

                if ($quantityLine < 1) {
                    throw CommerceException::make('quantity_invalid');
                }

                if (! $variant || ! $variant->isPurchasable()) {
                    throw CommerceException::make('variant_unavailable');
                }

                // Stock is decremented through the ledger once the order row exists.
                if (! $variant->allow_backorder && $variant->stock < $quantityLine) {
                    throw CommerceException::make('out_of_stock', ['name' => $variant->product->displayName()]);
                }

                $total = $variant->price * $quantityLine;
                $subtotal += $total;
                $quantity += $quantityLine;
                $sold[] = [$variant, $quantityLine];

                $couponLines[] = [
                    'variant_id' => $variant->id,
                    'product_id' => $variant->product_id,
                    'category_ids' => $variant->product->categories->pluck('id')->all(),
                    'unit_price' => $variant->price,
                    'quantity' => $quantityLine,
                ];

                $items[] = [
                    'variant_id' => $variant->id,
                    'product_name' => $variant->product->displayName(),
                    'variant_label' => $variant->label() ?: null,
                    'sku' => $variant->sku,
                    'unit_price' => $variant->price,
                    'quantity' => $quantityLine,
                    'total' => $total,
                ];
            }

            $coupon = null;
            $discount = 0;

            if (blank($couponCode)) {
                $auto = $this->coupons->autoCoupons($userId, $subtotal, $couponLines);

                if ($auto !== []) {
                    $couponCode = $auto[0]->code;
                }
            }

            if (filled($couponCode)) {
                [$coupon, $discount] = $this->coupons->resolve(
                    $couponCode,
                    $subtotal,
                    $userId,
                    lock: true,
                    lines: $couponLines
                );
            }

            $country = $customer['shipping_country'] ?? null;
            $region = $customer['shipping_region'] ?? null;
            $shippingQuote = null;

            if (filled($customer['shipping_rate_id'] ?? null)) {
                $rate = $this->shipping->ratesFor($country, $region, $subtotal, $quantity)
                    ->firstWhere('id', $customer['shipping_rate_id']);

                if (! $rate) {
                    throw CommerceException::make('shipping_unavailable');
                }

                $shippingQuote = [
                    'rate_id' => $rate->id,
                    'zone_id' => $rate->zone_id,
                    'name' => $rate->name,
                    'type' => $rate->type,
                    'amount' => $this->shipping->amountFor($rate, $quantity),
                ];
            } else {
                $shippingQuote = $this->shipping->quote($country, $region, $subtotal, $quantity);
            }

            $shippingTotal = $coupon?->free_shipping ? 0 : (int) ($shippingQuote['amount'] ?? 0);
            $taxable = max(0, $subtotal - $discount);
            $inclusive = ($rates = $this->tax->ratesFor($country, $region))->isNotEmpty()
                && $rates->every(fn ($rate) => $rate->is_inclusive);
            $tax = $this->tax->calculate($taxable, $country, $region, $inclusive);
            $taxTotal = $tax['total'];
            $total = $taxable + $shippingTotal + ($inclusive ? 0 : $taxTotal);
            $free = $total === 0;

            $order = Order::query()->create([
                'number' => 'ORD-'.now()->format('ymd').'-'.Str::upper(Str::random(8)),
                'user_id' => $userId,
                'guest_token' => $guestToken,
                'status' => OrderStatus::Pending,
                'payment_status' => $free ? PaymentStatus::Paid : PaymentStatus::Unpaid,
                'paid_at' => $free ? now() : null,
                'payment_method_id' => $method->id,
                'payment_method' => $method->driver,
                'payment_method_name' => $method->displayName(),
                'currency' => config('ecommerce.currency'),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_total' => $shippingTotal,
                'tax_total' => $taxTotal,
                'total' => $total,
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'customer_name' => $customer['customer_name'],
                'customer_email' => $customer['customer_email'],
                'customer_phone' => $customer['customer_phone'] ?? null,
                'customer_address' => $customer['customer_address'] ?? null,
                'shipping_country' => $country,
                'shipping_region' => $region,
                'shipping_city' => $customer['shipping_city'] ?? null,
                'shipping_postcode' => $customer['shipping_postcode'] ?? null,
                'shipping_zone_id' => $shippingQuote['zone_id'] ?? null,
                'shipping_rate_id' => $shippingQuote['rate_id'] ?? null,
                'shipping_method' => $shippingQuote['name'] ?? null,
                'note' => $customer['note'] ?? null,
            ]);

            $order->items()->createMany($items);

            foreach ($sold as [$variant, $soldQuantity]) {
                $this->inventory->recordSale($variant, $soldQuantity, $order);
            }

            if ($tax['lines'] !== []) {
                $order->taxLines()->createMany($tax['lines']);
            }

            if ($coupon !== null) {
                $coupon->increment('used_count');
                $this->coupons->recordUsage($coupon, $userId, $order->getKey(), $discount);
            }

            DB::afterCommit(fn () => $this->notifier->orderPlaced($order));

            do_action('ecommerce.order.placed', $order);

            return $order;
        });
    }
}
