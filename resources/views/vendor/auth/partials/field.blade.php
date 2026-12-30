@php
    $id = $id ?? 'auth-'.str_replace('_', '-', $name);
    $type = $type ?? 'text';
    $value = $value ?? '';
    $hint = $hint ?? null;
    $required = $required ?? false;
    $autocomplete = $autocomplete ?? null;
    $error = $errors->first($name);
@endphp
<div>
    <label for="{{ $id }}" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">{{ $label }}</label>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($required) required @endif
        @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        class="w-full rounded-xl border-2 px-3.5 py-2.5 text-sm text-slate-800 transition-colors placeholder:text-slate-500 focus:outline-none {{ $error ? 'border-brand-red bg-red-50/30 focus:border-brand-red' : 'border-slate-200 bg-slate-50 focus:border-brand-red focus:bg-white' }}"
    >
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1 text-xs font-medium text-brand-red">{{ $error }}</p>
    @elseif ($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
