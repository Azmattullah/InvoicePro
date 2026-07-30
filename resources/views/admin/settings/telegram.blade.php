@extends('admin.layout')

@section('title', 'Telegram Configuration')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-black text-slate-900 tracking-tight text-center lg:text-left">{{ __('Telegram Integration') }}</h1>
    <p class="text-slate-500 font-medium text-sm text-center lg:text-left">{{ __('Configure automated outgoing notifications for your system.') }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-6xl mx-auto lg:mx-0">
    <!-- Configuration Form -->
    <div class="lg:col-span-7">
        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm">
            <div class="flex items-center mb-8">
                <div class="w-12 h-12 rounded-2xl bg-primary-50 flex items-center justify-center text-primary-600 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-black text-slate-900 uppercase tracking-tight">{{ __('Bot Credentials') }}</h2>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('Connect your Telegram Bot') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.telegram.update') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Bot API Token') }}</label>
                    <div class="relative">
                        <input type="text" name="telegram_token" value="{{ setting('telegram_token') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-colors font-mono" placeholder="123456789:ABC-DEF...">
                    </div>
                    <p class="mt-2 text-[10px] font-bold text-slate-400 italic">{{ __('Obtain this from') }} <a href="https://t.me/BotFather" target="_blank" class="text-primary-600 hover:underline">@BotFather</a> {{ __('on Telegram.') }}</p>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Global Dispatcher') }}</label>
                    <select name="telegram_enabled" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 shadow-sm transition-colors appearance-none">
                        <option value="1" {{ setting('telegram_enabled') == '1' ? 'selected' : '' }}>🟢 {{ __('System Enabled') }}</option>
                        <option value="0" {{ setting('telegram_enabled') == '0' ? 'selected' : '' }}>🔴 {{ __('System Disabled') }}</option>
                    </select>
                </div>

                <div class="pt-4">
                    <button type="submit" class="flex items-center justify-center gap-2 w-full py-4 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-lg shadow-primary-600/20 active:scale-95 leading-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        {{ __('Save Configuration') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Instructions Panel -->
    <div class="lg:col-span-5">
        <div class="p-8 rounded-3xl bg-gradient-to-br from-slate-900 to-slate-800 text-white shadow-2xl relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-primary-600/10 rounded-full blur-3xl group-hover:bg-primary-600/20 transition-all duration-500"></div>
            
            <div class="relative z-10">
                <div class="flex items-center mb-8">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white mr-4">
                        <svg class="w-5 h-5 font-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-base font-black uppercase tracking-tight">{{ __('Configuration Guide') }}</h3>
                </div>

                <div class="space-y-6">
                    <div class="flex gap-4">
                        <span class="text-xs font-black text-primary-500 tabular-nums">01</span>
                        <p class="text-xs font-medium text-slate-300 leading-relaxed">{{ __('Message') }} <span class="text-white font-bold">@BotFather</span> {{ __('on Telegram and use /newbot to create your dispatcher.') }}</p>
                    </div>
                    <div class="flex gap-4">
                        <span class="text-xs font-black text-primary-500 tabular-nums:n">02</span>
                        <p class="text-xs font-medium text-slate-300 leading-relaxed">{{ __('Copy the API Token provided and paste it into the credentials form.') }}</p>
                    </div>
                    <div class="flex gap-4">
                        <span class="text-xs font-black text-primary-500 tabular-nums">03</span>
                        <p class="text-xs font-medium text-slate-300 leading-relaxed">{{ __('Ensure the status is set to') }} <span class="text-emerald-400 font-bold uppercase tracking-widest text-[10px]">{{ __('Enabled') }}</span> {{ __('to begin dispatching.') }}</p>
                    </div>
                    <div class="flex gap-4">
                        <span class="text-xs font-black text-primary-500 tabular-nums">04</span>
                        <p class="text-xs font-medium text-slate-300 leading-relaxed">{{ __('Users must provide their') }} <span class="text-white font-bold">{{ __('Chat ID') }}</span> {{ __('in their profile to receive alerts.') }}</p>
                    </div>
                </div>

                <div class="mt-10 pt-8 border-t border-white/5 flex items-center gap-4 text-slate-400 group-hover:text-slate-200 transition-colors">
                    <svg class="w-8 h-8 opacity-40 group-hover:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.27-.02-.11.02-1.93 1.23-5.46 3.62-.51.35-.98.52-1.4.51-.46-.01-1.35-.26-2.01-.48-.81-.27-1.45-.42-1.39-.88.03-.24.36-.48.99-.71 3.84-1.67 6.41-2.77 7.7-3.3 3.66-1.51 4.42-1.77 4.92-1.78.11 0 .36.03.52.16.14.11.18.26.19.38.01.07.01.18 0 .26z"/></svg>
                    <p class="text-[10px] font-bold uppercase tracking-widest leading-tight">{{ __('Secure Outgoing Notification Node') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
