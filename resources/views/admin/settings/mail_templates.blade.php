@extends('admin.layout')

@section('title', 'Email Templates')

@section('content')
<div class="max-w-6xl">
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Email Templates') }}</h1>
            <p class="text-slate-500 font-medium text-sm">{{ __('Manage dynamic content for automated system communications.') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-3 text-emerald-600 text-sm font-bold">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($templates as $template)
            <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-primary-50 group-hover:text-primary-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $template->key }}</span>
                </div>
                
                <h3 class="text-sm font-black text-slate-900 mb-2 truncate" title="{{ $template->subject }}">{{ $template->subject }}</h3>
                <div class="flex flex-wrap gap-1 mb-6">
                    @foreach($template->variables ?: [] as $variable)
                        <span class="px-2 py-0.5 bg-slate-50 text-slate-400 text-[9px] font-bold rounded-md border border-slate-100">@{!! $variable !!}</span>
                    @endforeach
                </div>

                <a href="{{ route('admin.mail-templates.edit', $template->id) }}" class="flex items-center justify-center gap-2 w-full py-3 bg-slate-50 hover:bg-slate-900 hover:text-white text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all">
                    {{ __('Customize Template') }}
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
