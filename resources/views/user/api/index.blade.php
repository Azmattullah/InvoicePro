@extends('user.layout')

@section('content')
<div class="max-w-7xl mx-auto space-y-10 pb-20">
    <!-- Premium Header Section -->
    <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-slate-900 to-slate-800 p-10 md:p-16 shadow-2xl">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-primary-600/20 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-[80px]"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-10">
            <div class="max-w-2xl text-center md:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-primary-400 text-[10px] font-black uppercase tracking-widest mb-6 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-primary-500 animate-pulse"></span>
                    {{ __('API Infrastructure v1.0') }}
                </div>
                <h1 class="text-4xl md:text-6xl font-black text-white tracking-tighter leading-tight mb-6">
                    {{ __('Connect everything') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-emerald-400">{{ __('automated') }}</span>.
                </h1>
                <p class="text-slate-400 text-lg md:text-xl font-medium leading-relaxed max-w-xl">
                    {{ __('Leverage our powerful API to sync clients, automate invoices, and track payments in real-time within your own application ecosystem.') }}
                </p>
            </div>
            
            <!-- Quick Status Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full md:w-auto">
                <div class="p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-xl hover:bg-white/10 transition-all group">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('API Status') }}</p>
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/20"></div>
                        <span class="text-white font-black">{{ __('Optimal') }}</span>
                    </div>
                </div>
                <div class="p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-xl hover:bg-white/10 transition-all">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('Latency') }}</p>
                    <span class="text-white font-black">~48ms</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Dashboard Sidebar: Core Settings -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Secret Key Card -->
            <div class="bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-200 dark:border-slate-800 shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden group">
                <div class="p-8 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20">
                    <h3 class="flex items-center gap-3 text-sm font-black text-slate-900 dark:text-white uppercase tracking-[0.15em]">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        {{ __('Authentication Key') }}
                    </h3>
                </div>
                <div class="p-8 space-y-8">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">{{ __('Access Token') }}</label>
                            <span class="px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 text-[9px] font-black uppercase">{{ __('Confidential') }}</span>
                        </div>
                        <div class="relative group/key">
                            <input type="password" id="apiKey" value="{{ $user->api_key }}" readonly 
                                class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-primary-400 font-mono text-sm py-5 px-6 rounded-2xl focus:ring-2 focus:ring-primary-500/20 outline-none transition-all">
                            <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1 opacity-0 group-hover/key:opacity-100 transition-opacity">
                                <button onclick="copyApiKey()" class="p-2 text-slate-400 hover:text-primary-500 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all active:scale-95" title="Copy Key">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                </button>
                                <button onclick="toggleVisibility()" class="p-2 text-slate-400 hover:text-primary-500 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all active:scale-95">
                                    <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('user.api.update-key') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-5 bg-slate-900 dark:bg-white dark:text-slate-900 hover:bg-slate-800 dark:hover:bg-slate-100 text-white text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-2xl shadow-primary-500/20 active:scale-[0.98] flex items-center justify-center gap-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            {{ __('Regenerate Key') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Webhook Orchestrator -->
            <div class="bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-200 dark:border-slate-800 shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden group">
                <div class="p-8 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20 flex items-center justify-between">
                    <h3 class="flex items-center gap-3 text-sm font-black text-slate-900 dark:text-white uppercase tracking-[0.15em]">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        {{ __('Webhooks') }}
                    </h3>
                    <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                </div>
                <div class="p-8 space-y-8">
                    <form action="{{ route('user.api.update-settings') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-4">
                            <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">{{ __('Endpoint URLs') }}</label>
                            <div id="webhook-list" class="space-y-3">
                                @forelse($user->webhook_urls ?? [] as $url)
                                <div class="flex items-center gap-2 group/row">
                                    <input type="url" name="webhook_urls[]" value="{{ $url }}" placeholder="https://external.app/webhook"
                                        class="flex-1 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white rounded-xl p-4 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                                    <button type="button" onclick="this.parentElement.remove()" class="p-4 text-slate-400 hover:text-red-500 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                @empty
                                <div class="flex items-center gap-2">
                                    <input type="url" name="webhook_urls[]" placeholder="https://external.app/webhook"
                                        class="flex-1 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white rounded-xl p-4 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                                </div>
                                @endforelse
                            </div>
                            <button type="button" onclick="addWebhookRow()" class="text-[10px] font-black text-primary-500 uppercase tracking-widest hover:text-primary-600 transition-colors flex items-center gap-2">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                {{ __('Add Another Endpoint') }}
                            </button>
                        </div>
                        <button type="submit" class="w-full py-5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-emerald-500/30 active:scale-[0.98] flex items-center justify-center gap-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            {{ __('Update Webhooks') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- IP Whitelist Card -->
            <div class="bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-200 dark:border-slate-800 shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden group">
                <div class="p-8 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20">
                    <h3 class="flex items-center gap-3 text-sm font-black text-slate-900 dark:text-white uppercase tracking-[0.15em]">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        {{ __('IP Authorization') }}
                    </h3>
                </div>
                <div class="p-8 space-y-8">
                    <form action="{{ route('user.api.update-settings') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-4">
                            <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">{{ __('Authorized IP Addresses') }}</label>
                            <div id="ip-list" class="space-y-3">
                                @forelse($user->ip_whitelist ?? [] as $ip)
                                <div class="flex items-center gap-2 group/row">
                                    <input type="text" name="ip_whitelist[]" value="{{ $ip }}" placeholder="192.168.1.1"
                                        class="flex-1 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white rounded-xl p-4 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                                    <button type="button" onclick="this.parentElement.remove()" class="p-4 text-slate-400 hover:text-red-500 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                @empty
                                <div class="flex items-center gap-2">
                                    <input type="text" name="ip_whitelist[]" placeholder="e.g. 1.2.3.4"
                                        class="flex-1 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white rounded-xl p-4 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
                                </div>
                                @endforelse
                            </div>
                            <button type="button" onclick="addIpRow()" class="text-[10px] font-black text-primary-500 uppercase tracking-widest hover:text-primary-600 transition-colors flex items-center gap-2">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                {{ __('Authorize New IP') }}
                            </button>
                        </div>
                        <button type="submit" class="w-full py-5 bg-slate-900 dark:bg-white dark:text-slate-900 hover:bg-slate-800 dark:hover:bg-slate-100 text-white text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl active:scale-[0.98] flex items-center justify-center gap-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            {{ __('Update Whitelist') }}
                        </button>
                    </form>
                    <div class="p-6 rounded-2xl bg-amber-50 dark:bg-amber-900/10 border border-amber-100 dark:border-amber-900/20">
                        <p class="text-[10px] text-amber-700 dark:text-amber-400 leading-relaxed font-bold">
                            {{ __('WARNING: If IPs are configured, API requests from other addresses will be strictly blocked.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documentation: Technical Specs -->
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-200 dark:border-slate-800 shadow-2xl shadow-slate-200/50 dark:shadow-none overflow-hidden">
                <div class="border-b border-slate-100 dark:border-slate-800 px-6 sm:px-12 py-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                    <div>
                        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight mb-2">{{ __('API Reference') }}</h2>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('Comprehensive guide to integration endpoints.') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-4 py-1.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[10px] font-black uppercase tracking-widest border border-slate-200 dark:border-slate-700">REST v1.0</span>
                    </div>
                </div>

                <div class="p-6 sm:p-12">
                    <!-- Base URL -->
                    <div class="group p-8 rounded-3xl bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 hover:border-primary-100 dark:hover:border-primary-900 transition-all mb-12">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-10 h-10 rounded-2xl bg-white dark:bg-slate-900 shadow-sm flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.826L10.242 9.172"></path></svg>
                            </div>
                            <h4 class="text-lg font-black text-slate-900 dark:text-white">{{ __('Base Endpoint URL') }}</h4>
                        </div>
                        <div class="bg-slate-900 dark:bg-black rounded-2xl p-6 relative overflow-hidden group/code shadow-inner">
                            <div class="absolute top-0 right-0 p-4 opacity-0 group-hover/code:opacity-100 transition-opacity">
                                <button onclick="copyToClipboard('{{ url('/api/v1') }}')" class="p-2 bg-white/10 hover:bg-white/20 rounded-xl text-white transition-all active:scale-95">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                                </button>
                            </div>
                            <code class="text-primary-400 font-mono text-sm break-all">{{ url('/api/v1') }}</code>
                        </div>
                    </div>

                    <!-- Unified API Endpoint List -->
                    <div class="space-y-4">
                        <h3 class="text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.25em] mb-6">{{ __('Available Endpoints') }}</h3>
                        
                        <!-- Client Endpoints -->
                        <div onclick="updateCurl('clients_get')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-primary-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-emerald-500/10 text-emerald-500 text-[10px] font-black tracking-widest border border-emerald-500/20 uppercase">GET</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/clients</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Retrieve all registered customers and business entities.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div onclick="updateCurl('clients_post')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-primary-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-primary-500/10 text-primary-500 text-[10px] font-black tracking-widest border border-primary-500/20 uppercase">POST</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/clients</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Register a new customer unit into your directory.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Product Endpoints -->
                        <div onclick="updateCurl('items_get')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-amber-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-emerald-500/10 text-emerald-500 text-[10px] font-black tracking-widest border border-emerald-500/20 uppercase">GET</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/products</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Fetch complete inventory of services and items.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div onclick="updateCurl('items_post')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-amber-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-primary-500/10 text-primary-500 text-[10px] font-black tracking-widest border border-primary-500/20 uppercase">POST</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/products</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Add a new sellable product or recurring service.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Invoice Endpoints -->
                        <div onclick="updateCurl('invoices_get')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-emerald-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-emerald-500/10 text-emerald-500 text-[10px] font-black tracking-widest border border-emerald-500/20 uppercase">GET</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/invoices</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Retrieve history of billed documents.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div onclick="updateCurl('invoices_post')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-emerald-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-primary-500/10 text-primary-500 text-[10px] font-black tracking-widest border border-primary-500/20 uppercase">POST</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/invoices</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Generate and dispatch a new financial invoice.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div onclick="updateCurl('invoices_patch')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-emerald-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-purple-500/10 text-purple-500 text-[10px] font-black tracking-widest border border-purple-500/20 uppercase">PATCH</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/invoices/{id}/status</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Update lifecycle status of a specific invoice.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Endpoints -->
                        <div onclick="updateCurl('payments_get')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-violet-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-emerald-500/10 text-emerald-500 text-[10px] font-black tracking-widest border border-emerald-500/20 uppercase">GET</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/payments</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Audit all incoming payment transactions.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div onclick="updateCurl('payments_post')" class="cursor-pointer p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-violet-500 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 group/ep">
                            <div class="flex items-center gap-5">
                                <span class="px-3 py-1.5 rounded-xl bg-primary-500/10 text-primary-500 text-[10px] font-black tracking-widest border border-primary-500/20 uppercase">POST</span>
                                <div class="space-y-1">
                                    <code class="text-base font-bold text-slate-900 dark:text-white">/payments</code>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Record a new payment log manually.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Documentation Area (Sticky for Desktop) -->
                    <div id="resourceDoc" class="mt-12 animate-in fade-in slide-in-from-bottom-10 duration-500">
                        <div class="bg-slate-950 dark:bg-black rounded-[2.5rem] p-1 shadow-2xl overflow-hidden">
                            <!-- Code Header: Postman Style Tabs -->
                            <div class="border-b border-white/5 bg-white/5 px-8 pt-6">
                                <div class="flex items-center justify-between mb-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-primary-500/20 flex items-center justify-center text-primary-400">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-black text-white uppercase tracking-tight">{{ __('Integration Guide') }}</h4>
                                            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">{{ __('Code Snippets') }}</p>
                                        </div>
                                    </div>
                                    <button id="copyExampleBtn" class="px-5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white text-[10px] font-black uppercase transition-all flex items-center gap-2 group border border-white/10">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        {{ __('Copy Snippet') }}
                                    </button>
                                </div>
                                
                                <div class="flex items-center gap-1 overflow-x-auto no-scrollbar">
                                    <button onclick="switchLanguage('curl')" id="tab-curl" class="lang-tab px-6 py-4 text-[10px] font-black uppercase tracking-widest transition-all border-b-2 border-primary-500 text-white">cURL</button>
                                    <button onclick="switchLanguage('php')" id="tab-php" class="lang-tab px-6 py-4 text-[10px] font-black uppercase tracking-widest transition-all border-b-2 border-transparent text-slate-500 hover:text-slate-300">PHP (Guzzle)</button>
                                    <button onclick="switchLanguage('js')" id="tab-js" class="lang-tab px-6 py-4 text-[10px] font-black uppercase tracking-widest transition-all border-b-2 border-transparent text-slate-500 hover:text-slate-300">JavaScript</button>
                                    <button onclick="switchLanguage('python')" id="tab-python" class="lang-tab px-6 py-4 text-[10px] font-black uppercase tracking-widest transition-all border-b-2 border-transparent text-slate-500 hover:text-slate-300">Python</button>
                                </div>
                            </div>

                            <div class="p-8 sm:p-10">
                                <div class="bg-black/40 rounded-3xl p-8 border border-white/5 relative group">
                                    <!-- Line Numbers Decoration -->
                                    <div class="absolute left-4 top-8 flex flex-col gap-1 text-[10px] font-mono text-slate-700 select-none text-right w-6">
                                        <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span><span>6</span><span>7</span><span>8</span>
                                    </div>
                                    <pre id="exampleCode" class="pl-10 text-primary-400 font-mono text-[13px] leading-relaxed overflow-x-auto whitespace-pre-wrap py-2 transition-opacity duration-200">{{ __('Select an endpoint above to generate code...') }}</pre>
                                </div>
                                <div class="mt-6 flex items-center gap-3">
                                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                                    <p id="snippetStatus" class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">{{ __('Ready for integration') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Toast Notification System -->
<div id="toast-container" class="fixed bottom-10 right-10 z-[100] pointer-events-none flex flex-col gap-3"></div>


<script>
let activeEndpoint = 'clients_get';
let activeLanguage = 'curl';

// Full Postman-style Resource Data
const resourceData = {
    'clients_get': {
        curl: `curl -X GET "{{ url('/api/v1/clients') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}"`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('GET', '{{ url('/api/v1/clients') }}', [
  'headers' => [
    'X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}',
    'Accept' => 'application/json',
  ],
]);

echo $response->getBody();`,
        js: `fetch("{{ url('/api/v1/clients') }}", {
  method: "GET",
  headers: {
    "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}",
    "Accept": "application/json"
  }
})
.then(response => response.json())
.then(data => console.log(data));`,
        python: `import requests

url = "{{ url('/api/v1/clients') }}"
headers = {
    "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}",
    "Accept": "application/json"
}

response = requests.get(url, headers=headers)
print(response.json())`
    },
    'clients_post': {
        curl: `curl -X POST "{{ url('/api/v1/clients') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}" \\
   -H "Content-Type: application/json" \\
   -d '{"name": "Acme Corp", "email": "contact@acme.com"}'`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('POST', '{{ url('/api/v1/clients') }}', [
  'body' => '{"name":"Acme Corp","email":"contact@acme.com"}',
  'headers' => [
    'X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}',
    'Content-Type' => 'application/json',
  ],
]);`,
        js: `const payload = { name: "Acme Corp", email: "contact@acme.com" };

fetch("{{ url('/api/v1/clients') }}", {
  method: "POST",
  headers: {
    "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}",
    "Content-Type": "application/json"
  },
  body: JSON.stringify(payload)
});`,
        python: `import requests

url = "{{ url('/api/v1/clients') }}"
payload = {"name": "Acme Corp", "email": "contact@acme.com"}
headers = {"X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}", "Content-Type": "application/json"}

response = requests.post(url, json=payload, headers=headers)`
    },
    'items_get': {
        curl: `curl -X GET "{{ url('/api/v1/products') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}"`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('GET', '{{ url('/api/v1/products') }}', [
  'headers' => [
    'X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}',
  ],
]);`,
        js: `fetch("{{ url('/api/v1/products') }}", {
  headers: { "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}" }
});`,
        python: `import requests
response = requests.get("{{ url('/api/v1/products') }}", headers={"X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}"})`
    },
    'items_post': {
        curl: `curl -X POST "{{ url('/api/v1/products') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}" \\
   -H "Content-Type: application/json" \\
   -d '{"name": "Pro Plan", "price": 99}'`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('POST', '{{ url('/api/v1/products') }}', [
  'json' => ['name' => 'Pro Plan', 'price' => 99],
  'headers' => ['X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}']
]);`,
        js: `fetch("{{ url('/api/v1/products') }}", {
  method: "POST",
  headers: { "Content-Type": "application/json", "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}" },
  body: JSON.stringify({ name: "Pro Plan", price: 99 })
});`,
        python: `import requests
requests.post("{{ url('/api/v1/products') }}", json={"name": "Pro Plan", "price": 99}, headers={"X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}"})`
    },
    'invoices_get': {
        curl: `curl -X GET "{{ url('/api/v1/invoices') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}"`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('GET', '{{ url('/api/v1/invoices') }}', [
  'headers' => ['X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}']
]);`,
        js: `fetch("{{ url('/api/v1/invoices') }}", { headers: { "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}" } });`,
        python: `import requests
requests.get("{{ url('/api/v1/invoices') }}", headers={"X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}"})`
    },
    'invoices_post': {
        curl: `curl -X POST "{{ url('/api/v1/invoices') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}" \\
   -H "Content-Type: application/json" \\
   -d '{"client_id": 1, "items": [{"name": "Consulting", "quantity": 1, "unit_price": 500}]}'`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('POST', '{{ url('/api/v1/invoices') }}', [
  'json' => [
    'client_id' => 1,
    'items' => [['name' => 'Consulting', 'quantity' => 1, 'unit_price' => 500]]
  ],
  'headers' => ['X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}']
]);`,
        js: `fetch("{{ url('/api/v1/invoices') }}", {
  method: "POST",
  headers: { "Content-Type": "application/json", "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}" },
  body: JSON.stringify({ client_id: 1, items: [{name: "Consulting", quantity: 1, unit_price: 500}] })
});`,
        python: `import requests
requests.post("{{ url('/api/v1/invoices') }}", json={"client_id": 1, "items": [{"name": "Consulting", "quantity": 1, "unit_price": 500}]}, headers={"X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}"})`
    },
    'invoices_patch': {
        curl: `curl -X PATCH "{{ url('/api/v1/invoices/INV-100/status') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}" \\
   -H "Content-Type: application/json" \\
   -d '{"status": "paid"}'`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('PATCH', '{{ url('/api/v1/invoices/INV-100/status') }}', [
  'json' => ['status' => 'paid'],
  'headers' => ['X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}']
]);`,
        js: `fetch("{{ url('/api/v1/invoices/INV-100/status') }}", {
  method: "PATCH",
  headers: { "Content-Type": "application/json", "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}" },
  body: JSON.stringify({ status: "paid" })
});`,
        python: `import requests
requests.patch("{{ url('/api/v1/invoices/INV-100/status') }}", json={"status": "paid"}, headers={"X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}"})`
    },
    'payments_get': {
        curl: `curl -X GET "{{ url('/api/v1/payments') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}"`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('GET', '{{ url('/api/v1/payments') }}', [
  'headers' => ['X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}']
]);`,
        js: `fetch("{{ url('/api/v1/payments') }}", { headers: { "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}" } });`,
        python: `import requests
requests.get("{{ url('/api/v1/payments') }}", headers={"X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}"})`
    },
    'payments_post': {
        curl: `curl -X POST "{{ url('/api/v1/payments') }}" \\
   -H "X-API-KEY: {{ $user->api_key ?: 'YOUR_API_KEY' }}" \\
   -H "Content-Type: application/json" \\
   -d '{"invoice_id": 1, "amount": 250, "gateway_type": "stripe", "reference": "tx_99"}'`,
        php: `&lt;?php
$client = new \\GuzzleHttp\\Client();
$response = $client->request('POST', '{{ url('/api/v1/payments') }}', [
  'json' => ['invoice_id' => 1, 'amount' => 250, 'gateway_type' => 'stripe', 'reference' => 'tx_99'],
  'headers' => ['X-API-KEY' => '{{ $user->api_key ?: 'YOUR_API_KEY' }}']
]);`,
        js: `fetch("{{ url('/api/v1/payments') }}", {
  method: "POST",
  headers: { "Content-Type": "application/json", "X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}" },
  body: JSON.stringify({ invoice_id: 1, amount: 250, gateway_type: "stripe", reference: "tx_99" })
});`,
        python: `import requests
requests.post("{{ url('/api/v1/payments') }}", json={"invoice_id": 1, "amount": 250, "gateway_type": "stripe", "reference": "tx_99"}, headers={"X-API-KEY": "{{ $user->api_key ?: 'YOUR_API_KEY' }}"})`
    }
};

function switchLanguage(lang) {
    activeLanguage = lang;
    
    // UI Update for tabs
    document.querySelectorAll('.lang-tab').forEach(tab => {
        tab.classList.remove('border-primary-500', 'text-white');
        tab.classList.add('border-transparent', 'text-slate-500');
    });
    
    const activeTab = document.getElementById('tab-' + lang);
    activeTab.classList.add('border-primary-500', 'text-white');
    activeTab.classList.remove('border-transparent', 'text-slate-500');
    
    renderSnippet();
}

function updateCurl(key) {
    activeEndpoint = key;
    renderSnippet();
    
    // Highlight list item
    document.querySelectorAll('.group\\/ep').forEach(el => el.classList.remove('ring-2', 'ring-primary-500'));
    if (event && event.currentTarget) {
        event.currentTarget.classList.add('ring-2', 'ring-primary-500');
    }
    
    // Smooth scroll to documentation
    document.getElementById('resourceDoc').scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    showToast('Integration guide updated');
}

function renderSnippet() {
    if (!activeEndpoint) return;
    
    const data = resourceData[activeEndpoint];
    const codeEl = document.getElementById('exampleCode');
    
    // Fade out effect
    codeEl.classList.add('opacity-0');
    
    setTimeout(() => {
        codeEl.innerText = data[activeLanguage];
        codeEl.classList.remove('opacity-0');
        
        // Update copy button listener
        document.getElementById('copyExampleBtn').onclick = () => copyToClipboard(data[activeLanguage]);
        
        // Update status text
        const statusMap = {
            'curl': 'Shell script ready',
            'php': 'PHP Guzzle snippet ready',
            'js': 'JavaScript Fetch snippet ready',
            'python': 'Python Requests snippet ready'
        };
        document.getElementById('snippetStatus').innerText = statusMap[activeLanguage];
    }, 150);
}

// Initialize with first endpoint
window.addEventListener('load', () => {
    switchLanguage('curl');
});

function toggleVisibility() {
    const input = document.getElementById('apiKey');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
    }
}

function fallbackCopyTextToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";
    textArea.style.left = "-9999px";
    textArea.style.top = "0";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    try {
        const successful = document.execCommand('copy');
        if (successful) {
            showToast('Copied to clipboard');
        } else {
            showToast('Failed to copy');
        }
    } catch (err) {
        console.error('Fallback: Oops, unable to copy', err);
        showToast('Failed to copy');
    }

    document.body.removeChild(textArea);
}

async function copyApiKey() {
    const input = document.getElementById('apiKey');
    const originalType = input.type;
    input.type = 'text';
    input.select();
    
    if (navigator.clipboard && window.isSecureContext) {
        try {
            await navigator.clipboard.writeText(input.value);
            showToast('API Key copied to clipboard');
        } catch (err) {
            fallbackCopyTextToClipboard(input.value);
        }
    } else {
        fallbackCopyTextToClipboard(input.value);
    }
    input.type = originalType;
}

async function copyToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
        try {
            await navigator.clipboard.writeText(text);
            showToast('Copied to clipboard');
        } catch (err) {
            fallbackCopyTextToClipboard(text);
        }
    } else {
        fallbackCopyTextToClipboard(text);
    }
}

function addWebhookRow() {
    const list = document.getElementById('webhook-list');
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2 group/row animate-in fade-in slide-in-from-left-2 duration-300';
    div.innerHTML = `
        <input type="url" name="webhook_urls[]" placeholder="https://external.app/webhook"
            class="flex-1 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white rounded-xl p-4 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
        <button type="button" onclick="this.parentElement.remove()" class="p-4 text-slate-400 hover:text-red-500 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    `;
    list.appendChild(div);
    div.querySelector('input').focus();
}

function addIpRow() {
    const list = document.getElementById('ip-list');
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2 group/row animate-in fade-in slide-in-from-left-2 duration-300';
    div.innerHTML = `
        <input type="text" name="ip_whitelist[]" placeholder="e.g. 1.2.3.4"
            class="flex-1 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white rounded-xl p-4 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition-all">
        <button type="button" onclick="this.parentElement.remove()" class="p-4 text-slate-400 hover:text-red-500 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    `;
    list.appendChild(div);
    div.querySelector('input').focus();
}

function showToast(message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = 'px-6 py-4 bg-slate-900 dark:bg-white text-white dark:text-slate-900 rounded-2xl shadow-2xl font-black text-[10px] uppercase tracking-[0.2em] animate-in fade-in slide-in-from-right-10 duration-500 flex items-center gap-3 border border-white/10 dark:border-slate-200 pointer-events-auto';
    toast.innerHTML = `
        <div class="w-6 h-6 rounded-lg bg-emerald-500 flex items-center justify-center text-white">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        ${message}
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        toast.style.transition = 'all 0.5s ease';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}
</script>

<style>
.resource-card {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.resource-card:hover {
    transform: translateY(-8px);
}
#resourceDoc {
    scroll-margin-top: 100px;
}
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
::-webkit-scrollbar-track {
    background: transparent;
}
::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.2);
}
</style>
@endsection

