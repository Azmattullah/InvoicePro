@extends('public.layout')

@section('title', __('Pay for') . ' ' . $order->product->title)

@section('content')
<div class="min-h-full flex flex-col items-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl w-full space-y-8">
        <div class="text-center">
            <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight uppercase">{{ $order->vendor->name }}</h2>
            <p class="mt-2 text-slate-500 dark:text-slate-400 font-medium tracking-wide uppercase text-xs">{{ __('Checkout') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
            <!-- Order Details -->
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="space-y-4">
                        <div class="aspect-square rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 mb-4">
                            @if($order->product->preview_image)
                                <img src="{{ asset('storage/' . $order->product->preview_image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300 dark:text-slate-700">
                                    <i class="fas fa-box text-4xl"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Product') }}</p>
                            <p class="text-lg font-black text-slate-900 dark:text-white">{{ $order->product->title }}</p>
                        </div>
                        <div class="pt-4 border-t border-slate-50 dark:border-slate-700">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Total Amount') }}</p>
                            <p class="text-3xl font-black text-slate-900 dark:text-white">${{ number_format($order->amount, 2) }} <span class="text-sm font-medium text-slate-400">{{ $order->currency }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Options -->
            <div class="md:col-span-3">
                <div class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] border border-slate-200 dark:border-slate-700 shadow-sm space-y-8">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Select Payment Method') }}</h3>
                    
                    <div class="space-y-4" id="gateway-list">
                        @forelse($eligibleGateways as $gateway)
                            <div class="gateway-card group cursor-pointer relative" 
                                 data-id="{{ $gateway->id }}"
                                 data-type="{{ $gateway->type }}" 
                                 data-instructions="{{ $gateway->type === 'crypto' ? json_encode($gateway->credentials) : ($gateway->credentials['instructions'] ?? '') }}" 
                                 data-name="{{ $gateway->name }}">
                                <div class="w-full flex items-center justify-between p-5 rounded-2xl border-2 border-slate-100 dark:border-slate-700 group-hover:border-blue-200 dark:group-hover:border-blue-900 transition-all text-left bg-white dark:bg-slate-900 relative z-10">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center mr-4 group-hover:bg-blue-50 dark:group-hover:bg-blue-900/20 transition-colors">
                                            <i class="fas fa-credit-card text-lg text-slate-900 dark:text-white"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-slate-900 dark:text-white capitalize">{{ $gateway->name }}</p>
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $gateway->type }}</p>
                                        </div>
                                    </div>
                                    <div class="selection-indicator w-6 h-6 rounded-full border-2 border-slate-200 dark:border-slate-700 flex items-center justify-center group-hover:border-blue-300 transition-all">
                                        <div class="w-2.5 h-2.5 rounded-full bg-blue-600 scale-0 transition-transform"></div>
                                    </div>
                                </div>
                                <form action="{{ route('public.store.process', $order->order_hash) }}" method="POST" id="form-{{ $gateway->id }}" class="hidden">
                                    @csrf
                                    <input type="hidden" name="gateway_id" value="{{ $gateway->id }}">
                                </form>
                            </div>
                        @empty
                            <div class="p-8 text-center bg-slate-50 dark:bg-slate-900 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700">
                                <p class="text-sm font-bold text-slate-500">{{ __('No payment methods available.') }}</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="pt-4">
                        <button id="main-pay-button" disabled class="w-full py-5 bg-slate-200 dark:bg-slate-700 text-slate-400 font-black uppercase tracking-[0.2em] rounded-3xl transition-all flex items-center justify-center cursor-not-allowed group">
                            <span>{{ __('Select a Method') }}</span>
                            <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    const mainPayButton = document.getElementById('main-pay-button');
    let selectedGateway = null;

    document.querySelectorAll('.gateway-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.gateway-card').forEach(c => {
                c.children[0].classList.replace('border-blue-500', 'border-slate-100');
                c.querySelector('.selection-indicator div').classList.replace('scale-100', 'scale-0');
            });

            card.children[0].classList.replace('border-slate-100', 'border-blue-500');
            card.querySelector('.selection-indicator div').classList.replace('scale-0', 'scale-100');
            
            selectedGateway = card.dataset;
            mainPayButton.disabled = false;
            mainPayButton.classList.replace('bg-slate-200', 'bg-blue-600');
            mainPayButton.classList.replace('text-slate-400', 'text-white');
            mainPayButton.classList.replace('cursor-not-allowed', 'cursor-pointer');
            mainPayButton.querySelector('span').innerText = `{{ __('Pay with') }} ${selectedGateway.name}`;
        });
    });

    mainPayButton.addEventListener('click', () => {
        if (selectedGateway) {
            document.getElementById(`form-${selectedGateway.id}`).submit();
        }
    });
</script>
@endpush
@endsection
