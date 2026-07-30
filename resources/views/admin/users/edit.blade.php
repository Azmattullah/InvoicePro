@extends('admin.layout')

@section('title', __('Edit User'))

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-xs font-black text-slate-400 uppercase tracking-widest hover:text-primary-600 transition-colors mb-4 group">
            <svg class="w-3 h-3 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            {{ __('Back to Users') }}
        </a>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Edit User Account') }}</h1>
        <p class="text-slate-500 font-medium text-sm">{{ __('Update profile details and account status for') }} <span class="text-slate-900 font-bold">{{ $user->name }}</span>.</p>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="p-8 rounded-[2.5rem] bg-white border border-slate-200 shadow-2xl shadow-slate-200/50">
            <div class="space-y-6">
                <!-- Name Field -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">{{ __('Full Name') }}</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" name="name" value="{{ $user->name }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block pl-11 p-3.5 transition-colors" required>
                    </div>
                </div>

                <!-- Email Field -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">{{ __('Email Address') }}</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" name="email" value="{{ $user->email }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block pl-11 p-3.5 transition-colors" required>
                    </div>
                </div>

                <!-- Status Selection -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">{{ __('Account Status') }}</label>
                    <select name="is_active" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3.5 transition-colors" required>
                        <option value="1" {{ $user->is_active ? 'selected' : '' }}>{{ __('Active - User can log in') }}</option>
                        <option value="0" {{ ! $user->is_active ? 'selected' : '' }}>{{ __('Suspended - Access restricted') }}</option>
                    </select>
                </div>

                <!-- Password Field -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">{{ __('New Password (Leave blank to keep current)') }}</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" name="password" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block pl-11 p-3.5 transition-colors" placeholder="••••••••">
                    </div>
                </div>

                <!-- Plan Selection -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">{{ __('Assign Subscription Plan') }}</label>
                    <select name="plan_id" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-3.5 transition-colors">
                        <option value="">{{ __('No Plan / Expired') }}</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ ($user->subscription && $user->subscription->plan_id == $plan->id) ? 'selected' : '' }}>
                                {{ $plan->name }} (${{ $plan->price }}) - {{ ucfirst($plan->duration) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-slate-900 hover:bg-black text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-slate-900/20 active:scale-[0.98] flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        {{ __('Update Account') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
