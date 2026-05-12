<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Salon POS') }} - Professional Salon Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black-900 text-white antialiased">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-black-900/95 backdrop-blur-sm border-b-2 border-red-500/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <x-logo class="text-2xl" />
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-white/80 hover:text-white transition-colors">
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 transition-all shadow-lg shadow-red-600/30">
                        {{ __('Get Started') }}
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16">
        <!-- Animated Background Gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-black-900 via-black-950 to-black-900">
            <!-- Animated gradient overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-red-600/20 via-transparent to-red-800/20 animate-gradient-shift"></div>
        </div>
        
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <!-- Floating orbs -->
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-red-600/20 rounded-full blur-3xl animate-float-slow"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-red-500/20 rounded-full blur-3xl animate-float-slow delay-2000"></div>
            <div class="absolute top-1/2 right-1/3 w-64 h-64 bg-red-700/15 rounded-full blur-3xl animate-float-medium"></div>
            <div class="absolute bottom-1/3 left-1/3 w-80 h-80 bg-red-800/15 rounded-full blur-3xl animate-float-medium delay-1000"></div>
            
            <!-- Animated grid pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: linear-gradient(rgba(239, 68, 68, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(239, 68, 68, 0.1) 1px, transparent 1px); background-size: 50px 50px; animation: grid-move 20s linear infinite;"></div>
            </div>
            
            <!-- Floating particles -->
            <div class="absolute inset-0">
                <div class="particle absolute top-1/4 left-1/5 w-2 h-2 bg-red-500 rounded-full animate-particle-1"></div>
                <div class="particle absolute top-1/3 right-1/4 w-1.5 h-1.5 bg-red-600 rounded-full animate-particle-2"></div>
                <div class="particle absolute bottom-1/4 left-1/3 w-2 h-2 bg-red-400 rounded-full animate-particle-3"></div>
                <div class="particle absolute top-1/2 right-1/5 w-1 h-1 bg-red-500 rounded-full animate-particle-4"></div>
                <div class="particle absolute bottom-1/3 right-1/3 w-1.5 h-1.5 bg-red-600 rounded-full animate-particle-5"></div>
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <!-- Logo -->
                <div class="mb-12 animate-fade-in-up flex justify-center hero-logo">
                    <x-logo class="text-6xl md:text-8xl lg:text-9xl" />
                </div>
                
                <!-- Main Heading -->
                <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-gradient-to-r from-white via-red-100 to-white bg-clip-text text-transparent animate-fade-in-up-delay">
                    Professional Salon Management
                    <span class="block text-red-600 mt-2 animate-fade-in-up-delay-2">Made Simple</span>
                </h1>
                
                <!-- Subheading -->
                <p class="text-xl md:text-2xl text-white/80 mb-8 max-w-3xl mx-auto leading-relaxed animate-fade-in-up-delay-2">
                    Complete POS system designed specifically for salons and barbershops. 
                    Manage appointments, track employees, process payments, and grow your business.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-16 animate-fade-in-up-delay-3">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-red-600 to-red-700 text-white text-lg font-semibold rounded-xl hover:from-red-700 hover:to-red-800 transition-all shadow-2xl shadow-red-600/50 hover:shadow-red-600/70 transform hover:scale-105 animate-pulse-slow">
                        {{ __('Start Free Trial') }}
                    </a>
                    <a href="#features" class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white text-lg font-semibold rounded-xl border-2 border-white/20 hover:bg-white/20 transition-all hover:scale-105">
                        {{ __('Learn More') }}
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto animate-fade-in-up-delay-4">
                    <div class="bg-black-800/50 backdrop-blur-sm rounded-xl p-6 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:scale-105 hover:shadow-xl hover:shadow-red-600/20">
                        <div class="text-4xl font-bold text-red-600 mb-2 animate-count-up">100%</div>
                        <div class="text-white/70">Uptime Guarantee</div>
                    </div>
                    <div class="bg-black-800/50 backdrop-blur-sm rounded-xl p-6 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:scale-105 hover:shadow-xl hover:shadow-red-600/20">
                        <div class="text-4xl font-bold text-red-600 mb-2">24/7</div>
                        <div class="text-white/70">Support Available</div>
                    </div>
                    <div class="bg-black-800/50 backdrop-blur-sm rounded-xl p-6 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:scale-105 hover:shadow-xl hover:shadow-red-600/20">
                        <div class="text-4xl font-bold text-red-600 mb-2">∞</div>
                        <div class="text-white/70">Unlimited Transactions</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-black-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    Everything You Need to <span class="text-red-600">Run Your Salon</span>
                </h2>
                <p class="text-xl text-white/70 max-w-2xl mx-auto">
                    Powerful features designed to streamline your operations and boost your revenue
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1: POS System -->
                <div class="bg-black-900 rounded-xl p-8 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:shadow-2xl hover:shadow-red-600/20 hover:scale-105 animate-fade-in-up">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Point of Sale</h3>
                    <p class="text-white/70 leading-relaxed">
                        Fast and intuitive POS system with support for multiple payment methods, 
                        discounts, and tax calculations. Print receipts instantly.
                    </p>
                </div>

                <!-- Feature 2: Employee Management -->
                <div class="bg-black-900 rounded-xl p-8 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:shadow-2xl hover:shadow-red-600/20 hover:scale-105 animate-fade-in-up-delay">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Employee Tracking</h3>
                    <p class="text-white/70 leading-relaxed">
                        Track employee performance, commissions, and productivity. 
                        Comprehensive reports show who's performing best and when.
                    </p>
                </div>

                <!-- Feature 3: Service Management -->
                <div class="bg-black-900 rounded-xl p-8 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:shadow-2xl hover:shadow-red-600/20 hover:scale-105 animate-fade-in-up-delay-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Service Catalog</h3>
                    <p class="text-white/70 leading-relaxed">
                        Manage your service menu with ease. Add, edit, and organize services 
                        with pricing and descriptions. Track which services are most popular.
                    </p>
                </div>

                <!-- Feature 4: Analytics & Reports -->
                <div class="bg-black-900 rounded-xl p-8 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:shadow-2xl hover:shadow-red-600/20 hover:scale-105 animate-fade-in-up-delay-3">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Advanced Analytics</h3>
                    <p class="text-white/70 leading-relaxed">
                        Real-time insights into your business. Revenue reports, employee performance, 
                        top services, and payment method analytics all in one place.
                    </p>
                </div>

                <!-- Feature 5: Customer Management -->
                <div class="bg-black-900 rounded-xl p-8 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:shadow-2xl hover:shadow-red-600/20 hover:scale-105 animate-fade-in-up-delay-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Customer Tracking</h3>
                    <p class="text-white/70 leading-relaxed">
                        Automatically track customer visits and spending. 
                        See customer history and build lasting relationships.
                    </p>
                </div>

                <!-- Feature 6: Cloud-Based -->
                <div class="bg-black-900 rounded-xl p-8 border-2 border-red-500/20 hover:border-red-500/50 transition-all hover:shadow-2xl hover:shadow-red-600/20 hover:scale-105 animate-fade-in-up-delay-5">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Cloud-Based SaaS</h3>
                    <p class="text-white/70 leading-relaxed">
                        Access your salon management system from anywhere. 
                        Each salon gets its own secure domain and isolated database.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-red-600/20 to-red-800/20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Ready to Transform Your Salon?
            </h2>
            <p class="text-xl text-white/80 mb-8">
                Join thousands of salons already using our system to streamline operations and increase revenue.
            </p>
            <a href="{{ route('register') }}" class="inline-block px-10 py-5 bg-gradient-to-r from-red-600 to-red-700 text-white text-xl font-semibold rounded-xl hover:from-red-700 hover:to-red-800 transition-all shadow-2xl shadow-red-600/50 hover:shadow-red-600/70 transform hover:scale-105">
                {{ __('Get Started Free') }}
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black-900 border-t-2 border-red-500/30 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="mb-4">
                        <x-logo class="text-2xl" />
                    </div>
                    <p class="text-white/70">
                        Professional salon management system designed to help you grow your business.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-white/70">
                        <li><a href="#features" class="hover:text-red-400 transition-colors">Features</a></li>
                        <li><a href="#" class="hover:text-red-400 transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-red-400 transition-colors">Documentation</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-white/70">
                        <li><a href="#" class="hover:text-red-400 transition-colors">Contact Us</a></li>
                        <li><a href="#" class="hover:text-red-400 transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-red-400 transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-white/10 text-center text-white/60">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <x-logo class="text-lg" />
                </div>
                <p>&copy; {{ date('Y') }} All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
