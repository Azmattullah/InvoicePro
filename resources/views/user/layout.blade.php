<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50 dark:bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? __('User Dashboard') }} - {{ setting('site_name', 'InvoicePro') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ setting('site_favicon') ? (str_starts_with(setting('site_favicon'), 'uploads/') ? asset(setting('site_favicon')) : asset('storage/' . setting('site_favicon'))) : asset('favicon.ico') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind 4 + Flowbite -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                    },
                    colors: {
                        primary: {
                            "50": "#eff6ff", "100": "#dbeafe", "200": "#bfdbfe", "300": "#93c5fd", "400": "#60a5fa", 
                            "500": "#3b82f6", "600": "#2563eb", "700": "#1d4ed8", "800": "#1e40af", "900": "#1e3a8a", "950": "#172554"
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        .sidebar-active { background-color: #f1f5f9; color: #1e40af; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
    @stack('styles')
</head>
@if(session()->has('impersonator_id'))
<div class="fixed top-0 left-0 right-0 z-[100] bg-primary-600 text-white py-1.5 px-4 shadow-lg flex items-center justify-center gap-4">
    <div class="flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        <span class="text-xs font-black uppercase tracking-tight">{{ __('Impersonating Client:') }} <span class="bg-white/20 px-2 py-0.5 rounded ml-1">{{ auth()->user()->email }}</span></span>
    </div>
    <a href="{{ route('admin.back-to-admin') }}" class="bg-white text-primary-600 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-slate-50 transition-colors shadow-sm">
        {{ __('Back to Admin') }}
    </a>
</div>
<style>nav.fixed { top: 40px !important; } aside#logo-sidebar { margin-top: 40px !important; } .mt-14 { margin-top: calc(3.5rem + 40px) !important; }</style>
@endif
@if(isset($sysStatusFlag) && $sysStatusFlag)
<div class="{{ session()->has('impersonator_id') ? 'mt-10' : '' }} bg-red-600 text-white py-1.5 px-4 shadow-lg flex items-center justify-center gap-4 sticky top-0 z-[100]">
    <div class="flex items-center gap-2">
        <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        <span class="text-[10px] font-black uppercase tracking-widest">{{ __('System Unprovisioned: Please contact administrator') }}</span>
    </div>
</div>
@endif

<div class="min-h-full">
    <!-- Top Navigation -->
    <nav class="fixed top-0 z-50 w-full bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
        <div class="px-3 py-2.5 lg:px-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start">
                    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-slate-500 dark:text-slate-400 rounded-lg sm:hidden hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors">
                        <span class="sr-only">{{ __('Open sidebar') }}</span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                    </button>
                    <a href="{{ route('user.dashboard') }}" class="flex items-center ml-2 md:mr-24 group">
                        <div class="h-10 flex items-center justify-center mr-2 box-content group-hover:scale-105 transition-transform" style="max-width: 140px;">
                            @if(setting('site_logo'))
                                <img src="{{ str_starts_with(setting('site_logo'), 'uploads/') ? asset(setting('site_logo')) : asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', 'InvoicePro') }}" class="w-full h-full object-contain">
                            @else
                                <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center shadow-lg shadow-primary-500/20">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <span class="self-center text-xl font-black whitespace-nowrap text-slate-900 dark:text-white tracking-tight ms-2">
                                    {{ setting('site_name', 'InvoicePro') }}
                                </span>
                            @endif
                        </div>
                    </a>
                </div>

                <!-- Desktop Search / Actions -->
                <div class="hidden md:flex flex-1 max-w-md mx-10">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs rounded-xl focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2" placeholder="{{ __('Search invoices, clients...') }}">
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    @if(Schema::hasTable('addons') && \App\Models\Addon::where('name', 'CurrencyLangueage')->where('is_active', true)->exists())
                        @include('CurrencyLangueage::switcher')
                    @endif

                    <!-- Notifications Dropdown -->
                    <div class="flex items-center">
                        <button type="button" class="relative p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all" id="notification-button" data-dropdown-toggle="dropdown-notification">
                            <span class="sr-only">{{ __('View notifications') }}</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            @php
                                $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                            @endphp
                            <div id="notif-badge-container">
                                @if($unreadCount > 0)
                                    <div class="absolute top-2 right-2.5 w-4 h-4 bg-red-500 text-white text-[8px] font-black flex items-center justify-center rounded-full border-2 border-white">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </div>
                                @endif
                            </div>
                        </button>

                        <!-- Notification Dropdown -->
                        <div class="z-50 hidden my-4 text-base list-none bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 min-w-[320px] max-w-[320px]" id="dropdown-notification">
                            <div class="px-4 py-3 bg-slate-50/50 dark:bg-slate-800/50 flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-widest">{{ __('Notifications') }}</span>
                                <div id="notif-new-label">
                                    @if($unreadCount > 0)
                                        <span class="text-[10px] bg-primary-100 text-primary-700 px-2 py-0.5 rounded-full font-bold">{{ __('New') }} {{ $unreadCount }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="max-h-[350px] overflow-y-auto custom-scrollbar" id="notif-dropdown-content">
                                @php
                                    $recentNotifications = auth()->user()->notifications()->latest()->take(5)->get();
                                @endphp
                                @include('user.notifications.dropdown_items', ['recentNotifications' => $recentNotifications])
                            </div>
                            <div class="p-3 bg-slate-50/50 dark:bg-slate-800/50 text-center">
                                <a href="{{ route('user.notifications.index') }}" class="text-[10px] font-black text-primary-600 dark:text-primary-400 uppercase tracking-widest hover:text-primary-700 dark:hover:text-primary-300 transition-colors">{{ __('See all activity') }}</a>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile -->
                    <div class="flex items-center">
                        <button type="button" class="flex items-center gap-2 p-1 pr-3 text-sm font-bold text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl border border-slate-200 dark:border-slate-700 transition-all" id="user-menu-button" aria-expanded="false" data-dropdown-toggle="dropdown-user">
                            <div class="w-8 h-8 rounded-lg overflow-hidden shadow-md flex-shrink-0">
                                @if(auth()->user()->profile_photo && file_exists(public_path(auth()->user()->profile_photo)))
                                    <img src="{{ asset(auth()->user()->profile_photo) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-primary-600 flex items-center justify-center text-white font-black text-xs uppercase">{{ substr(auth()->user()->name, 0, 1) }}</div>
                                @endif
                            </div>
                            <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <!-- Dropdown menu -->
                        <div class="z-50 hidden my-4 text-base list-none bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 min-w-[200px]" id="dropdown-user">
                            <div class="px-4 py-4" role="none">
                                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1" role="none">{{ __('Account') }}</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white truncate" role="none">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="px-4 py-4 bg-slate-50/50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                                @php
                                    $sub = auth()->user()->currentSubscription();
                                @endphp
                                <div class="space-y-1 mb-4">
                                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">{{ __('Active Plan') }}</p>
                                    <p class="text-sm font-black text-slate-900 dark:text-white tracking-tight">{{ $sub ? $sub->plan->name : __('Basic Account') }}</p>
                                </div>
                            </div>
                            <ul class="py-2" role="none">
                                <li>
                                    <a href="{{ route('user.profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary-600 transition-colors" role="menuitem">
                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        {{ __('My Profile') }}
                                    </a>
                                </li>
                                <li>
                                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" role="menuitem">
                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        {{ __('Sign out') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    @include('user.sidebar')

    <!-- Main Content -->
    <div class="p-4 sm:ml-72 transition-all duration-300 bg-slate-50 dark:bg-slate-900 min-h-screen">
        <div class="p-4 mt-14">
            @if(session('success'))
                <div id="alert-success" class="flex items-center p-4 mb-4 text-emerald-800 dark:text-emerald-400 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-100 dark:border-emerald-800 shadow-sm" role="alert">
                    <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                    </svg>
                    <span class="sr-only">{{ __('Success') }}</span>
                    <div class="ms-3 text-sm font-medium">{{ session('success') }}</div>
                    <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-emerald-50 dark:bg-transparent text-emerald-500 rounded-lg focus:ring-2 focus:ring-emerald-400 p-1.5 hover:bg-emerald-200 dark:hover:bg-emerald-800 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-success" aria-label="{{ __('Close') }}">
                        <span class="sr-only">{{ __('Close') }}</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
</form>

<audio id="notification-sound" class="hidden" preload="auto">
    <source src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" type="audio/mpeg">
</audio>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

<script>
    let currentUnreadCount = {{ auth()->user()->notifications()->where('is_read', false)->count() }};
    const sound = document.getElementById('notification-sound');

    // Notification Click Handler
    document.addEventListener('click', function(e) {
        const notificationItem = e.target.closest('.notification-item');
        if (notificationItem) {
            const id = notificationItem.dataset.notificationId;
            const isRead = notificationItem.dataset.isRead;
            
            if (id && isRead == 0) {
                e.preventDefault(); // Prevent immediate navigation
                const href = notificationItem.getAttribute('href');
                
                // Optimistically mark as read in UI
                notificationItem.dataset.isRead = 1;
                const indicator = notificationItem.querySelector('.w-2.h-2.bg-primary-600.rounded-full');
                if (indicator) indicator.remove();
                
                // Decrease counter
                const badgeContainer = document.getElementById('notif-badge-container');
                const labelContainer = document.getElementById('notif-new-label');
                let newCount = Math.max(0, currentUnreadCount - 1);
                currentUnreadCount = newCount;
                
                if (newCount > 0) {
                    badgeContainer.innerHTML = `<div class="absolute top-2 right-2.5 w-4 h-4 bg-red-500 text-white text-[8px] font-black flex items-center justify-center rounded-full border-2 border-white">${newCount > 9 ? '9+' : newCount}</div>`;
                    labelContainer.innerHTML = `<span class="text-[10px] bg-primary-100 text-primary-700 px-2 py-0.5 rounded-full font-bold">New ${newCount}</span>`;
                } else {
                    badgeContainer.innerHTML = '';
                    labelContainer.innerHTML = '';
                }

                // Send request
                fetch(`/user/notifications/${id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                }).then(() => {
                    window.location.href = href;
                }).catch(() => {
                    window.location.href = href;
                });
            }
        }
    });

    function checkNotifications() {
        fetch('{{ route("user.notifications.check") }}')
            .then(response => response.json())
            .then(data => {
                if (data.unreadCount > currentUnreadCount) {
                    // Play sound
                    sound.play().catch(e => console.log('Sound playback failed:', e));
                    
                    // Update badge
                    const badgeContainer = document.getElementById('notif-badge-container');
                    const labelContainer = document.getElementById('notif-new-label');
                    
                    if (data.unreadCount > 0) {
                        badgeContainer.innerHTML = `<div class="absolute top-2 right-2.5 w-4 h-4 bg-red-500 text-white text-[8px] font-black flex items-center justify-center rounded-full border-2 border-white">${data.unreadCount > 9 ? '9+' : data.unreadCount}</div>`;
                        labelContainer.innerHTML = `<span class="text-[10px] bg-primary-100 text-primary-700 px-2 py-0.5 rounded-full font-bold">New ${data.unreadCount}</span>`;
                    } else {
                        badgeContainer.innerHTML = '';
                        labelContainer.innerHTML = '';
                    }

                    // Update dropdown content
                    document.getElementById('notif-dropdown-content').innerHTML = data.html;
                }
                currentUnreadCount = data.unreadCount;
            })
            .catch(error => console.error('Error checking notifications:', error));
    }

    // Check every 20 seconds
    setInterval(checkNotifications, 20000);
</script>
@stack('scripts')
</body>
</html>
