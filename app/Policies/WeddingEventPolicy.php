<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WeddingEvent;

class WeddingEventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, WeddingEvent $weddingEvent): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, WeddingEvent $weddingEvent): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, WeddingEvent $weddingEvent): bool
    {
        return $user->isAdmin();
    }
}
