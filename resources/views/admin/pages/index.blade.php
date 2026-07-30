@extends('admin.layout')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">{{ __('Dynamic Pages') }}</h1>
        <p class="text-slate-500 mt-1">{{ __("Manage your website's custom content and legal pages.") }}</p>
    </div>
    <a href="{{ route('admin.pages.create') }}" class="px-6 py-4 bg-primary-600 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-lg shadow-primary-200 hover:bg-primary-700 hover:-translate-y-0.5 transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        {{ __('Create New Page') }}
    </a>
</div>

<div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-8 py-5 text-xs font-black uppercase tracking-wider text-slate-400">{{ __('Page Identity') }}</th>
                    <th class="px-8 py-5 text-xs font-black uppercase tracking-wider text-slate-400">{{ __('Slug') }}</th>
                    <th class="px-8 py-5 text-xs font-black uppercase tracking-wider text-slate-400">{{ __('Placement') }}</th>
                    <th class="px-8 py-5 text-xs font-black uppercase tracking-wider text-slate-400">{{ __('Status') }}</th>
                    <th class="px-8 py-5 text-xs font-black uppercase tracking-wider text-slate-400 text-right">{{ __('Settings') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pages as $page)
                    <tr class="hover:bg-slate-50/30 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-primary-50 group-hover:text-primary-600 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div>
                                    <div class="font-black text-slate-900 group-hover:text-primary-700 transition-colors">{{ $page->title }}</div>
                                    <div class="text-xs text-slate-400 font-medium">{{ __('Last updated') }} {{ $page->updated_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-600 text-[11px] font-bold rounded-lg border border-slate-200 uppercase tracking-tighter">
                                /pages/{{ $page->slug }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-2">
                                @if($page->position == 'header' || $page->position == 'both')
                                    <span class="w-2 h-2 rounded-full bg-blue-500" title="{{ __('Header') }}"></span>
                                @endif
                                @if($page->position == 'footer' || $page->position == 'both')
                                    <span class="w-2 h-2 rounded-full bg-slate-400" title="{{ __('Footer') }}"></span>
                                @endif
                                <span class="text-xs font-bold text-slate-600 uppercase tracking-wider ms-1">
                                    {{ str_replace('_', ' & ', __($page->position)) }}
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            @if($page->is_active)
                                <div class="flex items-center gap-2">
                                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-emerald-600">{{ __('Published') }}</span>
                                </div>
                            @else
                                <div class="flex items-center gap-2 opacity-50">
                                    <div class="w-1.5 h-1.5 rounded-full bg-slate-400"></div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Draft') }}</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('public.pages.show', $page->slug) }}" target="_blank" class="p-2.5 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all" title="{{ __('View Public Page') }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <a href="{{ route('admin.pages.edit', $page->id) }}" class="p-2.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="{{ __('Edit Content') }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Archive this page? It will no longer be visible on your website.') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all" title="{{ __('Delete Page') }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-[2rem] flex items-center justify-center mb-6 text-slate-300">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <h3 class="text-xl font-black text-slate-900 mb-2">{{ __('No pages found') }}</h3>
                                <p class="text-slate-500 max-w-xs mx-auto mb-8">{{ __("You haven't created any custom pages yet. Create one to populate your footer or header menu.") }}</p>
                                <a href="{{ route('admin.pages.create') }}" class="px-8 py-4 bg-slate-900 text-white font-black uppercase tracking-widest text-xs rounded-2xl hover:bg-black transition-all">
                                    {{ __('Create Your First Page') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
