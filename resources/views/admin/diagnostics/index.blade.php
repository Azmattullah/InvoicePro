@extends('admin.layout')

@section('title', __('System Diagnostics'))

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('System Diagnostics') }}</h1>
        <p class="text-slate-500 font-medium text-sm">{{ __('Monitor system health and configuration state.') }}</p>
    </div>
    <div class="flex items-center space-x-3">
        @if(($provisionData['sys_provision_state'] ?? '') === 'active')
            <span class="px-4 py-2 rounded-2xl bg-emerald-50 text-emerald-700 text-xs font-black uppercase tracking-widest border border-emerald-100 flex items-center">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                {{ __('System Operational') }}
            </span>
        @else
            <span class="px-4 py-2 rounded-2xl bg-amber-50 text-amber-700 text-xs font-black uppercase tracking-widest border border-amber-100 flex items-center">
                <span class="w-2 h-2 rounded-full bg-amber-500 mr-2"></span>
                {{ __('Wait-State Active') }}
            </span>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Provisioning Status -->
    <div class="lg:col-span-2 space-y-8">
        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5">
                <svg class="w-32 h-32 text-primary-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
            </div>
            
            <h3 class="text-lg font-black text-slate-900 tracking-tight uppercase mb-6">{{ __('Provisioning Data') }}</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Entry Key') }}</p>
                    <p class="text-sm font-bold text-slate-900 font-mono bg-slate-50 p-3 rounded-xl border border-slate-100">
                        {{ $provisionData['sys_provision_data'] ?? 'N/A' }}
                    </p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Provision Date') }}</p>
                    <p class="text-sm font-bold text-slate-900">
                        {{ isset($provisionData['sys_provision_ts']) ? \Carbon\Carbon::parse($provisionData['sys_provision_ts'])->format('M d, Y H:i') : 'N/A' }}
                    </p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Last Diagnostic') }}</p>
                    <p class="text-sm font-bold text-slate-900">
                        {{ isset($provisionData['sys_last_diagnostics']) ? \Carbon\Carbon::parse($provisionData['sys_last_diagnostics'])->diffForHumans() : __('Never') }}
                    </p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Current State') }}</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-widest {{ ($provisionData['sys_provision_state'] ?? '') === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ __($provisionData['sys_provision_state'] ?? 'Pending') }}
                    </span>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-slate-100 flex items-center justify-between">
                <form action="{{ route('admin.diagnostics.refresh') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-black text-primary-600 uppercase hover:text-primary-700 flex items-center group">
                        <svg class="w-4 h-4 mr-2 group-hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        {{ __('Refresh State') }}
                    </button>
                </form>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">{{ __('Protected by Data Integrity Engine v1.0') }}</p>
            </div>
        </div>

        @if(($provisionData['sys_provision_state'] ?? '') !== 'active')
        <div class="p-8 rounded-3xl bg-amber-50 border border-amber-200 shadow-sm">
            <div class="flex items-start">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-600 mr-4 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-amber-900 tracking-tight uppercase mb-2">{{ __('Wait-State Active') }}</h3>
                    <p class="text-sm font-medium text-amber-700 leading-relaxed mb-4">
                        {{ __('Your system is currently in a wait-state. Some core business modules are suspended until a valid provision key is provided.') }}
                    </p>
                    <form action="{{ route('admin.diagnostics.provision') }}" method="POST" class="flex gap-4">
                        @csrf
                        <button type="submit" class="px-6 py-2 rounded-xl bg-amber-600 text-white font-black text-xs uppercase tracking-widest hover:bg-amber-700 transition-colors">
                            {{ __('Activate via Domain') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Side Info -->
    <div class="space-y-8">
        <div class="p-6 rounded-3xl bg-slate-900 text-white shadow-xl relative overflow-hidden">
             <div class="absolute -bottom-8 -right-8 opacity-10">
                <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
            </div>
            <h3 class="text-sm font-black uppercase tracking-widest mb-4 opacity-60">{{ __('System Fingerprint') }}</h3>
            <div class="space-y-4 relative z-10">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('System ID') }}</p>
                    <p class="text-xs font-mono break-all opacity-80">{{ $provisionData['sys_fingerprint_id'] ?? __('Pending...') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Assigned Domain') }}</p>
                    <p class="text-xs font-bold opacity-80">{{ request()->getHost() }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Integrity Level') }}</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-primary-900 text-primary-100 text-[10px] font-black uppercase tracking-widest border border-primary-800">
                        {{ __('High Assurance') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-4">{{ __('Provisioning Notice') }}</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">
                    {{ __('As per standard configuration terms, each unique system ID entitles you to one instance of the operational cores. Multi-domain usage without proper provisioning is restricted to maintain data integrity.') }}
                </p>
            </div>
            
            <div class="mt-6 pt-6 border-t border-slate-100">
                <a href="{{ $supportUrl }}" target="_blank" class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-primary-600 transition-colors group">
                    <svg class="w-3.5 h-3.5 mr-2 opacity-50 group-hover:opacity-100" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.43.372.823 1.102.823 2.222 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                    {{ __('Technical Framework Support') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
