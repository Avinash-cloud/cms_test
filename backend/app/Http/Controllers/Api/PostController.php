<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Resources\PostResource;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $query = Post::query()->with('user');

        // optional filters
        if ($request->filled('search')) {
            $q = $request->input('search');
            $query->where(function ($builder) use ($q) {
                $builder->where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        }

        if ($request->filled('published')) {
            $published = filter_var($request->input('published'), FILTER_VALIDATE_BOOLEAN);
            $query->where('is_published', $published);
        }

        $posts = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return PostResource::collection($posts)->response();
    }

    public function show(Post $post)
    {
        $post->load('user');
        return new PostResource($post);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|unique:posts,slug',
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'nullable|string',
            // 'category_id'      => 'nullable|exists:categories,id',
            'featured_image'   => 'nullable|string',
            'is_published'     => 'sometimes|boolean',

            // NEW META FIELDS
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string',
            'meta_image'        => 'nullable|string',
        ]);

        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        // $data['user_id'] = $request->user()->id;

        if (!empty($data['is_published'])) {
            $data['published_at'] = now();
        }

        $post = Post::create($data);

        return new PostResource($post);
    }


    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title'            => 'sometimes|string|max:255',
            'slug'             => ['nullable', 'string', Rule::unique('posts', 'slug')->ignore($post->id)],
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'nullable|string',
            //  
            'featured_image'   => 'nullable|string',
            'is_published'     => 'sometimes|boolean',

            // NEW META FIELDS
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string',
            'meta_image'        => 'nullable|string',
        ]);

        if (isset($data['is_published'])) {
            if ($data['is_published'] && !$post->is_published) {
                $data['published_at'] = now();
            } elseif (!$data['is_published']) {
                $data['published_at'] = null;
            }
        }

        $post->update($data);

        return new PostResource($post);
    }


    public function destroy(Post $post)
    {
        $this->authorize('delete', $post); // optional policy
        $post->delete();
        return response()->json(['message' => 'Deleted'], 200);
    }

    public function togglePublish(Request $request, Post $post)
    {
        $this->authorize('update', $post); // optional policy

        $post->is_published = ! $post->is_published;
        $post->published_at = $post->is_published ? Carbon::now() : null;
        $post->save();

        return new PostResource($post);
    }
}
