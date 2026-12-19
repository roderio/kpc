<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Grant admins every ability before any other check runs.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    /**
     * Determine whether the user can view any posts.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'editor']);
    }

    /**
     * Determine whether the user can view the post.
     */
    public function view(User $user, Post $post): bool
    {
        return $user->hasAnyRole(['admin', 'editor']);
    }

    /**
     * Determine whether the user can create posts.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'editor']);
    }

    /**
     * Determine whether the user can update the post. Editors may only update their own posts.
     */
    public function update(User $user, Post $post): bool
    {
        return $post->user()->is($user);
    }

    /**
     * Determine whether the user can delete the post. Editors may only delete their own posts.
     */
    public function delete(User $user, Post $post): bool
    {
        return $post->user()->is($user);
    }

    /**
     * Determine whether the user can restore the post. Only admins, via before().
     */
    public function restore(User $user, Post $post): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the post. Only admins, via before().
     */
    public function forceDelete(User $user, Post $post): bool
    {
        return false;
    }
}
