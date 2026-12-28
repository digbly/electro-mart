<?php

namespace Modules\Ecommerce\Services;

use Modules\Ecommerce\Models\ProductPriceHistory;
use Modules\Ecommerce\Models\Variant;

class PriceHistoryService
{
    public function record(Variant $variant, int $oldPrice, int $newPrice, ?string $userId = null): ProductPriceHistory
    {
        return ProductPriceHistory::query()->create([
            'variant_id' => $variant->getKey(),
            'old_price' => $oldPrice,
            'new_price' => $newPrice,
            'changed_by' => $userId,
        ]);
    }

    /**
     * Record a history entry when the new attributes change the variant price.
     *
     * @param  array<string, mixed>  $newAttributes  variant attributes, price in cents
     */
    public function recordVariantChange(Variant $variant, array $newAttributes, ?string $userId = null): ?ProductPriceHistory
    {
        if (! array_key_exists('price', $newAttributes)) {
            return null;
        }

        $oldPrice = (int) ($variant->getOriginal('price') ?? $variant->price);
        $newPrice = (int) $newAttributes['price'];

        if ($oldPrice === $newPrice) {
            return null;
        }

        return $this->record($variant, $oldPrice, $newPrice, $userId);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, ProductPriceHistory>
     */
    public function historyFor(Variant $variant)
    {
        return ProductPriceHistory::query()
            ->where('variant_id', $variant->getKey())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }
}
