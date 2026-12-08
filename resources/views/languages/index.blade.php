<x-layouts.app>
    <div x-data="languageList">
        <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
            <li>
                <a href="javascript:;" class="text-primary hover:underline font-semibold">{{ __('Languages') }}</a>
            </li>
        </ul>

        <div class="panel">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h5 class="text-xl font-semibold dark:text-white-light">{{ __('Languages') }}</h5>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ __('Every translatable field shows one input per language listed here. Inactive languages stay editable but are hidden from the public website.') }}
                    </p>
                </div>

                @can('create languages')
                    <a href="{{ route('languages.create') }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus mr-2"></i>
                        {{ __('Add Language') }}
                    </a>
                @endcan
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-4 py-3">{{ __('Order') }}</th>
                            <th class="px-4 py-3">{{ __('Name') }}</th>
                            <th class="px-4 py-3">{{ __('Native Name') }}</th>
                            <th class="px-4 py-3">{{ __('Code') }}</th>
                            <th class="px-4 py-3">{{ __('Status') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($languages as $language)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="px-4 py-3">{{ $language->sort_order }}</td>
                                <td class="px-4 py-3 font-medium">
                                    {{ $language->name }}
                                    @if ($language->is_default)
                                        <span
                                            class="ml-2 px-2 py-0.5 text-xs rounded-full bg-primary text-white">{{ __('Default') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3" lang="{{ $language->code }}">{{ $language->native_name }}</td>
                                <td class="px-4 py-3"><code>{{ $language->code }}</code></td>
                                <td class="px-4 py-3">{{ __(ucfirst($language->status)) }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        @can('edit languages')
                                            <a href="{{ route('languages.edit', $language) }}"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="fa-solid fa-pen"></i>
                                                <span class="sr-only">{{ __('Edit') }}</span>
                                            </a>
                                        @endcan
                                        @if (!$language->is_default)
                                            @can('delete languages')
                                                <button type="button" class="btn btn-outline-danger btn-sm"
                                                    @click="destroy('{{ route('languages.destroy', $language) }}')">
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span class="sr-only">{{ __('Delete') }}</span>
                                                </button>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('languageList', () => ({
                destroy(url) {
                    Swal.fire({
                        title: @json(__('Are you sure?')),
                        text: @json(__('Its form inputs disappear, and its saved translations are dropped the next time each item is saved.')),
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: @json(__('Yes, delete it!'))
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const formData = new FormData();
                            formData.append('_method', 'DELETE');
                            formData.append('_token', '{{ csrf_token() }}');
                            submitFormData(url, formData);
                        }
                    });
                }
            }));
        });
    </script>
</x-layouts.app>
