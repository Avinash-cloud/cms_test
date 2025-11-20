@extends('layouts.app')

{{-- Page-level SEO --}}
@section('title', $meta['title'] ?? $page->title)
@section('meta_description', $meta['description'] ?? '')

@section('content')
    <article class="max-w-3xl mx-auto">

        <h1 class="text-4xl font-bold mb-4">
            {{ $page->title }}
        </h1>

        {{-- Optional publish date if your Page model has it --}}
        @if(!empty($page->published_at))
            <p class="text-sm text-gray-500 mb-6">
                {{ \Carbon\Carbon::parse($page->published_at)->format('F j, Y') }}
            </p>
        @endif

        {{-- Page Content (Trusted HTML) --}}
        <div class="prose prose-lg max-w-none">
            {!! $page->content !!}
        </div>

    </article>
@endsection
