<?php

namespace App\Policies;

use App\Models\StockMovement;
use App\Models\User;

class StockMovementPolicy
{
    // Full movement log: admin and staff only (not customers)
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'staff'], true);
    }

    public function view(User $user, StockMovement $movement): bool
    {
        return in_array($user->role, ['admin', 'staff'], true);
    }
}
