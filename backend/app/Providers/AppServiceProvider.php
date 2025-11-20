<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Post;
use App\Observers\PostObserver;
use App\Models\Page;
use App\Models\Category;
use App\Observers\SlugObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Post::observe(SlugObserver::class);
        Page::observe(SlugObserver::class);
        Category::observe(SlugObserver::class);
        Post::observe(PostObserver::class);
    }
}
