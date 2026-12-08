<x-layouts.app>
    <div x-data="committeeList">
        <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
            <li>
                <a href="javascript:;" class="text-primary hover:underline font-semibold">{{ __('Committee') }}</a>
            </li>
        </ul>

        <div class="panel">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h5 class="text-xl font-semibold dark:text-white-light">{{ __('Committee Members') }}</h5>

                @can('create committee')
                    <a href="{{ route('committee.create') }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus mr-2"></i>
                        {{ __('Add Member') }}
                    </a>
                @endcan
            </div>

            @if ($members->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <i class="fa-solid fa-people-group text-gray-300 dark:text-gray-600 text-6xl mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                        {{ __('No committee members yet.') }}</h3>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($members as $member)
                        <div
                            class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                            <div class="flex items-center gap-4 mb-4">
                                @if ($member->photo)
                                    <img src="{{ Storage::url($member->photo) }}" alt=""
                                        class="h-16 w-16 rounded-full object-cover">
                                @else
                                    <div
                                        class="h-16 w-16 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                        <i class="fa-solid fa-user text-gray-300 dark:text-gray-500 text-2xl"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-gray-900 dark:text-white truncate">{{ $member->name }}
                                    </h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                        {{ $member->translate('role') }}</p>
                                    <span @class([
                                        'inline-block mt-1 px-2 py-0.5 text-xs rounded-full text-white',
                                        'bg-success' => $member->status === 'active',
                                        'bg-gray-500' => $member->status !== 'active',
                                    ])>{{ __(ucfirst($member->status)) }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                                @can('edit committee')
                                    <a href="{{ route('committee.edit', $member) }}"
                                        class="flex-1 btn btn-outline-primary btn-sm">
                                        <i class="fa-solid fa-pen mr-1"></i>
                                        {{ __('Edit') }}
                                    </a>
                                @endcan

                                @if ($member->status === 'active')
                                    @can('deactivate committee')
                                        <button type="button" class="btn btn-outline-warning btn-sm"
                                            x-tooltip.raw="{{ __('Deactivate') }}"
                                            @click="send('{{ route('committee.deactivate', $member) }}', 'PATCH', '{{ __('This member will be hidden from the website.') }}')">
                                            <i class="fa-solid fa-toggle-on"></i>
                                        </button>
                                    @endcan
                                @else
                                    @can('activate committee')
                                        <button type="button" class="btn btn-outline-success btn-sm"
                                            x-tooltip.raw="{{ __('Activate') }}"
                                            @click="send('{{ route('committee.activate', $member) }}', 'PATCH', '{{ __('This member will be shown on the website.') }}')">
                                            <i class="fa-solid fa-toggle-off"></i>
                                        </button>
                                    @endcan
                                @endif

                                @can('delete committee')
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                        x-tooltip.raw="{{ __('Delete') }}"
                                        @click="send('{{ route('committee.destroy', $member) }}', 'DELETE', '{{ __('This member will be deleted permanently!') }}')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('committeeList', () => ({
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
