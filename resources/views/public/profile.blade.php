<!DOCTYPE html>
<html lang="en" class="h-full bg-[#f8fafc]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }} - Business Profile | InvoicePro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full antialiased text-slate-900 bg-slate-50">
    <!-- Hero Background -->
    <div class="absolute top-0 inset-x-0 h-96 bg-gradient-to-br from-indigo-600 via-indigo-700 to-indigo-900 pointer-events-none opacity-10"></div>
    <div class="absolute top-0 inset-x-0 h-96 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-500/20 via-transparent to-transparent pointer-events-none"></div>

    <div class="relative max-w-4xl mx-auto px-6 py-12 lg:py-24">
        <!-- Header / Logo -->
        <div class="flex justify-between items-center mb-16">
            <h1 class="text-2xl font-black tracking-tighter text-slate-900 uppercase italic">
                Invoix<span class="text-indigo-600">Pro</span>
            </h1>
            <a href="{{ route('login') }}" class="text-xs font-black text-indigo-600 uppercase tracking-widest hover:text-indigo-700 transition-colors">
                {{ __('Member Login') }}
            </a>
        </div>

        <!-- Profile Card -->
        <div class="bg-white rounded-[2.5rem] border border-slate-200/60 shadow-2xl shadow-indigo-500/5 overflow-hidden">
            <div class="h-40 bg-gradient-to-r from-indigo-500 to-indigo-600 flex items-end justify-center px-10">
                <div class="w-28 h-28 mb-[-3.5rem] rounded-3xl bg-white p-1.5 shadow-xl border border-slate-100 ring-4 ring-indigo-500/10">
                    @if($user->profile_photo && file_exists(public_path($user->profile_photo)))
                        <img src="{{ asset($user->profile_photo) }}" class="w-full h-full object-cover rounded-[1.25rem]">
                    @else
                        <div class="w-full h-full bg-indigo-600 rounded-[1.25rem] flex items-center justify-center text-white font-black text-4xl uppercase">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-20 pb-16 px-10 text-center">
                <div class="space-y-2 mb-10">
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ $user->name }}</h2>
                    <div class="flex items-center justify-center gap-2">
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-indigo-100">
                            {{ __('Verified Business') }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto text-left">
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 space-y-3">
                        <div class="flex items-center gap-3 text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span class="text-xs font-black uppercase tracking-widest">{{ __('Business Email') }}</span>
                        </div>
                        <p class="text-sm font-bold text-slate-900">{{ $user->email }}</p>
                    </div>

                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 space-y-3">
                        <div class="flex items-center gap-3 text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="text-xs font-black uppercase tracking-widest">{{ __('Member Since') }}</span>
                        </div>
                        <p class="text-sm font-bold text-slate-900">{{ $user->created_at->format('M Y') }}</p>
                    </div>
                </div>

                <div class="mt-12 space-y-6">
                    <p class="text-sm text-slate-500 leading-relaxed max-w-lg mx-auto">
                        {{ __('This is a public profile page for :name. You can contact them directly via the information provided above.', ['name' => $user->name]) }}
                    </p>
                    <div class="pt-8 border-t border-slate-100 flex flex-wrap justify-center gap-4">
                        <a href="mailto:{{ $user->email }}" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-lg shadow-indigo-600/20 transition-all transform active:scale-95 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            {{ __('Send Email') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-16 text-center">
            <p class="text-xs text-slate-400 font-bold uppercase tracking-[0.2em] mb-4">
                {{ __('Powered by InvoicePro Invoicing') }}
            </p>
            <div class="flex justify-center gap-6">
                <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i class="fab fa-facebook"></i></a>
            </div>
        </div>
    </div>
</body>
</html>
