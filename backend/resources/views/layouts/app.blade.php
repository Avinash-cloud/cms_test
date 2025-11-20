<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />

    {{-- Basic SEO: allow controllers to pass $meta array or sections --}}
    <title>@yield('title', $meta['title'] ?? config('app.name'))</title>
    <meta name="description" content="@yield('meta_description', $meta['description'] ?? '')" />

    {{-- OpenGraph / Twitter Card (optional) --}}
    <meta property="og:title" content="@yield('og_title', $meta['title'] ?? config('app.name'))" />
    <meta property="og:description" content="@yield('og_description', $meta['description'] ?? '')" />
    @if(!empty($meta['image']))
        <meta property="og:image" content="{{ $meta['image'] }}" />
    @endif

    {{-- Robots — default to index, follow; override in views if needed --}}
    <meta name="robots" content="@yield('robots', 'index,follow')" />

    {{-- Styles / scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 text-slate-900 dark:text-slate-100 antialiased">

    {{-- Header with glassmorphism effect --}}
    <header class="sticky top-0 z-50 backdrop-blur-md bg-white/70 dark:bg-slate-900/70 border-b border-slate-200/50 dark:border-slate-700/50 shadow-sm">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            @include('partials.header')
        </div>
    </header>

    {{-- Main content area with modern spacing --}}
    <main class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 lg:py-16 min-h-[calc(100vh-200px)]">
        {{-- Breadcrumbs section (optional) --}}
        @hasSection('breadcrumbs')
            <nav class="mb-8" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm text-slate-600 dark:text-slate-400">
                    @yield('breadcrumbs')
                </ol>
            </nav>
        @endif

        {{-- Page heading (optional) --}}
        @hasSection('page_header')
            <div class="mb-8 md:mb-12">
                @yield('page_header')
            </div>
        @endif

        {{-- Alert/Flash messages --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 animate-in fade-in slide-in-from-top-2 duration-300">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="flex-1">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 animate-in fade-in slide-in-from-top-2 duration-300">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="flex-1">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{-- Main content --}}
        <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
            @yield('content')
        </div>
    </main>

    {{-- Modern footer with gradient --}}
    <footer class="relative mt-auto border-t border-slate-200 dark:border-slate-800 bg-gradient-to-b from-white to-slate-50 dark:from-slate-900 dark:to-slate-950">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            @include('partials.footer')
        </div>
    </footer>

    {{-- Scroll to top button --}}
    <button
        id="scrollToTop"
        class="fixed bottom-8 right-8 p-3 rounded-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-lg opacity-0 pointer-events-none transition-all duration-300 hover:scale-110 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-slate-400 dark:focus:ring-slate-600"
        aria-label="Scroll to top"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>

    {{-- Scroll to top functionality --}}
    <script>
        const scrollBtn = document.getElementById('scrollToTop');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollBtn.classList.remove('opacity-0', 'pointer-events-none');
                scrollBtn.classList.add('opacity-100');
            } else {
                scrollBtn.classList.add('opacity-0', 'pointer-events-none');
                scrollBtn.classList.remove('opacity-100');
            }
        });

        scrollBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>

    @stack('scripts')
</body>
</html>