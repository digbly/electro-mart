<?php

namespace Modules\Ecommerce\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Modules\Ecommerce\Models\Product;
use Modules\Ecommerce\Models\ProductTranslation;
use Modules\Ecommerce\Models\Variant;
use Modules\Ecommerce\Support\Money;
use Throwable;

class ProductCsvService
{
    public const COLUMNS = [
        'product_id', 'status', 'name', 'slug', 'brand', 'sku',
        'price', 'compare_at_price', 'stock', 'is_active',
    ];

    /**
     * Export products and their variants as CSV.
     *
     * @param  iterable<int, Product>  $products
     */
    public function export(iterable $products): string
    {
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, self::COLUMNS, ',', '"', '');

        foreach ($products as $product) {
            $translation = $product->translations->firstWhere('locale', app('translator')->getLocale())
                ?? $product->translations->first();

            $base = [
                'product_id' => $product->getKey(),
                'status' => $product->status,
                'name' => $this->neutralize((string) ($translation?->name ?? '')),
                'slug' => $this->neutralize((string) ($translation?->slug ?? '')),
                'brand' => $this->neutralize((string) ($product->brand ?? '')),
            ];

            $variants = $product->variants;

            if ($variants->isEmpty()) {
                fputcsv($handle, array_merge($base, [
                    'sku' => '',
                    'price' => '',
                    'compare_at_price' => '',
                    'stock' => '',
                    'is_active' => '',
                ]), ',', '"', '');

                continue;
            }

            foreach ($variants as $variant) {
                fputcsv($handle, array_merge($base, [
                    'sku' => $this->neutralize((string) ($variant->sku ?? '')),
                    'price' => Money::toDecimal($variant->price),
                    'compare_at_price' => Money::toDecimal($variant->compare_at_price),
                    'stock' => (string) $variant->stock,
                    'is_active' => $variant->is_active ? '1' : '0',
                ]), ',', '"', '');
            }
        }

        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    /**
     * Import products and variants from CSV, one row per variant.
     *
     * @return array{created: int, updated: int, skipped: int, errors: list<string>}
     */
    public function import(string $csv): array
    {
        $summary = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $csv);
        rewind($handle);

        $headerRow = fgetcsv($handle, null, ',', '"', '');

        if ($headerRow === false || $headerRow === [null]) {
            fclose($handle);

            return ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => ['CSV is empty.']];
        }

        $headers = array_map(function ($value): string {
            return strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $value)));
        }, $headerRow);

        if (! in_array('product_id', $headers, true) && ! in_array('sku', $headers, true) && ! in_array('name', $headers, true)) {
            fclose($handle);

            return ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => ['CSV header must include product_id, sku or name.']];
        }

        $line = 1;

        while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
            $line++;

            if ($values === [null] || implode('', array_map('trim', array_map('strval', $values))) === '') {
                continue;
            }

            $row = [];

            foreach ($headers as $index => $header) {
                if ($header !== '') {
                    $row[$header] = trim((string) ($values[$index] ?? ''));
                }
            }

            try {
                $result = DB::transaction(fn (): string => $this->importRow($row));

                if ($result === 'created') {
                    $summary['created']++;
                } else {
                    $summary['updated']++;
                }
            } catch (Throwable $exception) {
                $summary['skipped']++;
                $summary['errors'][] = "Row {$line}: {$exception->getMessage()}";
            }
        }

        fclose($handle);

        return $summary;
    }

    /**
     * @param  array<string, string>  $row
     */
    protected function importRow(array $row): string
    {
        $productId = $row['product_id'] ?? '';
        $sku = $row['sku'] ?? '';
        $name = $row['name'] ?? '';
        $status = strtolower($row['status'] ?? '');

        if (! in_array($status, ['', Product::STATUS_DRAFT, Product::STATUS_PUBLISHED], true)) {
            throw new InvalidArgumentException("Invalid status [{$status}].");
        }

        $price = $this->parseMoney($row['price'] ?? '', 'price');
        $compareAtPrice = $this->parseMoney($row['compare_at_price'] ?? '', 'compare_at_price');

        $stock = null;

        if (($row['stock'] ?? '') !== '') {
            if (! preg_match('/^\d+$/', $row['stock'])) {
                throw new InvalidArgumentException("Invalid stock [{$row['stock']}].");
            }

            $stock = (int) $row['stock'];
        }

        $isActive = $this->parseBool($row['is_active'] ?? '');

        $product = null;
        $variant = null;

        if ($sku !== '') {
            $variant = Variant::query()->where('sku', $sku)->first();

            if ($variant !== null) {
                if ($productId !== '' && $productId !== (string) $variant->product_id) {
                    throw new InvalidArgumentException("SKU [{$sku}] belongs to another product.");
                }

                $product = Product::query()->findOrFail($variant->product_id);
            } elseif ($productId !== '') {
                $product = Product::query()->find($productId);

                if ($product === null) {
                    throw new InvalidArgumentException("Product [{$productId}] not found.");
                }
            }
        } elseif ($productId !== '') {
            $product = Product::query()->find($productId);

            if ($product === null) {
                throw new InvalidArgumentException("Product [{$productId}] not found.");
            }

            $variant = $product->variants()->first();
        }

        $creating = $product === null;

        if ($creating) {
            if ($name === '') {
                throw new InvalidArgumentException('Name is required when creating a product.');
            }

            $product = Product::query()->create([
                'status' => $status !== '' ? $status : Product::STATUS_DRAFT,
                'brand' => $this->nullable($row['brand'] ?? null),
            ]);
        } elseif (! $variant || ($variant instanceof Variant && ! $variant->exists)) {
            // Existing product with a new SKU: create the variant, update the product.
            if (array_key_exists('status', $row) && $status !== '') {
                $product->status = $status;
            }

            if (array_key_exists('brand', $row)) {
                $product->brand = $this->nullable($row['brand']);
            }

            $product->save();
        } else {
            if (array_key_exists('status', $row) && $status !== '') {
                $product->status = $status;
            }

            if (array_key_exists('brand', $row)) {
                $product->brand = $this->nullable($row['brand']);
            }

            $product->save();
        }

        $locale = $row['locale'] ?? app('translator')->getLocale();
        $translation = $product->translations()->where('locale', $locale)->first();

        if ($name === '' && $translation === null) {
            throw new InvalidArgumentException('Name is required when creating a product translation.');
        }

        $slugInput = $row['slug'] ?? '';

        if ($translation === null) {
            $baseSlug = $slugInput !== '' ? $slugInput : Str::slug($name);
            $slug = $this->uniqueSlug($locale, $baseSlug ?: 'product', $product->getKey());

            $product->translations()->create([
                'locale' => $locale,
                'name' => $name,
                'slug' => $slug,
            ]);
        } else {
            if ($name !== '') {
                $translation->name = $name;
            }

            if ($slugInput !== '' && $slugInput !== $translation->slug) {
                $translation->slug = $this->uniqueSlug($locale, $slugInput, $product->getKey(), $translation->getKey());
            }

            $translation->save();
        }

        if ($variant === null || ! $variant->exists) {
            if ($price === null) {
                throw new InvalidArgumentException('Price is required for a new variant.');
            }

            $product->variants()->create([
                'sku' => $sku !== '' ? $sku : null,
                'options' => [],
                'price' => $price,
                'compare_at_price' => $compareAtPrice,
                'stock' => $stock ?? 0,
                'is_active' => $isActive ?? true,
                'position' => $product->variants()->count(),
            ]);
        } else {
            if ($price !== null) {
                $variant->price = $price;
            }

            if (array_key_exists('compare_at_price', $row)) {
                $variant->compare_at_price = $compareAtPrice;
            }

            if ($stock !== null) {
                $variant->stock = $stock;
            }

            if ($isActive !== null) {
                $variant->is_active = $isActive;
            }

            $variant->save();
        }

        return $creating ? 'created' : 'updated';
    }

    protected function parseMoney(string $value, string $field): ?int
    {
        if ($value === '') {
            return null;
        }

        try {
            return Money::toCents($value);
        } catch (InvalidArgumentException) {
            throw new InvalidArgumentException("Invalid {$field} [{$value}].");
        }
    }

    protected function parseBool(string $value): ?bool
    {
        if ($value === '') {
            return null;
        }

        $normalized = strtolower($value);

        if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
            return true;
        }

        if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
            return false;
        }

        throw new InvalidArgumentException("Invalid is_active [{$value}].");
    }

    protected function nullable(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /** Prevent spreadsheet formula injection in exported text cells. */
    protected function neutralize(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }

    protected function uniqueSlug(string $locale, string $base, string $productId, ?int $ignoreTranslationId = null): string
    {
        $base = Str::slug($base) ?: 'product';
        $slug = $base;
        $counter = 1;

        while (ProductTranslation::query()
            ->where('locale', $locale)
            ->where('slug', $slug)
            ->when($ignoreTranslationId, fn ($query) => $query->whereKeyNot($ignoreTranslationId))
            ->where('product_id', '!=', $productId)
            ->exists()) {
            $slug = $base.'-'.(++$counter);
        }

        return $slug;
    }
}
