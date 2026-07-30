@extends('layouts.public')

@section('title', __('Contact Us') . ' - ' . setting('site_name', 'InvoicePro'))

@section('content')
    <!-- Header -->
    <div class="pt-16 pb-12 text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight mb-4">{{ __('Get in Touch') }}</h1>
            <p class="text-xl text-slate-500 max-w-2xl mx-auto">{{ __("Have questions? We're here to help you grow your business.") }}</p>
        </div>
    </div>

    <!-- Contact Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                <!-- Contact Info -->
                <div class="bg-slate-50 p-10 md:p-14 border-b lg:border-b-0 lg:border-r border-slate-100">
                    <h4 class="text-2xl font-black text-slate-900 mb-8">{{ __('Contact Information') }}</h4>
                    
                    <div class="space-y-10">
                        <div class="flex items-start gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 flex flex-shrink-0 items-center justify-center text-2xl">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6 class="text-lg font-bold text-slate-900 mb-1">{{ __('Email Us Directly') }}</h6>
                                <p class="text-slate-500 font-medium">{{ __('Reach out anytime at') }} <br><a href="mailto:{{ setting('support_email', 'support@InvoicePro.com') }}" class="text-primary-600 hover:text-primary-700 transition-colors">{{ setting('support_email', 'support@InvoicePro.com') }}</a></p>
                            </div>
                        </div>

                        @if(setting('telegram_username'))
                            <div class="flex items-start gap-5">
                                <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex flex-shrink-0 items-center justify-center text-2xl">
                                    <i class="fab fa-telegram-plane"></i>
                                </div>
                                <div>
                                    <h6 class="text-lg font-bold text-slate-900 mb-1">{{ __('Telegram Support') }}</h6>
                                    <p class="text-slate-500 font-medium">{{ __('Join our support channel') }} <br><a href="https://t.me/{{ setting('telegram_username') }}" target="_blank" class="text-primary-600 hover:text-primary-700 transition-colors">{{ '@' . setting('telegram_username') }}</a></p>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-rose-100 text-rose-600 flex flex-shrink-0 items-center justify-center text-2xl">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6 class="text-lg font-bold text-slate-900 mb-1">{{ __('Office Location') }}</h6>
                                <p class="text-slate-500 font-medium">{{ __('San Francisco, California,') }} <br>{{ __('The Heart of Silicon Valley.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="p-10 md:p-14">
                    <h4 class="text-2xl font-black text-slate-900 mb-8">{{ __('Send a Message') }}</h4>

                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-3 text-emerald-700 text-sm font-bold">
                            <i class="fas fa-check-circle text-lg"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(Session::has('error'))
                        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 flex items-center gap-3 text-red-700 text-sm font-bold">
                            <i class="fas fa-exclamation-circle text-lg"></i> {{ Session::get('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 text-red-700 text-sm font-bold">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('public.contact.submit') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Full Name') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 block p-4 transition-all font-bold placeholder:font-medium placeholder:text-slate-400" placeholder="{{ __('e.g. John Doe') }}" required>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Email Address') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 block p-4 transition-all font-bold placeholder:font-medium placeholder:text-slate-400" placeholder="{{ __('e.g. john@company.com') }}" required>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Your Message') }}</label>
                            <textarea name="message" rows="5" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 block p-4 transition-all font-medium placeholder:font-medium placeholder:text-slate-400" placeholder="{{ __('How can we help you?') }}" required>{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-4 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-primary-500/30 hover:-translate-y-0.5 active:scale-[0.98]">
                            {{ __('Send Message') }} <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
