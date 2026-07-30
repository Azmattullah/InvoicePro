@php
    $clientUser = auth()->guard('client')->user();
    $vendor = $clientUser->user;

    $digitalProductAddonActive = \App\Models\Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists();
    $hasDigitalProducts = $digitalProductAddonActive &&
        optional(optional($vendor->currentSubscription())->plan)->has_digital_products;

    $navItems = [
        ['route' => 'client.invoices.index',  'match' => 'client.invoices*|client.dashboard', 'icon' => 'fa-file-invoice-dollar', 'label' => __('My Invoices')],
        ['route' => 'client.profile.edit',    'match' => 'client.profile*',                  'icon' => 'fa-user-circle',          'label' => __('My Profile')],
    ];

    if ($digitalProductAddonActive) {
        // Insert Orders before Profile
        array_splice($navItems, 1, 0, [[
            'route' => 'client.orders.index', 'match' => 'client.orders*',
            'icon' => 'fa-shopping-bag', 'label' => __('My Orders'),
        ]]);
    }

    if ($hasDigitalProducts) {
        // Insert Shop before Profile (after Orders if addon active)
        $profileIdx = count($navItems) - 1;
        array_splice($navItems, $profileIdx, 0, [[
            'route' => 'client.products.index', 'match' => 'client.products*',
            'icon' => 'fa-store', 'label' => __('Shop'),
        ]]);
    }
@endphp

<aside id="client-sidebar"
    class="fixed top-0 left-0 z-40 w-72 h-screen pt-16 bg-white dark:bg-slate-900 border-r border-slate-100 dark:border-slate-800 transition-transform -translate-x-full sm:translate-x-0 flex flex-col"
    aria-label="{{ __('Client Sidebar') }}">

    {{-- Vendor Badge --}}
    <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
        <div class="flex items-center gap-3 p-3 rounded-2xl bg-gradient-to-br from-primary-50 to-blue-50 dark:from-primary-900/20 dark:to-blue-900/10 border border-primary-100 dark:border-primary-800/40">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center flex-shrink-0 shadow-md shadow-primary-600/20">
                <i class="fas fa-building text-white text-sm"></i>
            </div>
            <div class="min-w-0">
                <p class="text-[10px] font-black text-primary-400 uppercase tracking-[0.15em]">{{ __('Vendor') }}</p>
                <p class="text-sm font-black text-slate-900 dark:text-white truncate">{{ $vendor->name }}</p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1">
        <p class="px-3 mb-3 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('Navigation') }}</p>
        @foreach($navItems as $item)
            @php
                $patterns = explode('|', $item['match']);
                $isActive = false;
                foreach ($patterns as $p) {
                    if (request()->routeIs($p)) { $isActive = true; break; }
                }
            @endphp
            <a href="{{ route($item['route']) }}"
                class="relative flex items-center gap-3.5 px-4 py-3 rounded-2xl font-bold text-sm transition-all duration-200
                    {{ $isActive
                        ? 'bg-gradient-to-r from-primary-50 to-blue-50 dark:from-primary-900/30 dark:to-blue-900/10 text-primary-700 dark:text-primary-400 shadow-sm shadow-primary-100 dark:shadow-none border border-primary-100 dark:border-primary-800/30'
                        : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/60 hover:text-slate-900 dark:hover:text-slate-100' }}">
                @if($isActive)
                    <span class="sidebar-active-indicator"></span>
                @endif
                <span class="w-8 h-8 flex items-center justify-center rounded-xl transition-colors flex-shrink-0
                    {{ $isActive ? 'bg-primary-100 dark:bg-primary-900/40 text-primary-600 dark:text-primary-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-400' }}">
                    <i class="fas {{ $item['icon'] }} text-sm"></i>
                </span>
                <span class="tracking-tight">{{ $item['label'] }}</span>
                @if($isActive)
                    <span class="ml-auto w-2 h-2 rounded-full bg-primary-500 shadow-[0_0_8px_rgba(59,130,246,0.7)]"></span>
                @endif
            </a>
        @endforeach
    </nav>

    {{-- Footer: version + logout --}}
    <div class="px-4 py-4 border-t border-slate-100 dark:border-slate-800 space-y-2">
        <form method="POST" action="{{ route('client.logout') }}">
            @csrf
            <button type="submit"
                class="flex items-center gap-3 w-full px-4 py-3 rounded-2xl text-sm font-bold text-slate-500 dark:text-slate-400 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 transition-all group">
                <span class="w-8 h-8 flex items-center justify-center bg-slate-100 dark:bg-slate-800 group-hover:bg-red-100 dark:group-hover:bg-red-900/40 rounded-xl transition-colors">
                    <i class="fas fa-sign-out-alt text-sm group-hover:text-red-500"></i>
                </span>
                {{ __('Sign out') }}
            </button>
        </form>
    </div>
</aside>
