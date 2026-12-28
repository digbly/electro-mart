@extends('admin::layouts.app')

@section('content')
    @include('ecommerce::partials.header')

    <x-ui.card class="p-5">
        <form method="POST" action="{{ route('admin.ecommerce.settings.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <x-ui.input name="ecommerce_unpaid_expiry_hours" type="number" min="25" :label="__('ecommerce.settings.expiry_hours')" :value="$expiryHours" />

            <div>
                <x-ui.input name="ecommerce_offline_expiry_hours" type="number" min="0" max="720" :label="__('ecommerce.settings.offline_expiry_hours')" :value="$offlineExpiryHours" />
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('ecommerce.settings.offline_expiry_hint') }}</p>
            </div>

            <div class="flex justify-end">
                <x-ui.button type="submit">{{ __('ecommerce.actions.save') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
