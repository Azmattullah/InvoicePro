@extends('admin.layout')

@section('title', __('Global System Settings'))

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Global System Settings') }}</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('Configure site-wide preferences, branding, and system behavior.') }}</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-6">
            <!-- Branding Section -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 shadow-sm transition-colors">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-primary-50 dark:bg-primary-900/30 flex items-center justify-center text-primary-600 dark:text-primary-400 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h2 class="text-lg font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('General Branding') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Site Name') }}</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'InvoicePro' }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="{{ __('e.g. InvoicePro') }}" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Site Logo') }}</label>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-1 flex items-center justify-center overflow-hidden">
                                @if(isset($settings['site_logo']) && !empty($settings['site_logo']))
                                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="max-w-full max-h-full object-contain">
                                @else
                                    <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="site_logo" accept="image/*" class="text-xs text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-primary-50 dark:file:bg-primary-900/30 file:text-primary-700 dark:file:text-primary-400 hover:file:bg-primary-100 transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Site Favicon') }}</label>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-2 flex items-center justify-center overflow-hidden">
                                @if(isset($settings['site_favicon']) && !empty($settings['site_favicon']))
                                    <img src="{{ asset('storage/' . $settings['site_favicon']) }}" class="max-w-full max-h-full object-contain">
                                @else
                                    <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                @endif
                            </div>
                            <input type="file" name="site_favicon" accept="image/x-icon,image/png" class="text-xs text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-emerald-50 dark:file:bg-emerald-900/30 file:text-emerald-700 dark:file:text-emerald-400 hover:file:bg-emerald-100 transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact & Support -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 shadow-sm transition-colors">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h2 class="text-lg font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Contact & Support') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Support Email') }}</label>
                        <input type="email" name="support_email" value="{{ $settings['support_email'] ?? 'support@InvoicePro.com' }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="{{ __('e.g. support@domain.com') }}">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Support Phone (Optional)') }}</label>
                        <input type="text" name="support_phone" value="{{ $settings['support_phone'] ?? '' }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="{{ __('e.g. +1 234 567 890') }}">
                    </div>
                </div>
            </div>

            <!-- Localization Section -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 shadow-sm transition-colors">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-lg font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Local Settings') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('System Currency Symbol') }}</label>
                        <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? '$' }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="{{ __('e.g. $') }}">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Currency Code') }}</label>
                        <input type="text" name="currency_code" value="{{ $settings['currency_code'] ?? 'USD' }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="{{ __('e.g. USD') }}">
                    </div>
                </div>
            </div>

            <!-- Admin Settings Section -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 shadow-sm transition-colors">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-primary-50 dark:bg-primary-900/30 flex items-center justify-center text-primary-600 dark:text-primary-400 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 1.756 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h2 class="text-lg font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Admin Settings') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Timezone') }}</label>
                        <select name="timezone" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors">
                            @foreach(timezone_identifiers_list() as $timezone)
                                <option value="{{ $timezone }}" {{ ($settings['timezone'] ?? config('app.timezone')) == $timezone ? 'selected' : '' }}>{{ $timezone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Date Format') }}</label>
                        <select name="date_format" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors">
                            <option value="Y-m-d" {{ ($settings['date_format'] ?? 'Y-m-d') == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD ({{ date('Y-m-d') }})</option>
                            <option value="d-m-Y" {{ ($settings['date_format'] ?? 'Y-m-d') == 'd-m-Y' ? 'selected' : '' }}>DD-MM-YYYY ({{ date('d-m-Y') }})</option>
                            <option value="m/d/Y" {{ ($settings['date_format'] ?? 'Y-m-d') == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY ({{ date('m/d/Y') }})</option>
                            <option value="d/m/Y" {{ ($settings['date_format'] ?? 'Y-m-d') == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY ({{ date('d/m/Y') }})</option>
                            <option value="M d, Y" {{ ($settings['date_format'] ?? 'Y-m-d') == 'M d, Y' ? 'selected' : '' }}>Month DD, YYYY ({{ date('M d, Y') }})</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Decimal Format') }}</label>
                        <select name="decimal_format" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors">
                            <option value="0" {{ ($settings['decimal_format'] ?? '2') == '0' ? 'selected' : '' }}>0 {{ __('Decimals') }} (1234)</option>
                            <option value="1" {{ ($settings['decimal_format'] ?? '2') == '1' ? 'selected' : '' }}>1 {{ __('Decimal') }} (1234.5)</option>
                            <option value="2" {{ ($settings['decimal_format'] ?? '2') == '2' ? 'selected' : '' }}>2 {{ __('Decimals') }} (1234.56)</option>
                            <option value="3" {{ ($settings['decimal_format'] ?? '2') == '3' ? 'selected' : '' }}>3 {{ __('Decimals') }} (1234.567)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Maintenance Mode Section -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 shadow-sm transition-colors">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-2xl bg-red-50 dark:bg-red-900/30 flex items-center justify-center text-red-600 dark:text-red-400 mr-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Site Maintenance') }}</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-0.5">{{ __('Only admins will have access when enabled.') }}</p>
                        </div>
                    </div>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="maintenance_mode" value="1" class="sr-only peer" {{ ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' }}>
                        <div class="relative w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-primary-600"></div>
                    </label>
                </div>
            </div>

            <!-- SMTP Configuration Section -->
            <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h2 class="text-lg font-black text-slate-900 uppercase tracking-tight">{{ __('SMTP Configuration') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('SMTP Host') }}</label>
                        <input type="text" name="mail_host" value="{{ $settings['mail_host'] ?? '' }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="smtp.mailtrap.io">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('SMTP Port') }}</label>
                        <input type="text" name="mail_port" value="{{ $settings['mail_port'] ?? '587' }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="587">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('SMTP Username') }}</label>
                        <input type="text" name="mail_username" value="{{ env('ONLINE_DEMO') == 'true' ? '••••••••' : ($settings['mail_username'] ?? '') }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="your-username">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('SMTP Password') }}</label>
                        <input type="password" name="mail_password" value="{{ env('ONLINE_DEMO') == 'true' ? '••••••••' : ($settings['mail_password'] ?? '') }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Mail Encryption') }}</label>
                        <select name="mail_encryption" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors">
                            <option value="tls" {{ ($settings['mail_encryption'] ?? '') == 'tls' ? 'selected' : '' }}>{{ __('TLS') }}</option>
                            <option value="ssl" {{ ($settings['mail_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>{{ __('SSL') }}</option>
                            <option value="null" {{ ($settings['mail_encryption'] ?? '') == 'null' ? 'selected' : '' }}>{{ __('None') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Mail From Address') }}</label>
                        <input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? '' }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="noreply@domain.com">
                    </div>
                </div>

                <!-- Live SMTP Test -->
                <div class="mt-8 pt-8 border-t border-slate-100 dark:border-slate-700">
                    <h3 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-widest mb-4">{{ __('SMTP Real-time Test') }}</h3>
                    <div class="flex flex-col md:flex-row gap-4">
                        <input type="email" id="test-email-address" class="flex-grow bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-300 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors" placeholder="{{ __('Enter recipient email for test') }}">
                        <button type="button" id="btn-test-smtp" class="px-6 py-3 bg-slate-900 dark:bg-slate-950 hover:bg-black dark:hover:bg-black text-white text-[10px] font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg active:scale-95 leading-none">
                            {{ __('Run Verification') }}
                        </button>
                    </div>
                    <div id="test-smtp-result" class="mt-4 hidden p-4 rounded-2xl text-xs font-bold"></div>
                </div>
            </div>
            <!-- Payment Gateways (moved to dedicated page) -->
            <a href="{{ route('admin.settings.payment-gateway') }}" class="flex items-center justify-between p-6 rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 shadow-sm hover:border-primary-300 dark:hover:border-primary-500 hover:shadow-md transition-all group">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 mr-4 group-hover:bg-indigo-100 dark:group-hover:bg-indigo-900/50 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('SaaS Payment Gateways') }}</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-0.5">{{ __('Stripe, PayPal, Razorpay, Paystack, Mollie, Flutterwave, Bkash, Nagad, Paddle, SSLCommerz, Crypto') }}</p>
                    </div>
                </div>
                <svg class="w-5 h-5 text-slate-400 group-hover:text-primary-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </a>


            <div class="flex items-center justify-end pt-4">
                <button type="submit" class="flex items-center gap-2 px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white text-sm font-black uppercase tracking-widest rounded-3xl transition-all shadow-lg shadow-primary-600/20 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    {{ __('Save All Settings') }}
                </button>
            </div>
        </div>
    </form>
@endsection

@push('js')
<script>
    document.getElementById('btn-test-smtp').addEventListener('click', function() {
        const btn = this;
        const testEmail = document.getElementById('test-email-address').value;
        const resultDiv = document.getElementById('test-smtp-result');
        
        if (!testEmail) {
            alert('{{ __('Please enter a recipient email address.') }}');
            return;
        }

        // Collect current SMTP settings from the form for testing
        const data = {
            _token: '{{ csrf_token() }}',
            mail_host: document.querySelector('input[name="mail_host"]').value,
            mail_port: document.querySelector('input[name="mail_port"]').value,
            mail_username: document.querySelector('input[name="mail_username"]').value,
            mail_password: document.querySelector('input[name="mail_password"]').value,
            mail_encryption: document.querySelector('select[name="mail_encryption"]').value,
            mail_from_address: document.querySelector('input[name="mail_from_address"]').value,
            test_email: testEmail
        };

        btn.disabled = true;
        btn.innerText = '{{ __('Verifying...') }}';
        resultDiv.classList.add('hidden', 'bg-emerald-50', 'text-emerald-700', 'bg-red-50', 'text-red-700');
        
        fetch('{{ route("admin.settings.test-smtp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            resultDiv.classList.remove('hidden');
            if (data.success) {
                resultDiv.classList.add('bg-emerald-50', 'text-emerald-700', 'border', 'border-emerald-100');
                resultDiv.innerText = data.message;
            } else {
                resultDiv.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-100');
                resultDiv.innerText = data.message;
            }
        })
        .catch(error => {
            resultDiv.classList.remove('hidden');
            resultDiv.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-100');
            resultDiv.innerText = '{{ __('System Error: Could not connect to the verification node.') }}';
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerText = '{{ __('Run Verification') }}';
        });
    });
</script>
@endpush
