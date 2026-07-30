@extends('admin.layout')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Account Settings') }}</h1>
        <p class="text-slate-500 text-sm mt-1">{{ __('Manage your personal information and security preferences.') }}</p>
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

            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                @csrf
                @method('PUT')
                
                <div class="p-8 space-y-6">
                    <!-- Profile Photo -->
                    <div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-4">{{ __('Profile Photo') }}</h3>
                        <div class="flex items-center gap-6">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-slate-200 flex-shrink-0">
                                @if(auth()->user()->profile_photo && file_exists(public_path(auth()->user()->profile_photo)))
                                    <img src="{{ asset(auth()->user()->profile_photo) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <label for="profile_photo" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-black rounded-xl cursor-pointer transition-all">
                                    <i class="fas fa-camera"></i> {{ __('Change Photo') }}
                                </label>
                                <input type="file" id="profile_photo" name="profile_photo" class="hidden" accept="image/*">
                                <p class="text-[10px] text-slate-400 mt-2 font-medium">{{ __('JPG, PNG or WebP. Max 2MB.') }}</p>
                                @error('profile_photo') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-4">{{ __('Personal Details') }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Full Name') }}</label>
                                <input type="text" name="name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" value="{{ old('name', $user->name) }}" required>
                                @error('name') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">{{ __('Email Address') }}</label>
                                <input type="email" name="email" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block p-3 transition-all" value="{{ old('email', $user->email) }}" required>
                                @error('email') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-500 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-primary-900/10 transition-all transform active:scale-95 leading-none">
                        {{ __('Save Changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
