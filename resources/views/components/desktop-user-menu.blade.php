<flux:dropdown position="top" align="start">
    <flux:sidebar.profile
        {{ $attributes->only('name') }}
        :initials="auth()->user()->initials()"
        icon:trailing="chevrons-up-down"
        data-test="sidebar-menu-button"
        class="group rounded-xl px-4 py-3 text-white/80 transition-all duration-200 hover:bg-red-950/30 hover:text-white"
    />

    <flux:menu class="rounded-xl border-2 border-red-500/30 bg-black-900 shadow-2xl shadow-red-500/20">
        <div class="flex items-center gap-3 border-b-2 border-red-500/30 bg-gradient-to-r from-red-950/30 to-black-900 p-4">
            <flux:avatar
                :name="auth()->user()->name"
                :initials="auth()->user()->initials()"
                class="ring-2 ring-red-500/50"
            />
            <div class="grid flex-1 text-start text-sm leading-tight">
                <flux:heading class="truncate text-white font-bold">{{ auth()->user()->name }}</flux:heading>
                <flux:text class="truncate text-red-400 text-xs">{{ auth()->user()->email }}</flux:text>
            </div>
        </div>
        <flux:menu.separator class="border-red-500/30" />
        <flux:menu.radio.group class="p-2">
            <flux:menu.item 
                :href="route('profile.edit')" 
                icon="cog" 
                wire:navigate
                class="rounded-lg text-white/80 transition-all hover:bg-red-950/20 hover:text-red-400"
            >
                {{ __('Settings') }}
            </flux:menu.item>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <flux:menu.item
                    as="button"
                    type="submit"
                    icon="arrow-right-start-on-rectangle"
                    class="w-full cursor-pointer rounded-lg text-white/80 transition-all hover:bg-red-950/20 hover:text-red-400"
                    data-test="logout-button"
                >
                    {{ __('Log Out') }}
                </flux:menu.item>
            </form>
        </flux:menu.radio.group>
    </flux:menu>
</flux:dropdown>
