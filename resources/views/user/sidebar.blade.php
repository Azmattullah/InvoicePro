<aside id="logo-sidebar" class="fixed top-0 left-0 z-40 w-72 h-screen pt-20 transition-transform -translate-x-full bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 sm:translate-x-0 group/sidebar" aria-label="Sidebar">
   <div class="h-full px-5 pb-6 overflow-y-auto bg-white dark:bg-slate-900 flex flex-col justify-between custom-scrollbar">
      <div class="space-y-8">
         <!-- Main Navigation -->
         <nav>
            <p class="px-3 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">{{ __('Dashboard & Analytics') }}</p>
            <ul class="space-y-2 font-medium">
               <li>
                  <a href="{{ route('client.dashboard') }}" target="_blank" class="flex items-center p-3 rounded-2xl transition-all duration-300 group text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700 transition-colors">
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight text-sm">{{ __('Client Portal') }}</span>
                     <span class="ml-2 px-1.5 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-gradient-to-r from-violet-500 to-purple-600 text-white shadow-sm shadow-violet-500/30 leading-none">{{ __('Addon') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('user.dashboard') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.dashboard') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.dashboard') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Overview') }}</span>
                     @if(request()->routeIs('user.dashboard'))
                        <div class="ms-auto w-1.5 h-1.5 bg-primary-600 rounded-full shadow-[0_0_8px_rgba(37,99,235,0.5)]"></div>
                     @endif
                  </a>
               </li>
               <li>
                  <a href="{{ route('user.reports.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.reports.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.reports.*') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.reports.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Reports') }}</span>
                     @if(request()->routeIs('user.reports.*'))
                        <div class="ms-auto w-1.5 h-1.5 bg-primary-600 rounded-full shadow-[0_0_8px_rgba(37,99,235,0.5)]"></div>
                     @endif
                  </a>
               </li>
               <li>
                  <a href="{{ route('user.clients.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.clients.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.clients.*') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.clients.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Clients') }}</span>
                     @if(request()->routeIs('user.clients.*'))
                        <div class="ms-auto w-1.5 h-1.5 bg-primary-600 rounded-full shadow-[0_0_8px_rgba(37,99,235,0.5)]"></div>
                     @endif
                  </a>
               </li>
               <li>
                  <a href="{{ route('user.invoices.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.invoices.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.invoices.*') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.invoices.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Invoices') }}</span>
                     @if(request()->routeIs('user.invoices.*'))
                        <div class="ms-auto w-1.5 h-1.5 bg-primary-600 rounded-full shadow-[0_0_8px_rgba(37,99,235,0.5)]"></div>
                     @endif
                  </a>
               </li>
               <li>
                  <a href="{{ route('user.recurring-invoices.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.recurring-invoices.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.recurring-invoices.*') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.recurring-invoices.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Recurring Invoices') }}</span>
                     @if(request()->routeIs('user.recurring-invoices.*'))
                        <div class="ms-auto w-1.5 h-1.5 bg-primary-600 rounded-full shadow-[0_0_8px_rgba(37,99,235,0.5)]"></div>
                     @endif
                  </a>
               </li>
               @php 
                  $digitalProductActive = \App\Models\Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists();
                  $user = auth()->user();
                  $hasDigitalPlan = false;
                  if ($user->role === 'admin') {
                      $hasDigitalPlan = true;
                  } else {
                      $latestSub = $user->subscription()->with('plan')->latest()->first();
                      if ($latestSub && $latestSub->plan && $latestSub->plan->has_digital_products) {
                          $hasDigitalPlan = true;
                      }
                  }
               @endphp
               @if($digitalProductActive && $hasDigitalPlan)
               <li>
                  <a href="{{ route('user.digital-products.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.digital-products.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.digital-products.*') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.digital-products.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Digital Products') }}</span>
                     <span class="ml-2 px-1.5 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-gradient-to-r from-violet-500 to-purple-600 text-white shadow-sm shadow-violet-500/30 leading-none">{{ __('Addon') }}</span>
                     @if(request()->routeIs('user.digital-products.*'))
                        <div class="ms-auto w-1.5 h-1.5 bg-primary-600 rounded-full shadow-[0_0_8px_rgba(37,99,235,0.5)]"></div>
                     @endif
                  </a>
               </li>
                <li>
                   <a href="{{ route('user.digital-products.orders') }}" class="flex items-center p-3 pl-6 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.digital-products.orders') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                      <div class="w-8 h-8 flex items-center justify-center rounded-xl {{ request()->routeIs('user.digital-products.orders') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white' }} transition-colors">
                         <svg class="w-4 h-4 {{ request()->routeIs('user.digital-products.orders') ? 'text-primary-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                      </div>
                      <span class="ms-3 text-sm font-bold tracking-tight">{{ __('Orders') }}</span>
                      @php $pendingCount = \App\Models\DigitalProductOrder::where('user_id', auth()->id())->where('status','pending')->count(); @endphp
                      @if($pendingCount > 0)
                         <span class="ms-auto px-1.5 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-[9px] font-black">{{ $pendingCount }}</span>
                      @endif
                   </a>
                </li>
                <li>
                   <a href="{{ route('user.digital-products.transactions') }}" class="flex items-center p-3 pl-6 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.digital-products.transactions') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                      <div class="w-8 h-8 flex items-center justify-center rounded-xl {{ request()->routeIs('user.digital-products.transactions') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white' }} transition-colors">
                         <svg class="w-4 h-4 {{ request()->routeIs('user.digital-products.transactions') ? 'text-primary-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                      </div>
                      <span class="ms-3 text-sm font-bold tracking-tight">{{ __('Transactions') }}</span>
                   </a>
                </li>
               @endif
            </ul>
         </nav>

         <!-- Financials Group -->
         <nav>
            <p class="px-3 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">{{ __('Financials') }}</p>
            <ul class="space-y-2 font-medium">
               <li>
                  <a href="{{ route('user.payments.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.payments.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.payments.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.payments.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Payments') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('user.gateways.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.gateways.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.gateways.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.gateways.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Gateways') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('user.products.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.products.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.products.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.products.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Items/Inventory') }}</span>
                  </a>
               </li>
            </ul>
         </nav>

         <!-- Preferences Group -->
         <nav>
            <p class="px-3 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">{{ __('Account & Billing') }}</p>
            <ul class="space-y-2 font-medium">
               <li>
                  <a href="{{ route('user.subscription.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.subscription.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.subscription.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.subscription.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('My Plan') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('user.api.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('user.api.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('user.api.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('user.api.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('API & Integration') }}</span>
                  </a>
               </li>
            </ul>
         </nav>
      </div>

      <!-- Footer Actions -->
      <div class="space-y-4 pt-6 mt-6 border-t border-slate-100">

         <!-- Logout Button -->
         <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center w-full p-4 rounded-2xl text-red-500 font-black text-xs uppercase tracking-widest hover:bg-red-50 dark:hover:bg-red-900/20 transition-all group">
            <div class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-100 dark:bg-red-900/40 group-hover:bg-red-200 dark:group-hover:bg-red-900/60 transition-colors mr-3">
               <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </div>
            {{ __('Logout') }}
            <svg class="w-4 h-4 ms-auto opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
         </button>
      </div>
   </div>
</aside>
