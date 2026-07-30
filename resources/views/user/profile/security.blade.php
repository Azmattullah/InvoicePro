@extends('user.layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Security & Privacy') }}</h1>
        <p class="text-slate-500 text-sm mt-1">{{ __('Manage your account security and authentication methods.') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Navigation (within settings) -->
        @include('user.profile.partials.sidebar')

        <!-- Form Section -->
        <div class="lg:col-span-2 space-y-6">
            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-100 font-bold flex items-center shadow-sm" role="alert">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('user.profile.security.update') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                @csrf
                @method('PUT')
                
                <div class="p-8 space-y-6">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-4">{{ __('Update Password') }}</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Current Password') }}</label>
                                <input type="password" name="current_password" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="••••••••" required>
                                @error('current_password') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('New Password') }}</label>
                                    <input type="password" name="password" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="••••••••" required>
                                    @error('password') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Confirm New Password') }}</label>
                                    <input type="password" name="password_confirmation" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" placeholder="••••••••" required>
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

            <!-- Security & Privacy Settings -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-8 space-y-6">
                <div>
                    <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest mb-4">{{ __('Login Security') }}</h3>
                    <form method="POST" action="{{ route('user.profile.security.otp') }}" class="space-y-4">
                        @csrf
                        <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-100 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">{{ __('Two-Factor Email OTP') }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Require a 6-digit code sent to your email during login.') }}</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="login_otp_enabled" value="1" class="sr-only peer" {{ $user->login_otp_enabled ? 'checked' : '' }} onchange="this.form.submit()">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-primary-600"></div>
                            </label>
                        </div>
                    </form>
                </div>

                <div class="pt-6 border-t border-slate-100 dark:border-slate-800">
                    <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest mb-4">{{ __('Privacy Settings') }}</h3>
                    <form method="POST" action="{{ route('user.profile.privacy.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-100 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">{{ __('Public Profile') }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Allow others to see your business details.') }}</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_public" value="1" class="sr-only peer" {{ $user->is_public ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-primary-600"></div>
                            </label>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Public Username / Slug') }}</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-4 bg-slate-100 dark:bg-slate-800 border border-r-0 border-slate-200 dark:border-slate-700 text-slate-500 text-xs font-bold rounded-l-xl">
                                    {{ url('/p') }}/
                                </span>
                                <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                                    class="flex-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-r-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" 
                                    placeholder="your-business-name">
                            </div>
                            @error('username') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                            <p class="text-[10px] text-slate-400 font-medium">{{ __('Your public profile will be available at this address if enabled.') }}</p>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-slate-900 dark:bg-primary-600 hover:bg-slate-800 dark:hover:bg-primary-500 text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition-all active:scale-95">
                                {{ __('Update Privacy Settings') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
