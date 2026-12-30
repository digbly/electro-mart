@extends('auth::layouts.auth')

@php
    $hasToken = ! empty($token);
    $title = $hasToken ? __('frontend.auth_reset_title') : __('frontend.auth_invalid_reset_link');
    $subtitle = $hasToken ? __('frontend.auth_reset_subtitle') : null;
@endphp

@section('auth_content')
    @if (! $hasToken)
        <p class="text-center text-sm leading-6 text-slate-600">
            {{ __('frontend.auth_invalid_reset_link_desc') }}
        </p>

        <div class="pt-5 text-center">
            <a href="{{ home_url('forgot-password') }}" class="text-sm font-semibold text-brand-red hover:underline">
                {{ __('frontend.auth_request_new_link') }}
            </a>
        </div>
    @else
        <form method="POST" action="{{ home_url('reset-password') }}" class="space-y-4" novalidate>
            @csrf

            <input type="hidden" name="token" value="{{ old('token', $token) }}">

            @include('auth::partials.field', [
                'name' => 'email',
                'label' => __('frontend.auth_email_label'),
                'type' => 'email',
                'value' => $email ?? '',
                'autocomplete' => 'email',
                'required' => true,
            ])

            @include('auth::partials.password-field', [
                'name' => 'password',
                'label' => __('frontend.auth_password_label'),
                'autocomplete' => 'new-password',
                'required' => true,
            ])

            @include('auth::partials.password-field', [
                'name' => 'password_confirmation',
                'label' => __('frontend.auth_confirm_password_label'),
                'autocomplete' => 'new-password',
                'required' => true,
            ])

            <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-red px-4 py-3 text-sm font-bold text-white transition-colors hover:bg-brand-red-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
            >
                {{ __('frontend.auth_reset_submit') }}
            </button>
        </form>

        <div class="mt-4 text-center">
            <a
                href="{{ home_url('login') }}"
                class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-brand-navy transition-colors hover:text-brand-red"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                {{ __('frontend.auth_cancel_login') }}
            </a>
        </div>
    @endif
@endsection
