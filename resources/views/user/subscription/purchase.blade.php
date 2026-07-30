@extends('user.layout')

@section('content')
<div class="max-w-7xl mx-auto space-y-16 py-12 px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="text-center max-w-3xl mx-auto space-y-6">
        <h1 class="text-5xl font-black text-slate-900 tracking-tight leading-tight">{{ __('Elevate Your Invoicing') }} <br><span class="text-primary-600">{{ __('Choose the Right Plan.') }}</span></h1>
        <p class="text-lg text-slate-500 leading-relaxed">{{ __('Join thousands of businesses managing their finances with InvoicePro. From freelancers to growing teams, we\'ve got you covered.') }}</p>
        
        @if($hasPending)
            <div class="mt-8 p-6 bg-amber-50 rounded-[2rem] border border-amber-100 flex items-center justify-center gap-4 animate-bounce">
                <div class="w-10 h-10 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-sm font-black text-amber-900 uppercase tracking-widest text-left">
                    {{ __('You have a pending plan request.') }}<br>
                    <span class="text-[10px] text-amber-600 tracking-normal inline-block mt-0.5">{{ __('Please wait for admin approval before initiating a new one.') }}</span>
                </p>
            </div>
        @endif
    </div>

    <!-- Pricing Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
        @foreach($plans as $index => $plan)
        @php
            $isPopular = ($plan->name == 'Pro' || $plan->name == 'Premium' || $index == floor(count($plans)/2));
        @endphp
        <div class="relative flex flex-col p-8 bg-white rounded-[2rem] {{ $isPopular ? 'border-2 border-primary-500 shadow-2xl scale-105 z-10' : 'border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300' }}">
            @if($isPopular)
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-primary-600 text-white px-6 py-1.5 rounded-full text-xs font-black uppercase tracking-widest shadow-lg shadow-primary-500/20">
                    {{ __('Recommended') }}
                </div>
            @endif

            <div class="mb-8">
                <h3 class="text-xl font-extrabold text-slate-900 mb-4">{{ $plan->name }}</h3>
                <div class="flex items-baseline gap-1">
                    <span class="text-5xl font-black text-slate-900 leading-none">${{ $plan->price }}</span>
                    <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">{{ __('/') }} {{ $plan->duration }}</span>
                </div>
                <p class="mt-4 text-sm text-slate-500 leading-relaxed">
                    {{ $plan->description ?? __('Empower your business with essential invoicing tools and reliable support.') }}
                </p>
            </div>

            <div class="space-y-4 mb-10 flex-grow">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">{{ __("What's Included") }}</p>
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-5 h-5 bg-emerald-100 rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-bold text-slate-700"><strong>{{ $plan->invoice_limit ?? __('Unlimited') }}</strong> {{ __('Invoices') }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-5 h-5 bg-emerald-100 rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-bold text-slate-700">{{ __('Unlimited Clients') }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-5 h-5 bg-emerald-100 rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-bold text-slate-700">{{ __('Premium Dashboard') }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-5 h-5 {{ $isPopular ? 'bg-emerald-100' : 'bg-slate-100' }} rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 {{ $isPopular ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-bold {{ $isPopular ? 'text-slate-700' : 'text-slate-400' }}">{{ __('Custom PDF Templates') }}</span>
                </div>
            </div>

            <form method="GET" action="{{ route('user.subscription.checkout') }}">
                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                <button type="submit" @if($hasPending) disabled @endif class="w-full py-4 px-6 {{ $hasPending ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : ($isPopular ? 'bg-primary-600 hover:bg-primary-500 shadow-xl shadow-primary-900/10' : 'bg-slate-900 hover:bg-slate-800') }} text-white font-black rounded-2xl transition-all transform @if(!$hasPending) active:scale-95 @endif text-xs uppercase tracking-widest leading-none">
                    {{ $hasPending ? __('Request Pending') : __('Select This Plan') }}
                </button>
            </form>
        </div>
        @endforeach
    </div>

    <!-- Help & FAQ Section -->
    <div class="max-w-4xl mx-auto pt-16 border-t border-slate-100">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="space-y-4">
                <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-lg font-bold text-slate-900">{{ __('Need help choosing?') }}</h4>
                <p class="text-sm text-slate-500 leading-relaxed">{{ __('Our support team is available 24/7 to help you find the perfect plan for your business needs.') }} <a href="#" class="text-primary-600 font-bold hover:underline">{{ __('Contact us') }}</a> {{ __('any time.') }}</p>
            </div>
            <div class="space-y-4">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h4 class="text-lg font-bold text-slate-900">{{ __('Secure Payments') }}</h4>
                <p class="text-sm text-slate-500 leading-relaxed">{{ __('We use industry-standard encryption to protect your data. Your payment information is never stored on our servers.') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
