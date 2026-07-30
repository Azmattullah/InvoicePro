@extends('admin.layout')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Page</h1>
        <p class="text-slate-500 mt-1">Update your custom page content and settings.</p>
    </div>
    <a href="{{ route('admin.pages.index') }}" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-2xl hover:bg-slate-50 transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to List
    </a>
</div>

<div class="max-w-5xl">
    <form action="{{ route('admin.pages.update', $page->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content Area -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <div class="mb-6">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Page Title</label>
                        <input type="text" name="title" value="{{ $page->title }}" class="w-full px-5 py-4 bg-slate-50 border-0 rounded-2xl focus:ring-2 focus:ring-primary-500 transition-all font-bold text-slate-900 placeholder:text-slate-300" placeholder="e.g. Terms of Service" required>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Page Content</label>
                        <div class="summernote-wrapper">
                            <textarea name="content" id="summernote">{{ $page->content }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Sidebar -->
            <div class="space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <h3 class="text-lg font-black text-slate-900 mb-6">Page Settings</h3>
                    
                    <div class="mb-6">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Display Position</label>
                        <select name="position" class="w-full px-5 py-4 bg-slate-50 border-0 rounded-2xl focus:ring-2 focus:ring-primary-500 transition-all font-bold text-slate-900">
                            <option value="footer" {{ $page->position == 'footer' ? 'selected' : '' }}>Footer Only</option>
                            <option value="header" {{ $page->position == 'header' ? 'selected' : '' }}>Header Only</option>
                            <option value="both" {{ $page->position == 'both' ? 'selected' : '' }}>Both Header & Footer</option>
                        </select>
                        <p class="text-[11px] text-slate-400 mt-2 leading-relaxed px-1">Choose where the link to this page will appear on the public website.</p>
                    </div>

                    <div class="pt-6 border-t border-slate-100">
                        <label class="flex items-center cursor-pointer group">
                            <div class="relative">
                                <input type="checkbox" name="is_active" id="is_active" class="sr-only peer" {{ $page->is_active ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                            </div>
                            <span class="ms-3 text-sm font-bold text-slate-600 group-hover:text-slate-900 transition-colors">Publish this page</span>
                        </label>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full py-4 px-6 bg-primary-600 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-lg shadow-primary-200 hover:bg-primary-700 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Update Page
                    </button>
                    <a href="{{ route('admin.pages.index') }}" class="w-full py-4 px-6 bg-white text-slate-400 font-black uppercase tracking-widest text-xs rounded-2xl border border-slate-100 hover:bg-slate-50 transition-all text-center">
                        Cancel Edits
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .summernote-wrapper .note-editor.note-frame { border: none !important; background: #f8fafc !important; border-radius: 1.5rem !important; overflow: hidden; }
    .summernote-wrapper .note-toolbar { background: #f1f5f9 !important; border-bottom: 1px solid #e2e8f0 !important; padding: 10px 15px !important; }
    .summernote-wrapper .note-btn { background: white !important; border: 1px solid #e2e8f0 !important; border-radius: 8px !important; color: #64748b !important; padding: 5px 10px !important; }
    .summernote-wrapper .note-btn:hover { background: #f8fafc !important; color: #2563eb !important; }
    .summernote-wrapper .note-editable { background: #f8fafc !important; min-height: 400px !important; font-family: 'Inter', sans-serif !important; padding: 30px !important; color: #1e293b !important; }
    .summernote-wrapper .note-placeholder { padding: 30px !important; color: #cbd5e1 !important; font-style: normal !important; }
    .summernote-wrapper .note-status-output { display: none !important; }
    .summernote-wrapper .note-resizebar { background: #f1f5f9 !important; border-top: 1px solid #e2e8f0 !important; }
</style>
@endpush

@push('js')
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            placeholder: 'Start writing your professional page content...',
            tabsize: 2,
            height: 500,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>
@endpush
@endsection
