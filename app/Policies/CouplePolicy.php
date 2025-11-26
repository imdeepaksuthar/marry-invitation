<?php

namespace App\Policies;

use App\Models\Couple;
use App\Models\User;

class CouplePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Couple $couple): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Couple $couple): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Couple $couple): bool
    {
        return $user->isAdmin();
    }
}
