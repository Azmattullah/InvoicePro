@extends('user.layout')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Payment Gateways</h1>
            <p class="text-slate-500 text-sm mt-1">Configure your own payment providers to receive payments from clients.</p>
        </div>
        <button data-modal-target="add-gateway-modal" data-modal-toggle="add-gateway-modal" class="flex items-center justify-center px-6 py-3 bg-primary-600 hover:bg-primary-500 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-primary-900/10 transition-all transform active:scale-95 leading-none">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            Add New Gateway
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 text-sm text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-100 font-bold flex items-center shadow-sm" role="alert">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Gateways Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($gateways as $gateway)
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden group hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center group-hover:bg-primary-50 transition-colors">
                             @if($gateway->type == 'binance')
                                 <i class="fas fa-coins text-xl text-yellow-500"></i>
                             @elseif($gateway->type == 'crypto')
                                 <i class="fab fa-ethereum text-xl text-primary-600"></i>
                             @elseif($gateway->type == 'stripe')
                                 <i class="fab fa-stripe-s text-2xl text-primary-600"></i>
                             @elseif($gateway->type == 'paypal')
                                 <i class="fab fa-paypal text-2xl text-primary-600"></i>
                             @elseif($gateway->type == 'bank')
                                 <i class="fas fa-university text-xl text-primary-600"></i>
                             @else
                                 <i class="fas fa-credit-card text-xl text-primary-600"></i>
                             @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <form action="{{ route('user.gateways.toggle', $gateway) }}" method="POST">
                                @csrf
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" onChange="this.form.submit()" class="sr-only peer" {{ $gateway->is_active ? 'checked' : '' }}>
                                    <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-600"></div>
                                </label>
                            </form>
                            <button type="button" 
                                    class="edit-gateway-btn p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all"
                                    data-gateway="{{ json_encode($gateway) }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <form action="{{ route('user.gateways.destroy', $gateway) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-black text-slate-900 mb-1 capitalize">{{ $gateway->name }}</h3>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">{{ $gateway->type }} Gateway</p>
                    
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">{{ __('Currency') }}</span>
                            <span class="text-slate-900 font-black">{{ $gateway->currency }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">{{ __('Limits') }}</span>
                            <span class="text-slate-900 font-black">
                                @if($gateway->min_amount > 0 || $gateway->max_amount)
                                    {{ $gateway->min_amount }} - {{ $gateway->max_amount ?? '∞' }}
                                @else
                                    {{ __('No Limits') }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 p-12 text-center">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-lg font-black text-slate-900 mb-2">{{ __('No Gateways Configured') }}</h3>
                <p class="text-slate-500 text-sm mb-6 max-w-xs mx-auto">{{ __('Enable payment gateways to allow your clients to pay invoices directly via unique links.') }}</p>
                <button data-modal-target="add-gateway-modal" data-modal-toggle="add-gateway-modal" class="inline-flex items-center px-6 py-3 bg-white border border-slate-200 text-slate-900 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-slate-50 transition-all shadow-sm">
                    {{ __('Configure First Gateway') }}
                </button>
            </div>
        @endforelse
    </div>

    <!-- Edit Gateway Modal -->
    <div id="edit-gateway-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
                <div class="flex items-center justify-between p-6 border-b border-slate-50 bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight text-center w-full">{{ __('Update Gateway') }}</h3>
                    <button type="button" class="text-slate-400 bg-transparent hover:bg-slate-200 hover:text-slate-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="edit-gateway-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                    </button>
                </div>
                <form id="edit-gateway-form" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_active" id="edit-is-active">
                    <div class="p-8 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Gateway Name (Internal Use)') }}</label>
                                <input type="text" name="name" id="edit-name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Provider Type') }}</label>
                                <input type="text" id="edit-type-display" class="w-full bg-slate-100 border border-slate-200 text-slate-500 text-sm rounded-xl block p-3 cursor-not-allowed" readonly disabled>
                                <input type="hidden" name="type" id="edit-type">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Currency') }}</label>
                                <input type="text" name="currency" id="edit-currency" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                            </div>
                            
                            <div class="md:col-span-2 p-6 bg-slate-50 rounded-2xl border border-slate-200">
                                <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-4 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                    API Credentials / Details
                                </h4>
                                <div id="edit-credentials-fields" class="space-y-4">
                                    <!-- Dynamic -->
                                </div>
                            </div>
    
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Min Amount (Optional)') }}</label>
                                <input type="number" step="0.01" name="min_amount" id="edit-min-amount" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Max Amount (Optional)') }}</label>
                                <input type="number" step="0.01" name="max_amount" id="edit-max-amount" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all">
                            </div>
                        </div>
                    </div>
                    <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-500 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-primary-900/10 transition-all transform active:scale-95 leading-none">
                            {{ __('Update Configuration') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Gateway Modal -->
    <div id="add-gateway-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <div class="relative bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
                <div class="flex items-center justify-between p-6 border-b border-slate-50 bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight text-center w-full">{{ __('Configure Gateway') }}</h3>
                    <button type="button" class="text-slate-400 bg-transparent hover:bg-slate-200 hover:text-slate-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="add-gateway-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                    </button>
                </div>
                <form action="{{ route('user.gateways.store') }}" method="POST">
                    @csrf
                    <div class="p-8 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Gateway Name (Internal Use)') }}</label>
                                <input type="text" name="name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="e.g. My My Stripe Account" required>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Provider Type') }}</label>
                                <select id="gateway-type" name="type" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                                    <option value="stripe">{{ __('Stripe (Payment Link)') }}</option>
                                    <option value="paypal">{{ __('PayPal (Invoice Link)') }}</option>
                                    <option value="bank">{{ __('Manual Bank Transfer') }}</option>
                                    <option value="razorpay">{{ __('Razorpay') }}</option>
                                    <option value="sslcommerz">{{ __('SSLCommerz') }}</option>
                                    <option value="paystack">{{ __('Paystack') }}</option>
                                    <option value="flutterwave">{{ __('Flutterwave') }}</option>
                                    <option value="mollie">{{ __('Mollie') }}</option>
                                    <option value="instamojo">{{ __('Instamojo') }}</option>
                                    <option value="paddle">{{ __('Paddle') }}</option>
                                    <option value="bkash">{{ __('Bkash (Manual/Sandbox)') }}</option>
                                    <option value="nagad">{{ __('Nagad (Manual/Sandbox)') }}</option>
                                    <option value="binance">{{ __('Binance Pay (API)') }}</option>
                                    <option value="crypto">{{ __('Direct Crypto (USDT BEP20, etc.)') }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Currency') }}</label>
                                <input type="text" name="currency" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" value="USD" required>
                            </div>
                            
                            <div class="md:col-span-2 p-6 bg-slate-50 rounded-2xl border border-slate-200">
                                <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-4 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                    API Credentials / Details
                                </h4>
                                <div id="credentials-fields" class="space-y-4">
                                    <!-- Dynamic based on type -->
                                    <div id="stripe-fields" class="space-y-4">
                                        <div>
                                            <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Stripe Public Key') }}</label>
                                            <input type="text" name="credentials[public_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="pk_test_..." required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Stripe Secret Key') }}</label>
                                            <input type="password" name="credentials[secret_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="sk_test_..." required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Min Amount (Optional)') }}</label>
                                <input type="number" step="0.01" name="min_amount" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="0.00">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Max Amount (Optional)') }}</label>
                                <input type="number" step="0.01" name="max_amount" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="{{ __('Unlimited') }}">
                            </div>
                        </div>
                    </div>
                    <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-500 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-primary-900/10 transition-all transform active:scale-95 leading-none">
                            {{ __('Save Configuration') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const typeSelect = document.getElementById('gateway-type');
    const fieldsContainer = document.getElementById('credentials-fields');

    const fieldsTemplate = {
        stripe: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Stripe Public Key') }}</label>
                    <input type="text" name="credentials[public_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="pk_test_..." required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Stripe Secret Key') }}</label>
                    <input type="password" name="credentials[secret_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="sk_test_..." required>
                </div>
            </div>
        `,
        paypal: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('PayPal Client ID') }}</label>
                    <input type="text" name="credentials[client_id]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('PayPal Secret') }}</label>
                    <input type="password" name="credentials[secret]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
            </div>
        `,
        bank: `
            <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Bank Account Instructions') }}</label>
            <textarea name="credentials[instructions]" rows="3" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="{{ __('Bank: X, Account: Y, Swift: Z') }}" required></textarea>
        `,
        razorpay: `
            <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Razorpay Key ID') }}</label>
            <input type="text" name="credentials[key_id]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
        `,
        sslcommerz: `
            <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Store ID') }}</label>
            <input type="text" name="credentials[store_id]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
        `,
        paystack: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Public Key') }}</label>
                    <input type="text" name="credentials[public_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Secret Key') }}</label>
                    <input type="password" name="credentials[secret_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
            </div>
        `,
        flutterwave: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Public Key') }}</label>
                    <input type="text" name="credentials[public_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Secret Key') }}</label>
                    <input type="password" name="credentials[secret_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Encryption Key') }}</label>
                    <input type="password" name="credentials[encryption_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
            </div>
        `,
        mollie: `
            <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Mollie API Key') }}</label>
            <input type="password" name="credentials[api_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="live_..." required>
        `,
        instamojo: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('API Key') }}</label>
                    <input type="text" name="credentials[api_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Auth Token') }}</label>
                    <input type="password" name="credentials[auth_token]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
            </div>
        `,
        paddle: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Vendor ID') }}</label>
                    <input type="text" name="credentials[vendor_id]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('API Key') }}</label>
                    <input type="password" name="credentials[api_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Public Key (Base64)') }}</label>
                    <textarea name="credentials[public_key]" rows="2" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required></textarea>
                </div>
            </div>
        `,
        bkash: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('App Key') }}</label>
                    <input type="text" name="credentials[app_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('App Secret') }}</label>
                    <input type="password" name="credentials[app_secret]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
            </div>
        `,
        nagad: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Merchant ID') }}</label>
                    <input type="text" name="credentials[merchant_id]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Public Key') }}</label>
                    <textarea name="credentials[public_key]" rows="2" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required></textarea>
                </div>
            </div>
        `,
        binance: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Binance API Key') }}</label>
                    <input type="text" name="credentials[api_key]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Binance Secret Key') }}</label>
                    <input type="password" name="credentials[api_secret]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                </div>
            </div>
        `,
        crypto: `
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Wallet Address') }}</label>
                    <input type="text" name="credentials[address]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="0x..." required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Network (e.g. BEP20, ERC20, TRC20)') }}</label>
                    <input type="text" name="credentials[network]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="BEP20" required>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">{{ __('Token (e.g. USDT, BUSD)') }}</label>
                    <input type="text" name="credentials[token]" class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="USDT" required>
                </div>
            </div>
        `
    };

    typeSelect.addEventListener('change', (e) => {
        fieldsContainer.innerHTML = fieldsTemplate[e.target.value] || '';
    });

    // Edit Logic
    const editModal = document.getElementById('edit-gateway-modal');
    const editForm = document.getElementById('edit-gateway-form');
    const editCredentialsContainer = document.getElementById('edit-credentials-fields');

    document.querySelectorAll('.edit-gateway-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const gateway = JSON.parse(btn.dataset.gateway);
            
            // Set basic fields
            editForm.action = `/user/gateways/${gateway.id}`;
            document.getElementById('edit-name').value = gateway.name;
            document.getElementById('edit-type').value = gateway.type;
            document.getElementById('edit-type-display').value = gateway.type.toUpperCase();
            document.getElementById('edit-currency').value = gateway.currency;
            document.getElementById('edit-min-amount').value = gateway.min_amount;
            document.getElementById('edit-max-amount').value = gateway.max_amount;
            document.getElementById('edit-is-active').value = gateway.is_active;

            // Render and populate credentials
            editCredentialsContainer.innerHTML = fieldsTemplate[gateway.type] || '';
            
            // Populate nested inputs safely
            setTimeout(() => {
                const creds = gateway.credentials;
                for (const key in creds) {
                    const input = editCredentialsContainer.querySelector(`[name="credentials[${key}]"]`);
                    if (input) input.value = creds[key];
                }
            }, 10);

            // Open Modal
            const modal = new Modal(editModal);
            modal.show();
        });
    });

    // Handle Data Modal Hide
    document.querySelectorAll('[data-modal-hide]').forEach(btn => {
        btn.addEventListener('click', () => {
            const modalId = btn.getAttribute('data-modal-hide');
            const modal = new Modal(document.getElementById(modalId));
            modal.hide();
        });
    });
</script>
@endsection
