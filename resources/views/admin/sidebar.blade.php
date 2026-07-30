<aside id="logo-sidebar" class="fixed top-0 left-0 z-40 w-72 h-screen pt-20 transition-transform -translate-x-full bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 sm:translate-x-0 group/sidebar" aria-label="Sidebar">
   <div class="h-full px-5 pb-6 overflow-y-auto bg-white dark:bg-slate-900 flex flex-col justify-between custom-scrollbar">
      <div class="space-y-8">
         <!-- Core Management -->
         <nav>
            <p class="px-3 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">{{ __('Core Management') }}</p>
            <ul class="space-y-2 font-medium">
               <li>
                  <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Dashboard') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.users.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.users.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.users.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('System Users') }}</span>
                  </a>
               </li>
            </ul>
         </nav>

         <!-- Billing & Financials -->
         <nav>
            <p class="px-3 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">{{ __('Billing & Revenue') }}</p>
            <ul class="space-y-2 font-medium">
               <li>
                  <a href="{{ route('admin.invoices.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.invoices.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.invoices.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.invoices.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('All Invoices') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.payments.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.payments.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.payments.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.payments.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Payment Logs') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.plans.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.plans.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.plans.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.plans.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('SaaS Plans') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.subscriptions.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.subscriptions.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.subscriptions.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.subscriptions.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Plan Requests') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.reminders.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.reminders.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.reminders.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.reminders.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Payment Reminders') }}</span>
                  </a>
               </li>
            </ul>
         </nav>
 
         <!-- Content Management -->
         <nav>
            <p class="px-3 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">{{ __('Content Management') }}</p>
            <ul class="space-y-2 font-medium">
               <li>
                  <a href="{{ route('admin.pages.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.pages.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.pages.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.pages.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Dynamic Pages') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.contacts.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.contacts.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.contacts.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.contacts.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Contact Messages') }}</span>
                  </a>
               </li>
            </ul>
         </nav>

         <!-- System Group -->
         <nav>
            <p class="px-3 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">{{ __('System Settings') }}</p>
            <ul class="space-y-2 font-medium">
               <li>
                  <a href="{{ route('admin.settings.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.settings.index') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.settings.index') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.settings.index') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 1.756 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Global Settings') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.settings.payment-gateway') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.settings.payment-gateway') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-400 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-100' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.settings.payment-gateway') ? 'bg-white dark:bg-slate-800 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 group-hover:bg-white dark:group-hover:bg-slate-700' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.settings.payment-gateway') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Payment Gateway') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.telegram.settings') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.telegram.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.telegram.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.telegram.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Telegram Bot') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.mail-templates.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.mail-templates.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.mail-templates.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Email Templates') }}</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('admin.addons.index') }}" class="flex items-center p-3 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.addons.*') ? 'bg-primary-50 text-primary-700 shadow-[0_4px_12px_-4px_rgba(37,99,235,0.2)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
                     <div class="w-9 h-9 flex items-center justify-center rounded-xl {{ request()->routeIs('admin.addons.*') ? 'bg-white shadow-sm' : 'bg-slate-100 group-hover:bg-white' }} transition-colors">
                        <i class="fa-solid fa-puzzle-piece {{ request()->routeIs('admin.addons.*') ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600' }}"></i>
                     </div>
                     <span class="ms-3.5 font-bold tracking-tight">{{ __('Manage Addons') }}</span>
                  </a>
               </li>
            </ul>
         </nav>
      </div>

      <!-- Sign Out layer -->
      <div class="pt-6 mt-6 border-t border-slate-100 dark:border-slate-800">
         <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center w-full p-4 rounded-2xl text-red-500 font-black text-xs uppercase tracking-widest hover:bg-red-50 dark:hover:bg-red-900/20 transition-all group">
            <div class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-100 dark:bg-red-900/40 group-hover:bg-red-200 dark:group-hover:bg-red-900/60 transition-colors mr-3">
               <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </div>
            {{ __('Logout') }}
            <svg class="w-4 h-4 ms-auto opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
         </button>
         <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
      </div>
   </div>
</aside>
