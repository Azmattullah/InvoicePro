@extends('admin.layout')

@section('title', __('Payment Gateway Settings'))

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <a href="{{ route('admin.settings.index') }}" class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Payment Gateway Settings') }}</h1>
        </div>
        <p class="text-slate-500 dark:text-slate-400 font-medium text-sm ml-8">{{ __('Configure SaaS platform payment providers for plan purchases and subscriptions.') }}</p>
    </div>

    <form action="{{ route('admin.settings.payment-gateway.update') }}" method="POST">
        @csrf
        <div class="space-y-6">

            {{-- Info Banner --}}
            <div class="p-4 rounded-2xl bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800">
                <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">
                    <span class="font-black">{{ __('Note:') }}</span>
                    {{ __('These credentials are used for SaaS plan purchases only. Individual users configure their own gateways in their dashboards.') }}
                </p>
            </div>

            {{-- Stripe --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Stripe') }}</h2>
                        <p class="text-xs text-slate-400 dark:text-slate-500">stripe.com</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Public Key') }}</label>
                        <input type="text" name="admin_stripe_public_key" value="{{ $settings['admin_stripe_public_key'] ?? '' }}"
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                            placeholder="pk_test_...">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Secret Key') }}</label>
                        <input type="password" name="admin_stripe_secret" value="{{ $settings['admin_stripe_secret'] ?? '' }}"
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                            placeholder="sk_test_...">
                    </div>
                </div>
            </div>

            {{-- PayPal --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('PayPal') }}</h2>
                        <p class="text-xs text-slate-400 dark:text-slate-500">paypal.com</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Client ID') }}</label>
                        <input type="text" name="admin_paypal_client_id" value="{{ $settings['admin_paypal_client_id'] ?? '' }}"
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                            placeholder="AXxxxxxx...">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Secret') }}</label>
                        <input type="password" name="admin_paypal_secret" value="{{ $settings['admin_paypal_secret'] ?? '' }}"
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                            placeholder="••••••••">
                    </div>
                </div>
            </div>

            {{-- Razorpay & Paystack --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center mb-5">
                        <div class="w-10 h-10 rounded-2xl bg-orange-50 dark:bg-orange-900/30 flex items-center justify-center text-orange-600 dark:text-orange-400 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Razorpay') }}</h2>
                            <p class="text-xs text-slate-400 dark:text-slate-500">razorpay.com</p>
                        </div>
                    </div>
                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Key ID') }}</label>
                    <input type="text" name="admin_razorpay_key" value="{{ $settings['admin_razorpay_key'] ?? '' }}"
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                        placeholder="rzp_test_...">
                </div>

                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center mb-5">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Paystack') }}</h2>
                            <p class="text-xs text-slate-400 dark:text-slate-500">paystack.com</p>
                        </div>
                    </div>
                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Secret Key') }}</label>
                    <input type="password" name="admin_paystack_secret" value="{{ $settings['admin_paystack_secret'] ?? '' }}"
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                        placeholder="sk_test_...">
                </div>
            </div>

            {{-- Mollie & Flutterwave --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center mb-5">
                        <div class="w-10 h-10 rounded-2xl bg-pink-50 dark:bg-pink-900/30 flex items-center justify-center text-pink-600 dark:text-pink-400 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Mollie') }}</h2>
                            <p class="text-xs text-slate-400 dark:text-slate-500">mollie.com</p>
                        </div>
                    </div>
                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('API Key') }}</label>
                    <input type="password" name="admin_mollie_key" value="{{ $settings['admin_mollie_key'] ?? '' }}"
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                        placeholder="test_xxxxxx...">
                </div>

                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center mb-5">
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Flutterwave') }}</h2>
                            <p class="text-xs text-slate-400 dark:text-slate-500">flutterwave.com</p>
                        </div>
                    </div>
                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Secret Key') }}</label>
                    <input type="password" name="admin_flutterwave_secret" value="{{ $settings['admin_flutterwave_secret'] ?? '' }}"
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                        placeholder="FLWSECK_TEST_...">
                </div>
            </div>

            {{-- Bkash & Nagad --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center mb-5">
                        <div class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-900/30 flex items-center justify-center text-rose-600 dark:text-rose-400 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Bkash') }}</h2>
                            <p class="text-xs text-slate-400 dark:text-slate-500">bkash.com</p>
                        </div>
                    </div>
                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('App Secret') }}</label>
                    <input type="password" name="admin_bkash_secret" value="{{ $settings['admin_bkash_secret'] ?? '' }}"
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                        placeholder="••••••••">
                </div>

                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center mb-5">
                        <div class="w-10 h-10 rounded-2xl bg-red-50 dark:bg-red-900/30 flex items-center justify-center text-red-600 dark:text-red-400 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Nagad') }}</h2>
                            <p class="text-xs text-slate-400 dark:text-slate-500">nagad.com.bd</p>
                        </div>
                    </div>
                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Public Key') }}</label>
                    <input type="password" name="admin_nagad_public" value="{{ $settings['admin_nagad_public'] ?? '' }}"
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                        placeholder="••••••••">
                </div>
            </div>

            {{-- Paddle & SSLCommerz --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center mb-5">
                        <div class="w-10 h-10 rounded-2xl bg-purple-50 dark:bg-purple-900/30 flex items-center justify-center text-purple-600 dark:text-purple-400 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('Paddle') }}</h2>
                            <p class="text-xs text-slate-400 dark:text-slate-500">paddle.com</p>
                        </div>
                    </div>
                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('API Key') }}</label>
                    <input type="password" name="admin_paddle_key" value="{{ $settings['admin_paddle_key'] ?? '' }}"
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                        placeholder="••••••••">
                </div>

                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center mb-5">
                        <div class="w-10 h-10 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center text-teal-600 dark:text-teal-400 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ __('SSLCommerz') }}</h2>
                            <p class="text-xs text-slate-400 dark:text-slate-500">sslcommerz.com</p>
                        </div>
                    </div>
                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">{{ __('Store Password') }}</label>
                    <input type="password" name="admin_ssl_password" value="{{ $settings['admin_ssl_password'] ?? '' }}"
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-colors placeholder-slate-300 dark:placeholder-slate-600"
                        placeholder="••••••••">
                </div>
            </div>

            {{-- Crypto / Binance --}}
            <div class="p-6 rounded-3xl bg-slate-900 dark:bg-slate-950 border border-slate-700 dark:border-slate-800 shadow-sm">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-yellow-400/20 flex items-center justify-center text-yellow-400 mr-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-black text-white uppercase tracking-tight">{{ __('Crypto (Binance Pay / USDT)') }}</h2>
                        <p class="text-xs text-slate-500">binance.com</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('Binance Pay Key') }}</label>
                        <input type="password" name="admin_binance_key" value="{{ $settings['admin_binance_key'] ?? '' }}"
                            class="w-full bg-slate-800 dark:bg-slate-900 border border-slate-700 dark:border-slate-700 text-white text-sm rounded-2xl focus:ring-yellow-500 focus:border-yellow-500 block p-3 transition-colors placeholder-slate-600"
                            placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('Binance Pay Secret') }}</label>
                        <input type="password" name="admin_binance_secret" value="{{ $settings['admin_binance_secret'] ?? '' }}"
                            class="w-full bg-slate-800 dark:bg-slate-900 border border-slate-700 dark:border-slate-700 text-white text-sm rounded-2xl focus:ring-yellow-500 focus:border-yellow-500 block p-3 transition-colors placeholder-slate-600"
                            placeholder="••••••••">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('Direct USDT (BEP20) Wallet Address') }}</label>
                    <input type="text" name="admin_usdt_address" value="{{ $settings['admin_usdt_address'] ?? '' }}"
                        class="w-full bg-slate-800 dark:bg-slate-900 border border-slate-700 dark:border-slate-700 text-white text-sm rounded-2xl focus:ring-yellow-500 focus:border-yellow-500 block p-3 transition-colors placeholder-slate-600"
                        placeholder="0x...">
                </div>
            </div>

            {{-- Save Button --}}
            <div class="flex items-center justify-end pt-2">
                <button type="submit" class="flex items-center gap-2 px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white text-sm font-black uppercase tracking-widest rounded-3xl transition-all shadow-lg shadow-primary-600/20 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    {{ __('Save Gateway Settings') }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
