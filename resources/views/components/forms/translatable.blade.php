{{-- One input per language in the languages table, shown as tabs. Submits as name[code]. --}}
@props(['name', 'label', 'type' => 'input', 'value' => [], 'required' => false, 'rows' => 4, 'placeholder' => ''])
@php
    $languages = \App\Models\Language::orderBy('sort_order')->get();
    $value = is_array($value) ? $value : [];
@endphp
<div x-data="{ tab: '{{ $languages->firstWhere('is_default', true)?->code ?? $languages->first()?->code }}' }">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        {{ __($label) }}
        @if ($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <div class="flex flex-wrap gap-1 mb-2 border-b border-gray-200 dark:border-gray-700" role="tablist">
        @foreach ($languages as $language)
            <button type="button" role="tab" @click="tab = '{{ $language->code }}'"
                :aria-selected="tab === '{{ $language->code }}'"
                :class="tab === '{{ $language->code }}' ? 'border-primary text-primary' :
                    'border-transparent text-gray-500 dark:text-gray-400'"
                class="px-3 py-1.5 -mb-px text-sm font-medium border-b-2">
                {{ $language->native_name ?: $language->name }}
                @if ($required && $language->is_default)
                    <span class="text-danger">*</span>
                @endif
                @if ($language->status !== 'active')
                    <span class="text-xs text-gray-400">{{ __('(inactive)') }}</span>
                @endif
            </button>
        @endforeach
    </div>

    @foreach ($languages as $language)
        <div x-show="tab === '{{ $language->code }}'">
            @if ($type === 'textarea')
                <textarea name="{{ $name }}[{{ $language->code }}]" rows="{{ $rows }}" lang="{{ $language->code }}"
                    data-translatable aria-label="{{ __($label) }} ({{ $language->name }})" placeholder="{{ $placeholder }}"
                    class="form-textarea">{{ $value[$language->code] ?? '' }}</textarea>
            @else
                <input type="text" name="{{ $name }}[{{ $language->code }}]" lang="{{ $language->code }}"
                    data-translatable aria-label="{{ __($label) }} ({{ $language->name }})"
                    placeholder="{{ $placeholder }}" value="{{ $value[$language->code] ?? '' }}" class="form-input">
            @endif
        </div>
    @endforeach
</div>
