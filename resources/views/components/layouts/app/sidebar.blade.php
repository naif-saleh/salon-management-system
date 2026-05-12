<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-black-950">
        <flux:sidebar 
            sticky 
            collapsible="mobile" 
            class="border-e-2 border-red-500/20 bg-gradient-to-b from-black-900 via-black-900 to-black-950 shadow-2xl shadow-red-500/5"
        >
            <!-- Header -->
            <flux:sidebar.header class="border-b-2 border-red-500/20 bg-gradient-to-r from-red-950/20 to-black-900 p-6">
                <div class="flex items-center gap-3">
                    <x-logo class="text-xl" />
                </div>
                <flux:sidebar.collapse class="lg:hidden text-white/60 hover:text-red-400" />
            </flux:sidebar.header>

            <!-- Navigation -->
            <flux:sidebar.nav class="p-4 space-y-1">
                <flux:sidebar.item 
                    icon="home" 
                    :href="route('dashboard')" 
                    :current="request()->routeIs('dashboard')" 
                    wire:navigate
                    class="group relative rounded-xl px-4 py-3 text-white/80 transition-all duration-200 hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white hover:shadow-xl hover:shadow-red-600/30 !data-[current=true]:bg-transparent !data-[current=true]:border-none"
                >
                    <span>{{ __('Dashboard') }}</span>
                </flux:sidebar.item>

                <flux:sidebar.item 
                    icon="currency-dollar" 
                    :href="route('cashier')" 
                    :current="request()->routeIs('cashier')" 
                    wire:navigate
                    class="group relative rounded-xl px-4 py-3 text-white/80 transition-all duration-200 hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white hover:shadow-xl hover:shadow-red-600/30 !data-[current=true]:bg-transparent !data-[current=true]:border-none"
                >
                    <span>{{ __('Cashier') }}</span>
                    <span class="ml-auto rounded-full bg-red-600/20 px-2 py-0.5 text-xs font-bold text-white group-hover:bg-white/30 shadow-md">POS</span>
                </flux:sidebar.item>

                <div class="my-4 border-t border-red-500/10"></div>

                <flux:sidebar.item 
                    icon="scissors" 
                    :href="route('services')" 
                    :current="request()->routeIs('services')" 
                    wire:navigate
                    class="group relative rounded-xl px-4 py-3 text-white/80 transition-all duration-200 hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white hover:shadow-xl hover:shadow-red-600/30 !data-[current=true]:bg-transparent !data-[current=true]:border-none"
                >
                    <span>{{ __('Services') }}</span>
                </flux:sidebar.item>

                <flux:sidebar.item 
                    icon="user-group" 
                    :href="route('employees')" 
                    :current="request()->routeIs('employees')" 
                    wire:navigate
                    class="group relative rounded-xl px-4 py-3 text-white/80 transition-all duration-200 hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white hover:shadow-xl hover:shadow-red-600/30 !data-[current=true]:bg-transparent !data-[current=true]:border-none"
                >
                    <span>{{ __('Employees') }}</span>
                </flux:sidebar.item>

                <flux:sidebar.item 
                    icon="document-text" 
                    :href="route('transactions')" 
                    :current="request()->routeIs('transactions')" 
                    wire:navigate
                    class="group relative rounded-xl px-4 py-3 text-white/80 transition-all duration-200 hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white hover:shadow-xl hover:shadow-red-600/30 !data-[current=true]:bg-transparent !data-[current=true]:border-none"
                >
                    <span>{{ __('Transactions') }}</span>
                </flux:sidebar.item>

                <div class="my-4 border-t border-red-500/10"></div>

                <flux:sidebar.item 
                    icon="chart-bar" 
                    :href="route('reports')" 
                    :current="request()->routeIs('reports*')" 
                    wire:navigate
                    class="group relative rounded-xl px-4 py-3 text-white/80 transition-all duration-200 hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white hover:shadow-xl hover:shadow-red-600/30 !data-[current=true]:bg-transparent !data-[current=true]:border-none"
                >
                    <span>{{ __('Reports') }}</span>
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <flux:spacer />

            <!-- Settings & User Menu -->
            <div class="border-t-2 border-red-500/20 p-4">
                <flux:sidebar.item 
                    icon="cog" 
                    :href="route('profile.edit')" 
                    :current="request()->routeIs('settings*')" 
                    wire:navigate
                    class="group relative rounded-xl px-4 py-3 text-white/80 transition-all duration-200 hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white hover:shadow-xl hover:shadow-red-600/30 !data-[current=true]:bg-transparent !data-[current=true]:border-none"
                >
                    <span>{{ __('Settings') }}</span>
                </flux:sidebar.item>
            </div>

            <x-desktop-user-menu class="hidden lg:block border-t-2 border-red-500/20 p-4" :name="auth()->user()->name" />
        </flux:sidebar>


        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
