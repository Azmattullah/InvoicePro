@forelse($recentNotifications as $notification)
    <a href="{{ $notification->link ?? '#' }}" 
       class="flex px-4 py-4 hover:bg-slate-50 border-b border-slate-50 last:border-0 transition-colors notification-item"
       data-notification-id="{{ $notification->id }}"
       data-is-read="{{ $notification->is_read }}">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center 
                {{ $notification->type == 'success' ? 'bg-emerald-50 text-emerald-600' : '' }}
                {{ $notification->type == 'danger' ? 'bg-rose-50 text-rose-600' : '' }}
                {{ $notification->type == 'warning' ? 'bg-amber-50 text-amber-600' : '' }}
                {{ $notification->type == 'info' ? 'bg-blue-50 text-blue-600' : '' }}
            ">
                @if($notification->type == 'success')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                @elseif($notification->type == 'danger')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                @endif
            </div>
        </div>
        <div class="ml-3 w-full">
            <p class="text-xs font-bold text-slate-900 mb-0.5">{{ $notification->title }}</p>
            <p class="text-[11px] text-slate-500 leading-normal line-clamp-2">{{ $notification->message }}</p>
            <p class="text-[9px] font-black text-slate-400 mt-1 uppercase tracking-tighter">{{ $notification->created_at->diffForHumans() }}</p>
        </div>
        @if(!$notification->is_read)
            <div class="ml-2 mt-1">
                <div class="w-2 h-2 bg-primary-600 rounded-full"></div>
            </div>
        @endif
    </a>
@empty
    <div class="px-4 py-8 text-center">
        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
        </div>
        <p class="text-xs font-bold text-slate-400">All caught up!</p>
    </div>
@endforelse
