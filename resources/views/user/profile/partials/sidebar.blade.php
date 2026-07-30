<div class="space-y-1">
    <a href="{{ route('user.profile.edit') }}" class="flex items-center px-4 py-3 text-sm font-bold rounded-xl transition-all {{ request()->routeIs('user.profile.edit') ? 'text-primary-700 bg-primary-50 border border-primary-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        {{ __('General Profile') }}
    </a>
    <a href="{{ route('user.profile.security') }}" class="flex items-center px-4 py-3 text-sm font-bold rounded-xl transition-all {{ request()->routeIs('user.profile.security') ? 'text-primary-700 bg-primary-50 border border-primary-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        {{ __('Security & Privacy') }}
    </a>
    <a href="{{ route('user.profile.notifications') }}" class="flex items-center px-4 py-3 text-sm font-bold rounded-xl transition-all {{ request()->routeIs('user.profile.notifications') ? 'text-primary-700 bg-primary-50 border border-primary-100' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">
        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
        {{ __('Notifications') }}
    </a>
</div>
