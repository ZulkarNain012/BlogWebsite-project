<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    // Admin and Author can view post listing
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'author']);
    }

    // Admin can view all posts, Author only own posts
    public function view(User $user, Post $post): bool
    {
        return $user->role === 'admin'
            || (
                $user->role === 'author'
                && $post->user_id === $user->id
            );
    }

    // Admin and Author can create posts
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'author']);
    }

    // Admin can update all, Author only own posts
    public function update(User $user, Post $post): bool
    {
        return $user->role === 'admin'
            || (
                $user->role === 'author'
                && $post->user_id === $user->id
            );
    }

    // Admin can delete all, Author only own posts
    public function delete(User $user, Post $post): bool
    {
        return $user->role === 'admin'
            || (
                $user->role === 'author'
                && $post->user_id === $user->id
            );
    }

    public function restore(User $user, Post $post): bool
    {
        return false;
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return false;
    }
}
