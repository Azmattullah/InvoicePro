<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('Client Portal')) — {{ setting('site_name', 'InvoicePro') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ setting('site_favicon') ? asset('storage/' . setting('site_favicon')) : asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300..900;1,14..32,300..900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <script>
        // Apply theme before page renders to avoid flash
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
                    colors: {
                        primary: {
                            "50":"#eff6ff","100":"#dbeafe","200":"#bfdbfe","300":"#93c5fd","400":"#60a5fa",
                            "500":"#3b82f6","600":"#2563eb","700":"#1d4ed8","800":"#1e40af","900":"#1e3a8a","950":"#172554"
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }

        /* Sidebar scrollbar */
        #client-sidebar::-webkit-scrollbar { width: 3px; }
        #client-sidebar::-webkit-scrollbar-track { background: transparent; }
        #client-sidebar::-webkit-scrollbar-thumb { background: rgba(148,163,184,0.3); border-radius: 10px; }

        /* Sidebar gradient line */
        .sidebar-active-indicator {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: linear-gradient(180deg, #3b82f6, #1d4ed8);
            border-radius: 0 4px 4px 0;
        }

        /* Page fade-in */
        .page-content { animation: fadeUp 0.3s ease-out; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-50 dark:bg-[#0B0F1A] text-slate-900 dark:text-slate-100">

{{-- ===================== TOP NAV ===================== --}}
<nav class="fixed top-0 left-0 right-0 z-50 h-16 bg-white/80 dark:bg-slate-900/80 backdrop-blur-lg border-b border-slate-200/80 dark:border-slate-800/80 shadow-sm">
    <div class="h-full px-4 lg:px-6 flex items-center justify-between">

        {{-- Left: Hamburger + Logo --}}
        <div class="flex items-center gap-3">
            <button data-drawer-target="client-sidebar" data-drawer-toggle="client-sidebar"
                class="p-2 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors sm:hidden">
                <i class="fas fa-bars text-sm"></i>
            </button>

            <a href="{{ route('client.dashboard') }}" class="flex items-center gap-3 group">
                @if(setting('site_logo'))
                    @php
                        $logoPath = setting('site_logo');
                        $logoUrl = str_starts_with($logoPath, 'uploads/') ? asset($logoPath) : asset('storage/' . $logoPath);
                    @endphp
                    <img src="{{ $logoUrl }}" class="h-8 w-auto object-contain" alt="{{ setting('site_name') }}">
                @else
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center shadow-lg shadow-primary-600/25">
                        <i class="fas fa-bolt text-white text-sm"></i>
                    </div>
                    <span class="font-black text-slate-900 dark:text-white text-lg tracking-tight hidden sm:block">{{ setting('site_name', 'InvoicePro') }}</span>
                @endif
            </a>


        </div>

        {{-- Right: Language + Theme (from switcher addon) + User Menu --}}
        <div class="flex items-center gap-2">
            @if(\Illuminate\Support\Facades\Schema::hasTable('addons') && \App\Models\Addon::where('name', 'CurrencyLangueage')->where('is_active', true)->exists())
                @include('CurrencyLangueage::switcher')
            @else
                {{-- Standalone dark mode when addon not active --}}
                <button id="standalone-theme-toggle" type="button"
                    class="p-2.5 rounded-xl text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition-all">
                    <svg id="std-dark-icon" class="hidden w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <svg id="std-light-icon" class="hidden w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                </button>
            @endif

            {{-- User Avatar Button --}}
            @php $clientUser = auth()->guard('client')->user(); @endphp
            <button type="button" id="client-user-btn" data-dropdown-toggle="client-user-dropdown"
                class="flex items-center gap-2.5 pl-1 pr-3 py-1 rounded-xl bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition-all group">
                <div class="w-8 h-8 rounded-lg overflow-hidden flex-shrink-0 shadow-sm">
                    @if($clientUser->profile_photo && file_exists(public_path($clientUser->profile_photo)))
                        <img src="{{ asset($clientUser->profile_photo) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white font-black text-xs uppercase">
                            {{ substr($clientUser->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="hidden sm:block text-left">
                    <p class="text-xs font-black text-slate-900 dark:text-white leading-tight">{{ $clientUser->name }}</p>
                    <p class="text-[10px] text-slate-400 leading-tight truncate max-w-[120px]">{{ $clientUser->email }}</p>
                </div>
                <i class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors ml-1"></i>
            </button>

            <div id="client-user-dropdown" class="z-50 hidden my-2 bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 w-56 overflow-hidden">
                <div class="p-4 bg-gradient-to-br from-primary-600 to-primary-800 text-white">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl overflow-hidden flex-shrink-0 border-2 border-white/30">
                            @if($clientUser->profile_photo && file_exists(public_path($clientUser->profile_photo)))
                                <img src="{{ asset($clientUser->profile_photo) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-white/20 flex items-center justify-center font-black uppercase text-sm">{{ substr($clientUser->name, 0, 1) }}</div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-black text-sm truncate">{{ $clientUser->name }}</p>
                            <p class="text-[10px] text-white/70 truncate">{{ $clientUser->email }}</p>
                        </div>
                    </div>
                </div>
                <ul class="py-2">
                    <li>
                        <a href="{{ route('client.profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                            <i class="fas fa-user-edit w-4 text-slate-400"></i> {{ __('My Profile') }}
                        </a>
                    </li>
                    <li class="border-t border-slate-100 dark:border-slate-800 mt-1 pt-1">
                        <form method="POST" action="{{ route('client.logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm font-bold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <i class="fas fa-sign-out-alt w-4"></i> {{ __('Sign out') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

{{-- ===================== SIDEBAR ===================== --}}
@include('client.sidebar')

{{-- ===================== MAIN CONTENT ===================== --}}
<div class="sm:ml-72 pt-16 min-h-screen">
    <main class="p-6 lg:p-8">
        {{-- Page Header --}}
        @hasSection('page_title')
        <div class="mb-8">
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">@yield('page_title')</h1>
        </div>
        @endif

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-2xl text-emerald-700 dark:text-emerald-400 text-sm font-bold">
                <i class="fas fa-check-circle text-base flex-shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl text-red-700 dark:text-red-400 text-sm font-bold">
                <i class="fas fa-exclamation-circle text-base flex-shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="page-content">
            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

<script>
    // Standalone dark mode (only if addon not present)
    const stdBtn = document.getElementById('standalone-theme-toggle');
    if (stdBtn) {
        const stdDark = document.getElementById('std-dark-icon');
        const stdLight = document.getElementById('std-light-icon');
        if (document.documentElement.classList.contains('dark')) stdLight.classList.remove('hidden');
        else stdDark.classList.remove('hidden');
        stdBtn.addEventListener('click', () => {
            stdDark.classList.toggle('hidden');
            stdLight.classList.toggle('hidden');
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('color-theme', isDark ? 'dark' : 'light');
        });
    }
</script>

@stack('js')
</body>
</html>
