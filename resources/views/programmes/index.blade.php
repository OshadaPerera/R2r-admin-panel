<x-layouts.app>
    <div x-data="programmeList">
        <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
            <li>
                <a href="javascript:;" class="text-primary hover:underline font-semibold">{{ __('Programmes') }}</a>
            </li>
        </ul>

        <div class="panel">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h5 class="text-xl font-semibold dark:text-white-light">{{ __('Programmes') }}</h5>

                @can('create programmes')
                    <a href="{{ route('programmes.create') }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus mr-2"></i>
                        {{ __('Add Programme') }}
                    </a>
                @endcan
            </div>

            @if ($programmes->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <i class="fa-solid fa-hand-holding-heart text-gray-300 dark:text-gray-600 text-6xl mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">{{ __('No programmes yet.') }}
                    </h3>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($programmes as $programme)
                        <div
                            class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700">
                            <div class="relative aspect-video bg-gray-100 dark:bg-gray-700">
                                @if ($programme->image)
                                    <img src="{{ Storage::url($programme->image) }}" alt=""
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i
                                            class="fa-solid fa-hand-holding-heart text-gray-300 dark:text-gray-600 text-5xl"></i>
                                    </div>
                                @endif
                                <span @class([
                                    'absolute top-2 right-2 px-2.5 py-1 text-xs rounded-full text-white font-medium',
                                    'bg-success' => $programme->status === 'active',
                                    'bg-gray-500' => $programme->status !== 'active',
                                ])>{{ __(ucfirst($programme->status)) }}</span>
                            </div>

                            <div class="p-5">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">{{ $programme->slug }}</p>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 line-clamp-2">
                                    {{ $programme->translate('title') }}
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">
                                    {{ $programme->translate('description') }}
                                </p>

                                <div class="flex items-center gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    @can('edit programmes')
                                        <a href="{{ route('programmes.edit', $programme) }}"
                                            class="flex-1 btn btn-outline-primary btn-sm">
                                            <i class="fa-solid fa-pen mr-1"></i>
                                            {{ __('Edit') }}
                                        </a>
                                    @endcan

                                    @if ($programme->status === 'active')
                                        @can('deactivate programmes')
                                            <button type="button" class="btn btn-outline-warning btn-sm"
                                                x-tooltip.raw="{{ __('Deactivate') }}"
                                                @click="send('{{ route('programmes.deactivate', $programme) }}', 'PATCH', '{{ __('This programme will be hidden from the website.') }}')">
                                                <i class="fa-solid fa-toggle-on"></i>
                                            </button>
                                        @endcan
                                    @else
                                        @can('activate programmes')
                                            <button type="button" class="btn btn-outline-success btn-sm"
                                                x-tooltip.raw="{{ __('Activate') }}"
                                                @click="send('{{ route('programmes.activate', $programme) }}', 'PATCH', '{{ __('This programme will be shown on the website.') }}')">
                                                <i class="fa-solid fa-toggle-off"></i>
                                            </button>
                                        @endcan
                                    @endif

                                    @can('delete programmes')
                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                            x-tooltip.raw="{{ __('Delete') }}"
                                            @click="send('{{ route('programmes.destroy', $programme) }}', 'DELETE', '{{ __('This programme will be deleted permanently!') }}')">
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
            Alpine.data('programmeList', () => ({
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
