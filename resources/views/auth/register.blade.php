<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | {{ setting('site_name', config('app.name')) }}</title>
    <link rel="icon" type="image/x-icon" href="{{ setting('site_favicon') ? (str_starts_with(setting('site_favicon'), 'uploads/') ? asset(setting('site_favicon')) : asset('storage/' . setting('site_favicon'))) : asset('favicon.ico') }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @theme {
            --color-blue-500: #3b82f6;
            --color-blue-600: #2563eb;
            --color-blue-700: #1d4ed8;
        }
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -right-[15%] w-[50%] h-[50%] bg-blue-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-[10%] -left-[15%] w-[50%] h-[50%] bg-indigo-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-lg z-10 py-10">
        <div class="text-center mb-10">
            <a href="/" class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white shadow-xl shadow-blue-500/10 mb-6 glass hover:scale-105 transition-transform active:scale-95 overflow-hidden p-2">
                @if(setting('site_logo'))
                    <img src="{{ str_starts_with(setting('site_logo'), 'uploads/') ? asset(setting('site_logo')) : asset('storage/' . setting('site_logo')) }}" class="max-w-full max-h-full object-contain">
                @else
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                @endif
            </a>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Get Started</h1>
            <p class="text-slate-500 font-medium">Join {{ setting('site_name', config('app.name')) }} today</p>
        </div>

        <div class="p-8 md:p-10 rounded-[2.5rem] bg-white border border-slate-200 shadow-2xl shadow-slate-200/50">
            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 flex items-center gap-3 text-red-600 text-sm font-bold">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Full Identity</label>
                    <input type="text" name="name" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block p-4 transition-all font-bold placeholder:font-medium shadow-sm" placeholder="e.g. Alexander Pierce" required autofocus>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Email Connection</label>
                    <input type="email" name="email" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block p-4 transition-all font-bold placeholder:font-medium shadow-sm" placeholder="alex@company.com" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                        <input type="password" name="password" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block p-4 transition-all font-bold placeholder:font-medium shadow-sm" placeholder="••••••••" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Verify Password</label>
                        <input type="password" name="password_confirmation" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block p-4 transition-all font-bold placeholder:font-medium shadow-sm" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="flex items-center gap-3 px-1 text-slate-900">
                    <input type="checkbox" name="terms" id="terms" class="w-5 h-5 rounded-lg border-slate-200 text-blue-600 focus:ring-blue-500" required>
                    <label for="terms" class="text-xs font-bold text-slate-500 cursor-pointer select-none">I agree to the <a href="#" class="text-blue-600 hover:underline">Terms of Service</a></label>
                </div>

                <button type="submit" class="w-full py-5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-blue-600/20 active:scale-[0.98] leading-none mb-4">
                    Create My Account
                </button>

                <div class="text-center pt-2">
                    <p class="text-xs font-bold text-slate-400">
                        Already a member? 
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline decoration-2 underline-offset-4 decoration-blue-600/30">Sign in here</a>
                    </p>
                </div>
            </form>
        </div>

        <div class="mt-8 text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">&copy; {{ date('Y') }} {{ setting('site_name', config('app.name')) }}. Built for professionals.</p>
        </div>
    </div>
</body>
</html>
