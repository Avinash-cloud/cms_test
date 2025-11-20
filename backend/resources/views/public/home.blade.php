@extends('layouts.app')

@section('title', $meta['title'] ?? 'Home')

@section('content')

  {{-- Hero Section --}}
  <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 p-8 md:p-16 mb-16 shadow-2xl">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="relative z-10 max-w-3xl">
      <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight animate-in fade-in slide-in-from-bottom-4 duration-700">
        Welcome to MyWebsite
      </h1>
      <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed animate-in fade-in slide-in-from-bottom-5 duration-700 delay-150">
        Discover amazing content, insights, and stories that inspire and inform.
      </p>
      <div class="flex flex-wrap gap-4 animate-in fade-in slide-in-from-bottom-6 duration-700 delay-300">
        <a href="{{ url('/blog') }}" class="px-8 py-3 bg-white text-purple-600 rounded-lg font-semibold hover:bg-white/90 hover:scale-105 transition-all duration-200 shadow-lg">
          Explore Blog
        </a>
        <a href="{{ url('/about') }}" class="px-8 py-3 bg-white/20 backdrop-blur-sm text-white rounded-lg font-semibold hover:bg-white/30 transition-all duration-200 border border-white/30">
          Learn More
        </a>
      </div>
    </div>

    {{-- Decorative Elements --}}
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>
  </section>

  {{-- Latest Posts Section --}}
  <section class="mb-16">
    <div class="flex items-center justify-between mb-8">
      <div>
        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-2">
          Latest Posts
        </h2>
        <p class="text-slate-600 dark:text-slate-400">
          Check out our most recent articles and updates
        </p>
      </div>
      <a href="{{ url('/blog') }}" class="hidden md:flex items-center space-x-2 text-blue-600 dark:text-blue-400 hover:text-purple-600 dark:hover:text-purple-400 font-semibold transition-colors group">
        <span>View All</span>
        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
      </a>
    </div>

    @if($latestPosts->isEmpty())
      {{-- Empty State --}}
      <div class="text-center py-16 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border-2 border-dashed border-slate-300 dark:border-slate-700">
        <svg class="w-16 h-16 mx-auto text-slate-400 dark:text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">No posts yet</h3>
        <p class="text-slate-600 dark:text-slate-400">Check back soon for new content!</p>
      </div>
    @else
      {{-- Posts Grid --}}
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($latestPosts as $post)
          <article class="group bg-white dark:bg-slate-800 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-slate-200 dark:border-slate-700 hover:border-blue-500 dark:hover:border-blue-500 transform hover:-translate-y-1">

            {{-- Post Image (optional) --}}
            @if(!empty($post->featured_image))
              <div class="relative h-48 bg-gradient-to-br from-blue-500 to-purple-600 overflow-hidden">
                <img
                  src="{{ $post->featured_image }}"
                  alt="{{ $post->title }}"
                  class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
              </div>
            @else
              {{-- Gradient Placeholder --}}
              <div class="relative h-48 bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500">
                <div class="absolute inset-0 flex items-center justify-center">
                  <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                  </svg>
                </div>
              </div>
            @endif

            {{-- Post Content --}}
            <div class="p-6">
              {{-- Meta Info --}}
              <div class="flex items-center space-x-4 text-sm text-slate-500 dark:text-slate-400 mb-3">
                @if(!empty($post->category))
                  <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-md text-xs font-medium">
                    {{ $post->category }}
                  </span>
                @endif
                @if(!empty($post->created_at))
                  <time class="flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ $post->created_at->format('M d, Y') }}</span>
                  </time>
                @endif
              </div>

              {{-- Title --}}
              <a href="{{ route('public.blog.show', $post->slug) }}" class="block mb-3">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-2">
                  {{ $post->title }}
                </h3>
              </a>

              {{-- Excerpt --}}
              <p class="text-slate-600 dark:text-slate-400 mb-4 line-clamp-3 leading-relaxed">
                {{ Str::limit(strip_tags($post->content), 120) }}
              </p>

              {{-- Read More Link --}}
              <a href="{{ route('public.blog.show', $post->slug) }}" class="inline-flex items-center space-x-2 text-blue-600 dark:text-blue-400 hover:text-purple-600 dark:hover:text-purple-400 font-semibold text-sm group/link transition-colors">
                <span>Read More</span>
                <svg class="w-4 h-4 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
              </a>
            </div>
          </article>
        @endforeach
      </div>

      {{-- View All Link (Mobile) --}}
      <div class="mt-8 text-center md:hidden">
        <a href="{{ url('/blog') }}" class="inline-flex items-center space-x-2 px-6 py-3 bg-slate-900 dark:bg-white text-white dark:text-slate-900 rounded-lg font-semibold hover:scale-105 transition-all duration-200 shadow-lg">
          <span>View All Posts</span>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </a>
      </div>
    @endif
  </section>



@endsection