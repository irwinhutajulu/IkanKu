<div class="sm:hidden">
    <!-- overlay wrapper controlled by `open` -->
    <div x-show="open" x-cloak class="fixed inset-0 z-50">
        <!-- dark backdrop -->
        <div class="absolute inset-0 bg-black/50" @click="open = false"></div>

        <!-- sliding panel -->
        <div
            class="absolute top-0 right-0 h-full w-64 z-50 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300"
            :class="open ? 'translate-x-0' : 'translate-x-full'"
            @click.stop
        >
            <div class="pt-5 pb-4 px-4">
                <div class="flex items-center justify-between">
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}">
                            <x-application-logo class="block h-8 w-auto fill-current text-gray-800 dark:text-gray-200" />
                        </a>
                    </div>
                    <div>
                        <button @click="open = false" class="p-2 rounded-md text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <nav class="mt-6 space-y-1">
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm font-normal">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>

                    <!-- Management dropdown (responsive) -->
                    <div x-data="{ mgmtOpen: false }" class="px-3">
                        <button
                            @click="mgmtOpen = !mgmtOpen"
                            :aria-expanded="mgmtOpen.toString()"
                            class="w-full flex items-center justify-between px-2 py-2 text-sm font-normal text-gray-700 dark:text-gray-200 rounded hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none"
                        >
                            <span class="flex items-center">
                                <span class="text-sm font-normal text-gray-500 dark:text-gray-400">{{ __('Pakan') }}</span>
                            </span>
                            <svg :class="mgmtOpen ? 'transform rotate-180' : ''" class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="mgmtOpen" x-cloak class="mt-1 space-y-1 pl-3">
                            <x-responsive-nav-link :href="route('feed-stocks.index')" :active="request()->routeIs('feed-stocks.*')" class="text-sm font-normal">
                                {{ __('Stok Pakan') }}
                            </x-responsive-nav-link>
                            
                            <x-responsive-nav-link :href="route('feed-types.index')" :active="request()->routeIs('feed-types.*')" class="text-sm font-normal">
                                {{ __('List Pakan') }}
                            </x-responsive-nav-link>

                            <x-responsive-nav-link :href="route('feed-purchases.index')" :active="request()->routeIs('feed-purchases.*')" class="text-sm font-normal">
                                {{ __('Pembelian Pakan') }}
                            </x-responsive-nav-link>
                        </div>
                    </div>

                    <div x-data="{ budidayaOpen: false }" class="px-3">
                        <button
                            @click="budidayaOpen = !budidayaOpen"
                            :aria-expanded="budidayaOpen.toString()"
                            class="w-full flex items-center justify-between px-2 py-2 text-sm font-normal text-gray-700 dark:text-gray-200 rounded hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none"
                        >
                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">{{ __('Budidaya') }}</span>
                            <svg :class="budidayaOpen ? 'transform rotate-180' : ''" class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="budidayaOpen" x-cloak class="mt-1 space-y-1 pl-3">
                            <x-responsive-nav-link :href="route('ponds.index')" :active="request()->routeIs('ponds.*')" class="text-sm font-normal">
                                {{ __('Kolam') }}
                            </x-responsive-nav-link>

                            <x-responsive-nav-link :href="route('cycles.index')" :active="request()->routeIs('cycles.*')" class="text-sm font-normal">
                                {{ __('Siklus') }}
                            </x-responsive-nav-link>

                            <x-responsive-nav-link :href="route('harvest-events.index')" :active="request()->routeIs('harvest-events.*')" class="text-sm font-normal">
                                {{ __('Panen') }}
                            </x-responsive-nav-link>
                            
                            <x-responsive-nav-link :href="route('feeding-logs.index')" :active="request()->routeIs('feeding-logs.*')" class="text-sm font-normal">
                                {{ __('Pemberian Pakan') }}
                            </x-responsive-nav-link>
                        </div>
                    </div>

                    {{-- Admin section (responsive) - only visible for Admin role --}}
                    @if(auth()->check() && strtolower(optional(auth()->user())->role ?? '') === 'admin')
                        <div x-data="{ adminOpen: false }" class="px-3">
                            <button
                                @click="adminOpen = !adminOpen"
                                :aria-expanded="adminOpen.toString()"
                                class="w-full flex items-center justify-between px-2 py-2 text-sm font-normal text-gray-700 dark:text-gray-200 rounded hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none"
                            >
                                <span class="text-sm font-normal text-gray-500 dark:text-gray-400">{{ __('Admin') }}</span>
                                <svg :class="adminOpen ? 'transform rotate-180' : ''" class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="adminOpen" x-cloak class="mt-1 space-y-1 pl-3">
                                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="text-sm font-normal">
                                    {{ __('Users') }}
                                </x-responsive-nav-link>
                            </div>
                        </div>
                    @endif
                </nav>
            </div>

            <div class="mt-auto border-t border-gray-200 dark:border-gray-700 px-4 py-4">
                <div class="mb-3">
                    <div class="text-base text-gray-800 dark:text-gray-200 font-normal">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-500 font-normal">{{ Auth::user()->email }}</div>
                </div>

                <div class="mb-3">
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-base text-gray-800 dark:text-gray-200">Dark Mode</span>
                        <button
                            @click="dark = !dark"
                            x-bind:aria-pressed="dark"
                            class="relative inline-flex items-center h-6 w-11 rounded-full transition-colors duration-200 focus:outline-none"
                            :class="dark ? 'bg-primary' : 'bg-gray-300'"
                        >
                            <span class="sr-only">Toggle dark mode</span>
                            <span
                                class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform duration-200"
                                :class="dark ? 'translate-x-5' : 'translate-x-1'"
                            ></span>
                        </button>
                    </div>
                </div>

                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="text-sm font-normal">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" class="text-sm font-normal"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>