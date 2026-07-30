<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('InvoicePro - Professional Invoicing & Subscription Management'))</title>
    <link rel="icon" type="image/x-icon" href="{{ setting('site_favicon') ? (str_starts_with(setting('site_favicon'), 'uploads/') ? asset(setting('site_favicon')) : asset('storage/' . setting('site_favicon'))) : asset('favicon.ico') }}">
    
    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
    @yield('styles')
</head>
<body class="bg-gray-50 dark:bg-slate-900 text-slate-800 dark:text-slate-300 antialiased selection:bg-primary-500 selection:text-white transition-colors duration-300">

    @if(isset($sysStatusFlag) && $sysStatusFlag)
    <div class="bg-red-600 text-white py-1.5 px-4 shadow-lg flex items-center justify-center gap-4 fixed top-0 w-full z-[100]">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span class="text-[10px] font-black uppercase tracking-widest">{{ __('System Unprovisioned: Feature Restricted Mode') }}</span>
        </div>
    </div>
    <style>nav.fixed { top: 32px !important; } main.pt-20 { pt-28 !important; }</style>
    @endif

    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-300 glass" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="flex items-center gap-2 group">
                        @if(setting('site_logo'))
                            <img src="{{ str_starts_with(setting('site_logo'), 'uploads/') ? asset(setting('site_logo')) : asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', 'InvoicePro') }}" class="h-10 w-auto object-contain group-hover:scale-105 transition-transform">
                        @else
                            <div class="w-10 h-10 rounded-xl bg-primary-600 text-white flex items-center justify-center shadow-lg shadow-primary-500/30 group-hover:scale-105 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <span class="text-xl font-black text-slate-900 dark:text-white tracking-tight">{{ setting('site_name', 'InvoicePro') }}</span>
                        @endif
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/#features" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Features') }}</a>
                    <a href="/#how-it-works" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('How it Works') }}</a>
                    <a href="/#pricing" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Pricing') }}</a>
                    
                    @php
                        $headerPages = \App\Models\Page::whereIn('position', ['header', 'both'])->where('is_active', true)->get();
                    @endphp
                    @foreach($headerPages as $page)
                        <a href="{{ route('public.pages.show', $page->slug) }}" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ $page->title }}</a>
                    @endforeach
                    
                    <a href="{{ route('public.contact') }}" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Contact') }}</a>
                </div>

                <!-- CTA Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    @if(Schema::hasTable('addons') && \App\Models\Addon::where('name', 'CurrencyLangueage')->where('is_active', true)->exists())
                        @include('CurrencyLangueage::switcher')
                    @endif
                    
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-xl bg-primary-600 text-white text-sm font-bold shadow-lg shadow-primary-500/30 hover:bg-primary-700 hover:-translate-y-0.5 transition-all">
                            {{ __('Dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-900 dark:text-white hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Log in') }}</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-primary-600 text-white text-sm font-bold shadow-lg shadow-primary-500/30 hover:bg-primary-700 hover:-translate-y-0.5 transition-all">
                            {{ __('Get Started') }}
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-slate-500 hover:text-slate-900 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 absolute w-full left-0 top-20 shadow-xl">
            <div class="px-4 py-3 border-b border-slate-50 dark:border-slate-800 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Preferences') }}</span>
                @if(Schema::hasTable('addons') && \App\Models\Addon::where('name', 'CurrencyLangueage')->where('is_active', true)->exists())
                    @include('CurrencyLangueage::switcher')
                @endif
            </div>
            <div class="px-4 py-5 space-y-4">
                <a href="/#features" class="block text-base font-bold text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">{{ __('Features') }}</a>
                <a href="/#pricing" class="block text-base font-bold text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">{{ __('Pricing') }}</a>
                <a href="{{ route('public.contact') }}" class="block text-base font-bold text-slate-600 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400">{{ __('Contact') }}</a>
                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-col space-y-3">
                     @auth
                        <a href="{{ url('/dashboard') }}" class="block w-full text-center px-5 py-3 rounded-xl bg-primary-600 text-white font-bold">{{ __('Dashboard') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center px-5 py-3 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-bold">{{ __('Log in') }}</a>
                        <a href="{{ route('register') }}" class="block w-full text-center px-5 py-3 rounded-xl bg-primary-600 text-white font-bold">{{ __('Get Started') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20 min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 pt-16 pb-8 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Brand -->
                <div class="col-span-1 lg:col-span-1">
                    <a href="/" class="flex items-center gap-2 mb-6">
                        @if(setting('site_logo'))
                            <img src="{{ str_starts_with(setting('site_logo'), 'uploads/') ? asset(setting('site_logo')) : asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', 'InvoicePro') }}" class="h-8 w-auto object-contain">
                        @else
                            <div class="w-8 h-8 rounded-lg bg-primary-600 text-white flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <span class="text-lg font-black text-slate-900 dark:text-white tracking-tight">{{ setting('site_name', 'InvoicePro') }}</span>
                        @endif
                    </a>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6">
                        {{ __('Empowering freelancers and agencies with professional invoicing, automated payments, and client management tools.') }}
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Product -->
                <div>
                    <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider mb-6">{{ __('Product') }}</h3>
                    <ul class="space-y-4">
                        <li><a href="/#features" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Features') }}</a></li>
                        <li><a href="/#pricing" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Pricing') }}</a></li>
                        <li><a href="#" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Testimonials') }}</a></li>
                        <li><a href="#" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Roadmap') }}</a></li>
                    </ul>
                </div>

                <!-- Resources -->
                <div>
                    <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider mb-6">{{ __('Resources') }}</h3>
                    <ul class="space-y-4">
                        <li><a href="/#faq" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Help Center') }}</a></li>
                        <li><a href="{{ route('public.contact') }}" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('Contact Support') }}</a></li>
                        <li><a href="#" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('API Documentation') }}</a></li>
                        <li><a href="{{ route('client.login') }}" class="text-sm font-medium text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 font-bold transition-colors flex items-center gap-1.5"><i class="fas fa-user-circle text-[12px]"></i> {{ __('Client Login') }}</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div>
                    <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider mb-6">{{ __('Legal') }}</h3>
                    <ul class="space-y-4">
                        @php
                            $footerPages = \App\Models\Page::whereIn('position', ['footer', 'both'])->where('is_active', true)->get();
                        @endphp
                        @foreach($footerPages as $page)
                            <li><a href="{{ route('public.pages.show', $page->slug) }}" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ $page->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 dark:border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                    &copy; {{ date('Y') }} {{ setting('site_name', 'InvoicePro') }}. {{ __('All rights reserved.') }}
                </p>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    {{ __('Systems Operational') }}
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
    @yield('scripts')
</body>
</html>
