<?php

namespace App\Policies;

use App\Models\IntroSection;
use App\Models\User;

class IntroSectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, IntroSection $introSection): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, IntroSection $introSection): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, IntroSection $introSection): bool
    {
        return $user->isAdmin();
    }
}
