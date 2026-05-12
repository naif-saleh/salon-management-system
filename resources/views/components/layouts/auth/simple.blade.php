<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-neutral-950 antialiased overflow-hidden selection:bg-rose-500/30">
        <!-- Animated Background -->
        <div class="fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-rose-500/20 blur-[120px] animate-blob"></div>
            <div class="absolute top-[20%] -right-[10%] w-[35%] h-[35%] rounded-full bg-indigo-500/20 blur-[120px] animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-[10%] left-[20%] w-[45%] h-[45%] rounded-full bg-emerald-500/10 blur-[120px] animate-blob animation-delay-4000"></div>
            
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 mix-blend-overlay"></div>
            <div class="absolute inset-0 bg-linear-to-tr from-neutral-950 via-transparent to-neutral-950/50"></div>
        </div>

        <style>
            @keyframes blob {
                0% { transform: translate(0px, 0px) scale(1); }
                33% { transform: translate(30px, -50px) scale(1.1); }
                66% { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
            }
            .animate-blob {
                animation: blob 7s infinite alternate;
            }
            .animation-delay-2000 {
                animation-delay: 2s;
            }
            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>

        <div class="relative flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-sm flex-col gap-6 rounded-2xl border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-xl ring-1 ring-white/10">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium transition-transform hover:scale-105" wire:navigate>
                    <span class="flex h-12 w-12 mb-2 items-center justify-center rounded-xl bg-linear-to-br from-rose-500 to-indigo-600 p-2.5 shadow-lg shadow-rose-500/20">
                        <x-app-logo-icon class="size-full fill-white text-white" />
                    </span>
                    <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
                </a>
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
