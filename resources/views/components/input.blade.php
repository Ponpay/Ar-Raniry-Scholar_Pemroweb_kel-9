@php $err = $errors->first($name ?? ''); @endphp
<div class="{{ $class ?? '' }}">
    <label for="{{ $name }}" class="block text-[13px] font-semibold text-ink-soft mb-1.5">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" value="{{ $value ?? old($name) }}"
           type="{{ $type ?? 'text' }}" @isset($required) required @endisset
           @isset($placeholder) placeholder="{{ $placeholder }}" @endisset
           class="w-full rounded-kontrol border bg-white px-3 py-2 text-[14px]
                  {{ $err ? 'border-red-400 focus:ring-2 focus:ring-red-300' : 'border-slate-300 focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500' }}
                  focus:outline-none">
    @if ($err)
        <p class="mt-1.5 text-[12px] text-red-600">{{ $err }}</p>
    @endif
</div>
