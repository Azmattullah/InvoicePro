@extends('user.layout')

@section('title', 'Notifications & Activity')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('System Notifications') }}</h1>
            <p class="text-slate-500 font-medium text-sm">{{ __('Stay updated with your account activity, payments, and plan status.') }}</p>
        </div>
        <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 hover:text-primary-600 hover:border-primary-200 hover:bg-primary-50 text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-sm active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            {{ __('Back to Dashboard') }}
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse($notifications as $notification)
                <div class="flex items-start p-6 hover:bg-slate-50/50 transition-all group {{ !$notification->is_read ? 'bg-primary-50/30' : '' }}">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm
                            {{ $notification->type == 'success' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            {{ $notification->type == 'danger' ? 'bg-rose-100 text-rose-700' : '' }}
                            {{ $notification->type == 'warning' ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $notification->type == 'info' ? 'bg-blue-100 text-blue-700' : '' }}
                        ">
                            @if($notification->type == 'success')
                                <i class="fas fa-check-circle text-lg"></i>
                            @elseif($notification->type == 'danger')
                                <i class="fas fa-exclamation-triangle text-lg"></i>
                            @elseif($notification->type == 'warning')
                                <i class="fas fa-bell text-lg"></i>
                            @else
                                <i class="fas fa-info-circle text-lg"></i>
                            @endif
                        </div>
                    </div>
                    <div class="ml-5 flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-sm font-black text-slate-900">{{ $notification->title }}</h3>
                            <span class="text-[10px] font-black text-slate-400 p-2 uppercase tracking-widest">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-500 leading-relaxed max-w-2xl mb-4">{{ $notification->message }}</p>
                        
                        @if($notification->link)
                            <a href="{{ $notification->link }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:border-primary-200 hover:bg-primary-50 text-xs font-black text-slate-700 hover:text-primary-700 rounded-xl transition-all uppercase tracking-widest active:scale-95">
                                {{ __('View Details') }}
                                <i class="fas fa-chevron-right text-[10px]"></i>
                            </a>
                        @endif
                    </div>
                    @if(!$notification->is_read)
                        <div class="ml-4 flex-shrink-0">
                            <div class="w-2.5 h-2.5 bg-primary-600 rounded-full shadow-lg shadow-primary-600/20"></div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-20 text-center">
                    <div class="relative inline-block mb-6">
                        <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                            <i class="fas fa-bell-slash text-4xl text-slate-300"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-8 h-8 bg-white rounded-full p-2 shadow-sm">
                            <div class="w-full h-full bg-slate-100 rounded-full"></div>
                        </div>
                    </div>
                    <h3 class="text-lg font-black text-slate-900 mb-2">{{ __('No notifications yet') }}</h3>
                    <p class="text-slate-400 text-sm font-medium">{{ __('When you receive updates about payments or plans,') }} <br> {{ __("they'll appear here.") }}</p>
                </div>
            @endforelse
        </div>
        
        @if($notifications->hasPages())
            <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
