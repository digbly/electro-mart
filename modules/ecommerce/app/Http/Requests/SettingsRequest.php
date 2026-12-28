<?php

namespace Modules\Ecommerce\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Ecommerce\Console\CancelExpiredOrders;

class SettingsRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ecommerce_unpaid_expiry_hours' => ['required', 'integer', 'min:'.CancelExpiredOrders::MIN_HOURS, 'max:720'],
            'ecommerce_offline_expiry_hours' => ['nullable', 'integer', 'min:0', 'max:720'],
        ];
    }
}
