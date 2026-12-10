<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @auth
                        @if(!auth()->user()->isWaiter())
                            <x-nav-link :href="route('restaurants.index')" :active="request()->routeIs('restaurants.*') || request()->routeIs('tables.*')">
                                {{ (auth()->user()->isOwner() || auth()->user()->isManager()) ? 'Мои рестораны' : 'Рестораны' }}
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->isAdmin() || auth()->user()->role === 'client')
                            <x-nav-link :href="route('bookings.my')" :active="request()->routeIs('bookings.my') || request()->routeIs('bookings.create')">
                                {{ __('Мои заявки') }}
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->isWaiter())
                            <x-nav-link :href="route('waiter.requests')"
                                        :active="request()->routeIs('waiter.requests')">
                                {{ __('Заявки') }}
                            </x-nav-link>
                        @elseif(in_array(auth()->user()->role, ['admin','owner','manager']))
                            <x-nav-link :href="route('admin.booking-requests')"
                                        :active="request()->routeIs('admin.booking-requests')">
                                {{ __('Заявки') }}
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->role === 'admin')
                            <x-nav-link :href="route('users.index')"
                                        :active="request()->routeIs('users.*')">
                                {{ __('Пользователи') }}
                            </x-nav-link>
                        @endif
                    @endauth

                    @guest
                        <x-nav-link :href="route('login')" :active="request()->routeIs('login')">
                            {{ __('Вход') }}
                        </x-nav-link>

                        @if (Route::has('register'))
                            <x-nav-link :href="route('register')" :active="request()->routeIs('register')">
                                {{ __('Регистрация') }}
                            </x-nav-link>
                        @endif
                    @endguest
                </div>
            </div>

            <!-- Settings Dropdown -->
            @auth
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    @livewire('notifications-bell')
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                 onclick="event.preventDefault();
                                                          this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @endauth
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if(!auth()->user()->isWaiter())
                    <x-responsive-nav-link :href="route('restaurants.index')" :active="request()->routeIs('restaurants.*') || request()->routeIs('tables.*')">
                        {{ (auth()->user()->isOwner() || auth()->user()->isManager()) ? 'Мои рестораны' : 'Рестораны' }}
                    </x-responsive-nav-link>
                @endif

                @if(auth()->user()->isAdmin() || auth()->user()->role === 'client')
                    <x-responsive-nav-link :href="route('bookings.my')" :active="request()->routeIs('bookings.my') || request()->routeIs('bookings.create')">
                        {{ __('Мои заявки') }}
                    </x-responsive-nav-link>
                @endif

                @if(auth()->user()->isWaiter())
                    <x-responsive-nav-link :href="route('waiter.requests')"
                                           :active="request()->routeIs('waiter.requests')">
                        {{ __('Заявки') }}
                    </x-responsive-nav-link>
                @elseif(in_array(auth()->user()->role, ['admin','owner','manager']))
                    <x-responsive-nav-link :href="route('admin.booking-requests')"
                                           :active="request()->routeIs('admin.booking-requests')">
                        {{ __('Заявки') }}
                    </x-responsive-nav-link>
                @endif

                @if(auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('users.index')"
                                           :active="request()->routeIs('users.*')">
                        {{ __('Пользователи') }}
                    </x-responsive-nav-link>
                @endif
            @endauth

            @guest
                <x-responsive-nav-link :href="route('login')" :active="request()->routeIs('login')">
                    {{ __('Вход') }}
                </x-responsive-nav-link>

                @if (Route::has('register'))
                    <x-responsive-nav-link :href="route('register')" :active="request()->routeIs('register')">
                        {{ __('Регистрация') }}
                    </x-responsive-nav-link>
                @endif
            @endguest
        </div>

        @auth
            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                               onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>
