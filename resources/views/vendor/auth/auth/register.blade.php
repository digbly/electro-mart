@extends('auth::layouts.auth')

@php
    $title = __('frontend.auth_register_title');
    $subtitle = __('frontend.auth_register_subtitle');
@endphp

@section('auth_content')
    <form method="POST" action="{{ home_url('register') }}" class="space-y-4" novalidate>
        @csrf

        @include('auth::partials.field', [
            'name' => 'name',
            'label' => __('frontend.auth_name_label'),
            'type' => 'text',
            'autocomplete' => 'name',
            'required' => true,
        ])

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
            'autocomplete' => 'new-password',
            'hint' => __('frontend.auth_password_hint'),
            'required' => true,
        ])

        @include('auth::partials.password-field', [
            'name' => 'password_confirmation',
            'label' => __('frontend.auth_confirm_password_label'),
            'autocomplete' => 'new-password',
            'required' => true,
        ])

        @do_action('auth.register.form')

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-red px-4 py-3 text-sm font-bold text-white transition-colors hover:bg-brand-red-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
        >
            {{ __('frontend.auth_register_submit') }}
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-500">
        {{ __('frontend.auth_have_account') }}
        <a href="{{ home_url('login') }}" class="font-semibold text-brand-red hover:underline">{{ __('frontend.auth_sign_in') }}</a>
    </p>
@endsection
