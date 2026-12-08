<x-layouts.app>
    <div x-data="languageForm">
        <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
            <li>
                <a href="{{ route('languages.index') }}" class="text-primary hover:underline">{{ __('Languages') }}</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2">
                <span>{{ $language ? __('Edit Language') : __('Add Language') }}</span>
            </li>
        </ul>

        <div class="panel">
            <h5 class="text-xl font-semibold dark:text-white-light mb-6">
                {{ $language ? __('Edit Language') : __('Add Language') }}
            </h5>

            <form x-ref="form" @submit.prevent="submit">
                @csrf
                @if ($language)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Name') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ $language?->name }}"
                            class="form-input" placeholder="{{ __('Sinhala') }}" required>
                    </div>

                    <div>
                        <label for="native_name"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Native Name') }}
                        </label>
                        <input type="text" id="native_name" name="native_name" value="{{ $language?->native_name }}"
                            class="form-input" placeholder="සිංහල">
                    </div>

                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Code') }} <span class="text-danger">*</span>
                        </label>
                        @if ($language)
                            <input type="text" id="code" value="{{ $language->code }}" class="form-input"
                                disabled>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                {{ __('The code can\'t change: saved translations are stored under it.') }}
                            </p>
                        @else
                            <input type="text" id="code" name="code" class="form-input" placeholder="si"
                                required maxlength="10">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Short code such as en, si, ta. The public website requests content with ?lang=code.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Order') }}
                        </label>
                        <input type="number" id="sort_order" name="sort_order" min="0"
                            value="{{ $language?->sort_order ?? 0 }}" class="form-input">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Status') }} <span class="text-danger">*</span>
                        </label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="active" @selected(($language?->status ?? 'active') === 'active')>{{ __('Active') }}</option>
                            <option value="inactive" @selected($language?->status === 'inactive')>{{ __('Inactive') }}</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 md:pt-8">
                        <input type="checkbox" id="is_default" name="is_default" value="1" class="form-checkbox"
                            @checked($language?->is_default)>
                        <label for="is_default" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Default language (required on every form, used when a translation is missing)') }}
                        </label>
                    </div>
                </div>

                <div
                    class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('languages.index') }}" class="btn btn-outline-danger">
                        <i class="fa-solid fa-times mr-2"></i>
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="btn btn-primary" :disabled="submitting">
                        <i class="fa-solid fa-save mr-2"></i>
                        <span x-text="submitting ? '{{ __('Saving...') }}' : '{{ __('Save Language') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('languageForm', () => ({
                submitting: false,

                submit() {
                    this.submitting = true;
                    submitFormData(
                        '{{ $language ? route('languages.update', $language) : route('languages.store') }}',
                        new FormData(this.$refs.form)).finally(() => {
                        this.submitting = false;
                    });
                }
            }));
        });
    </script>
</x-layouts.app>
