@extends('layouts.public')

@section('title', $page->title . ' - InvoicePro')

@section('content')
    <!-- Header -->
    <div class="bg-white border-b border-slate-100 pt-16 pb-12 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl md:text-5xl font-black text-slate-900 tracking-tight leading-tight">{{ $page->title }}</h1>
        </div>
    </div>

    <!-- Page Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <article class="prose prose-lg prose-slate max-w-none bg-white p-8 md:p-12 rounded-[2rem] shadow-xl border border-slate-100">
            {!! $page->content !!}
        </article>
    </main>
@endsection
