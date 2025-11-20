{{-- @extends('layouts.app')

@section('title', $meta['title'])

@section('content')
  <h1>Blog</h1>

  @foreach($posts as $post)
    <article>
      <a href="{{ route('public.blog.show', $post->slug) }}">
        <h2>{{ $post->title }}</h2>
      </a>
      <p>{{ Str::limit(strip_tags($post->content), 200) }}</p>
    </article>
  @endforeach

  <div class="mt-6">
    {{ $posts->links() }}
  </div>
@endsection --}}
@extends('layouts.app')

@section('title', $meta['title'])

@section('content')
<div class=" min-h-screen py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <header class="text-center mb-12">
            <h1 class="text-5xl font-extrabold text-white tracking-tight mb-3">
                Latest Blog Posts
            </h1>
            <p class="text-xl text-gray-400">
                Insights, updates, and stories from our team.
            </p>
        </header>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
                <a href="{{ route('public.blog.show', $post->slug) }}"
                   class="group bg-gray-800 rounded-2xl shadow-xl hover:shadow-2xl transition duration-300 ease-in-out transform hover:-translate-y-1 overflow-hidden border border-gray-700">

                    <div class="p-6 sm:p-8">
                        <div class="mb-2 text-xs font-semibold uppercase tracking-wider text-teal-400">
                            {{ $post->published_at->format('F j, Y') }}
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-3 group-hover:text-teal-300 transition duration-300">
                            {{ $post->title }}
                        </h2>

                        <p class="text-gray-400 leading-relaxed line-clamp-3">
                            {{ Str::limit(strip_tags($post->content), 150) }}
                        </p>
                    </div>

                    <div class="p-6 sm:p-8 pt-0 flex justify-end">
                        <span class="inline-flex items-center text-sm font-medium text-teal-400 group-hover:text-teal-300 transition">
                            Read Article
                            <svg class="ml-1 w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </span>
                    </div>

                </a>
            @endforeach
        </div>
        <div class="mt-16 text-white">
            {{ $posts->links() }}
        </div>
        </div>
</div>
@endsection