<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-neutral-950 antialiased overflow-hidden selection:bg-rose-500/30">
        <div class="relative grid h-dvh flex-col items-center justify-center lg:max-w-none lg:grid-cols-2 lg:px-0">
            <!-- Left Panel: Image & Branding -->
            <div class="relative hidden h-full flex-col p-10 text-white lg:flex">
                <div class="absolute inset-0 bg-neutral-900">
                    <img src="/images/auth-bg.png" alt="Salon Interior" class="h-full w-full object-cover opacity-60 mix-blend-luminosity grayscale-[50%] hover:grayscale-0 transition-all duration-1000">
                    <div class="absolute inset-0 bg-linear-to-t from-neutral-950 via-neutral-950/20 to-transparent"></div>
                </div>
                
                <a href="{{ route('home') }}" class="relative z-20 flex items-center gap-3 text-2xl font-bold tracking-tight transition-transform hover:scale-105" wire:navigate>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-linear-to-br from-rose-500 to-indigo-600 p-2.5 shadow-xl shadow-rose-500/20">
                        <x-app-logo-icon class="size-full text-white" />
                    </span>
                    <span class="bg-linear-to-r from-white to-white/70 bg-clip-text text-transparent">
                        {{ config('app.name', 'Salon Management') }}
                    </span>
                </a>

                @php
                    [$message, $author] = str(Illuminate\Foundation\Inspiring::quotes()->random())->explode('-');
                @endphp

                <div class="relative z-20 mt-auto">
                    <blockquote class="space-y-4">
                        <p class="text-2xl font-medium leading-relaxed italic text-white/90">&ldquo;{{ trim($message) }}&rdquo;</p>
                        <footer class="flex items-center gap-3">
                            <div class="h-px w-8 bg-rose-500"></div>
                            <span class="text-sm font-semibold tracking-widest uppercase text-rose-400">{{ trim($author) }}</span>
                        </footer>
                    </blockquote>
                </div>
            </div>

            <!-- Right Panel: Forms -->
            <div class="relative flex items-center justify-center w-full h-full p-8 lg:p-12 overflow-y-auto">
                <!-- Mobile Background (visible only on small screens) -->
                <div class="absolute inset-0 lg:hidden -z-10">
                    <img src="/images/auth-bg.png" alt="Salon Interior" class="h-full w-full object-cover opacity-20 blur-sm">
                    <div class="absolute inset-0 bg-neutral-950/80"></div>
                </div>

                <div class="mx-auto flex w-full flex-col justify-center space-y-8 sm:w-[400px] animate-fade-in">
                    <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 font-medium lg:hidden transition-transform hover:scale-105" wire:navigate>
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-linear-to-br from-rose-500 to-indigo-600 p-3 shadow-2xl shadow-rose-500/30">
                            <x-app-logo-icon class="size-full text-white" />
                        </span>
                        <span class="text-2xl font-bold text-white tracking-tight">{{ config('app.name', 'Salon') }}</span>
                    </a>
                    
                    <div class="relative">
                        <!-- Decorative glow -->
                        <div class="absolute -inset-4 bg-rose-500/10 blur-3xl -z-10 rounded-full"></div>
                        
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-2xl ring-1 ring-white/10">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in {
                animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
        </style>
        @fluxScripts
    </body>
</html>
