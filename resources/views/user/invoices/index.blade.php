@extends('user.layout')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ __('My Invoices') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ __('Manage all your generated invoices and track their payment status.') }}</p>
        </div>
        <div>
            <a href="{{ route('user.invoices.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-0h6m-6 0H6"></path></svg>
                {{ __('Create New Invoice') }}
            </a>
        </div>
    </div>

    <!-- Invoices Table Area -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 dark:text-slate-300 uppercase bg-slate-50 dark:bg-slate-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold">{{ __('Invoice #') }}</th>
                        <th scope="col" class="px-6 py-4 font-semibold">{{ __('Client') }}</th>
                        <th scope="col" class="px-6 py-4 font-semibold">{{ __('Total') }}</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-center">{{ __('Status') }}</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($invoices as $invoice)
                    <tr class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                        <td class="px-6 py-4">
                            <a href="{{ route('user.invoices.show', $invoice) }}" class="font-black text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 transition-colors">
                                {{ $invoice->invoice_number }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 text-xs font-bold mr-3 border border-slate-200 dark:border-slate-600">
                                    {{ substr($invoice->client->name, 0, 1) }}
                                </div>
                                <span class="font-medium text-slate-900 dark:text-white">{{ $invoice->client->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-slate-900 dark:text-white">{{ $invoice->currency_symbol ?? '$' }}{{ number_format($invoice->total, 2) }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($invoice->status === 'paid')
                                <span class="bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] uppercase tracking-wider font-bold px-2.5 py-1 rounded-full border border-emerald-100 dark:border-emerald-800">{{ __('Paid') }}</span>
                            @elseif($invoice->status === 'pending')
                                <span class="bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-[10px] uppercase tracking-wider font-bold px-2.5 py-1 rounded-full border border-amber-100 dark:border-amber-800">{{ __('Pending') }}</span>
                            @elseif($invoice->status === 'rejected')
                                <span class="bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 text-[10px] uppercase tracking-wider font-bold px-2.5 py-1 rounded-full border border-rose-100 dark:border-rose-800">{{ __('Rejected') }}</span>
                            @else
                                <span class="bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-[10px] uppercase tracking-wider font-bold px-2.5 py-1 rounded-full border border-red-100 dark:border-red-800">{{ __('Overdue') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2 text-slate-400">
                                @if($invoice->payment_hash)
                                    <button onclick="copyToClipboard('{{ route('public.invoice.pay', $invoice->payment_hash) }}')" class="p-2 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg transition-colors" title="{{ __('Copy Payment Link') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                    </button>
                                @endif
                                <a href="{{ route('user.invoices.download', $invoice) }}" class="p-2 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg transition-colors" title="{{ __('Download PDF') }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                </a>
                                <a href="{{ route('user.invoices.edit', $invoice->id) }}" class="p-2 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg transition-colors" title="{{ __('Edit Invoice') }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('user.invoices.destroy', $invoice->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Delete this invoice?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors" title="{{ __('Delete Invoice') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 dark:text-slate-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-16 h-16 mb-4 text-slate-200 dark:text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <p class="text-lg font-medium text-slate-600 dark:text-slate-400">{{ __('No invoices found') }}</p>
                                <p class="text-sm mt-1 text-slate-500 dark:text-slate-500">{{ __('Get started by creating your first invoice today.') }}</p>
                                <a href="{{ route('user.invoices.create') }}" class="mt-4 text-primary-600 dark:text-primary-400 font-bold hover:underline">{{ __('Create Invoice') }}</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                showToast("{{ __('Payment link copied to clipboard!') }}");
            }).catch(err => {
                console.error('Failed to copy: ', err);
                fallbackCopyTextToClipboard(text);
            });
        } else {
            fallbackCopyTextToClipboard(text);
        }
    }

    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        
        // Ensure the textarea is not visible
        textArea.style.position = "fixed";
        textArea.style.left = "-9999px";
        textArea.style.top = "0";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        try {
            const successful = document.execCommand('copy');
            if (successful) {
                showToast("{{ __('Payment link copied to clipboard!') }}");
            } else {
                alert("{{ __('Unable to copy link. Please copy it manually.') }}");
            }
        } catch (err) {
            console.error('Fallback: Oops, unable to copy', err);
            alert("{{ __('Unable to copy link. Please copy it manually.') }}");
        }

        document.body.removeChild(textArea);
    }

    function showToast(message) {
        // Check if there is a toast container or just use alert
        alert(message);
    }
</script>
@endsection
