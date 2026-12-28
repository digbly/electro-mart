<?php

namespace Modules\Ecommerce\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasUuids;

    protected $table = 'ecommerce_carts';

    protected $fillable = ['user_id', 'guest_token', 'coupon_code'];

    public function scopeGuest($query)
    {
        return $query->whereNotNull('guest_token');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }
}
