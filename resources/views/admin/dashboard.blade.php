@extends('admin.layout')

@section('title', __('Admin Dashboard'))

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Admin Overview') }}</h1>
    <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('System-wide performance and metric analysis.') }}</p>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Users -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm group hover:border-primary-500 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-primary-50 dark:bg-primary-900/30 flex items-center justify-center text-primary-600 dark:text-primary-400 transition-colors group-hover:bg-primary-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Growth') }}</span>
        </div>
        <div>
            <p class="text-3xl font-black text-slate-900 dark:text-white leading-none mb-2">{{ $totalUsers }}</p>
            <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-tight">{{ __('Total Customers') }}</p>
        </div>
    </div>

    <!-- Total Invoices -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm group hover:border-emerald-500 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 transition-colors group-hover:bg-emerald-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Volume') }}</span>
        </div>
        <div>
            <p class="text-3xl font-black text-slate-900 dark:text-white leading-none mb-2">{{ $totalInvoices }}</p>
            <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-tight">{{ __('Invoices Issued') }}</p>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm group hover:border-amber-500 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400 transition-colors group-hover:bg-amber-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Earnings') }}</span>
        </div>
        <div>
            <p class="text-3xl font-black text-slate-900 dark:text-white leading-none mb-2">{{ format_amount($totalRevenue) }}</p>
            <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-tight">{{ __('Total Revenue') }}</p>
        </div>
    </div>

    <!-- Active Plans -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm group hover:border-violet-500 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-violet-50 dark:bg-violet-900/30 flex items-center justify-center text-violet-600 dark:text-violet-400 transition-colors group-hover:bg-violet-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('SaaS') }}</span>
        </div>
        <div>
            <p class="text-3xl font-black text-slate-900 dark:text-white leading-none mb-2">{{ $activeSubscriptions }}</p>
            <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-tight">{{ __('Active Subscriptions') }}</p>
        </div>
    </div>
</div>

<!-- Cron Configuration Card -->
<div class="mb-8 p-8 rounded-3xl bg-slate-900 border border-slate-800 shadow-2xl relative overflow-hidden group">
    <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-opacity">
        <svg class="w-32 h-32 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    </div>
    <div class="relative z-10">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-primary-600 flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="text-xl font-black text-white tracking-tight uppercase">{{ __('System Cron Configuration') }}</h3>
        </div>
        <p class="text-slate-400 font-medium text-sm mb-6 max-w-2xl">
            {{ __('To enable automated payment reminders and recurring invoices, please add the following cron job to your hosting server (CPANEL, VPS, or SSH). This command should be set to run') }} <span class="text-primary-400 font-bold underline underline-offset-4">{{ __('Every Minute (* * * * *)') }}</span>.
        </p>
        
        <div class="flex flex-col md:flex-row items-stretch gap-3">
            <div class="flex-grow relative">
                <pre id="cronCommandText" class="bg-slate-950 p-4 rounded-2xl border border-slate-800 font-mono text-xs text-emerald-400 overflow-x-auto whitespace-nowrap">* * * * * cd {{ base_path() }} && php artisan schedule:run >> /dev/null 2>&1</pre>
            </div>
            <button onclick="copyCronCommand()" class="bg-primary-600 hover:bg-primary-500 text-white font-black px-6 py-4 rounded-2xl flex items-center justify-center gap-2 transition-all active:scale-95 shadow-lg shadow-primary-900/40 min-w-[180px]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                <span id="copyBtnText">{{ __('Copy Command') }}</span>
            </button>
        </div>
    </div>
</div>

<script>
function copyCronCommand() {
    const command = document.getElementById('cronCommandText').innerText;
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(command).then(() => {
            handleCopySuccess();
        }).catch(err => {
            fallbackCopyTextToClipboard(command);
        });
    } else {
        fallbackCopyTextToClipboard(command);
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
            handleCopySuccess();
        } else {
            alert("{{ __('Unable to copy command. Please copy it manually.') }}");
        }
    } catch (err) {
        console.error('Fallback: Oops, unable to copy', err);
    }

    document.body.removeChild(textArea);
}

function handleCopySuccess() {
    const copyText = document.getElementById('copyBtnText');
    const originalText = copyText.innerText;
    copyText.innerText = "{{ __('Copied!') }}";
    setTimeout(() => {
        copyText.innerText = originalText;
    }, 2000);
}
</script>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Users -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight uppercase">{{ __('Recent Users') }}</h3>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-black text-primary-600 dark:text-primary-400 uppercase hover:underline">{{ __('View All') }}</a>
        </div>
        <div class="space-y-4">
            @forelse(\App\Models\User::latest()->take(5)->get() as $user)
                <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800 transition-all hover:bg-white dark:hover:bg-slate-800 hover:border-primary-100 dark:hover:border-primary-900 group">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-900/40 flex items-center justify-center text-primary-700 dark:text-primary-300 font-black text-xs uppercase mr-4">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <span class="text-sm font-black text-slate-900 dark:text-white tracking-tight leading-none mb-1 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ $user->name }}</span>
                            <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-tight">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest leading-none mb-1">{{ format_date($user->created_at) }}</p>
                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400 text-[9px] font-black uppercase tracking-widest">{{ __('Active') }}</span>
                    </div>
                </div>
            @empty
                <p class="text-center py-8 text-slate-400 font-medium text-sm italic">{{ __('No recent users found.') }}</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Invoices -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight uppercase">{{ __('Activity Feed') }}</h3>
            <span class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Latest Invoices Issued') }}</span>
        </div>
        <div class="space-y-4">
            @forelse(\App\Models\Invoice::with('user')->latest()->take(5)->get() as $invoice)
                <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800 transition-all hover:bg-white dark:hover:bg-slate-800 hover:border-emerald-100 dark:hover:border-emerald-900 group">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-400 mr-4 group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/40 group-hover:text-emerald-700 dark:group-hover:text-emerald-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-black text-slate-900 dark:text-white tracking-tight leading-none mb-1">Inv #{{ $invoice->invoice_number }}</p>
                            <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-tight">{{ $invoice->user->name }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-black text-slate-900 dark:text-white leading-none mb-1">{{ format_amount($invoice->total) }}</p>
                        <span class="px-2 py-0.5 rounded-md {{ $invoice->status === 'paid' ? 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400' : 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400' }} text-[9px] font-black uppercase tracking-widest">
                            {{ __($invoice->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-center py-8 text-slate-400 font-medium text-sm italic">{{ __('No recent system activity.') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
