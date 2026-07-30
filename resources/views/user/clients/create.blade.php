@extends('user.layout')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Add New Client') }}</h1>
            <p class="text-slate-500 text-sm mt-1">{{ __('Fill in the details below to add a new client to your directory.') }}</p>
        </div>
        <a href="{{ route('user.clients.index') }}" class="text-slate-500 hover:text-slate-700 text-sm font-medium flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            {{ __('Back to List') }}
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('user.clients.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Client Name') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5 transition-all" placeholder="{{ __('John Doe') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Email Address') }}</label>
                    <input type="email" name="email" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5 transition-all" placeholder="john@example.com">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Phone Number') }}</label>
                    <input type="text" name="phone" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5 transition-all" placeholder="+1 234 567 890">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Company Name') }}</label>
                    <input type="text" name="company" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5 transition-all" placeholder="Acme Inc.">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Billing Address') }}</label>
                <textarea name="address" rows="3" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block p-2.5 transition-all" placeholder="{{ __('Street, City, Country') }}"></textarea>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                <a href="{{ route('user.clients.index') }}" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors">{{ __('Cancel') }}</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-bold rounded-lg shadow-md hover:shadow-lg transition-all transform active:scale-95">
                    {{ __('Save Client') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
