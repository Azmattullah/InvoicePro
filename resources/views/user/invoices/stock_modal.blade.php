<!-- Stock Error Modal -->
<div id="stock-error-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full transition-all transform scale-95 duration-300">
        <div class="relative bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="p-6 text-center">
                <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm border border-red-100">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h3 class="mb-2 text-xl font-black text-slate-900 tracking-tight">{{ __('Stock Issue Detected') }}</h3>
                <div id="stock-error-message" class="mb-6 text-sm text-slate-500 font-medium space-y-2 text-left bg-slate-50 p-4 rounded-2xl border border-slate-100 max-h-60 overflow-y-auto custom-scrollbar">
                    <!-- Error list -->
                </div>
                <button type="button" data-modal-hide="stock-error-modal" class="w-full text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-black rounded-xl text-xs uppercase tracking-widest px-5 py-3 text-center transition-all transform active:scale-95 shadow-lg shadow-red-900/10">
                    {{ __('Adjust Quantities') }}
                </button>
            </div>
        </div>
    </div>
</div>
