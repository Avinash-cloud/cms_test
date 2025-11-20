<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home()
    {
        // Example: cached latest 6 published posts
        $latestPosts = Cache::remember('public.home.latest_posts', 60, function () {
            return Post::where('is_published', true)
                       ->orderBy('published_at', 'desc')
                       ->take(6)
                       ->get();
        });

        // You can also use meta fields if you keep them in DB
        $meta = [
            'title' => config('app.name'),
            'description' => 'Welcome to ' . config('app.name'),
        ];

        return view('public.home', compact('latestPosts', 'meta'));
    }

    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $cacheKey = "public.blog.index.page_{$page}";

        $posts = Cache::remember($cacheKey, 60, function () {
            return Post::where('is_published', true)
                       ->orderBy('published_at', 'desc')
                       ->paginate(10);
        });

        $meta = [
            'title' => 'Blog - ' . config('app.name'),
            'description' => 'Latest articles from ' . config('app.name'),
        ];

        return view('public.blog.index', compact('posts', 'meta'));
    }

    public function show($slug)
    {
        $cacheKey = "public.blog.post.{$slug}";

        $post = Cache::remember($cacheKey, 60 * 60, function () use ($slug) {
            return Post::where('slug', $slug)
                       ->where('is_published', true)
                       ->firstOrFail();
        });

        $meta = [
            'title' => $post->meta_title ?: $post->title,
            'description' => $post->meta_description ?: Str::limit(strip_tags($post->content), 150),
            'image' => $post->meta_image ?? $post->hero_image ?? null,
        ];

        return view('public.blog.show', compact('post', 'meta'));
    }

    public function page($slug)
    {
        // Pages table assumed; treat similarly to posts
        $page = Cache::remember("public.page.{$slug}", 60 * 60, function () use ($slug) {
            return Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        });

        $meta = [
            'title' => $page->meta_title ?: $page->title,
            'description' => $page->meta_description ?: Str::limit(strip_tags($page->content), 150),
        ];

        return view('public.page', compact('page', 'meta'));
    }
}
