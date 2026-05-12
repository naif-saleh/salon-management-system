<x-layouts.auth>
    <div class="flex flex-col gap-8">
        <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and password below to log in')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <div class="animate-stagger-1">
                <flux:input
                    name="email"
                    :label="__('Email address')"
                    :value="old('email')"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                    class="bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-rose-500/50 focus:ring-rose-500/20"
                />
            </div>

            <!-- Password -->
            <div class="relative animate-stagger-2">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                    class="bg-white/5 border-white/10 text-white placeholder:text-white/30 focus:border-rose-500/50 focus:ring-rose-500/20"
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0 text-rose-400 hover:text-rose-300 transition-colors" :href="route('password.request')" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <div class="animate-stagger-3">
                <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" class="text-white/70" />
            </div>

            <div class="flex items-center justify-end pt-2 animate-stagger-4">
                <flux:button variant="primary" type="submit" class="w-full h-12 bg-linear-to-r from-rose-600 to-indigo-600 hover:from-rose-500 hover:to-indigo-500 border-none shadow-lg shadow-rose-500/25 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]" data-test="login-button">
                    <span class="text-base font-bold tracking-wide">{{ __('Log in') }}</span>
                </flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-400 animate-stagger-5">
                <span>{{ __('Don\'t have an account?') }}</span>
                <flux:link :href="route('register')" wire:navigate class="text-rose-400 hover:text-rose-300 font-semibold transition-colors">{{ __('Sign up') }}</flux:link>
            </div>
        @endif
    </div>

    <style>
        .animate-stagger-1 { animation: fadeIn 0.5s ease-out 0.1s forwards; opacity: 0; }
        .animate-stagger-2 { animation: fadeIn 0.5s ease-out 0.2s forwards; opacity: 0; }
        .animate-stagger-3 { animation: fadeIn 0.5s ease-out 0.3s forwards; opacity: 0; }
        .animate-stagger-4 { animation: fadeIn 0.5s ease-out 0.4s forwards; opacity: 0; }
        .animate-stagger-5 { animation: fadeIn 0.5s ease-out 0.5s forwards; opacity: 0; }
    </style>
</x-layouts.auth>
