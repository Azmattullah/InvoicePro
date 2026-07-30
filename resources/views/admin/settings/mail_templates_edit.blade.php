@extends('admin.layout')

@section('title', 'Edit Template: ' . $template->key)

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('admin.mail-templates.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-primary-600 transition-colors mb-4 group">
            <svg class="w-3 h-3 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            {{ __('Back to Templates') }}
        </a>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Edit Template:') }} <span class="text-primary-600">{{ $template->key }}</span></h1>
        <p class="text-slate-500 font-medium text-sm">{{ __('Modify the subject and content for this automated notification.') }}</p>
    </div>

    <form action="{{ route('admin.mail-templates.update', $template->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div class="p-8 rounded-[2.5rem] bg-white border border-slate-200 shadow-sm">
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">{{ __('Email Subject') }}</label>
                        <input type="text" name="subject" value="{{ $template->subject }}" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-4 shadow-sm transition-all font-bold" required>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2 ml-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ __('Email Content (HTML)') }}</label>
                        </div>
                        <textarea name="content" rows="15" class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block p-6 shadow-sm transition-all font-mono leading-relaxed" required>{{ $template->content }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Hint Section -->
            <div class="p-6 rounded-3xl bg-blue-50/50 border border-blue-100">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xs font-black text-blue-900 uppercase tracking-widest">{{ __('Dynamic Variables Information') }}</h3>
                </div>
                <p class="text-xs text-blue-800 font-medium mb-4 leading-relaxed">
                    {{ __('You can use the following variables in your subject and content. They will be automatically replaced with real-time data when the email is sent.') }}
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach($template->variables ?: [] as $variable)
                        <div class="px-3 py-1.5 bg-white rounded-lg border border-blue-200 text-blue-600 text-[10px] font-black font-mono">
                            {{ '{' }}{{ $variable }}{{ '}' }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end pt-4">
                <button type="submit" class="flex items-center gap-2 px-10 py-5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-black uppercase tracking-[0.2em] rounded-3xl transition-all shadow-xl shadow-primary-600/20 active:scale-95 leading-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    {{ __('Save Changes') }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
