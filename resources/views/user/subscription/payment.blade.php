@extends('user.layout')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumbs -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('user.subscription.purchase') }}" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-primary-600 transition-colors">{{ __('Plans') }}</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-slate-300 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                    <span class="ms-1 text-xs font-black text-slate-900 uppercase tracking-widest">{{ __('Checkout') }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <!-- Left: Payment Selection -->
        <div class="lg:col-span-12 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight mb-2">{{ __('Checkout') }}</h1>
                    <p class="text-slate-500 font-medium">{{ __('Select your preferred payment method to activate') }} <span class="text-slate-900 font-bold">{{ $plan->name }}</span>.</p>
                </div>
                <div class="bg-primary-50 px-6 py-4 rounded-3xl border border-primary-100/50 flex items-center gap-6">
                    <div class="text-right">
                        <p class="text-[10px] font-black text-primary-600 uppercase tracking-widest mb-1 items-center flex justify-end gap-1">
                            {{ __('Total Due') }}
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-black text-slate-900 tracking-tighter">${{ number_format($plan->price, 2) }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase">{{ $plan->duration }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
                $sensitive = ['admin_stripe_secret', 'admin_paypal_client_id', 'admin_paystack_secret', 'admin_flutterwave_secret', 'admin_razorpay_key', 'admin_mollie_key', 'admin_binance_key', 'admin_binance_secret', 'admin_usdt_address'];
                foreach ($sensitive as $skey) {
                    if (isset($settings[$skey]) && !empty($settings[$skey])) {
                        try { $settings[$skey] = \Illuminate\Support\Facades\Crypt::decryptString($settings[$skey]); } catch (\Exception $e) {}
                    }
                }
            @endphp

            <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
                <form action="{{ route('user.subscription.process') }}" method="POST" id="checkout-form" class="p-8 lg:p-12 space-y-10">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Step 1: Gateway Selection -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-slate-900 flex items-center justify-center text-white shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Step 1') }}</h3>
                                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-widest">{{ __('Payment Gateway') }}</h2>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">{{ __('Select Gateway') }}</label>
                                <select name="gateway" id="gateway-selector" class="w-full bg-slate-50 border-2 border-slate-100 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-all appearance-none cursor-pointer font-bold" required>
                                    <option value="" disabled selected>— {{ __('Choose Method') }} —</option>
                                    @if($settings['admin_stripe_secret'] ?? null) <option value="stripe">{{ __('Stripe (Card / Apple Pay)') }}</option> @endif
                                    @if($settings['admin_paypal_client_id'] ?? null) <option value="paypal">{{ __('PayPal') }}</option> @endif
                                    @if($settings['admin_binance_key'] ?? null) <option value="binance">{{ __('Binance Pay (USDT)') }}</option> @endif
                                    @if($settings['admin_paystack_secret'] ?? null) <option value="paystack">{{ __('Paystack') }}</option> @endif
                                    @if($settings['admin_flutterwave_secret'] ?? null) <option value="flutterwave">{{ __('Flutterwave') }}</option> @endif
                                    @if($settings['admin_razorpay_key'] ?? null) <option value="razorpay">{{ __('Razorpay') }}</option> @endif
                                    <option value="manual">{{ __('Offline / Manual Verification') }}</option>
                                </select>
                            </div>

                            <!-- Manual Options (Hidden by default) -->
                            <div id="manual-fields" class="hidden space-y-6 pt-4 animate-in fade-in slide-in-from-top-4 duration-500">
                                <div class="space-y-3">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">{{ __('Offline Method') }}</label>
                                    <select name="method" class="w-full bg-slate-50 border-2 border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-all appearance-none cursor-pointer font-bold">
                                        <option value="Bank Transfer">{{ __('Bank Transfer') }}</option>
                                        <option value="Crypto (USDT/BEP20)">{{ __('Crypto (USDT / BEP20)') }}</option>
                                        <option value="PayPal (Manual)">{{ __('PayPal (Manual)') }}</option>
                                        <option value="Stripe (Manual)">{{ __('Stripe (Manual Link)') }}</option>
                                        <option value="Other">{{ __('Other Method') }}</option>
                                    </select>
                                </div>

                                @if($settings['admin_usdt_address'] ?? null)
                                <div class="p-6 bg-slate-900 rounded-3xl border border-slate-800 space-y-4 relative overflow-hidden group">
                                    <div class="absolute top-0 right-0 p-4 opacity-5">
                                        <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12.012 2.25l-4.505 7.505 4.505 2.628 4.505-2.628-4.505-7.505zm0 19.5l4.505-7.505-4.505-2.628-4.505 2.628 4.505 7.505z"/></svg>
                                    </div>
                                    <div class="flex items-center justify-between relative z-10">
                                        <h4 class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ __('Platform USDT (BEP20)') }}</h4>
                                        <span class="px-2 py-0.5 bg-yellow-400 text-slate-900 text-[8px] font-black rounded uppercase">{{ __('Active') }}</span>
                                    </div>
                                    <div class="relative z-10">
                                        <div class="flex items-center gap-2">
                                            <p id="usdt-address" class="flex-grow text-xs font-mono text-slate-300 break-all bg-black/40 p-4 rounded-xl border border-slate-700/50 leading-relaxed active:bg-black/60 transition-colors cursor-pointer">
                                                {{ $settings['admin_usdt_address'] }}
                                            </p>
                                            <button type="button" onclick="copyToClipboard('{{ $settings['admin_usdt_address'] }}')" class="p-4 bg-slate-800 hover:bg-slate-700 text-slate-400 rounded-xl border border-slate-700 transition-all active:scale-90">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                            </button>
                                        </div>
                                        <p class="text-[9px] text-slate-500 mt-3 italic flex items-center gap-1.5 font-medium">
                                            <svg class="w-3 h-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                            {{ __('Please send only USDT via the BEP20 network.') }}
                                        </p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Step 2: Confirmation / Proof -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-primary-50 flex items-center justify-center text-primary-600 shadow-sm border border-primary-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Step 2') }}</h3>
                                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-widest">{{ __('Confirmation') }}</h2>
                                </div>
                            </div>

                             <div id="proof-container" class="hidden space-y-3 animate-in fade-in slide-in-from-top-4 duration-500">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">{{ __('Transaction Proof (ID)') }}</label>
                                <input type="text" name="reference" id="proof-input" class="w-full bg-slate-50 border-2 border-slate-100 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 transition-all font-mono placeholder-slate-300" placeholder="e.g. 0x71C7656EC7ab88b098...">
                                <p class="text-[9px] text-slate-400 font-medium leading-relaxed italic">{{ __('Include your transaction hash or receipt number for verification.') }}</p>
                            </div>

                            <div id="automated-info" class="p-6 bg-slate-50 rounded-3xl border border-slate-100 space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    </div>
                                    <p class="text-xs font-black text-slate-900 uppercase tracking-widest leading-none">{{ __('Instant Activation') }}</p>
                                </div>
                                <p class="text-[11px] text-slate-500 font-medium leading-relaxed">{{ __('Selecting an automated gateway will redirect you to a secure payment page. Your plan will be activated immediately upon success.') }}</p>
                            </div>

                            <div class="pt-4">
                                <button type="submit" id="submit-btn" class="w-full py-5 bg-slate-900 hover:bg-black text-white text-xs font-black rounded-2xl shadow-xl shadow-slate-200 transition-all transform active:scale-95 flex items-center justify-center gap-3 uppercase tracking-[0.2em] disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed" disabled>
                                    <span>{{ __('Proceed to Payment') }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <script>
                const gatewaySelector = document.getElementById('gateway-selector');
                const manualFields = document.getElementById('manual-fields');
                const proofContainer = document.getElementById('proof-container');
                const automatedInfo = document.getElementById('automated-info');
                const submitBtn = document.getElementById('submit-btn');
                const proofInput = document.getElementById('proof-input');

                gatewaySelector.addEventListener('change', function() {
                    const value = this.value;
                    submitBtn.disabled = false;

                    if (value === 'manual') {
                        manualFields.classList.remove('hidden');
                        proofContainer.classList.remove('hidden');
                        automatedInfo.classList.add('hidden');
                        submitBtn.querySelector('span').innerText = "{{ __('Submit Verification Proof') }}";
                        proofInput.required = true;
                    } else {
                        manualFields.classList.add('hidden');
                        proofContainer.classList.add('hidden');
                        automatedInfo.classList.remove('hidden');
                        submitBtn.querySelector('span').innerText = "{{ __('Proceed to') }} " + value.charAt(0).toUpperCase() + value.slice(1);
                        proofInput.required = false;
                    }
                });

                function copyToClipboard(text) {
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(() => {
                            alert("{{ __('Address copied to clipboard!') }}");
                        }).catch(err => {
                            fallbackCopyTextToClipboard(text);
                        });
                    } else {
                        fallbackCopyTextToClipboard(text);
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
                            alert("{{ __('Address copied to clipboard!') }}");
                        } else {
                            alert("{{ __('Unable to copy address. Please copy it manually.') }}");
                        }
                    } catch (err) {
                        console.error('Fallback: Oops, unable to copy', err);
                        alert("{{ __('Unable to copy address. Please copy it manually.') }}");
                    }

                    document.body.removeChild(textArea);
                }
            </script>

            <!-- Footer Trust -->
            <div class="pt-8 border-t border-slate-100 flex flex-col items-center gap-6">
                <div class="flex items-center gap-8 opacity-20 grayscale transition-all duration-700 hover:opacity-100 hover:grayscale-0">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" class="h-5" alt="PayPal">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" class="h-5" alt="Stripe">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5a/Visa_2014.svg" class="h-5" alt="Visa">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-5" alt="Mastercard">
                </div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                    <svg class="w-3 h-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ __('Bank-level 256-bit SSL Encrypted Security') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
