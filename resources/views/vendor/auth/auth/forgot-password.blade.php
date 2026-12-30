@extends('auth::layouts.auth')

@php
    $hasSuccess = (bool) session('success');
    $title = $hasSuccess ? __('frontend.auth_forgot_success_title') : __('frontend.auth_forgot_title');
    $subtitle = $hasSuccess ? null : __('frontend.auth_forgot_subtitle');
@endphp

@section('auth_content')
    @if ($hasSuccess)
        <div class="space-y-6 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-600">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m9 12 2 2 4-4" />
                    <circle cx="12" cy="12" r="9" />
                </svg>
            </div>

            <a
                href="{{ home_url('forgot-password') }}"
                class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-100"
            >
                {{ __('frontend.auth_send_another') }}
            </a>

            <a
                href="{{ home_url('login') }}"
                class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-brand-navy transition-colors hover:text-brand-red"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                {{ __('frontend.auth_back_to_login') }}
            </a>
        </div>
    @else
        <form method="POST" action="{{ home_url('forgot-password') }}" class="space-y-4" novalidate>
            @csrf

            @include('auth::partials.field', [
                'name' => 'email',
                'label' => __('frontend.auth_email_label'),
                'type' => 'email',
                'autocomplete' => 'email',
                'required' => true,
            ])

            <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-red px-4 py-3 text-sm font-bold text-white transition-colors hover:bg-brand-red-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
            >
                {{ __('frontend.auth_forgot_submit') }}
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
                {{ __('frontend.auth_back_to_login') }}
            </a>
        </div>
    @endif
@endsection
