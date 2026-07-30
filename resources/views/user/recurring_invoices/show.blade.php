@extends('user.layout')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Recurring Template Details') }}</h1>
            <p class="text-slate-500 text-sm mt-1">{{ __('View template settings and generation history.') }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('user.recurring-invoices.edit', $recurringInvoice) }}" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-bold rounded-lg hover:bg-slate-50 transition-colors">
                {{ __('Edit Template') }}
            </a>
            <a href="{{ route('user.recurring-invoices.index') }}" class="px-4 py-2 bg-slate-900 text-white text-sm font-bold rounded-lg hover:bg-slate-800 transition-colors">
                {{ __('Back to List') }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-6 pb-2 border-b border-slate-100">{{ __('Template Items') }}</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-500">
                        <thead class="text-[10px] text-slate-400 uppercase bg-slate-50/30">
                            <tr>
                                <th class="px-4 py-2 font-semibold">{{ __('Description') }}</th>
                                <th class="px-4 py-2 font-semibold text-center">{{ __('Qty') }}</th>
                                <th class="px-4 py-2 font-semibold text-right">{{ __('Price') }}</th>
                                <th class="px-4 py-2 font-semibold text-right">{{ __('Total') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recurringInvoice->items as $item)
                            <tr>
                                <td class="px-4 py-3 text-slate-900 font-medium">{{ $item->item_name }}</td>
                                <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right">{{ $recurringInvoice->currency_symbol }}{{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-4 py-3 text-right text-slate-900 font-bold">{{ $recurringInvoice->currency_symbol }}{{ number_format($item->total_price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50/50">
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-right text-slate-400 text-xs font-bold uppercase">{{ __('Subtotal') }}</td>
                                <td class="px-4 py-2 text-right text-slate-900 font-bold">{{ $recurringInvoice->currency_symbol }}{{ number_format($recurringInvoice->subtotal, 2) }}</td>
                            </tr>
                            @if($recurringInvoice->tax > 0)
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-right text-slate-400 text-xs font-bold uppercase">{{ __('Tax') }} ({{ $recurringInvoice->tax_rate }}%)</td>
                                <td class="px-4 py-2 text-right text-slate-900 font-bold">{{ $recurringInvoice->currency_symbol }}{{ number_format($recurringInvoice->tax, 2) }}</td>
                            </tr>
                            @endif
                            @if($recurringInvoice->discount_amount > 0)
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-right text-slate-400 text-xs font-bold uppercase">{{ __('Discount') }}</td>
                                <td class="px-4 py-2 text-right text-red-600 font-bold">-{{ $recurringInvoice->currency_symbol }}{{ number_format($recurringInvoice->discount_amount, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="bg-slate-900 text-white">
                                <td colspan="3" class="px-4 py-3 text-right text-slate-400 text-xs font-bold uppercase">{{ __('Total per Run') }}</td>
                                <td class="px-4 py-3 text-right font-black text-lg text-primary-400">{{ $recurringInvoice->currency_symbol }}{{ number_format($recurringInvoice->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-6 pb-2 border-b border-slate-100">{{ __('Generation History') }}</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-500">
                        <thead class="text-xs text-slate-400 uppercase bg-slate-50/30">
                            <tr>
                                <th class="px-4 py-2 font-semibold">{{ __('Invoice #') }}</th>
                                <th class="px-4 py-2 font-semibold">{{ __('Generated At') }}</th>
                                <th class="px-4 py-2 font-semibold">{{ __('Status') }}</th>
                                <th class="px-4 py-2 font-semibold text-right">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recurringInvoice->generatedInvoices as $invoice)
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $invoice->invoice_number }}</td>
                                <td class="px-4 py-3">{{ $invoice->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full {{ $invoice->status == 'paid' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                        {{ $invoice->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('user.invoices.show', $invoice) }}" class="text-primary-600 hover:underline font-bold text-xs uppercase tracking-widest">{{ __('View') }}</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400 italic">{{ __('No invoices generated yet.') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">{{ __('Summary') }}</h3>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-500">{{ __('Status') }}</span>
                        <span class="text-sm font-bold capitalize">{{ $recurringInvoice->status }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-500">{{ __('Frequency') }}</span>
                        <span class="text-sm font-bold capitalize">{{ str_replace('-', ' ', $recurringInvoice->frequency) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-500">{{ __('Invoices Sent') }}</span>
                        <span class="text-sm font-bold">{{ $recurringInvoice->occurrences }}</span>
                    </div>
                    @if($recurringInvoice->stop_after)
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-500">{{ __('Ends After') }}</span>
                        <span class="text-sm font-bold">{{ $recurringInvoice->stop_after }} {{ __('runs') }}</span>
                    </div>
                    @endif
                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex justify-between">
                            <span class="text-sm text-slate-500">{{ __('Last Generated') }}</span>
                            <span class="text-sm font-bold">{{ $recurringInvoice->last_generated_at ? $recurringInvoice->last_generated_at->format('M d, Y') : 'Never' }}</span>
                        </div>
                        <div class="flex justify-between mt-2">
                            <span class="text-sm text-slate-500">{{ __('Next Run') }}</span>
                            <span class="text-sm font-bold text-primary-600">{{ $recurringInvoice->next_generation_date ? $recurringInvoice->next_generation_date->format('M d, Y') : '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">{{ __('Client Info') }}</h3>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-500 font-bold">
                        {{ substr($recurringInvoice->client->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="font-bold text-slate-900">{{ $recurringInvoice->client->name }}</div>
                        <div class="text-xs text-slate-500">{{ $recurringInvoice->client->email }}</div>
                    </div>
                </div>
                <a href="{{ route('user.clients.show', $recurringInvoice->client) }}" class="block text-center py-2 px-4 bg-slate-50 hover:bg-slate-100 text-slate-600 text-xs font-bold rounded-lg transition-colors">
                    {{ __('View Client Profile') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
