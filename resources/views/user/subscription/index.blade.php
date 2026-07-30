@extends('user.layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-10 pt-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">{{ __('My Subscription') }}</h1>
            <p class="text-slate-500 font-medium">{{ __('Manage your membership, view benefits, and track billing history.') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('user.payments.index') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-slate-50 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                {{ __('Detailed History') }}
            </a>
        </div>
    </div>

    <!-- Main Subscription Info -->
    <div class="relative">
        <!-- Background Decoration -->
        <div class="absolute -top-6 -right-6 w-32 h-32 bg-primary-600/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-indigo-600/5 rounded-full blur-3xl"></div>

        <div class="relative bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
            <div class="p-10">
                @if($subscription)
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-10">
                        <div class="space-y-6 flex-1">
                            <div class="flex items-center gap-3">
                                <div class="px-4 py-1.5 bg-primary-600 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-full shadow-lg shadow-primary-600/20">
                                    {{ __('Current Plan') }}
                                </div>
                                <div class="h-px w-12 bg-slate-100"></div>
                                <div class="flex items-center gap-2">
                                    @if($subscription->status === 'active')
                                        <span class="relative flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                        </span>
                                        <span class="text-xs font-black text-emerald-600 uppercase tracking-widest">{{ __('Active') }}</span>
                                    @else
                                        <span class="relative flex h-2 w-2">
                                            <span class="animate-pulse absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                                        </span>
                                        <span class="text-xs font-black text-amber-600 uppercase tracking-widest">{{ __('Pending Approval') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="space-y-1">
                                <h2 class="text-5xl font-black text-slate-900 tracking-tighter">{{ $subscription->plan->name }}</h2>
                                <p class="text-lg text-slate-400 font-medium">{{ __('Billed') }} {{ $subscription->plan->duration }}{{ __('ly • Next renewal:') }} <span class="text-slate-900 font-bold">{{ $subscription->end_date->format('M d, Y') }}</span></p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-4">
                                <div class="bg-slate-50 p-4 rounded-3xl border border-slate-100">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Status') }}</p>
                                    <p class="text-sm font-black text-slate-900 capitalize">{{ $subscription->status }}</p>
                                </div>
                                <div class="bg-slate-50 p-4 rounded-3xl border border-slate-100">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Member Since') }}</p>
                                    <p class="text-sm font-black text-slate-900">{{ $subscription->created_at->format('M Y') }}</p>
                                </div>
                                <div class="bg-slate-50 p-4 rounded-3xl border border-slate-100">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ __('Plan Limit') }}</p>
                                    <p class="text-sm font-black text-slate-900">{{ $subscription->plan->invoice_limit === -1 ? __('Unlimited') : $subscription->plan->invoice_limit }} {{ __('Invoices') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="lg:w-72 flex flex-col gap-3">
                            <a href="{{ route('user.subscription.purchase') }}" class="flex items-center justify-center gap-2 px-8 py-5 bg-slate-900 hover:bg-black text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-xl transition-all transform active:scale-95 group">
                                <svg class="w-4 h-4 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                {{ __('Upgrade Plan') }}
                            </a>
                            <p class="text-[10px] text-center text-slate-400 font-bold uppercase tracking-[0.2em] leading-relaxed">{{ __('Cancel anytime from your account settings.') }}</p>
                        </div>
                    </div>

                    @if($subscription->status != 'active')
                    <div class="mt-10 p-6 bg-amber-50 rounded-3xl border border-amber-100 flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-amber-900 uppercase tracking-widest">{{ __('Waiting for Verification') }}</h4>
                            <p class="text-xs text-amber-700 font-medium leading-relaxed mt-1">{{ __("We've received your payment proof. Our billing department is currently verifying the transaction. Your premium features will be unlocked immediately upon approval.") }}</p>
                        </div>
                    </div>
                    @endif
                @else
                    <div class="text-center py-10 space-y-8">
                        <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto relative group">
                            <div class="absolute inset-0 bg-primary-600 rounded-[2.5rem] scale-90 blur-xl opacity-0 group-hover:opacity-20 transition-all duration-500"></div>
                            <svg class="w-10 h-10 text-slate-300 group-hover:text-primary-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <div class="space-y-2">
                            <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ __('Standard Account') }}</h2>
                            <p class="text-slate-500 font-medium max-w-sm mx-auto">{{ __('You are currently using the limited free version. Upgrade to unlock bulk invoicing and team collaboration.') }}</p>
                        </div>
                        <a href="{{ route('user.subscription.purchase') }}" class="inline-flex items-center gap-2 px-10 py-4 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-primary-900/20 transition-all transform active:scale-95">
                            {{ __('Boost My Account') }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Transaction History (Recent Changes) -->
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-black text-slate-900 uppercase tracking-widest">{{ __('Plan Request History') }}</h3>
            <span class="text-xs font-bold text-slate-400">{{ auth()->user()->payments()->whereNotNull('subscription_id')->count() }} {{ __('total requests') }}</span>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] bg-slate-50/50 border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-5">{{ __('Reference') }}</th>
                            <th class="px-8 py-5">{{ __('Amount') }}</th>
                            <th class="px-8 py-5">{{ __('Date') }}</th>
                            <th class="px-8 py-5">{{ __('Method') }}</th>
                            <th class="px-8 py-5 text-center">{{ __('Outcome') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @php $planPayments = auth()->user()->payments()->whereNotNull('subscription_id')->latest()->take(5)->get(); @endphp
                        @forelse($planPayments as $payment)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-5 font-mono text-xs text-slate-600">
                                {{ $payment->reference ?? 'SYSTEM-GEN' }}
                            </td>
                            <td class="px-8 py-5">
                                <span class="font-black text-slate-900 tracking-tight">${{ number_format($payment->amount, 2) }}</span>
                            </td>
                            <td class="px-8 py-5 text-slate-500 font-medium">
                                {{ $payment->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-lg bg-slate-100 flex items-center justify-center">
                                        <i class="fas fa-wallet text-[10px] text-slate-400"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $payment->method }}</span>
                                </div>
                            </td>
                             <td class="px-8 py-5 text-center">
                                @if($payment->status === 'approved' || $payment->status === 'paid')
                                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[9px] font-black uppercase tracking-widest rounded-full border border-emerald-100">{{ __('Approved') }}</span>
                                @elseif($payment->status === 'pending')
                                    <span class="px-3 py-1 bg-amber-50 text-amber-600 text-[9px] font-black uppercase tracking-widest rounded-full border border-amber-100">{{ __('Pending') }}</span>
                                @else
                                    <span class="px-3 py-1 bg-red-50 text-red-600 text-[9px] font-black uppercase tracking-widest rounded-full border border-red-100">{{ __('Rejected') }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                             <td colspan="5" class="px-8 py-16 text-center">
                                <p class="text-slate-400 font-medium italic">{{ __('No subscription requests found in your history.') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
