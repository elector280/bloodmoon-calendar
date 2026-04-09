<nav x-data="{ open: false }" class="bg-black/60 backdrop-blur-md border-b border-[#C5A439]/30 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-24">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <img src="{{ asset('images/logo_bloodmoon.png') }}" class="h-16 w-auto rounded-lg shadow-lg group-hover:scale-110 transition-transform duration-300" alt="Bloodmoon Logo">
                        <div class="flex flex-col font-bloodmoon">
                            <span class="text-2xl font-black tracking-tighter text-white leading-none">BLOODMOON</span>
                            <span class="text-xs font-bold tracking-[0.3em] text-red-600 leading-none uppercase">Calendar</span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-10 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link class="text-white hover:text-[#C5A439] transition-colors font-bold uppercase tracking-widest text-xs font-bloodmoon" :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link class="text-red-500 hover:text-[#C5A439] transition-colors font-bold uppercase tracking-widest text-xs font-bloodmoon" :href="route('bookings.index')" :active="request()->routeIs('bookings.index')">
                        {{ __('My Bookings') }}
                    </x-nav-link>
                    <x-nav-link class="text-red-500 hover:text-[#C5A439] transition-colors font-bold uppercase tracking-widest text-xs font-bloodmoon" :href="route('bookings.create')" :active="request()->routeIs('bookings.create')">
                        {{ __('Book Appointment') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-[#C5A439] bg-[#1a1a1a] hover:text-white focus:outline-none transition ease-in-out duration-150 border-sun-gold/20 shadow-lg font-bloodmoon">
                            <div class="flex items-center space-x-3">
                                <img class="h-10 w-10 rounded-full object-cover border-2 border-sun-gold/50" 
                                     src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name) }}" alt="Avatar">
                                <div class="font-bold uppercase tracking-widest">{{ Auth::user()->name }}</div>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>