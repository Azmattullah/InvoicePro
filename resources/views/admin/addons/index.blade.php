@extends('admin.layout')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">{{ __('Addons Management') }}</h1>
        <p class="text-slate-500">{{ __('Import and manage system extensions') }}</p>
    </div>
    <button data-modal-target="import-modal" data-modal-toggle="import-modal" class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150">
        <i class="fa-solid fa-file-import mr-2"></i> {{ __('Import Addon') }}
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($addons as $addon)
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $addon->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-800' }}">
                        {{ $addon->is_active ? __('Active') : __('Inactive') }}
                    </span>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-1">{{ __($addon->name) }}</h3>
                <p class="text-xs text-slate-400 mb-3">{{ __('Version') }} {{ $addon->version }}</p>
                
                <div class="flex items-center gap-2 mt-6">
                    <form action="{{ route('admin.addons.toggle', $addon) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 {{ $addon->is_active ? 'bg-amber-50 text-amber-700 border-amber-100 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 border-emerald-100 hover:bg-emerald-100' }} border rounded-xl font-semibold text-xs uppercase tracking-widest transition ease-in-out duration-150">
                            {{ $addon->is_active ? __('Deactivate') : __('Activate') }}
                        </button>
                    </form>
                    <form action="{{ route('admin.addons.destroy', $addon) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this addon?') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center p-2 bg-red-50 text-red-600 border border-red-100 hover:bg-red-600 hover:text-white rounded-xl transition-all">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full py-20 bg-white rounded-3xl border border-dashed border-slate-300 flex flex-col items-center justify-center">
            <div class="text-slate-400 text-5xl mb-4">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-1">{{ __('No Addons Installed') }}</h3>
            <p class="text-slate-500">{{ __('Import an addon to extend system functionality.') }}</p>
        </div>
    @endforelse
</div>

<!-- Import Modal -->
<div id="import-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-2xl shadow">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold text-slate-800">{{ __('Import Addon') }}</h3>
                <button type="button" class="text-slate-400 bg-transparent hover:bg-slate-200 hover:text-slate-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="import-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                <form class="space-y-4" action="{{ route('admin.addons.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-2 text-sm font-medium text-slate-800" for="file_input">{{ __('Upload Addon ZIP') }}</label>
                        <input class="block w-full text-sm text-slate-900 border border-slate-300 rounded-xl cursor-pointer bg-slate-50 focus:outline-none" id="file_input" type="file" name="addon_zip" accept=".zip" required>
                        <p class="mt-1 text-xs text-slate-500">{{ __('Must contain a valid :file file.', ['file' => 'addon.json']) }}</p>
                    </div>
                    <button type="submit" class="w-full text-white bg-primary-600 hover:bg-primary-700 focus:ring-4 focus:outline-none focus:ring-300 font-medium rounded-xl text-sm px-5 py-2.5 text-center">
                        {{ __('Import Addon') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
