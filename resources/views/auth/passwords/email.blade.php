<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | {{ setting('site_name', config('app.name')) }}</title>
    <link rel="icon" type="image/x-icon" href="{{ setting('site_favicon') ? (str_starts_with(setting('site_favicon'), 'uploads/') ? asset(setting('site_favicon')) : asset('storage/' . setting('site_favicon'))) : asset('favicon.ico') }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @theme {
            --color-primary-500: #6366f1;
            --color-primary-600: #4f46e5;
            --color-primary-700: #4338ca;
        }
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-emerald-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md z-10">
        <div class="text-center mb-10">
            <a href="/" class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white shadow-xl shadow-indigo-500/10 mb-6 glass hover:scale-105 transition-transform active:scale-95 overflow-hidden p-2">
                @if(setting('site_logo'))
                    <img src="{{ str_starts_with(setting('site_logo'), 'uploads/') ? asset(setting('site_logo')) : asset('storage/' . setting('site_logo')) }}" class="max-w-full max-h-full object-contain">
                @else
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                @endif
            </a>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Lost Your Way?</h1>
            <p class="text-slate-500 font-medium font-bold">No worries, we'll help you get back into {{ setting('site_name', config('app.name')) }}.</p>
        </div>

        <div class="p-8 rounded-[2.5rem] bg-white border border-slate-200 shadow-2xl shadow-slate-200/50">
            @if (session('status'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-3 text-emerald-600 text-sm font-bold">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Registered Email</label>
                    <input type="email" name="email" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block p-4 transition-all font-bold placeholder:font-medium" placeholder="name@company.com" required autofocus>
                    @error('email')
                        <p class="mt-2 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-indigo-600/20 active:scale-[0.98] leading-none mb-4 cursor-pointer">
                    Send Link
                </button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-indigo-600 transition-colors">Back to Sign In</a>
                </div>
            </form>
        </div>

        <div class="mt-8 text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">&copy; {{ date('Y') }} {{ config('app.name') }}. Secure Recovery.</p>
        </div>
    </div>
</body>
</html>
