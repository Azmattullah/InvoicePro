@extends('admin.layout')

@section('title', __('Invoice Reminders'))

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight uppercase">{{ __('Payment Reminders') }}</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('Monitor and manage automated payment reminder schedules.') }}</p>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
            <thead class="text-xs text-slate-400 uppercase bg-slate-50 dark:bg-slate-900/50 font-black tracking-widest">
                <tr>
                    <th scope="col" class="px-6 py-4">{{ __('Invoice') }}</th>
                    <th scope="col" class="px-6 py-4">{{ __('Recipient / Client') }}</th>
                    <th scope="col" class="px-6 py-4">{{ __('Type') }}</th>
                    <th scope="col" class="px-6 py-4">{{ __('Scheduled For') }}</th>
                    <th scope="col" class="px-6 py-4">{{ __('Status') }}</th>
                    <th scope="col" class="px-6 py-4 text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($reminders as $reminder)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/30 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-black text-slate-900 dark:text-white group-hover:text-primary-600 transition-colors">#{{ $reminder->invoice->invoice_number }}</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">{{ __('Vendor:') }} {{ $reminder->invoice->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-black text-slate-900 dark:text-white">{{ $reminder->invoice->client->name }}</span>
                                <span class="text-[10px] font-bold text-slate-400 tracking-tight">{{ $reminder->invoice->client->email }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $badgeClass = match($reminder->type) {
                                    'before_due' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-400',
                                    'on_due' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400',
                                    'after_due' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-400',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-md {{ $badgeClass }} text-[10px] font-black uppercase tracking-widest whitespace-nowrap">
                                {{ str_replace('_', ' ', __($reminder->type)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-600 dark:text-slate-400">
                            {{ $reminder->scheduled_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($reminder->is_sent)
                                <div class="flex flex-col">
                                    <span class="inline-flex items-center text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase tracking-widest">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        {{ __('Sent') }}
                                    </span>
                                    <span class="text-[9px] text-slate-400 font-medium">{{ $reminder->sent_at ? $reminder->sent_at->format('M d, H:i') : '' }}</span>
                                </div>
                            @else
                                <span class="inline-flex items-center text-slate-400 text-[10px] font-black uppercase tracking-widest">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ __('Pending') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.reminders.resend', $reminder->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-2 rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 hover:bg-primary-600 hover:text-white transition-all duration-200 shadow-sm" title="{{ __('Resend Now') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 rounded-3xl bg-slate-100 dark:bg-slate-900/50 flex items-center justify-center text-slate-300 mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                </div>
                                <p class="text-slate-500 font-bold text-sm tracking-tight uppercase">{{ __('No reminders found') }}</p>
                                <p class="text-slate-400 text-xs mt-1">{{ __('Reminder schedules will appear here once invoices are created.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($reminders->hasPages())
        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900/30 border-t border-slate-100 dark:divide-slate-700">
            {{ $reminders->links() }}
        </div>
    @endif
</div>
@endsection
