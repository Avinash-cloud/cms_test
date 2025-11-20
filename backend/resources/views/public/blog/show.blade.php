{{-- @extends('layouts.app')

@section('title', $meta['title'])
@section('meta_description', $meta['description'] ?? '')

@section('content')
  <article>
    <h1>{{ $post->title }}</h1>
    <p class="text-sm text-gray-500">{{ $post->published_at->format('F j, Y') }}</p>

    <div class="prose">
      {!! $post->content !!}
    </div>
  </article>
@endsection --}}


@extends('layouts.app')

@section('title', $meta['title'])
@section('meta_description', $meta['description'] ?? '')

@section('content')
<div class=" min-h-screen py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <header class="mb-12">
            <a href="{{ route('public.blog.index') }}" class="inline-flex items-center text-sm font-medium text-teal-400 hover:text-teal-300 transition mb-6">
                <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Blog
            </a>

            <h1 class="text-5xl font-extrabold text-white leading-snug mb-4">
                {{ $post->title }}
            </h1>

            <div class="flex items-center text-sm text-gray-500">
                <svg class="mr-2 w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-4 18h4m-4 0a1 1 0 01-1-1v-5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1zM3 17h18a1 1 0 001-1V5a1 1 0 00-1-1H3a1 1 0 00-1 1v11a1 1 0 001 1z"></path></svg>
                Published on: <span class="ml-1 font-semibold text-gray-300">{{ $post->published_at->format('F j, Y') }}</span>
            </div>
        </header>
        <article class="rounded-xl p-8 shadow-2xl">
            <div class="prose prose-lg prose-invert max-w-none text-gray-300">
                {!! $post->content !!}
            </div>
        </article>
        </div>
</div>
@endsection