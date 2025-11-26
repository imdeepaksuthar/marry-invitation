<?php

namespace App\Policies;

use App\Models\Footer;
use App\Models\User;

class FooterPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Footer $footer): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Footer $footer): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Footer $footer): bool
    {
        return $user->isAdmin();
    }
}
