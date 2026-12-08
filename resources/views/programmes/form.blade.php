<x-layouts.app>
    <div x-data="programmeForm">
        <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
            <li>
                <a href="{{ route('programmes.index') }}" class="text-primary hover:underline">{{ __('Programmes') }}</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2">
                <span>{{ $programme ? __('Edit Programme') : __('Add Programme') }}</span>
            </li>
        </ul>

        <div class="panel">
            <div class="mb-6">
                <h5 class="text-xl font-semibold dark:text-white-light">
                    {{ $programme ? __('Edit Programme') : __('Add Programme') }}</h5>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ __('Fill in each language tab. The default language is required; empty ones fall back to it.') }}
                </p>
            </div>

            <form x-ref="form" @submit.prevent="submit" enctype="multipart/form-data">
                @csrf
                @if ($programme)
                    @method('PUT')
                @endif

                <div class="space-y-6">
                    <x-forms.translatable name="title" label="Title" :value="$programme?->title" required />
                    <x-forms.translatable name="description" label="Description" type="textarea" :rows="4"
                        :value="$programme?->description" />

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <x-forms.input :label="__('Slug')" name="slug" :value="$programme?->slug" placeholder="food-relief"
                            required />

                        <x-forms.input :label="__('Display Order')" name="order" type="number" min="0" :value="$programme?->order ?? 0"
                            required />

                        <div>
                            <label for="status"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('Status') }} <span class="text-danger">*</span>
                            </label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="active" @selected(($programme?->status ?? 'active') === 'active')>{{ __('Active') }}</option>
                                <option value="inactive" @selected($programme?->status === 'inactive')>{{ __('Inactive') }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Image') }}
                        </label>
                        @if ($programme?->image)
                            <img src="{{ Storage::url($programme->image) }}" alt=""
                                class="mb-3 h-32 rounded-lg object-cover">
                        @endif
                        <input type="file" id="image" name="image" accept="image/*" class="form-input">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ __('JPG, PNG, GIF or WebP, up to 5MB.') }}</p>
                    </div>
                </div>

                <div
                    class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('programmes.index') }}" class="btn btn-outline-danger">
                        <i class="fa-solid fa-times mr-2"></i>
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="btn btn-primary" :disabled="submitting">
                        <i class="fa-solid fa-save mr-2"></i>
                        <span x-text="submitting ? '{{ __('Saving...') }}' : '{{ __('Save') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('programmeForm', () => ({
                submitting: false,

                submit() {
                    this.submitting = true;
                    submitFormData(
                        '{{ $programme ? route('programmes.update', $programme) : route('programmes.store') }}',
                        new FormData(this.$refs.form)).finally(() => {
                        this.submitting = false;
                    });
                }
            }));
        });
    </script>
</x-layouts.app>
