@extends('auth::layouts.auth')

@php
    $title = __('frontend.auth_verify_title');
    $subtitle = null;
@endphp

@section('auth_content')
    <div class="space-y-6 text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-red-100 bg-red-50 text-brand-red">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="2" y="4" width="20" height="16" rx="2" />
                <path d="m22 7-10 6L2 7" />
            </svg>
        </div>

        <p class="text-sm leading-6 text-slate-600">
            {{ str_replace(':email', (string) ($email ?? ''), __('frontend.auth_verify_message')) }}
        </p>

        <div class="space-y-3 pt-1">
            <a
                href="{{ admin_url() }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-red px-4 py-3 text-sm font-bold text-white transition-colors hover:bg-brand-red-dark"
            >
                {{ __('frontend.auth_continue') }}
            </a>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-100"
                >
                    {{ __('frontend.auth_resend_verification') }}
                </button>
            </form>
        </div>
    </div>
@endsection
