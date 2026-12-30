@php
    $id = $id ?? 'auth-'.str_replace('_', '-', $name);
    $hint = $hint ?? null;
    $required = $required ?? false;
    $autocomplete = $autocomplete ?? null;
    $error = $errors->first($name);
    $messages = $messages ?? trans('frontend');
@endphp
<div x-data="{ showPassword: false }">
    <label for="{{ $id }}" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">{{ $label }}</label>
    <div class="relative">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="password"
            x-bind:type="showPassword ? 'text' : 'password'"
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($required) required @endif
            @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            class="w-full rounded-xl border-2 py-2.5 pl-3.5 pr-11 text-sm text-slate-800 transition-colors placeholder:text-slate-400 focus:outline-none {{ $error ? 'border-brand-red bg-red-50/30 focus:border-brand-red' : 'border-slate-200 bg-slate-50 focus:border-brand-red focus:bg-white' }}"
        >
        <button
            type="button"
            @click="showPassword = !showPassword"
            :aria-label="showPassword ? @js($messages['auth_hide_password'] ?? 'Hide password') : @js($messages['auth_show_password'] ?? 'Show password')"
            :aria-pressed="showPassword.toString()"
            class="absolute right-2 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-brand-navy"
        >
            <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <svg x-show="showPassword" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                <path d="m3 3 18 18" />
            </svg>
        </button>
    </div>
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1 text-xs font-medium text-brand-red">{{ $error }}</p>
    @elseif ($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
