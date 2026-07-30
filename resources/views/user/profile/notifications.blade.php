@extends('user.layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Notifications') }}</h1>
        <p class="text-slate-500 text-sm mt-1">{{ __('Configure how and when you want to be notified.') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Navigation (within settings) -->
        @include('user.profile.partials.sidebar')

        <!-- Content Section -->
        <div class="lg:col-span-2 space-y-6">
            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-100 font-bold flex items-center shadow-sm" role="alert">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('user.profile.notifications.update') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                @csrf
                @method('PUT')
                
                <div class="p-8 space-y-8">
                    <!-- Email Notifications -->
                    <div class="space-y-4">
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest">{{ __('Email Notifications') }}</h3>
                        <div class="space-y-4">
                             <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ __('New Invoice') }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Send an email when a new invoice is created.') }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="notify_new_invoice" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ __('Payment Received') }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Notify when a payment is successfully processed.') }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="notify_payment_received" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- System Alerts -->
                    <div class="pt-8 border-t border-slate-100 space-y-4">
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest">{{ __('System Alerts') }}</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ __('Subscription Updates') }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Alerts about plan changes or expiration.') }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="notify_subscription" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-500 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-primary-900/10 transition-all transform active:scale-95 leading-none">
                        {{ __('Save Preferences') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
