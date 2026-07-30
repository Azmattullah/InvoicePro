<div class="space-y-1">
    <a href="{{ route('admin.profile.edit') }}" class="group flex items-center px-4 py-3 text-xs font-black uppercase tracking-widest rounded-xl transition-all {{ request()->routeIs('admin.profile.edit') ? 'bg-primary-600 text-white shadow-lg shadow-primary-900/10' : 'text-slate-400 hover:bg-slate-100' }}">
        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        {{ __('General Profile') }}
    </a>
    <a href="{{ route('admin.profile.security') }}" class="group flex items-center px-4 py-3 text-xs font-black uppercase tracking-widest rounded-xl transition-all {{ request()->routeIs('admin.profile.security') ? 'bg-primary-600 text-white shadow-lg shadow-primary-900/10' : 'text-slate-400 hover:bg-slate-100' }}">
        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        {{ __('Security & Privacy') }}
    </a>
</div>
