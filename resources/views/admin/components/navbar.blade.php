<nav class="fixed top-0 z-50 w-full bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
    <div class="px-3 py-2.5 lg:px-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-slate-500 dark:text-slate-400 rounded-lg sm:hidden hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors">
                    <span class="sr-only">{{ __('Open sidebar') }}</span>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center ml-2 md:mr-24 group">
                    <div class="h-10 flex items-center justify-center mr-2 box-content group-hover:scale-105 transition-transform" style="max-width: 140px;">
                        @if(setting('site_logo'))
                            <img src="{{ str_starts_with(setting('site_logo'), 'uploads/') ? asset(setting('site_logo')) : asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', 'InvoicePro') }}" class="w-full h-full object-contain">
                        @else
                            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center shadow-lg shadow-primary-500/20">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="self-center text-xl font-black whitespace-nowrap text-slate-900 dark:text-white tracking-tight ms-2">
                                {{ setting('site_name', 'InvoicePro') }} <span class="text-[10px] bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 px-2 py-0.5 rounded-full ml-1 uppercase font-black">{{ __('Admin') }}</span>
                            </span>
                        @endif
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-4">
                @if(Schema::hasTable('addons') && \App\Models\Addon::where('name', 'CurrencyLangueage')->where('is_active', true)->exists())
                    @include('CurrencyLangueage::switcher')
                @endif
                <!-- User Profile -->
                <div class="flex items-center">
                    <button type="button" class="flex items-center gap-2 p-1 pr-3 text-sm font-bold text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl border border-slate-200 dark:border-slate-700 transition-all" id="user-menu-button" aria-expanded="false" data-dropdown-toggle="dropdown-user">
                        <div class="w-8 h-8 rounded-lg overflow-hidden bg-slate-100 flex items-center justify-center text-slate-400 shadow-md shadow-primary-500/10">
                            @if(auth()->user()->profile_photo && file_exists(public_path(auth()->user()->profile_photo)))
                                <img src="{{ asset(auth()->user()->profile_photo) }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                            @endif
                        </div>
                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <!-- Dropdown menu -->
                    <div class="z-50 hidden my-4 text-base list-none bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 min-w-[200px]" id="dropdown-user">
                        <div class="px-4 py-4" role="none">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1" role="none">{{ __('Admin Account') }}</p>
                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate" role="none">{{ auth()->user()->email }}</p>
                        </div>
                        <ul class="py-2" role="none">
                            <li>
                                <a href="{{ route('admin.profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary-600 transition-colors" role="menuitem">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    {{ __('Profile') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary-600 transition-colors" role="menuitem">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ __('Settings') }}
                                </a>
                            </li>
                            <li>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" role="menuitem">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    {{ __('Logout') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
