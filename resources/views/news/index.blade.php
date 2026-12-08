<x-layouts.app>
    <div x-data="newsList">
        <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
            <li>
                <a href="javascript:;" class="text-primary hover:underline font-semibold">{{ __('News') }}</a>
            </li>
        </ul>

        <div class="panel">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h5 class="text-xl font-semibold dark:text-white-light">{{ __('News Management') }}</h5>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <label for="status-filter"
                            class="text-sm font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">{{ __('Filter:') }}</label>
                        <select id="status-filter" x-model="status" @change="filter" class="form-select w-40">
                            <option value="all">{{ __('All News') }}</option>
                            <option value="active">{{ __('Active') }}</option>
                            <option value="inactive">{{ __('Inactive') }}</option>
                        </select>
                    </div>

                    @can('create news')
                        <a href="{{ route('news.create') }}" class="btn btn-primary">
                            <i class="fa-solid fa-plus mr-2"></i>
                            {{ __('Add News') }}
                        </a>
                    @endcan
                </div>
            </div>

            @if ($news->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <i class="fa-solid fa-newspaper text-gray-300 dark:text-gray-600 text-6xl mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('No News Found') }}
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $status !== 'all' ? __('Try changing the filter.') : __('Start by adding your first news item.') }}
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($news as $item)
                        <div
                            class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700">
                            <div class="relative aspect-video bg-gray-100 dark:bg-gray-700">
                                @if ($item->cover_image)
                                    <img src="{{ Storage::url($item->cover_image) }}" alt=""
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fa-solid fa-newspaper text-gray-300 dark:text-gray-600 text-5xl"></i>
                                    </div>
                                @endif
                                <span @class([
                                    'absolute top-2 right-2 px-2.5 py-1 text-xs rounded-full text-white font-medium',
                                    'bg-success' => $item->status === 'active',
                                    'bg-gray-500' => $item->status !== 'active',
                                ])>{{ __(ucfirst($item->status)) }}</span>
                            </div>

                            <div class="p-5">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    {{ $item->published_at->format('M d, Y') }}
                                </p>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 line-clamp-2">
                                    {{ $item->translate('title') }}
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">
                                    {{ $item->translate('excerpt') }}
                                </p>

                                <div class="flex items-center gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    @can('edit news')
                                        <a href="{{ route('news.edit', $item) }}"
                                            class="flex-1 btn btn-outline-primary btn-sm">
                                            <i class="fa-solid fa-pen mr-1"></i>
                                            {{ __('Edit') }}
                                        </a>
                                    @endcan

                                    @if ($item->status === 'active')
                                        @can('deactivate news')
                                            <button type="button" class="btn btn-outline-warning btn-sm"
                                                x-tooltip.raw="{{ __('Deactivate') }}"
                                                @click="send('{{ route('news.deactivate', $item) }}', 'PATCH', '{{ __('This news will be deactivated.') }}')">
                                                <i class="fa-solid fa-toggle-on"></i>
                                            </button>
                                        @endcan
                                    @else
                                        @can('activate news')
                                            <button type="button" class="btn btn-outline-success btn-sm"
                                                x-tooltip.raw="{{ __('Activate') }}"
                                                @click="send('{{ route('news.activate', $item) }}', 'PATCH', '{{ __('This news will be activated.') }}')">
                                                <i class="fa-solid fa-toggle-off"></i>
                                            </button>
                                        @endcan
                                    @endif

                                    @can('delete news')
                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                            x-tooltip.raw="{{ __('Delete') }}"
                                            @click="send('{{ route('news.destroy', $item) }}', 'DELETE', '{{ __('This news will be deleted permanently!') }}')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('newsList', () => ({
                status: '{{ $status }}',

                filter() {
                    window.location.href = '{{ route('news.index') }}?status=' + this.status;
                },

                send(url, method, text) {
                    Swal.fire({
                        title: @json(__('Are you sure?')),
                        text: text,
                        icon: method === 'DELETE' ? 'warning' : 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: @json(__('Yes'))
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const formData = new FormData();
                            formData.append('_method', method);
                            formData.append('_token', '{{ csrf_token() }}');
                            submitFormData(url, formData);
                        }
                    });
                }
            }));
        });
    </script>
</x-layouts.app>
