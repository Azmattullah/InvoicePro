@extends('public.layout')

@section('title', "Pay Invoice #{$invoice->invoice_number} - {$invoice->user->name}")

@section('content')
<div class="min-h-full flex flex-col items-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl w-full space-y-8">
        <!-- Logo / Header -->
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl shadow-xl shadow-slate-200/50 mb-6 overflow-hidden border border-slate-100 p-2">
                @if(setting('site_logo'))
                    <img src="{{ asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', 'InvoicePro') }}" class="max-w-full max-h-full object-contain">
                @else
                    <div class="w-full h-full bg-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                @endif
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ $invoice->user->name }}</h2>
            <p class="mt-2 text-slate-500 font-medium tracking-wide uppercase text-xs">{{ __('Payment Checkout') }}</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 p-6 rounded-3xl text-emerald-800 flex items-center shadow-sm">
                <div class="bg-emerald-500/10 p-2 rounded-xl mr-4 text-emerald-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold">{{ __('Payment Proof Submitted') }}</h3>
                    <p class="text-sm opacity-90">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
            <!-- Invoice Details -->
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm">
                    <div class="space-y-4">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Invoice Number') }}</p>
                            <p class="text-lg font-black text-slate-900">#{{ $invoice->invoice_number }}</p>
                        </div>
                        <div class="pt-4 border-t border-slate-50 space-y-2">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">{{ __('Subtotal') }}</span>
                                <span class="text-slate-900 font-black">{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->subtotal, 2) }}</span>
                            </div>
                            @if($invoice->tax_rate > 0)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">{{ __('Tax') }} ({{ $invoice->tax_rate }}%)</span>
                                <span class="text-slate-900 font-black">{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->tax, 2) }}</span>
                            </div>
                            @endif
                            @if($invoice->discount_amount > 0)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">{{ __('Discount') }} @if($invoice->promo_code)({{ $invoice->promo_code }})@endif</span>
                                <span class="text-rose-600 font-black">-{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->discount_amount, 2) }}</span>
                            </div>
                            @endif
                            <div class="pt-2 border-t border-slate-50">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Total Amount Due') }}</p>
                                <p class="text-3xl font-black text-slate-900">{{ number_format($invoice->total, 2) }} <span class="text-sm font-medium text-slate-400">{{ $invoice->currency_code ?? 'USD' }}</span></p>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-slate-50">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Due Date') }}</p>
                            <p class="text-sm font-bold text-slate-900">{{ $invoice->due_date->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-900 p-8 rounded-[2rem] shadow-xl">
                    <h4 class="text-xs font-black text-slate-500 uppercase tracking-[0.2em] mb-4">{{ __('Vendor Note') }}</h4>
                    <p class="text-sm font-medium text-slate-400 leading-relaxed">{{ $invoice->notes ?? __('Thank you for your business!') }}</p>
                </div>
            </div>

            <!-- Payment Options -->
            <div class="md:col-span-3">
                <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm space-y-8">
                    <h3 class="text-xl font-black text-slate-900">{{ __('Select Payment Method') }}</h3>
                    
                    <div class="space-y-4" id="gateway-list">
                        @forelse($eligibleGateways as $gateway)
                            <div class="gateway-card group cursor-pointer relative" 
                                 data-id="{{ $gateway->id }}"
                                 data-type="{{ $gateway->type }}" 
                                 data-instructions="{{ $gateway->type === 'crypto' ? json_encode($gateway->credentials) : ($gateway->credentials['instructions'] ?? '') }}" 
                                 data-name="{{ $gateway->name }}">
                                <div class="w-full flex items-center justify-between p-5 rounded-2xl border-2 border-slate-100 group-hover:border-blue-200 transition-all text-left bg-white relative z-10">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-xl bg-slate-50 flex items-center justify-center mr-4 group-hover:bg-blue-50 transition-colors">
                                            @if($gateway->type == 'binance')
                                                <i class="fas fa-coins text-xl text-yellow-500"></i>
                                            @elseif($gateway->type == 'crypto')
                                                <i class="fab fa-ethereum text-xl text-primary-600"></i>
                                            @elseif($gateway->type == 'stripe')
                                                <i class="fab fa-stripe-s text-xl text-slate-900"></i>
                                            @elseif($gateway->type == 'paypal')
                                                <i class="fab fa-paypal text-xl text-slate-900"></i>
                                            @elseif($gateway->type == 'bank')
                                                <i class="fas fa-university text-lg text-slate-900"></i>
                                            @else
                                                <i class="fas fa-credit-card text-lg text-slate-900"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-slate-900 capitalize">{{ $gateway->name }}</p>
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __(':type Gateway', ['type' => ucfirst($gateway->type)]) }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="selection-indicator w-6 h-6 rounded-full border-2 border-slate-200 flex items-center justify-center group-hover:border-blue-300 transition-all">
                                        <div class="w-2.5 h-2.5 rounded-full bg-blue-600 scale-0 transition-transform"></div>
                                    </div>
                                </div>
                                <form action="{{ route('public.invoice.checkout', $invoice->payment_hash) }}" method="POST" id="form-{{ $gateway->id }}" class="hidden">
                                    @csrf
                                    <input type="hidden" name="gateway_type" value="{{ $gateway->type }}">
                                    <input type="hidden" name="gateway_id" value="{{ $gateway->id }}">
                                </form>
                            </div>
                        @empty
                            <div class="p-8 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                                <p class="text-sm font-bold text-slate-500">{{ __('No payment methods available for this amount.') }}</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Action Button -->
                    <div class="pt-4">
                        <button id="main-pay-button" disabled class="w-full py-5 bg-slate-200 text-slate-400 font-black uppercase tracking-[0.2em] rounded-3xl transition-all flex items-center justify-center cursor-not-allowed group">
                            <span>{{ __('Select a Method') }}</span>
                            <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Manual Payment Modal (Proof Upload) -->
<div id="payment-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-300">
        <div class="p-8 space-y-6">
            <div class="flex justify-between items-start">
                <div>
                    <h3 id="modal-title" class="text-2xl font-black text-slate-900">{{ __('Submit Proof') }}</h3>
                    <p id="modal-subtitle" class="text-sm text-slate-500 mt-1 uppercase tracking-widest font-bold">{{ __('Payment Details') }}</p>
                </div>
                <button onclick="closeModal()" class="text-slate-400 hover:text-slate-900 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>

            <div id="gateway-instructions" class="p-6 bg-slate-50 rounded-3xl border border-slate-100 text-sm font-medium text-slate-600 leading-relaxed italic">
                <!-- Instructions injected here -->
            </div>

            <form action="{{ route('public.invoice.proof', $invoice->payment_hash) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="gateway_type" id="modal-gateway-type">
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Upload Payment Proof (JPG, PNG, PDF)') }}</label>
                    <div class="relative group">
                        <input type="file" name="proof_file" class="hidden" id="proof-upload" required>
                        <label for="proof-upload" class="flex flex-col items-center justify-center w-full h-32 bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl cursor-pointer group-hover:border-blue-500 group-hover:bg-blue-50/50 transition-all">
                            <svg class="w-8 h-8 text-slate-300 mb-2 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            <span class="text-xs font-bold text-slate-400 group-hover:text-blue-600">{{ __('Click to upload file') }}</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Payment Reference (ID, TXN, etc)') }}</label>
                        <input type="text" name="reference" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm font-bold focus:ring-blue-500" placeholder="{{ __('e.g. TXN-982173') }}">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Additional Notes') }}</label>
                        <textarea name="notes" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm font-medium focus:ring-blue-500" placeholder="{{ __('Any details for the vendor...') }}"></textarea>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-slate-900 border-b-4 border-slate-950 hover:bg-slate-800 text-white font-black uppercase tracking-widest rounded-[1.5rem] transition-all transform active:translate-y-1">
                    {{ __('Confirm & Submit Proof') }}
                </button>
            </form>
        </div>
    </div>
</div>

@push('js')
<script>
    const modal = document.getElementById('payment-modal');
    const modalTitle = document.getElementById('modal-title');
    const modalSubtitle = document.getElementById('modal-subtitle');
    const gatewayInput = document.getElementById('modal-gateway-type');
    const instructionsDiv = document.getElementById('gateway-instructions');
    const mainPayButton = document.getElementById('main-pay-button');
    
    let selectedGateway = null;

    document.querySelectorAll('.gateway-card').forEach(card => {
        card.addEventListener('click', () => {
            // Unselect others
            document.querySelectorAll('.gateway-card').forEach(c => {
                c.querySelector('.selection-indicator').classList.remove('border-blue-500', 'bg-blue-50');
                c.querySelector('.selection-indicator div').classList.replace('scale-100', 'scale-0');
                c.classList.remove('border-blue-500');
                c.children[0].classList.replace('border-blue-500', 'border-slate-100');
            });

            // Select this one
            card.children[0].classList.replace('border-slate-100', 'border-blue-500');
            card.querySelector('.selection-indicator').classList.add('border-blue-500');
            card.querySelector('.selection-indicator div').classList.replace('scale-0', 'scale-100');
            
            selectedGateway = card.dataset;
            
            // Update main button
            mainPayButton.disabled = false;
            mainPayButton.classList.replace('bg-slate-200', 'bg-blue-600');
            mainPayButton.classList.replace('text-slate-400', 'text-white');
            mainPayButton.classList.replace('cursor-not-allowed', 'cursor-pointer');
            mainPayButton.classList.add('hover:bg-blue-500', 'shadow-xl', 'shadow-blue-500/20');
            mainPayButton.querySelector('span').innerText = `{{ __('Pay with') }} ${selectedGateway.name}`;
        });
    });

    mainPayButton.addEventListener('click', () => {
        if (!selectedGateway) return;

        const automatedGateways = ['stripe', 'paypal', 'razorpay', 'paystack', 'flutterwave', 'binance'];
        
        if (automatedGateways.includes(selectedGateway.type)) {
            document.getElementById(`form-${selectedGateway.id}`).submit();
        } else {
            // Handle manual gateways
            modalTitle.innerText = `{{ __('Paying via') }} ${selectedGateway.name}`;
            modalSubtitle.innerText = `${selectedGateway.type.toUpperCase()} {{ __('Transfer') }}`;
            gatewayInput.value = selectedGateway.type;
            
            if (selectedGateway.type === 'bank') {
                instructionsDiv.innerHTML = selectedGateway.instructions.replace(/\n/g, '<br>');
            } else if (selectedGateway.type === 'crypto') {
                const creds = JSON.parse(selectedGateway.instructions); // We'll store instructions as JSON for crypto
                instructionsDiv.innerHTML = `
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase font-black text-slate-400">{{ __('Network / Token') }}</span>
                            <span class="text-xs font-black text-slate-900">${creds.network || 'USDT'} (${creds.token || 'BEP20'})</span>
                        </div>
                        <div class="p-4 bg-slate-900 rounded-2xl border border-slate-800">
                             <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">{{ __('Wallet Address') }}</p>
                             <p class="text-[11px] font-mono text-slate-300 break-all">${creds.address || 'N/A'}</p>
                        </div>
                        <p class="text-[10px] text-slate-500 italic">{{ __('Please send the exact total amount. After sending, upload the transaction hash or screenshot below.') }}</p>
                    </div>
                `;
            } else {
                let instructionTemplate = "{{ __('Please complete your payment via :name and upload the receipt/screenshot below for manual confirmation.') }}";
                instructionsDiv.innerHTML = instructionTemplate.replace(':name', selectedGateway.name);
            }
            
            modal.classList.remove('hidden');
        }
    });

    function closeModal() {
        modal.classList.add('hidden');
    }

    // Close on outside click
    window.onclick = function(event) {
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
@endpush
@endsection
