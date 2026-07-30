@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white">{{ __('Contact Messages') }}</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">{{ __('Manage user inquiries and support requests.') }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.contacts.index') }}" class="px-4 py-2 text-sm font-bold rounded-xl {{ !request('status') ? 'bg-primary-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700' }}">{{ __('All') }}</a>
        <a href="{{ route('admin.contacts.index', ['status' => 'pending']) }}" class="px-4 py-2 text-sm font-bold rounded-xl {{ request('status') == 'pending' ? 'bg-amber-500 text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700' }}">{{ __('Pending') }}</a>
        <a href="{{ route('admin.contacts.index', ['status' => 'resolved']) }}" class="px-4 py-2 text-sm font-bold rounded-xl {{ request('status') == 'resolved' ? 'bg-emerald-500 text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700' }}">{{ __('Resolved') }}</a>
    </div>
</div>

<div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden text-slate-500 dark:text-slate-400">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/30">
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-500">{{ __('Sender') }}</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-500">{{ __('Message Snippet') }}</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-500">{{ __('Status') }}</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-500">{{ __('Date') }}</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-500 text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($contacts as $contact)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 dark:text-white">{{ $contact->name }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $contact->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-600 dark:text-slate-300 truncate max-w-xs">{{ Str::limit($contact->message, 60) }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($contact->status == 'pending')
                                <span class="px-3 py-1 text-xs font-black uppercase tracking-wider rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-500">{{ __('Pending') }}</span>
                            @else
                                <span class="px-3 py-1 text-xs font-black uppercase tracking-wider rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-500">{{ __('Resolved') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-900 dark:text-white font-medium">{{ $contact->created_at->format('M d, Y') }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ $contact->created_at->format('h:i A') }}</div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button data-modal-target="contact-modal-{{ $contact->id }}" data-modal-toggle="contact-modal-{{ $contact->id }}" class="p-2 text-slate-400 dark:text-slate-500 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 rounded-xl transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                @if($contact->status == 'pending')
                                <form action="{{ route('admin.contacts.resolve', $contact->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 text-slate-400 dark:text-slate-500 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded-xl transition-all" title="{{ __('Mark as Resolved') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- View Modal -->
                    <div id="contact-modal-{{ $contact->id }}" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto h-[calc(100%-1rem)] max-h-full">
                        <div class="relative w-full max-w-2xl max-h-full">
                            <div class="relative bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-slate-100 dark:border-slate-800">
                                <div class="flex items-start justify-between p-6 border-b border-slate-100 dark:border-slate-800">
                                    <h3 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Message from :name', ['name' => $contact->name]) }}</h3>
                                    <button type="button" class="text-slate-400 bg-transparent hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white rounded-xl text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="contact-modal-{{ $contact->id }}">
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-8">
                                    <div class="grid grid-cols-2 gap-6 mb-8">
                                        <div class="bg-slate-50 dark:bg-slate-800 p-4 rounded-2xl">
                                            <div class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">{{ __('Email Address') }}</div>
                                            <div class="text-slate-900 dark:text-white font-bold">{{ $contact->email }}</div>
                                        </div>
                                        <div class="bg-slate-50 dark:bg-slate-800 p-4 rounded-2xl">
                                            <div class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">{{ __('Submitted On') }}</div>
                                            <div class="text-slate-900 dark:text-white font-bold">{{ $contact->created_at->format('M d, Y h:i A') }}</div>
                                        </div>
                                    </div>
                                    <div class="bg-slate-50 dark:bg-slate-800 p-6 rounded-3xl">
                                        <div class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">{{ __('Message Content') }}</div>
                                        <div class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-end p-6 border-t border-slate-100 dark:border-slate-800 gap-3">
                                    <form action="{{ route('admin.contacts.delete', $contact->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this message?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 rounded-xl transition-all">{{ __('Delete Message') }}</button>
                                    </form>
                                    @if($contact->status == 'pending')
                                    <form action="{{ route('admin.contacts.resolve', $contact->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-xl shadow-lg shadow-emerald-200 dark:shadow-none transition-all">{{ __('Mark as Resolved') }}</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 dark:bg-slate-700/50 rounded-2xl flex items-center justify-center mb-4 text-slate-300 dark:text-slate-600">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 4-8-4"/></svg>
                                </div>
                                <h3 class="text-slate-900 dark:text-white font-black">{{ __('No messages found') }}</h3>
                                <p class="text-slate-500 dark:text-slate-400 text-sm">{{ __('When users contact you, their messages will appear here.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
    <div class="p-6 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
        {{ $contacts->links() }}
    </div>
    @endif
</div>
@endsection
