@extends('admin.layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Security & Privacy') }}</h1>
        <p class="text-slate-500 text-sm mt-1">{{ __('Protect your account by ensuring your security credentials are up to date.') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Navigation (within settings) -->
        @include('admin.profile.partials.sidebar')

        <!-- Form Section -->
        <div class="lg:col-span-2 space-y-6">
            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-100 font-bold flex items-center shadow-sm" role="alert">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.profile.password') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                @csrf
                @method('PUT')
                
                <div class="p-8 space-y-6">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-4">{{ __('Change Password') }}</h3>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Current Password') }}</label>
                                <input type="password" name="current_password" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                                @error('current_password') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('New Password') }}</label>
                                    <input type="password" name="password" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                                    @error('password') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Confirm New Password') }}</label>
                                    <input type="password" name="password_confirmation" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-500 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-primary-900/10 transition-all transform active:scale-95 leading-none">
                        {{ __('Update Password') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
