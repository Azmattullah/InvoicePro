<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Client Portal Login') }}</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @theme {
            --color-primary-600: #4f46e5;
            --color-primary-700: #4338ca;
        }
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Card -->
        <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-[3rem] p-10 shadow-2xl space-y-8">
            <!-- Header -->
            <div class="text-center space-y-3">
                <div class="inline-flex w-16 h-16 rounded-2xl bg-primary-600 text-white items-center justify-center mx-auto shadow-xl shadow-primary-600/30">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">{{ __('Client Portal') }}</h1>
                <p class="text-slate-400 text-sm font-medium">{{ __('Sign in to view your invoices and products') }}</p>
            </div>

            @if($errors->any())
                <div class="p-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-red-400 text-sm font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('client.login.submit') }}" class="space-y-5">
                @csrf
                <!-- Email -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Email Address') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full bg-white/5 border border-white/10 text-white rounded-2xl px-4 py-3.5 text-sm font-medium placeholder-slate-600 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all"
                        placeholder="you@example.com">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ __('Password') }}</label>
                    <input type="password" name="password" required
                        class="w-full bg-white/5 border border-white/10 text-white rounded-2xl px-4 py-3.5 text-sm font-medium placeholder-slate-600 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all"
                        placeholder="••••••••">
                </div>

                <!-- Remember -->
                <div class="flex items-center">
                    <input id="remember" type="checkbox" name="remember" class="w-4 h-4 rounded accent-primary-600">
                    <label for="remember" class="ml-2 text-sm font-bold text-slate-400">{{ __('Remember me') }}</label>
                </div>

                <button type="submit" class="w-full py-4 bg-primary-600 hover:bg-primary-700 text-white font-black uppercase tracking-[0.2em] text-xs rounded-2xl transition-all shadow-xl shadow-primary-600/20 active:scale-[0.98]">
                    {{ __('Sign In') }}
                </button>
            </form>
        </div>

        @if(config('app.online_demo'))
            <div class="mt-8 pt-8 border-t border-white/10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 text-center">{{ __('Demo Credentials') }}</p>
                <div class="flex justify-center">
                    <button type="button" onclick="fillLogin('client@demo.com', '12345678')" 
                        class="flex flex-col items-start p-4 bg-white/5 border border-white/10 rounded-2xl hover:border-primary-500 hover:bg-white/10 transition-all group cursor-pointer w-full text-left">
                        <span class="text-[9px] font-black text-primary-500 uppercase mb-1">{{ __('Client Account') }}</span>
                        <span class="text-xs font-bold text-slate-300 italic">client@demo.com / 12345678</span>
                    </button>
                </div>
            </div>

            <script>
                function fillLogin(email, password) {
                    document.querySelector('input[name="email"]').value = email;
                    document.querySelector('input[name="password"]').value = password;
                }
            </script>
        @endif

        <p class="text-center mt-6 text-xs font-medium text-slate-600">
            {{ __('Access provided by your vendor.') }}
        </p>
    </div>
</body>
</html>
