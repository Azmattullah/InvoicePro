@extends('layouts.public')

@section('title', setting('site_name', 'InvoicePro') . ' - ' . __('Modern Invoicing for Pros'))

@section('content')
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-slate-50 dark:bg-slate-900 pt-16 pb-32 space-y-24 transition-colors">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
            <div class="absolute -top-[30%] -right-[10%] w-[70%] h-[70%] rounded-full bg-gradient-to-br from-primary-400/20 to-secondary-500/20 dark:from-primary-600/10 dark:to-secondary-600/10 blur-3xl animate-pulse"></div>
            <div class="absolute top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-gradient-to-tr from-blue-400/20 to-emerald-400/20 dark:from-blue-600/10 dark:to-emerald-600/10 blur-3xl animate-pulse delay-700"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm text-xs font-bold text-slate-500 dark:text-slate-400 mb-8 animate-fade-in-up">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                {{ __('v2.0 is now live') }}
            </span>
            <h1 class="text-5xl md:text-7xl font-black text-slate-900 dark:text-white tracking-tight mb-6 leading-tight">
                {{ __('Invoicing made') }} <br>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-primary-600 to-secondary-500">{{ __('beautifully simple') }}</span>
            </h1>
            <p class="text-xl text-slate-500 dark:text-slate-400 max-w-2xl mx-auto mb-10 font-medium leading-relaxed">
                {{ __('Create professional invoices, automate payments, and track your business growth with the most intuitive platform for freelancers and agencies.') }}
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-slate-900 dark:bg-slate-700 text-white dark:text-slate-100 font-bold text-lg shadow-xl shadow-slate-900/20 hover:bg-slate-800 dark:hover:bg-slate-600 hover:-translate-y-1 transition-all">
                    {{ __('Start Free Trial') }}
                </a>
                <a href="#how-it-works" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white font-bold text-lg border border-slate-200 dark:border-slate-700 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700 hover:-translate-y-1 transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ __('How it Works') }}
                </a>
            </div>

            <!-- Hero Image / Dashboard Preview -->
            <div class="mt-20 relative max-w-5xl mx-auto">
                <div class="absolute -inset-1 bg-gradient-to-r from-primary-600 to-secondary-500 rounded-2xl blur opacity-20"></div>
                <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl overflow-hidden border border-slate-200/60 dark:border-slate-700 p-2">
                    <img src="https://dashkit.goodthemes.co/assets/img/covers/profile-cover-1.jpg" alt="Dashboard" class="w-full h-auto rounded-xl shadow-inner bg-slate-100 dark:bg-slate-900 opacity-90">
                    
                    <!-- Floating Badge -->
                    <div class="absolute bottom-8 right-8 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md p-4 rounded-2xl shadow-2xl border border-white/50 dark:border-slate-700 animate-bounce-slow hidden md:block">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">{{ __('Payment Received') }}</p>
                                <p class="text-sm font-black text-slate-900 dark:text-white">{{ __('$2,450.00') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-white dark:bg-slate-800 border-y border-slate-100 dark:border-slate-700 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 divide-x divide-slate-100 dark:divide-slate-700">
                <div class="text-center px-4">
                    <p class="text-3xl font-black text-slate-900 dark:text-white mb-1">{{ __('10k+') }}</p>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Active Users') }}</p>
                </div>
                <div class="text-center px-4 border-l border-slate-100 dark:border-slate-700">
                    <p class="text-3xl font-black text-slate-900 dark:text-white mb-1">{{ __('$50M+') }}</p>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Processed') }}</p>
                </div>
                <div class="text-center px-4 border-l border-slate-100 dark:border-slate-700">
                    <p class="text-3xl font-black text-slate-900 dark:text-white mb-1">{{ __('99.9%') }}</p>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Uptime') }}</p>
                </div>
                <div class="text-center px-4 border-l border-slate-100 dark:border-slate-700">
                    <p class="text-3xl font-black text-slate-900 dark:text-white mb-1">{{ __('24/7') }}</p>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ __('Support') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-slate-50 dark:bg-slate-900 relative overflow-hidden transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-base font-black text-primary-600 dark:text-primary-400 uppercase tracking-widest mb-2">{{ __('Features') }}</h2>
                <h3 class="text-4xl font-black text-slate-900 dark:text-white mb-4">{{ __('Everything you need to grow') }}</h3>
                <p class="text-lg text-slate-500 dark:text-slate-400">{{ __('Streamline your operations with our suite of powerful tools designed for modern businesses.') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all border border-slate-100 dark:border-slate-700">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-2xl mb-6 group-hover:bg-indigo-600 group-hover:text-white dark:group-hover:bg-indigo-500 transition-colors">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">{{ __('Instant Invoicing') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Create and send professional invoices in seconds. Save client details for even faster billing next time.') }}</p>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all border border-slate-100 dark:border-slate-700">
                    <div class="w-14 h-14 rounded-2xl bg-sky-50 dark:bg-sky-900/30 text-sky-600 dark:text-sky-400 flex items-center justify-center text-2xl mb-6 group-hover:bg-sky-600 group-hover:text-white dark:group-hover:bg-sky-500 transition-colors">
                        <i class="fab fa-telegram-plane"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">{{ __('Telegram Alerts') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Stay updated on the go. Get instant notifications for viewed invoices and received payments directly on Telegram.') }}</p>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all border border-slate-100 dark:border-slate-700">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl mb-6 group-hover:bg-emerald-600 group-hover:text-white dark:group-hover:bg-emerald-500 transition-colors">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">{{ __('Secure Payments') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Accept payments securely with fraud protection. Verify proof of payments manually or automatically.') }}</p>
                </div>

                 <!-- Feature 4 -->
                 <div class="group bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all border border-slate-100 dark:border-slate-700">
                    <div class="w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 flex items-center justify-center text-2xl mb-6 group-hover:bg-rose-600 group-hover:text-white dark:group-hover:bg-rose-500 transition-colors">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">{{ __('Client Portal') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Give your clients a dedicated portal to view their invoice history, make payments, and update their details.') }}</p>
                </div>

                <!-- Feature 5 -->
                <div class="group bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all border border-slate-100 dark:border-slate-700">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-2xl mb-6 group-hover:bg-amber-600 group-hover:text-white dark:group-hover:bg-amber-500 transition-colors">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">{{ __('PDF Generation') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Generate beautiful, branded PDF invoices automatically. Download or email them with a single click.') }}</p>
                </div>

                <!-- Feature 6 -->
                <div class="group bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all border border-slate-100 dark:border-slate-700">
                    <div class="w-14 h-14 rounded-2xl bg-violet-50 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400 flex items-center justify-center text-2xl mb-6 group-hover:bg-violet-600 group-hover:text-white dark:group-hover:bg-violet-500 transition-colors">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">{{ __('Insightful Reports') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Track your income, outstanding invoices, and business growth with our comprehensive analytics dashboard.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Steps Section -->
    <section id="how-it-works" class="py-24 bg-white dark:bg-slate-800 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-base font-black text-primary-600 dark:text-primary-400 uppercase tracking-widest mb-2">{{ __('Process') }}</h2>
                <h3 class="text-4xl font-black text-slate-900 dark:text-white">{{ __('How it works') }}</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                <!-- Connecting Line (Desktop) -->
                <div class="hidden md:block absolute top-12 left-[16%] right-[16%] h-0.5 bg-slate-100 dark:bg-slate-700 -z-0"></div>

                <!-- Step 1 -->
                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 mx-auto bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl flex items-center justify-center text-2xl font-black text-primary-600 dark:text-primary-400 mb-8 relative">
                        1
                        <div class="absolute inset-0 bg-primary-50 dark:bg-primary-900/30 rounded-3xl -z-10 transform rotate-6"></div>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mb-2">{{ __('Create Account') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400">{{ __('Sign up in seconds and set up your business profile.') }}</p>
                </div>

                <!-- Step 2 -->
                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 mx-auto bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl flex items-center justify-center text-2xl font-black text-primary-600 dark:text-primary-400 mb-8 relative">
                        2
                        <div class="absolute inset-0 bg-primary-50 dark:bg-primary-900/30 rounded-3xl -z-10 transform -rotate-3"></div>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mb-2">{{ __('Send Invoice') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400">{{ __('Create a custom invoice and send the link to your client.') }}</p>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 mx-auto bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl flex items-center justify-center text-2xl font-black text-primary-600 dark:text-primary-400 mb-8 relative">
                        3
                        <div class="absolute inset-0 bg-primary-50 dark:bg-primary-900/30 rounded-3xl -z-10 transform rotate-6"></div>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mb-2">{{ __('Get Paid') }}</h4>
                    <p class="text-slate-500 dark:text-slate-400">{{ __('Receive payment instantly and get notified immediately.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-24 bg-slate-50 dark:bg-slate-900 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-base font-black text-primary-600 dark:text-primary-400 uppercase tracking-widest mb-2">{{ __('Pricing') }}</h2>
                <h3 class="text-4xl font-black text-slate-900 dark:text-white mb-4">{{ __('Simple, transparent pricing') }}</h3>
                <p class="text-lg text-slate-500 dark:text-slate-400">{{ __('No hidden fees. Cancel anytime. Choose the plan that fits your needs.') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-center">
                @foreach(\App\Models\SubscriptionPlan::where('is_active', true)->get() as $plan)
                    <div class="relative bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 shadow-sm border border-slate-100 dark:border-slate-700 hover:shadow-2xl transition-all duration-300 {{ $loop->index == 1 ? 'lg:-translate-y-4 lg:shadow-xl ring-2 ring-primary-500 dark:ring-primary-600 z-10' : '' }}">
                        @if($loop->index == 1)
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <span class="bg-primary-600 text-white text-xs font-black uppercase tracking-widest py-2 px-4 rounded-full shadow-lg shadow-primary-500/30">{{ __('Most Popular') }}</span>
                            </div>
                        @endif

                        <div class="text-center mb-8">
                            <h4 class="text-lg font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">{{ $plan->name }}</h4>
                            <div class="flex items-baseline justify-center gap-1">
                                <span class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter">${{ number_format($plan->price, 0) }}</span>
                                <span class="text-slate-400 dark:text-slate-500 font-bold">/{{ $plan->duration }}</span>
                            </div>
                        </div>

                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                <i class="fas fa-check-circle text-primary-500 dark:text-primary-400 text-lg"></i>
                                <span class="font-medium"><strong>{{ $plan->invoice_limit }}</strong> {{ __('Invoices') }}</span>
                            </li>
                            <li class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                <i class="fas fa-check-circle text-primary-500 dark:text-primary-400 text-lg"></i>
                                <span class="font-medium">{{ __('Unlimited Clients') }}</span>
                            </li>
                            <li class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                <i class="fas fa-check-circle text-primary-500 dark:text-primary-400 text-lg"></i>
                                <span class="font-medium">{{ __('PDF Exports') }}</span>
                            </li>
                            <li class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                <i class="fas fa-check-circle text-primary-500 dark:text-primary-400 text-lg"></i>
                                <span class="font-medium">{{ __('24/7 Priority Support') }}</span>
                            </li>
                        </ul>

                        <a href="{{ route('register') }}" class="block w-full py-4 rounded-xl text-center font-bold text-sm transition-all {{ $loop->index == 1 ? 'bg-primary-600 text-white hover:bg-primary-700 shadow-lg shadow-primary-500/30' : 'bg-slate-50 dark:bg-slate-700 text-slate-900 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-600' }}">
                            {{ __('Get Started Now') }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-24 bg-white dark:bg-slate-800 transition-colors">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-base font-black text-primary-600 dark:text-primary-400 uppercase tracking-widest mb-2">{{ __('FAQ') }}</h2>
                <h3 class="text-4xl font-black text-slate-900 dark:text-white">{{ __('Got questions?') }}</h3>
            </div>

            <div class="space-y-4">
                <div class="bg-gray-50 dark:bg-slate-900 rounded-2xl p-6 hover:bg-white dark:hover:bg-slate-700 hover:shadow-lg transition-all border border-transparent hover:border-slate-100 dark:hover:border-slate-600 cursor-pointer group" onclick="this.classList.toggle('active')">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('How fast can I start sending invoices?') }}</h4>
                        <span class="text-slate-400 dark:text-slate-500 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors"><i class="fas fa-chevron-down transform transition-transform duration-300"></i></span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 mt-4 hidden">{{ __('Immediately! Once you create an account, you can generate your first invoice in less than 2 minutes. No complicated setup required.') }}</p>
                </div>
                
                <div class="bg-gray-50 dark:bg-slate-900 rounded-2xl p-6 hover:bg-white dark:hover:bg-slate-700 hover:shadow-lg transition-all border border-transparent hover:border-slate-100 dark:hover:border-slate-600 cursor-pointer group" onclick="this.classList.toggle('active')">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Is my data secure?') }}</h4>
                        <span class="text-slate-400 dark:text-slate-500 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors"><i class="fas fa-chevron-down transform transition-transform duration-300"></i></span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 mt-4 hidden">{{ __('Yes, we take security seriously. All data is encrypted using industry-standard protocols, and we never share your information with third parties.') }}</p>
                </div>

                <div class="bg-gray-50 dark:bg-slate-900 rounded-2xl p-6 hover:bg-white dark:hover:bg-slate-700 hover:shadow-lg transition-all border border-transparent hover:border-slate-100 dark:hover:border-slate-600 cursor-pointer group" onclick="this.classList.toggle('active')">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Can I upgrade my plan later?') }}</h4>
                        <span class="text-slate-400 dark:text-slate-500 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors"><i class="fas fa-chevron-down transform transition-transform duration-300"></i></span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 mt-4 hidden">{{ __('Absolutely. You can upgrade or downgrade your plan at any time from your dashboard. Changes take effect properly based on your billing cycle.') }}</p>
                </div>
            </div>
            
            <script>
                document.querySelectorAll('.group').forEach(item => {
                    item.addEventListener('click', () => {
                        const p = item.querySelector('p');
                        const icon = item.querySelector('.fa-chevron-down');
                        p.classList.toggle('hidden');
                        icon.classList.toggle('rotate-180');
                    });
                });
            </script>
        </div>
    </section>

    <!-- CTA Section -->
    <div class="py-24 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 transition-colors">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative bg-slate-900 dark:bg-slate-800/50 rounded-[3rem] p-12 md:p-20 overflow-hidden text-center border border-slate-800 dark:border-slate-700/50">
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-primary-600 rounded-full blur-[100px] opacity-50 dark:opacity-20"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 bg-secondary-500 rounded-full blur-[100px] opacity-50 dark:opacity-20"></div>
                
                <div class="relative z-10">
                    <h2 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tight">{{ __('Ready to streamline your business?') }}</h2>
                    <p class="text-xl text-slate-300 dark:text-slate-400 mb-10 max-w-2xl mx-auto tracking-tight">{{ __('Join thousands of freelancers and small businesses who trust InvoicePro for their invoicing needs.') }}</p>
                    <a href="{{ route('register') }}" class="inline-block px-10 py-5 bg-white dark:bg-primary-600 text-slate-900 dark:text-white font-black text-lg rounded-2xl shadow-2xl hover:bg-slate-50 dark:hover:bg-primary-500 hover:-translate-y-1 transition-all">
                        {{ __('Create Your Free Account') }}
                    </a>
                    <p class="mt-6 text-sm text-slate-400 dark:text-slate-500 font-bold uppercase tracking-widest">{{ __('No credit card required &bull; Cancel anytime') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
