<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    /**
     * Runs before any other policy method.
     * Admins can do anything.
     */
    public function before(User $user, $ability)
    {
        if ($user->is_admin) {
            return true; // admins bypass all checks
        }
    }

    /**
     * Determine whether the user can view any posts.
     * Everyone can view published posts.
     */
    public function viewAny(?User $user): bool
    {
        return true; // allow listing of posts (filter by published in controller)
    }

    /**
     * Determine whether the user can view a specific post.
     * Everyone can view if published.
     */
    public function view(?User $user, Post $post): bool
    {
        return $post->is_published;
    }

    /**
     * Determine whether the user can create posts.
     * Only admins (handled by before()).
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update a post.
     * Only admins (handled by before()).
     */
    public function update(User $user, Post $post): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete a post.
     * Only admins (handled by before()).
     */
    public function delete(User $user, Post $post): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore a post.
     * Only admins (handled by before()).
     */
    public function restore(User $user, Post $post): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete a post.
     * Only admins (handled by before()).
     */
    public function forceDelete(User $user, Post $post): bool
    {
        return false;
    }
}
