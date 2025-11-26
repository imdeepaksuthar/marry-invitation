<?php

namespace App\Policies;

use App\Models\Rsvp;
use App\Models\User;

class RsvpPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isUser();
    }

    public function view(User $user, Rsvp $rsvp): bool
    {
        return $user->isAdmin() || $user->isUser();
    }

    public function create(?User $user): bool
    {
        // Public can create RSVP (no auth required)
        return true;
    }
}
