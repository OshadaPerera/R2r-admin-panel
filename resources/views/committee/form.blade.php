<x-layouts.app>
    <div x-data="committeeForm">
        <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
            <li>
                <a href="{{ route('committee.index') }}" class="text-primary hover:underline">{{ __('Committee') }}</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2">
                <span>{{ $member ? __('Edit Member') : __('Add Member') }}</span>
            </li>
        </ul>

        <div class="panel">
            <div class="mb-6">
                <h5 class="text-xl font-semibold dark:text-white-light">
                    {{ $member ? __('Edit Member') : __('Add Member') }}</h5>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ __('Fill in each language tab. The default language is required; empty ones fall back to it.') }}
                </p>
            </div>

            <form x-ref="form" @submit.prevent="submit" enctype="multipart/form-data">
                @csrf
                @if ($member)
                    @method('PUT')
                @endif

                <div class="space-y-6">
                    <x-forms.input :label="__('Name')" name="name" :value="$member?->name" required />
                    <x-forms.translatable name="role" label="Role" :value="$member?->role" required />
                    <x-forms.translatable name="bio" label="Bio" type="textarea" :rows="4"
                        :value="$member?->bio" />

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-forms.input :label="__('Display Order')" name="order" type="number" min="0" :value="$member?->order ?? 0"
                            required />

                        <div>
                            <label for="status"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('Status') }} <span class="text-danger">*</span>
                            </label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="active" @selected(($member?->status ?? 'active') === 'active')>{{ __('Active') }}</option>
                                <option value="inactive" @selected($member?->status === 'inactive')>{{ __('Inactive') }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Photo') }}
                        </label>
                        @if ($member?->photo)
                            <img src="{{ Storage::url($member->photo) }}" alt=""
                                class="mb-3 h-32 rounded-lg object-cover">
                        @endif
                        <input type="file" id="photo" name="photo" accept="image/*" class="form-input">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ __('JPG, PNG, GIF or WebP, up to 5MB.') }}</p>
                    </div>
                </div>

                <div
                    class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('committee.index') }}" class="btn btn-outline-danger">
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
            Alpine.data('committeeForm', () => ({
                submitting: false,

                submit() {
                    this.submitting = true;
                    submitFormData(
                        '{{ $member ? route('committee.update', $member) : route('committee.store') }}',
                        new FormData(this.$refs.form)).finally(() => {
                        this.submitting = false;
                    });
                }
            }));
        });
    </script>
</x-layouts.app>
