<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Verify OTP') }} - {{ setting('site_name', 'InvoicePro') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ setting('site_favicon') ? (str_starts_with(setting('site_favicon'), 'uploads/') ? asset(setting('site_favicon')) : asset('storage/' . setting('site_favicon'))) : asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full flex items-center justify-center p-6 antialiased text-slate-900 bg-slate-50">
    <div class="max-w-md w-full space-y-8 animate-in fade-in duration-700">
        <!-- Logo -->
        <div class="text-center flex flex-col items-center">
            @if(setting('site_logo'))
                <div class="h-12 mb-4">
                    <img src="{{ str_starts_with(setting('site_logo'), 'uploads/') ? asset(setting('site_logo')) : asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', 'InvoicePro') }}" class="h-full object-contain">
                </div>
            @else
                <h1 class="text-3xl font-black tracking-tighter text-slate-900 uppercase italic">
                    Invoix<span class="text-indigo-600">Pro</span>
                </h1>
            @endif
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('Security Verification') }}</p>
        </div>

        <form action="{{ route('auth.otp.verify') }}" method="POST" class="bg-white p-10 rounded-3xl border border-slate-200 shadow-2xl shadow-indigo-500/10 space-y-6">
            @csrf
            
            <div class="text-center space-y-2">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h2 class="text-xl font-black text-slate-900 tracking-tight">{{ __('Enter OTP Code') }}</h2>
                <p class="text-sm text-slate-500 leading-relaxed px-4">
                    {{ __('We\'ve sent a 6-digit verification code to your email address. Please enter it below to continue.') }}
                </p>
            </div>

            @if(session('success'))
                <div class="p-3 text-xs font-bold text-center text-emerald-600 bg-emerald-50 rounded-xl border border-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-4">
                <input type="text" name="otp" maxlength="6" autofocus
                    class="w-full text-center text-3xl font-black tracking-[0.5em] p-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 focus:outline-none transition-all placeholder:text-slate-300"
                    placeholder="000000" required>
                
                @error('otp')
                    <p class="text-red-500 text-xs text-center font-bold">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-indigo-600/20 transition-all transform active:scale-[0.98]">
                {{ __('Verify Account') }}
            </button>
        </form>

        <div class="text-center space-y-4">
            <p class="text-sm text-slate-500 font-medium">
                {{ __('Didn\'t receive the code?') }}
                <a href="{{ route('auth.otp.resend') }}" class="text-indigo-600 font-black hover:text-indigo-700 underline underline-offset-4 decoration-2 px-1 rounded-lg hover:bg-indigo-50 transition-all">
                    {{ __('Resend Code') }}
                </a>
            </p>
            
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-xs font-bold text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">
                {{ __('Back to Login') }}
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>
</body>
</html>
