<?php

namespace App\Traits;

use App\Enums\UserRole;

trait HasRole
{
    public function hasRole(UserRole|string $role): bool
    {
        if ($role instanceof UserRole) $role = $role->value;
        return $this->role === $role;
    }
}
