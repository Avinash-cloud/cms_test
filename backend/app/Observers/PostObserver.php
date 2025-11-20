<?php

namespace App\Observers;

use App\Models\Post;
use Illuminate\Support\Facades\Cache;

class PostObserver
{
    public function saved(Post $post)
    {
        // keys pattern you used — clear them
        Cache::forget("public.blog.post.{$post->slug}");
        Cache::forget('public.home.latest_posts');
        // if using page caches or paginated pages, consider clearing relevant keys:
        Cache::forget('public.blog.index.page_1');
        // OR: if you used cache tags (Redis/Memcached) you can flush a tag
    }

    public function deleted(Post $post)
    {
        $this->saved($post);
    }
}
