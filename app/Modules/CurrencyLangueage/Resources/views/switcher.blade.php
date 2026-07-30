<div class="flex items-center gap-2">
    <!-- Language Switcher -->
    <div class="relative">
        <button id="language-dropdown-button" data-dropdown-toggle="language-dropdown" class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl border border-slate-200 dark:border-slate-700 transition-all">
            <span class="uppercase">{{ App::getLocale() }}</span>
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </button>
        <div id="language-dropdown" class="z-50 hidden bg-white dark:bg-slate-900 divide-y divide-slate-100 dark:divide-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 min-w-[120px]">
            <ul class="py-2 text-sm text-slate-700 dark:text-slate-300">
                @php
                    $langPath = base_path('app/Modules/CurrencyLangueage/Resources/lang');
                    $languages = [];
                    if (File::isDirectory($langPath)) {
                        $files = File::files($langPath);
                        foreach ($files as $file) {
                            if ($file->getExtension() === 'json') {
                                $code = $file->getFilenameWithoutExtension();
                                $name = match($code) {
                                    'en' => 'English',
                                    'es' => 'Español',
                                    'fr' => 'Français',
                                    'pt' => 'Português',
                                    'ar' => 'العربية',
                                    'bn' => 'বাংলা',
                                    'hi' => 'हिन्दी',
                                    'zh' => '中文',
                                    default => strtoupper($code)
                                };
                                $languages[$code] = $name;
                            }
                        }
                    }
                @endphp
                @foreach($languages as $code => $name)
                    <li>
                        <a href="{{ route('lang.switch', $code) }}" 
                           class="block px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary-600 dark:hover:text-primary-400 {{ App::getLocale() == $code ? 'font-bold text-primary-600 dark:text-primary-400' : '' }}">
                           {{ $name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Theme Switcher -->
    <button id="theme-toggle" type="button" class="text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none focus:ring-4 focus:ring-slate-200 dark:focus:ring-slate-700 rounded-xl border border-slate-200 dark:border-slate-700 text-sm p-2.5 transition-all">
        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
    </button>
</div>

<script>
    // Language Dropdown Toggle
    const langBtn = document.getElementById('language-dropdown-button');
    const langDropdown = document.getElementById('language-dropdown');

    if (langBtn && langDropdown) {
        langBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            langDropdown.classList.toggle('hidden');
            langDropdown.classList.toggle('absolute');
            langDropdown.classList.toggle('mt-2');
            langDropdown.classList.toggle('right-0');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!langDropdown.contains(e.target) && !langBtn.contains(e.target)) {
                langDropdown.classList.add('hidden');
            }
        });
    }

    // Theme Switcher (Currently Commented Out in HTML)
    var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

    if (themeToggleDarkIcon && themeToggleLightIcon) {
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        var themeToggleBtn = document.getElementById('theme-toggle');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function() {
                themeToggleDarkIcon.classList.toggle('hidden');
                themeToggleLightIcon.classList.toggle('hidden');

                if (localStorage.getItem('color-theme')) {
                    if (localStorage.getItem('color-theme') === 'light') {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    }
                } else {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    }
                }
            });
        }
    }
</script>
