<header class="py-4">
    <div class="flex items-center justify-between">

        {{-- Logo with gradient text --}}
        <a href="{{ url('/') }}" class="group flex items-center space-x-2">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300 shadow-lg">
                <span class="text-white font-bold text-xl">M</span>
            </div>
            <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                MyWebsite
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden md:flex items-center space-x-1">
            <a href="{{ url('/') }}" class="px-4 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-200 font-medium {{ request()->is('/') ? 'bg-slate-100 dark:bg-slate-800 text-blue-600 dark:text-blue-400' : '' }}">
                Home
            </a>
            <a href="{{ url('/blog') }}" class="px-4 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-200 font-medium {{ request()->is('blog*') ? 'bg-slate-100 dark:bg-slate-800 text-blue-600 dark:text-blue-400' : '' }}">
                Blog
            </a>
            <a href="{{ url('/about') }}" class="px-4 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-200 font-medium {{ request()->is('about') ? 'bg-slate-100 dark:bg-slate-800 text-blue-600 dark:text-blue-400' : '' }}">
                About
            </a>
            <a href="https://avinashpurohit.com" class="ml-2 px-5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium hover:shadow-lg hover:scale-105 transition-all duration-200">
                Contact
            </a>
        </nav>

        {{-- Mobile Menu Button --}}
        <button
            id="mobileMenuBtn"
            class="md:hidden p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
            aria-label="Toggle menu"
        >
            <svg id="menuIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg id="closeIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

    </div>

    {{-- Mobile Navigation --}}
    <nav id="mobileMenu" class="md:hidden hidden mt-4 pb-4">
        <div class="flex flex-col space-y-2">
            <a href="{{ url('/') }}" class="px-4 py-3 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-200 font-medium {{ request()->is('/') ? 'bg-slate-100 dark:bg-slate-800 text-blue-600 dark:text-blue-400' : '' }}">
                Home
            </a>
            <a href="{{ url('/blog') }}" class="px-4 py-3 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-200 font-medium {{ request()->is('blog*') ? 'bg-slate-100 dark:bg-slate-800 text-blue-600 dark:text-blue-400' : '' }}">
                Blog
            </a>
            <a href="{{ url('/about') }}" class="px-4 py-3 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-200 font-medium {{ request()->is('about') ? 'bg-slate-100 dark:bg-slate-800 text-blue-600 dark:text-blue-400' : '' }}">
                About
            </a>
            <a href="https://avinashpurohit.com"
            class="px-4 py-3 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium hover:shadow-lg transition-all duration-200 text-center">
             Contact
         </a>
        </div>
    </nav>

</header>

<script>
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuIcon = document.getElementById('menuIcon');
    const closeIcon = document.getElementById('closeIcon');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
        menuIcon.classList.toggle('hidden');
        closeIcon.classList.toggle('hidden');
    });
</script>