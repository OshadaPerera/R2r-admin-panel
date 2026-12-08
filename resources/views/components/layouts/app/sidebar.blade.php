            <aside :class="{ 'w-full md:w-64': sidebarOpen, 'w-0 md:w-16 hidden md:block': !sidebarOpen }"
                class="bg-sidebar text-sidebar-foreground border-r border-gray-200 dark:border-gray-700 sidebar-transition overflow-hidden">
                <!-- Sidebar Content -->
                <div class="h-full flex flex-col">
                    <!-- Sidebar Menu -->
                    <nav class="flex-1 overflow-y-auto custom-scrollbar py-4">
                        <ul class="space-y-1 px-2">
                            <!-- Dashboard -->
                            <x-layouts.sidebar-link href="{{ route('dashboard') }}" icon='fas-house'
                                :active="request()->routeIs('dashboard*')">{{ __('Dashboard') }}</x-layouts.sidebar-link>

                            {{-- News --}}
                            @can('view news')
                                <x-layouts.sidebar-link href="{{ route('news.index') }}" icon='fas-newspaper'
                                    :active="request()->routeIs('news*')">{{ __('News') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Review Management --}}
                            @can('view reviews')
                                <x-layouts.sidebar-link href="{{ route('reviews.index') }}" icon='fas-star'
                                    :active="request()->routeIs('reviews*')">{{ __('Reviews') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- What We Do --}}
                            @can('view what we do')
                                <x-layouts.sidebar-link href="{{ route('what-we-do.index') }}" icon='fas-briefcase'
                                    :active="request()->routeIs('what-we-do*')">{{ __('What We Do') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Gallery --}}
                            @can('view gallery')
                                <x-layouts.sidebar-link href="{{ route('gallery.index') }}" icon='fas-images'
                                    :active="request()->routeIs('gallery*')">{{ __('Gallery') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Slider --}}
                            @can('view slider')
                                <x-layouts.sidebar-link href="{{ route('slider.index') }}" icon='fas-sliders'
                                    :active="request()->routeIs('slider*')">{{ __('Slider') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Videos --}}
                            @can('view videos')
                                <x-layouts.sidebar-link href="{{ route('videos.index') }}" icon='fas-video'
                                    :active="request()->routeIs('videos*')">{{ __('Videos') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Programmes --}}
                            @can('view programmes')
                                <x-layouts.sidebar-link href="{{ route('programmes.index') }}"
                                    icon='fas-hand-holding-heart'
                                    :active="request()->routeIs('programmes*')">{{ __('Programmes') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Committee --}}
                            @can('view committee')
                                <x-layouts.sidebar-link href="{{ route('committee.index') }}" icon='fas-people-group'
                                    :active="request()->routeIs('committee*')">{{ __('Committee') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Business Profile --}}
                            @can('view business profile')
                                <x-layouts.sidebar-link href="{{ route('business-profile.index') }}" icon='fas-building'
                                    :active="request()->routeIs('business.profile')">{{ __('Business Profile') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Languages --}}
                            @can('view languages')
                                <x-layouts.sidebar-link href="{{ route('languages.index') }}" icon='fas-language'
                                    :active="request()->routeIs('languages*')">{{ __('Languages') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- User Management --}}
                            @can('view users')
                                <x-layouts.sidebar-link href="{{ route('users.index') }}" icon='fas-users'
                                    :active="request()->routeIs('users*')">{{ __('User Management') }}</x-layouts.sidebar-link>
                            @endcan

                            {{-- Role Management --}}
                            @can('view roles')
                                <x-layouts.sidebar-link href="{{ route('roles.index') }}" icon='fas-user-shield'
                                    :active="request()->routeIs('roles*')">{{ __('Role Management') }}</x-layouts.sidebar-link>
                            @endcan

                            <!-- Example two level -->
                            {{-- <x-layouts.sidebar-two-level-link-parent title="Example two level" icon="fas-house" :active="request()->routeIs('two-level*')">
                                <x-layouts.sidebar-two-level-link href="#" icon='fas-house' :active="request()->routeIs('two-level*')">{{ __('Child') }}</x-layouts.sidebar-two-level-link>
                            </x-layouts.sidebar-two-level-link-parent> --}}

                            <!-- Example three level -->
                            {{-- <x-layouts.sidebar-two-level-link-parent title="Example three level" icon="fas-house" :active="request()->routeIs('three-level*')">
                                <x-layouts.sidebar-two-level-link href="#" icon='fas-house' :active="request()->routeIs('three-level*')">{{ __('Single Link') }}</x-layouts.sidebar-two-level-link>

                                <x-layouts.sidebar-three-level-parent title="Third Level" icon="fas-house" :active="request()->routeIs('three-level*')">
                                    <x-layouts.sidebar-three-level-link href="#" :active="request()->routeIs('three-level*')">
                                        {{ __('Third Level Link') }}
                                    </x-layouts.sidebar-three-level-link>
                                </x-layouts.sidebar-three-level-parent>
                            </x-layouts.sidebar-two-level-link-parent> --}}
                        </ul>
                    </nav>
                </div>
            </aside>
