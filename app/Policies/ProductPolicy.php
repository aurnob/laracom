<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;
use App\Enums\UserRole;

class ProductPolicy
{
    public function viewAny(User $user)
    {
        return $user->hasRole(UserRole::admin)
            || $user->hasRole(UserRole::vendor);
    }

    public function view(User $user, Product $product)
    {
        return $user->hasRole(UserRole::admin)
            || ($user->hasRole(UserRole::vendor) && $product->vendor_id == $user->id);
    }

    public function create(User $user)
    {
        return $user->hasRole(UserRole::admin)
            || $user->hasRole(UserRole::vendor);
    }

    public function update(User $user, Product $product)
    {
        return $user->hasRole(UserRole::admin)
            || ($user->hasRole(UserRole::vendor) && $product->vendor_id == $user->id);
    }

    public function delete(User $user, Product $product)
    {
        return $user->hasRole(UserRole::admin)
            || ($user->hasRole(UserRole::vendor) && $product->vendor_id == $user->id);
    }
}
