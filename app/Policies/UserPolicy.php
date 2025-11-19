<?php

namespace App\Policies;

use App\Models\User;
use App\Enums\UserRole;

class UserPolicy
{
    public function admin(User $user)
    {
        return $user->hasRole(UserRole::Admin);
    }

    public function vendor(User $user)
    {
        return $user->hasRole(UserRole::Vendor);
    }

    public function customer(User $user)
    {
        return $user->hasRole(UserRole::Customer);
    }
}
