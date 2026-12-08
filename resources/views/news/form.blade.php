<x-layouts.app>
    <div x-data="newsForm">
        <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
            <li>
                <a href="{{ route('news.index') }}" class="text-primary hover:underline">{{ __('News') }}</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-2 rtl:before:ml-2">
                <span>{{ $news ? __('Edit News') : __('Add News') }}</span>
            </li>
        </ul>

        <div class="panel">
            <div class="mb-6">
                <h5 class="text-xl font-semibold dark:text-white-light">{{ $news ? __('Edit News') : __('Add News') }}
                </h5>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ __('Fill in each language tab. The default language is required; empty ones fall back to it.') }}
                </p>
            </div>

            <form x-ref="form" @submit.prevent="submit" enctype="multipart/form-data">
                @csrf
                @if ($news)
                    @method('PUT')
                @endif

                <div class="space-y-6">
                    <x-forms.translatable name="title" label="Title" :value="$news?->title" required />
                    <x-forms.translatable name="excerpt" label="Short Description" type="textarea" :rows="3"
                        :value="$news?->excerpt" />
                    <x-forms.translatable name="content" label="Content" type="textarea" :rows="10"
                        :value="$news?->content" />

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-forms.input :label="__('Slug')" name="slug" :value="$news?->slug" :placeholder="__('Generated from the title if left blank')" />
                        </div>

                        <div>
                            <label for="category"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('Category') }}
                            </label>
                            <select id="category" name="category" class="form-select">
                                <option value="">{{ __('None') }}</option>
                                @foreach (\App\Models\News::CATEGORIES as $category)
                                    <option value="{{ $category }}" @selected($news?->category === $category)>
                                        {{ __(ucfirst($category)) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <x-forms.checkbox :label="__('Featured on the news page')" name="featured" value="1" :checked="(bool) $news?->featured" />
                        </div>

                        <div>
                            <label for="published_at"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('Published Date') }} <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="published_at" name="published_at" class="form-input"
                                value="{{ $news?->published_at->format('Y-m-d') ?? now()->format('Y-m-d') }}" required>
                        </div>

                        <div>
                            <label for="status"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('Status') }} <span class="text-danger">*</span>
                            </label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="active" @selected(($news?->status ?? 'active') === 'active')>{{ __('Active') }}</option>
                                <option value="inactive" @selected($news?->status === 'inactive')>{{ __('Inactive') }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="cover_image"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Cover Image') }}
                        </label>
                        @if ($news?->cover_image)
                            <img src="{{ Storage::url($news->cover_image) }}" alt=""
                                class="mb-3 h-32 rounded-lg object-cover">
                        @endif
                        <input type="file" id="cover_image" name="cover_image" accept="image/*" class="form-input">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ __('JPG, PNG, GIF or WebP, up to 5MB.') }}</p>
                    </div>
                </div>

                <div
                    class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('news.index') }}" class="btn btn-outline-danger">
                        <i class="fa-solid fa-times mr-2"></i>
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="btn btn-primary" :disabled="submitting">
                        <i class="fa-solid fa-save mr-2"></i>
                        <span x-text="submitting ? '{{ __('Saving...') }}' : '{{ __('Save News') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('newsForm', () => ({
                submitting: false,

                submit() {
                    this.submitting = true;
                    submitFormData('{{ $news ? route('news.update', $news) : route('news.store') }}',
                        new FormData(this.$refs.form)).finally(() => {
                        this.submitting = false;
                    });
                }
            }));
        });
    </script>
</x-layouts.app>
