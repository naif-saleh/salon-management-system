<x-layouts.auth>
    <div class="flex flex-col gap-8">
        <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <div class="animate-stagger-1">
                <flux:input
                    name="name"
                    :label="__('Name')"
                    :value="old('name')"
                    type="text"
                    required
                    autofocus
                    autocomplete="name"
                    :placeholder="__('Full name')"
                    class="bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-rose-500/50 focus:ring-rose-500/20"
                />
            </div>

            <!-- Email Address -->
            <div class="animate-stagger-2">
                <flux:input
                    name="email"
                    :label="__('Email address')"
                    :value="old('email')"
                    type="email"
                    required
                    autocomplete="email"
                    placeholder="email@example.com"
                    class="bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-rose-500/50 focus:ring-rose-500/20"
                />
            </div>

            <!-- Password -->
            <div class="animate-stagger-3">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Password')"
                    viewable
                    class="bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-rose-500/50 focus:ring-rose-500/20"
                />
            </div>

            <!-- Confirm Password -->
            <div class="animate-stagger-4">
                <flux:input
                    name="password_confirmation"
                    :label="__('Confirm password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Confirm password')"
                    viewable
                    class="bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-rose-500/50 focus:ring-rose-500/20"
                />
            </div>

            <div class="flex items-center justify-end pt-2 animate-stagger-5">
                <flux:button type="submit" variant="primary" class="w-full h-12 bg-linear-to-r from-rose-600 to-indigo-600 hover:from-rose-500 hover:to-indigo-500 border-none shadow-lg shadow-rose-500/25 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]" data-test="register-user-button">
                    <span class="text-base font-bold tracking-wide">{{ __('Create account') }}</span>
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400 animate-stagger-6">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate class="text-rose-400 hover:text-rose-300 font-semibold transition-colors">{{ __('Log in') }}</flux:link>
        </div>
    </div>

    <style>
        .animate-stagger-1 { animation: fadeIn 0.5s ease-out 0.1s forwards; opacity: 0; }
        .animate-stagger-2 { animation: fadeIn 0.5s ease-out 0.2s forwards; opacity: 0; }
        .animate-stagger-3 { animation: fadeIn 0.5s ease-out 0.3s forwards; opacity: 0; }
        .animate-stagger-4 { animation: fadeIn 0.5s ease-out 0.4s forwards; opacity: 0; }
        .animate-stagger-5 { animation: fadeIn 0.5s ease-out 0.5s forwards; opacity: 0; }
        .animate-stagger-6 { animation: fadeIn 0.5s ease-out 0.6s forwards; opacity: 0; }
    </style>
</x-layouts.auth>
