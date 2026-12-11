<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    // User products ki listing dekh sakta hai
    public function viewAny(User $user): bool
    {
        return true;
    }

    // User particular product dekh sakta hai?
    public function view(User $user, Product $product): bool
    {
        return $user->role === 'admin'
            || $user->id === $product->user_id;
    }

    // User product create kar sakta hai?
    public function create(User $user): bool
    {
        return true;
    }

    // User product update kar sakta hai?
    public function update(User $user, Product $product): bool
    {
        return $user->role === 'admin'
            || $user->id === $product->user_id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->role === 'admin'
            || $user->id === $product->user_id;
    }
}
