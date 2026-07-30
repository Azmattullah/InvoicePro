<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email | {{ setting('site_name', config('app.name')) }}</title>
    <link rel="icon" type="image/x-icon" href="{{ setting('site_favicon') ? (str_starts_with(setting('site_favicon'), 'uploads/') ? asset(setting('site_favicon')) : asset('storage/' . setting('site_favicon'))) : asset('favicon.ico') }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @theme {
            --color-emerald-500: #10b981;
            --color-emerald-600: #059669;
            --color-emerald-700: #047857;
        }
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-emerald-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-blue-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md z-10">
        <div class="text-center mb-10">
            <a href="/" class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-white shadow-xl shadow-emerald-500/10 mb-6 glass hover:scale-105 transition-transform active:scale-95 overflow-hidden p-3">
                @if(setting('site_logo'))
                    <img src="{{ str_starts_with(setting('site_logo'), 'uploads/') ? asset(setting('site_logo')) : asset('storage/' . setting('site_logo')) }}" class="max-w-full max-h-full object-contain">
                @else
                    <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                @endif
            </a>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Check Your Inbox</h1>
            <p class="text-slate-500 font-medium px-4">We've sent a verification link to your email address.</p>
        </div>

        <div class="p-8 rounded-[2.5rem] bg-white border border-slate-200 shadow-2xl shadow-slate-200/50 text-center">
            @if (session('resent'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-3 text-emerald-600 text-sm font-bold animate-pulse">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    A new link has been dispatched!
                </div>
            @endif

            <p class="text-slate-600 font-medium mb-8">
                Before proceeding, please check your email for a verification link. 
                If you did not receive the email, we can send it again.
            </p>

            <form action="{{ route('verification.resend') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-5 bg-slate-900 hover:bg-black text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-slate-900/20 active:scale-[0.98] leading-none mb-3 cursor-pointer">
                    Resend Link
                </button>
            </form>

            <a href="{{ route('auth.otp.form') }}" class="inline-block w-full py-4 mb-6 bg-slate-100 hover:bg-indigo-50 text-indigo-600 text-xs font-black uppercase tracking-widest rounded-2xl transition-all border border-slate-200 hover:border-indigo-200">
                Verify with Dual Authentication (OTP)
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-red-500 transition-colors cursor-pointer">
                    Log out and try again
                </button>
            </form>
        </div>

        <div class="mt-8 text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ setting('site_name', config('app.name')) }} Guard &bull; Secure Access</p>
        </div>
    </div>
</body>
</html>
