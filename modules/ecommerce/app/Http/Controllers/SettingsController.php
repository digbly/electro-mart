<?php

namespace Modules\Ecommerce\Http\Controllers;

use Digbly\Core\Facades\Setting;
use Digbly\Core\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Modules\Ecommerce\Console\CancelExpiredOrders;
use Modules\Ecommerce\Http\Requests\SettingsRequest;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('ecommerce::settings.edit', [
            'title' => __('ecommerce.settings.title'),
            'expiryHours' => Setting::integer('ecommerce_unpaid_expiry_hours', CancelExpiredOrders::MIN_HOURS),
            'offlineExpiryHours' => Setting::integer('ecommerce_offline_expiry_hours', 0),
        ]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        Setting::set('ecommerce_unpaid_expiry_hours', (string) $request->validated('ecommerce_unpaid_expiry_hours'));
        Setting::set('ecommerce_offline_expiry_hours', (string) ($request->validated('ecommerce_offline_expiry_hours') ?? 0));

        return back()->with('success', __('ecommerce.notices.updated'));
    }
}
