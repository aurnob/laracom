<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;
use App\Enums\UserRole;

class OrderPolicy
{
    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Order $order)
    {
        if ($user->hasRole(UserRole::Admin)) return true;

        if ($user->hasRole(UserRole::Customer)) {
            return $order->customer_id == $user->id;
        }

        if ($user->hasRole(UserRole::Vendor)) {
            return $order->product->vendor_id == $user->id;
        }

        return false;
    }

    public function create(User $user)
    {
        return $user->hasRole(UserRole::Customer);
    }
}
