@extends('client.layout')

@section('title', __('My Profile'))

@section('content')
<div class="max-w-2xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ __('My Profile') }}</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('Manage your personal information and password.') }}</p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-2xl text-emerald-700 dark:text-emerald-400 text-sm font-bold flex items-center gap-3">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Profile Info -->
    <form method="POST" action="{{ route('client.profile.update') }}" enctype="multipart/form-data"
          class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        @csrf
        @method('PUT')

        <div class="p-8 space-y-6">
            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest">{{ __('Profile Photo') }}</h2>
            <!-- Photo -->
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-slate-200 dark:border-slate-700 flex-shrink-0">
                    @if($client->profile_photo && file_exists(public_path($client->profile_photo)))
                        <img src="{{ asset($client->profile_photo) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-primary-600 flex items-center justify-center text-white font-black text-2xl uppercase">
                            {{ substr($client->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div>
                    <label for="profile_photo" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-black rounded-xl cursor-pointer transition-all">
                        <i class="fas fa-camera"></i> {{ __('Change Photo') }}
                    </label>
                    <input type="file" id="profile_photo" name="profile_photo" class="hidden" accept="image/*">
                    <p class="text-[10px] text-slate-400 mt-2 font-medium">{{ __('JPG, PNG or WebP. Max 2MB.') }}</p>
                </div>
            </div>

            <div class="border-t border-slate-100 dark:border-slate-800 pt-6">
                <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest mb-4">{{ __('Personal Details') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Full Name') }}</label>
                        <input type="text" name="name" value="{{ old('name', $client->name) }}" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-xl p-3 focus:ring-primary-500 focus:border-primary-500 transition-all" required>
                        @error('name')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Email Address') }}</label>
                        <input type="email" name="email" value="{{ old('email', $client->email) }}" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-xl p-3 focus:ring-primary-500 focus:border-primary-500 transition-all" required>
                        @error('email')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Phone Number') }}</label>
                        <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-xl p-3 focus:ring-primary-500 focus:border-primary-500 transition-all">
                    </div>
                </div>
            </div>
        </div>

        <div class="px-8 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex justify-end">
            <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-primary-600/10 transition-all active:scale-95">
                {{ __('Save Changes') }}
            </button>
        </div>
    </form>

    <!-- Change Password -->
    <form method="POST" action="{{ route('client.profile.password') }}"
          class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        @csrf
        @method('PUT')

        <div class="p-8 space-y-5">
            <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest">{{ __('Change Password') }}</h2>

            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Current Password') }}</label>
                <input type="password" name="current_password" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-xl p-3 focus:ring-primary-500 focus:border-primary-500 transition-all">
                @error('current_password')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('New Password') }}</label>
                    <input type="password" name="password" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-xl p-3 focus:ring-primary-500 focus:border-primary-500 transition-all">
                    @error('password')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Confirm Password') }}</label>
                    <input type="password" name="password_confirmation" class="w-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm rounded-xl p-3 focus:ring-primary-500 focus:border-primary-500 transition-all">
                </div>
            </div>
        </div>

        <div class="px-8 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex justify-end">
            <button type="submit" class="px-8 py-3 bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all active:scale-95">
                {{ __('Update Password') }}
            </button>
        </div>
    </form>
</div>
@endsection
