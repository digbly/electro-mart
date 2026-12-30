@extends('auth::layouts.auth')

@php
    $title = __('frontend.auth_login_title');
    $subtitle = __('frontend.auth_login_subtitle');
@endphp

@section('auth_content')
    <form method="POST" action="{{ home_url('login') }}" class="space-y-4" novalidate>
        @csrf

        <input type="hidden" name="redirect" value="{{ old('redirect', $redirect ?? '') }}">

        @include('auth::partials.field', [
            'name' => 'email',
            'label' => __('frontend.auth_email_label'),
            'type' => 'email',
            'autocomplete' => 'email',
            'required' => true,
        ])

        @include('auth::partials.password-field', [
            'name' => 'password',
            'label' => __('frontend.auth_password_label'),
            'autocomplete' => 'current-password',
            'required' => true,
        ])

        <div class="flex flex-wrap items-center justify-between gap-3">
            <label for="auth-remember" class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                <input type="hidden" name="remember" value="0">
                <input
                    id="auth-remember"
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked((bool) old('remember', true))
                    class="h-4 w-4 rounded border-slate-300 text-brand-red focus:ring-brand-red"
                >
                <span>{{ __('frontend.auth_remember') }}</span>
            </label>

            <a href="{{ home_url('forgot-password') }}" class="text-xs font-semibold text-brand-red hover:underline">
                {{ __('frontend.auth_forgot_link') }}
            </a>
        </div>

        @do_action('auth.login.form')

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-red px-4 py-3 text-sm font-bold text-white transition-colors hover:bg-brand-red-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
        >
            {{ __('frontend.auth_sign_in') }}
        </button>
    </form>

    @if (! empty($providers))
        <div class="mt-6">
            <p class="mb-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                {{ __('frontend.auth_or_continue_with') }}
            </p>
            <div class="grid grid-cols-2 gap-3">
                @foreach ($providers as $provider)
                    @php
                        $providerParams = ['driver' => $provider['value']];
                        if (! empty($redirect)) {
                            $providerParams['redirect'] = $redirect;
                        }
                    @endphp
                    <a
                        href="{{ route('social.redirect', $providerParams) }}"
                        class="inline-flex justify-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50"
                    >
                        {{ $provider['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <p class="mt-5 text-center text-sm text-slate-500">
        {{ __('frontend.auth_no_account') }}
        <a href="{{ home_url('register') }}" class="font-semibold text-brand-red hover:underline">{{ __('frontend.auth_create_account') }}</a>
    </p>
@endsection
