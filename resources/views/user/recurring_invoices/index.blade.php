@extends('user.layout')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Recurring Invoices') }}</h1>
            <p class="text-slate-500 text-sm mt-1">{{ __('Manage your automated invoice templates.') }}</p>
        </div>
        <a href="{{ route('user.recurring-invoices.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-0h6m-6 0H6"></path></svg>
            {{ __('New Template') }}
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50/50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 font-bold">{{ __('Client') }}</th>
                        <th class="px-6 py-4 font-bold">{{ __('Frequency') }}</th>
                        <th class="px-6 py-4 font-bold">{{ __('Next Date') }}</th>
                        <th class="px-6 py-4 font-bold">{{ __('Amount') }}</th>
                        <th class="px-6 py-4 font-bold">{{ __('Status') }}</th>
                        <th class="px-6 py-4 font-bold text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recurringInvoices as $recurring)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-900">{{ $recurring->client->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $recurring->client->email }}</div>
                        </td>
                        <td class="px-6 py-4 capitalize">
                            {{ str_replace('-', ' ', $recurring->frequency) }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $recurring->next_generation_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-900">
                            {{ $recurring->currency_symbol }}{{ number_format($recurring->total, 2) }}
                        </td>
                        <td class="px-6 py-4">
                            @if($recurring->status == 'active')
                                <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full bg-emerald-50 text-emerald-600 border border-emerald-100">{{ __('Active') }}</span>
                            @elseif($recurring->status == 'paused')
                                <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full bg-amber-50 text-amber-600 border border-amber-100">{{ __('Paused') }}</span>
                            @else
                                <span class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full bg-slate-100 text-slate-600 border border-slate-200">{{ $recurring->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <form action="{{ route('user.recurring-invoices.toggle', $recurring) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-primary-600 transition-colors" title="{{ $recurring->status == 'active' ? __('Pause') : __('Resume') }}">
                                    @if($recurring->status == 'active')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @endif
                                </button>
                            </form>
                            <a href="{{ route('user.recurring-invoices.show', $recurring) }}" class="p-1.5 text-slate-400 hover:text-blue-600 transition-colors inline-block" title="{{ __('View History') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </a>
                            <a href="{{ route('user.recurring-invoices.edit', $recurring) }}" class="p-1.5 text-slate-400 hover:text-amber-600 transition-colors inline-block" title="{{ __('Edit') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('user.recurring-invoices.destroy', $recurring) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this template?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 transition-colors" title="{{ __('Delete') }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="p-3 bg-slate-50 rounded-full mb-4">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h3 class="text-slate-900 font-bold">{{ __('No Recurring Invoices') }}</h3>
                                <p class="text-slate-500 text-sm mt-1 max-w-xs">{{ __('You haven\'t set up any recurring invoice templates yet.') }}</p>
                                <a href="{{ route('user.recurring-invoices.create') }}" class="mt-4 text-primary-600 font-bold hover:underline text-sm uppercase tracking-widest">{{ __('Set one up now') }}</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
